<?php
namespace App\Services\Cbt;
use App\Services\Tenancy\TenantContext;
use App\Services\Authorization\{ModuleAccess,FeatureEntitlementService};
use App\Services\Audit\ActivityLogService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
final class LiveMonitoring {
 public function __construct(private TenantContext $ctx,private ModuleAccess $access,private FeatureEntitlementService $features,private ActivityLogService $audit,private AttemptFinalizer $finalizer){}
 public function id():int{return (int)$this->ctx->tenant()->id;}
 public function table(string $name){return DB::table($name)->where('tenant_id',$this->id());}
 public function guard():void{$this->access->require('admin.dashboard','cbt.exam_monitoring.monitor');abort_unless($this->features->allows($this->id(),'cbt.scheduled_exams')&&$this->features->allows($this->id(),'cbt.exam_monitoring'),403);}
 public function exams(){ $this->guard();return $this->table('examinations')->where('mode','scheduled')->whereIn('status',['published','suspended','archived']); }
 public static function state(?string $status,?string $expiry,?string $seen,int $now):string{
  if($status===null)return 'Not started';if($status!=='in_progress')return $status==='submitted'?'Submitted':ucfirst($status);
  if($expiry!==null&&strtotime($expiry.' UTC')<=$now)return 'Awaiting expiry processing';
  return $seen!==null&&strtotime($seen.' UTC')>=$now-90?'Recently active':'No recent contact';
 }
 public static function answered(mixed $response):bool{$v=AttemptFinalizer::json($response)['value']??null;return $v!==null&&$v!==[]&&(!is_string($v)||trim($v)!=='');}
 public function roster(int $exam,string $search='',string $state=''){
  $this->exams()->where('id',$exam)->firstOrFail();
  return DB::table('exam_assignments as x')->join('candidate_profiles as c',fn($j)=>$j->on('c.id','=','x.candidate_profile_id')->on('c.tenant_id','=','x.tenant_id'))->join('tenant_memberships as m',fn($j)=>$j->on('m.id','=','c.membership_id')->on('m.tenant_id','=','x.tenant_id'))->join('users as u','u.id','=','m.user_id')->leftJoin('exam_attempts as a',fn($j)=>$j->on('a.exam_assignment_id','=','x.id')->on('a.tenant_id','=','x.tenant_id')->on('a.examination_id','=','x.examination_id'))->where('x.tenant_id',$this->id())->where('x.examination_id',$exam)->when($search!=='',fn($q)=>$q->where(fn($q)=>$q->where('u.name','like','%'.$search.'%')->orWhere('c.candidate_number','like','%'.$search.'%')))->select('x.id as assignment_id','u.name','c.candidate_number','a.id','a.attempt_number','a.status','a.started_at','a.expires_at','a.submitted_at','a.last_seen_at')->when($state==='not_started',fn($q)=>$q->whereNull('a.id'))->when($state==='submitted',fn($q)=>$q->where('a.status','submitted'))->when($state==='active',fn($q)=>$q->where('a.status','in_progress'))->orderBy('x.id')->orderBy('a.attempt_number');
 }
 public function progress(array $ids):array{
  if(!$ids)return [];$out=[];
  $rows=DB::table('attempt_questions as q')->leftJoin('attempt_answers as a',fn($j)=>$j->on('a.attempt_question_id','=','q.id')->on('a.tenant_id','=','q.tenant_id'))->where('q.tenant_id',$this->id())->whereIn('q.exam_attempt_id',$ids)->get(['q.exam_attempt_id','a.response']);
  foreach($rows as $r){$id=$r->exam_attempt_id;$out[$id]??=['total'=>0,'answered'=>0];$out[$id]['total']++;if(self::answered($r->response))$out[$id]['answered']++;}return $out;
 }
 public static function extendedDeadline(string $expiry,string $close,int $minutes):?string{if($minutes<1||$minutes>30)return null;$end=gmdate('Y-m-d H:i:s',strtotime($expiry.' UTC')+$minutes*60);return $end<=$close?$end:null;}
 public function policy(int $exam,bool $fullscreen,bool $tracking,string $reason):void{DB::transaction(function()use($exam,$fullscreen,$tracking,$reason){DB::table('tenants')->where('id',$this->id())->lockForUpdate()->firstOrFail();$this->access->require('cbt.exam_monitoring.configure');$e=$this->exams()->where('id',$exam)->lockForUpdate()->firstOrFail();$s=AttemptFinalizer::json($e->settings);$old=$s['monitoring']??[];$s['monitoring']=['fullscreen'=>$fullscreen,'tracking'=>$tracking];$this->table('examinations')->where('id',$exam)->update(['settings'=>json_encode($s,JSON_THROW_ON_ERROR),'updated_at'=>AttemptFinalizer::utc()]);$this->audit->record('exam_monitoring','configure','Monitoring policy changed',oldValues:$old,newValues:$s['monitoring']+['examination_id'=>$exam,'reason'=>$reason]);},3);}
 public function intervene(int $exam,int $attempt,string $action,string $reason,int $minutes=0,?int $duty=null):void{
  DB::transaction(function()use($exam,$attempt,$action,$reason,$minutes,$duty){DB::table('tenants')->where('id',$this->id())->lockForUpdate()->firstOrFail();/* stage492-scoped-duty */ if($duty===null){$this->exams()->where('id',$exam)->firstOrFail();$this->access->require('cbt.exam_monitoring.'.(match($action){'flag','warn'=>'flag','extra'=>'grant_extra_time','submit'=>'terminate_attempt'}));}else{app(DutyMonitoring::class)->authorizeIntervention($duty,$exam,$attempt,$action);}$a=$this->table('exam_attempts')->where('examination_id',$exam)->where('id',$attempt)->lockForUpdate()->firstOrFail();
   if($a->status!=='in_progress')throw ValidationException::withMessages(['monitor'=>'This attempt is no longer active. Refresh the monitor.']);
   $stamp=AttemptFinalizer::utc();$newExpiry=$a->expires_at;
   if($a->expires_at===null||$a->expires_at<=$stamp)throw ValidationException::withMessages(['monitor'=>'Deadline elapsed. Await automatic submission.']);
   if($action==='extra'){$window=$this->table('exam_schedules')->where('examination_id',$exam)->where('id',$a->exam_schedule_id)->firstOrFail();$newExpiry=self::extendedDeadline($a->expires_at,$window->closes_at,$minutes);if(!$newExpiry)throw ValidationException::withMessages(['monitor'=>'Extra time exceeds the examination closing time or is invalid. Reschedule the window first.']);$this->table('exam_attempts')->where('id',$attempt)->update(['expires_at'=>$newExpiry,'updated_at'=>$stamp]);}
   if($action==='submit')$this->finalizer->finish($this->id(),$attempt,'invigilator');
   DB::table('attempt_events')->insert(['tenant_id'=>$this->id(),'exam_attempt_id'=>$attempt,'event_type'=>match($action){'flag'=>'invigilator_flag','warn'=>'invigilator_warning','extra'=>'invigilator_extra_time','submit'=>'invigilator_submission'},'occurred_at'=>$stamp,'metadata'=>json_encode(['reason'=>$reason,'actor_id'=>auth()->id(),'minutes'=>$minutes,'old_expiry'=>$a->expires_at,'new_expiry'=>$newExpiry],JSON_THROW_ON_ERROR),'created_at'=>$stamp,'updated_at'=>$stamp]);
   $this->audit->record('exam_monitoring',$action,'Invigilator action: '.$action,oldValues:['status'=>$a->status],newValues:['attempt_id'=>$attempt,'examination_id'=>$exam,'reason'=>$reason,'old_expiry'=>$a->expires_at,'new_expiry'=>$newExpiry,'status'=>$action==='submit'?'submitted':$a->status]);
  },3);
 }
}
