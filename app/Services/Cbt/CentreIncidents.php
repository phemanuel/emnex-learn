<?php
namespace App\Services\Cbt;
use App\Services\Authorization\{ModuleAccess,FeatureEntitlementService};
use App\Services\Audit\ActivityLogService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
final class CentreIncidents {
 public const CATEGORIES=['technical'=>'Technical issue','identity'=>'Identity concern','conduct'=>'Conduct concern','health'=>'Health / welfare','environment'=>'Environment / disruption','administrative'=>'Administrative issue','other'=>'Other'];
 public const SEVERITIES=['low'=>'Low','medium'=>'Medium','high'=>'High','critical'=>'Critical'];
 public const STATUSES=['open'=>'Open','reviewing'=>'Under review','resolved'=>'Resolved','dismissed'=>'Dismissed'];
 public const EVENTS=['invigilator_flag'=>'Flag','invigilator_warning'=>'Warning','invigilator_extra_time'=>'Extra time','invigilator_submission'=>'Forced submission'];
 public function __construct(private CentreManagement $centres,private ModuleAccess $access,private FeatureEntitlementService $features,private ActivityLogService $audit,private ExamAttendance $attendance){}
 public function permissions(bool $duty):array { $p=fn($s)=>$this->access->allows('cbt.exam_centres.'.$s);return ['record'=>$p('incident_record'),'review'=>!$duty&&$p('incident_review'),'export'=>$p('incident_export'),'attendance'=>$p($duty?'attendance_view':'attendance_manage')&&$p('attendance_export')]; }
 public function scope(int $scope,bool $duty):array {
  $this->access->require('admin.dashboard',$duty?'cbt.exam_centres.duty_view':'cbt.exam_centres.view',$duty?'cbt.exam_centres.incident_view':'cbt.exam_centres.incident_manage');
  abort_unless($this->features->allows($this->centres->id(),'cbt.exam_centres')&&$this->features->allows($this->centres->id(),'cbt.scheduled_exams'),403);
  $assigned=$duty?$this->centres->ownDuties()->where('id',$scope)->firstOrFail():null;
  $s=$this->centres->schedules()->where('s.id',$assigned?->exam_schedule_id??$scope)->firstOrFail();
  $hall=$assigned?->exam_hall_id?(int)$assigned->exam_hall_id:null;
  $base=($duty?$this->centres->ownRoster($scope):$this->centres->roster($s->id))->where('x.examination_id',$s->examination_id);
  $coverage=$hall?$this->centres->halls()->where('h.id',$hall)->firstOrFail()->name:'Entire schedule';
  return [$s,$base,$hall,$coverage];
 }
 public function halls(int $schedule,?int $hall){return $this->centres->batches($schedule)->when($hall,fn($q)=>$q->where('b.exam_hall_id',$hall))->get()->unique('exam_hall_id');}
 public function register(int $schedule,?int $hall){return DB::table('exam_centre_incidents as i')->where('i.tenant_id',$this->centres->id())->where('i.exam_schedule_id',$schedule)->when($hall,fn($q)=>$q->where('i.exam_hall_id',$hall))->leftJoin('users as reporter','reporter.id','=','i.reported_by_user_id')->leftJoin('users as reviewer','reviewer.id','=','i.reviewed_by_user_id')->select('i.*','reporter.name as reporter','reviewer.name as reviewer');}
 public static function canRecord(object $s,string $now,bool $duty):bool {return $s->status==='scheduled'&&in_array($s->exam_status,['published','suspended','archived'],true)&&$s->opens_at<=$now&&(!$duty||($s->exam_status!=='archived'&&$now<$s->closes_at));}
 public static function canReview(string $old,string $new):bool {return isset(self::STATUSES[$old],self::STATUSES[$new])&&$old!==$new;}
 public function record(int $scope,bool $duty,array $d):void {DB::transaction(function()use($scope,$duty,$d){
  DB::table('tenants')->where('id',$this->centres->id())->lockForUpdate()->firstOrFail();[$s,$base,$hall]=$this->scope($scope,$duty);abort_unless($this->permissions($duty)['record'],403);$now=AttemptFinalizer::utc();
  if(!self::canRecord($s,$now,$duty))throw ValidationException::withMessages(['incident'=>'Incident recording is not available during this examination window.']);
  $candidate=null;$selectedHall=null;
  if($d['target']==='candidate'){
   $matches=$this->attendance->roster($base,$s->id)->addSelect('ah.id as allocated_hall_id')->where('c.candidate_number',trim($d['candidate_number']??''))->limit(2)->get();
   if($matches->count()!==1)throw ValidationException::withMessages(['candidate_number'=>'Enter an exact candidate number from your authorised roster.']);
   $candidate=$matches->first();$selectedHall=$candidate->allocated_hall_id?(int)$candidate->allocated_hall_id:null;
   abort_unless(!$hall||$selectedHall===$hall,404);
  }elseif($d['target']==='hall'){
   $selectedHall=(int)($d['hall_id']??0);abort_unless($selectedHall&&(!$hall||$hall===$selectedHall)&&$this->centres->batches($s->id)->where('b.exam_hall_id',$selectedHall)->exists(),404);
  }else abort_if($hall!==null,403);
  $h=$selectedHall?$this->centres->halls()->where('h.id',$selectedHall)->firstOrFail():null;
  $values=['tenant_id'=>$this->centres->id(),'exam_schedule_id'=>$s->id,'exam_assignment_id'=>$candidate?->id,'exam_hall_id'=>$selectedHall,'candidate_label'=>$candidate?$candidate->name.' ('.$candidate->candidate_number.')':null,'hall_label'=>$h?$h->centre_name.' / '.$h->name:null,'category'=>$d['category'],'severity'=>$d['severity'],'description'=>trim($d['description']),'status'=>'open','revision'=>1,'reported_at'=>$now,'reported_by_user_id'=>auth()->id(),'created_at'=>now(),'updated_at'=>now()];
  $id=DB::table('exam_centre_incidents')->insertGetId($values);$this->audit->record('exam_centres','incident_reported','Examination incident reported',newValues:$values+['incident_id'=>$id,'duty_id'=>$duty?$scope:null]);
 },3);}
 public function review(int $scope,bool $duty,array $d):void {DB::transaction(function()use($scope,$duty,$d){
  DB::table('tenants')->where('id',$this->centres->id())->lockForUpdate()->firstOrFail();[$s,,$hall]=$this->scope($scope,$duty);abort_unless($this->permissions($duty)['review'],403);
  $old=$this->register($s->id,$hall)->where('i.id',$d['incident_id'])->firstOrFail();
  if((int)$old->revision!==(int)$d['revision']||!self::canReview($old->status,$d['status']))throw ValidationException::withMessages(['incident'=>'The incident has changed or the selected status is unchanged. Refresh and try again.']);
  $new=['status'=>$d['status'],'revision'=>$old->revision+1,'review_note'=>trim($d['review_note']),'reviewed_at'=>AttemptFinalizer::utc(),'reviewed_by_user_id'=>auth()->id(),'updated_at'=>now()];
  $this->centres->table('exam_centre_incidents')->where('exam_schedule_id',$s->id)->where('id',$old->id)->update($new);
  $this->audit->record('exam_centres','incident_reviewed','Examination incident reviewed',oldValues:['status'=>$old->status,'review_note'=>$old->review_note,'revision'=>$old->revision,'reviewed_by_user_id'=>$old->reviewed_by_user_id],newValues:$new+['incident_id'=>$old->id,'exam_schedule_id'=>$s->id]);
 },3);}
 public function attempts($base,object $s){return (clone $base)->selectSub($this->centres->table('exam_attempts')->whereColumn('exam_assignment_id','x.id')->where('exam_schedule_id',$s->id)->where('examination_id',$s->examination_id)->orderByDesc('attempt_number')->orderByDesc('id')->limit(1)->select('status'),'report_attempt_status');}
 private function attemptScope($base,object $s){return DB::query()->fromSub((clone $base)->select('x.id','u.name','c.candidate_number'),'r')->join('exam_attempts as a',fn($j)=>$j->on('a.exam_assignment_id','=','r.id')->where('a.tenant_id',$this->centres->id())->where('a.exam_schedule_id',$s->id)->where('a.examination_id',$s->examination_id));}
 public function events($base,object $s){return $this->attemptScope($base,$s)->join('attempt_events as e',fn($j)=>$j->on('e.exam_attempt_id','=','a.id')->where('e.tenant_id',$this->centres->id()))->whereIn('e.event_type',array_keys(self::EVENTS))->select('e.id','e.event_type','e.occurred_at','e.metadata','a.id as attempt_id','r.name','r.candidate_number');}
 public function legacy($base,object $s){return $this->attemptScope($base,$s)->join('exam_incidents as i',fn($j)=>$j->on('i.exam_attempt_id','=','a.id')->where('i.tenant_id',$this->centres->id()))->select('i.id','i.type','i.description','i.status','i.created_at','a.id as attempt_id','r.name','r.candidate_number');}
 private static function eventMetadata(object $event):array {$m=is_string($event->metadata)?json_decode($event->metadata,true):$event->metadata;return is_array($m)?$m:[];}
 public static function eventReason(object $event):string {$m=self::eventMetadata($event);$reason=is_string($m['reason']??null)?$m['reason']:'';if($event->event_type==='invigilator_extra_time'&&is_numeric($m['minutes']??null))$reason.=' · Extra time: '.(int)$m['minutes'].' minutes';return $reason;}
 public static function eventActor(object $event):string {$m=self::eventMetadata($event);return is_numeric($m['actor_id']??null)&&(int)$m['actor_id']>0?'User #'.(int)$m['actor_id']:'Not recorded';}
 public static function target(object $row):string{return $row->candidate_label??$row->hall_label??'Entire schedule';}
}
