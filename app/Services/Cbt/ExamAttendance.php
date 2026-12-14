<?php
namespace App\Services\Cbt;

use App\Services\Authorization\{ModuleAccess,FeatureEntitlementService};
use App\Services\Audit\ActivityLogService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class ExamAttendance
{
    public const STATES=['pending'=>'Not recorded','present'=>'Present','absent'=>'Absent'];
    public function __construct(private CentreManagement $centres,private ModuleAccess $access,private FeatureEntitlementService $features,private ActivityLogService $audit){}
    public function scope(int $id,bool $duty):array {
        $this->access->require('admin.dashboard',$duty?'cbt.exam_centres.duty_view':'cbt.exam_centres.view',$duty?'cbt.exam_centres.attendance_view':'cbt.exam_centres.attendance_manage');
        abort_unless($this->features->allows($this->centres->id(),'cbt.exam_centres')&&$this->features->allows($this->centres->id(),'cbt.scheduled_exams'),403);
        $assigned=$duty?$this->centres->ownDuties()->where('id',$id)->firstOrFail():null;
        $schedule=$this->centres->schedules()->where('s.id',$assigned?->exam_schedule_id??$id)->firstOrFail();
        $base=($duty?$this->centres->ownRoster($id):$this->centres->roster($schedule->id))->where('x.examination_id',$schedule->examination_id);
        $coverage=$assigned?->exam_hall_id?$this->centres->halls()->where('h.id',$assigned->exam_hall_id)->firstOrFail()->name:'Entire schedule';
        return [$schedule,$base,$coverage];
    }
    public function roster($base,int $schedule){
        return $base->leftJoin('exam_attendance as att',fn($j)=>$j->on('att.exam_assignment_id','=','x.id')->on('att.tenant_id','=','x.tenant_id')->where('att.exam_schedule_id',$schedule))
            ->leftJoin('users as recorder','recorder.id','=','att.recorded_by_user_id')
            ->leftJoin('exam_batches as ab',fn($j)=>$j->on('ab.id','=','x.exam_batch_id')->on('ab.tenant_id','=','x.tenant_id')->on('ab.exam_schedule_id','=','x.exam_schedule_id')->where('ab.is_logistical',true))
            ->leftJoin('exam_halls as ah',fn($j)=>$j->on('ah.id','=','ab.exam_hall_id')->on('ah.tenant_id','=','ab.tenant_id'))
            ->leftJoin('exam_centres as ac',fn($j)=>$j->on('ac.id','=','ah.exam_centre_id')->on('ac.tenant_id','=','ah.tenant_id'))
            ->addSelect('att.status as attendance_status','att.revision','att.checked_in_at','att.recorded_at','recorder.name as recorded_by','att.recorded_by_user_id','ah.name as hall_name','ac.name as centre_name');
    }
    public function summary($base,int $schedule):array {
        $counts=['assigned'=>0,'present'=>0,'absent'=>0,'pending'=>0];
        $rows=(clone $base)->reorder()->leftJoin('exam_attendance as att',fn($j)=>$j->on('att.exam_assignment_id','=','x.id')->on('att.tenant_id','=','x.tenant_id')->where('att.exam_schedule_id',$schedule))->select('att.status as attendance_status')->selectRaw('count(*) as aggregate')->groupBy('att.status')->get();
        foreach($rows as $row){$count=(int)$row->aggregate;$counts['assigned']+=$count;$counts[$row->attendance_status??'pending']+=$count;}
        return $counts;
    }
    public function permissions():array {return ['record'=>$this->access->allows('cbt.exam_centres.attendance_record'),'correct'=>$this->access->allows('cbt.exam_centres.attendance_correct'),'export'=>$this->access->allows('cbt.exam_centres.attendance_export')];}
    public static function window(object $s,string $now):array {
        $valid=$s->status==='scheduled'&&$s->exam_status==='published';
        $open=gmdate('Y-m-d H:i:s',strtotime($s->opens_at.' UTC')-3600);
        return ['present'=>$valid&&$now>=$open&&$now<$s->closes_at,'absent'=>$valid&&$now>=$s->opens_at&&$now<$s->closes_at,'historical'=>$s->closes_at<=$now&&in_array($s->exam_status,['published','suspended','archived'],true)];
    }
    public static function changeAllowed(string $old,string $new,array $window,array $permissions):bool {
        if(!isset(self::STATES[$old],self::STATES[$new])||$old===$new)return false;
        if($window['historical'])return $permissions['correct'];
        if($old!=='pending'||$new==='pending')return $permissions['correct']&&($new==='absent'?$window['absent']:$window['present']);
        return $permissions['record']&&($new==='present'?$window['present']:$window['absent']);
    }
    public function save(int $id,bool $duty,array $data):int {
        return DB::transaction(function()use($id,$duty,$data){
            DB::table('tenants')->where('id',$this->centres->id())->lockForUpdate()->firstOrFail();
            [$s,$base]=$this->scope($id,$duty);$permissions=$this->permissions();
            abort_unless($permissions['record']||$permissions['correct'],403);
            $ids=array_map('intval',$data['assignments']);$rows=$this->roster($base,$s->id)->whereIn('x.id',$ids)->get()->keyBy('id');
            abort_unless($rows->count()===count($ids),404);
            $now=AttemptFinalizer::utc();$window=self::window($s,$now);$status=$data['status'];$changed=0;
            foreach($ids as $id){
                $r=$rows[$id];$revision=(int)($r->revision??0);$old=$r->attendance_status??'pending';
                if(!array_key_exists($id,$data['versions'])||(int)$data['versions'][$id]!==$revision)throw ValidationException::withMessages(['attendance'=>'Attendance changed since this page was loaded. Refresh and try again.']);
                if($old===$status)continue;
                if(!self::changeAllowed($old,$status,$window,$permissions))throw ValidationException::withMessages(['attendance'=>'One or more selected records cannot be changed with your permissions or during this examination window. No changes were saved.']);
                // A retrospective correction is recorded now; never invent a past arrival time.
                $checkin=$status==='present'&&!$window['historical']?$now:null;
                $values=['status'=>$status,'revision'=>$revision+1,'checked_in_at'=>$checkin,'recorded_at'=>$now,'recorded_by_user_id'=>auth()->id(),'updated_at'=>now()];
                $key=['tenant_id'=>$this->centres->id(),'exam_assignment_id'=>$id,'exam_schedule_id'=>$s->id];
                if($revision)$this->centres->table('exam_attendance')->where('exam_assignment_id',$id)->where('exam_schedule_id',$s->id)->update($values);
                else DB::table('exam_attendance')->insert($key+$values+['created_at'=>now()]);
                $this->audit->record('exam_centres','attendance_changed','Examination attendance updated',oldValues:['status'=>$old,'revision'=>$revision,'checked_in_at'=>$r->checked_in_at,'recorded_at'=>$r->recorded_at,'recorded_by_user_id'=>$r->recorded_by_user_id],newValues:$key+['status'=>$status,'revision'=>$revision+1,'checked_in_at'=>$checkin,'recorded_at'=>$now,'recorded_by_user_id'=>auth()->id(),'reason'=>$data['reason'],'duty_id'=>$duty?$data['scope_id']:null,'exam_batch_id'=>$r->exam_batch_id,'hall'=>$r->hall_name,'centre'=>$r->centre_name]);
                $changed++;
            }
            return $changed;
        },3);
    }
    public static function csvText(?string $value):string {
        $value=(string)$value;return preg_match('/^[\s\x00-\x1f]*[=+\-@]|^[\t\r\n]/u',$value)?"'".$value:$value;
    }
}
