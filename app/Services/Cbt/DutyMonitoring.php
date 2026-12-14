<?php
namespace App\Services\Cbt;

use App\Services\Authorization\{ModuleAccess,FeatureEntitlementService};
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Assigned duty scope is checked separately from global monitoring privileges. */
final class DutyMonitoring
{
    public const ACTION_PERMISSIONS=['flag'=>'duty_flag','warn'=>'duty_flag','extra'=>'duty_extra_time','submit'=>'duty_submit'];
    public function __construct(private CentreManagement $centres,private ModuleAccess $access,private FeatureEntitlementService $features){}
    public function enabled():bool
    {
        $id=$this->centres->id();
        return $this->access->allows('admin.dashboard') && $this->access->allows('cbt.exam_centres.duty_view')
            && $this->features->allows($id,'cbt.exam_centres') && $this->features->allows($id,'cbt.scheduled_exams') && $this->features->allows($id,'cbt.exam_monitoring');
    }
    public function duty(int $id):object
    {
        abort_unless($this->enabled(),403);
        return $this->centres->ownDuties()->where('id',$id)->firstOrFail();
    }
    public function permissions():array
    {
        $out=[];foreach(self::ACTION_PERMISSIONS as $action=>$perm)$out[$action]=$this->access->allows('cbt.exam_centres.'.$perm);
        return $out;
    }
    private function scopedRoster(object $d)
    {
        // The centre service enforces membership and logistical hall allocation.
        $q=$this->centres->ownRoster((int)$d->id);
        $latest=$this->centres->table('exam_attempts')->whereColumn('exam_assignment_id','x.id')
            ->whereColumn('examination_id','x.examination_id')->where('exam_schedule_id',$d->exam_schedule_id)->orderByDesc('attempt_number')->orderByDesc('id')->limit(1);
        return $q->selectSub((clone $latest)->select('id'),'latest_id');
    }
    public function authorizeIntervention(int $duty,int $exam,int $attempt,string $action):void
    {
        // Called only inside LiveMonitoring's tenant-locked transaction; duty revocation uses the same lock.
        $d=$this->duty($duty);
        abort_unless(isset(self::ACTION_PERMISSIONS[$action]),403);
        $this->access->require('cbt.exam_centres.'.self::ACTION_PERMISSIONS[$action]);
        $s=$this->centres->schedules()->where('s.id',$d->exam_schedule_id)->where('s.examination_id',$exam)->firstOrFail();
        $a=$this->centres->table('exam_attempts')->where('id',$attempt)->where('examination_id',$exam)->where('exam_schedule_id',$s->id)->firstOrFail();
        $assignment=$this->scopedRoster($d)->where('x.examination_id',$exam)->where('x.id',$a->exam_assignment_id)->firstOrFail();
        abort_unless((int)$assignment->latest_id===$attempt,404);
        $now=AttemptFinalizer::utc();
        if($s->status!=='scheduled'||$s->exam_status!=='published'||$s->opens_at>$now||$s->closes_at<=$now)
            throw ValidationException::withMessages(['monitor'=>'This examination window is not active. Refresh the roster.']);
    }
    public function snapshot(int $duty,int $page,LiveMonitoring $monitor):array
    {
        $d=$this->duty($duty);
        $s=$this->centres->schedules()->where('s.id',$d->exam_schedule_id)->firstOrFail();
        $base=$this->scopedRoster($d)->where('x.examination_id',$s->examination_id);
        $rows=(clone $base)->orderBy('u.name')->orderBy('x.id')->forPage($page,50)->get();
        // Count latest attempts, not all retakes; one row per candidate assignment.
        $counts=DB::query()->fromSub($base,'r')->leftJoin('exam_attempts as a',fn($j)=>$j->on('a.id','=','r.latest_id')->where('a.tenant_id',$this->centres->id()))
            ->selectRaw("a.status as status, count(*) as aggregate")->groupBy('a.status')->get();
        $stats=['assigned'=>0,'not_started'=>0,'active'=>0,'submitted'=>0,'other'=>0];
        foreach($counts as $c){$n=(int)$c->aggregate;$stats['assigned']+=$n;$stats[match($c->status){null=>'not_started','in_progress'=>'active','submitted'=>'submitted',default=>'other'}]+=$n;}
        $ids=$rows->pluck('latest_id')->filter()->map(fn($id)=>(int)$id)->all();
        $attempts=$this->centres->table('exam_attempts')->where('exam_schedule_id',$s->id)->where('examination_id',$s->examination_id)->whereIn('id',$ids)->get(['id','status','expires_at','last_seen_at'])->keyBy('id');
        $progress=$monitor->progress($ids);
        $events=$this->centres->table('attempt_events')->whereIn('exam_attempt_id',$ids)->whereIn('event_type',['fullscreen_exit','tab_hidden','window_blur','invigilator_flag','invigilator_warning'])
            ->selectRaw('exam_attempt_id,event_type,count(*) as aggregate')->groupBy('exam_attempt_id','event_type')->get()->groupBy('exam_attempt_id');
        $now=time();$stamp=AttemptFinalizer::utc();$open=$s->status==='scheduled'&&$s->exam_status==='published'&&$s->opens_at<=$stamp&&$s->closes_at>$stamp;
        $policy=AttemptFinalizer::json($this->centres->table('examinations')->where('id',$s->examination_id)->value('settings'));
        $data=[];foreach($rows as $r){$a=$attempts[$r->latest_id]??null;$p=$progress[$r->latest_id]??['answered'=>0,'total'=>0];$e=($events[$r->latest_id]??collect())->pluck('aggregate','event_type');$active=$a?->status==='in_progress';$remaining=$active&&$a->expires_at!==null?max(0,strtotime($a->expires_at.' UTC')-$now):null;
            $data[]=['assignment'=>(int)$r->id,'attempt'=>$a?(int)$a->id:null,'status'=>$a?->status,'contact'=>$active?LiveMonitoring::state($a->status,$a->expires_at,$a->last_seen_at,$now):null,'remaining'=>$remaining,'answered'=>$p['answered'],'total'=>$p['total'],'fullscreen'=>(int)($e['fullscreen_exit']??0),'tab_hidden'=>(int)($e['tab_hidden']??0),'blur'=>(int)($e['window_blur']??0),'incidents'=>(int)($e['invigilator_flag']??0),'warnings'=>(int)($e['invigilator_warning']??0),'actionable'=>$open&&$active&&$remaining!==null&&$remaining>0];
        }
        return ['rows'=>$data,'stats'=>$stats,'permissions'=>$this->permissions(),'tracking'=>!empty($policy['monitoring']['tracking']),'open'=>$open,'server_now'=>$now];
    }
}
