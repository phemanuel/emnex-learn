<?php
namespace App\Services\Cbt;
use App\Services\Authorization\CandidateAccess;
use App\Services\Tenancy\TenantContext;
use App\Services\Academic\AcademicStructure;
use App\Services\Audit\ActivityLogService;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
final class CandidateAttemptService {
 public function __construct(private TenantContext $ctx,private CandidateAccess $access,private AcademicStructure $academic,private QuestionRepositoryControls $controls,private AttemptFinalizer $finalizer){}
 public function id():int{return (int)$this->ctx->tenant()->id;}
 public function member():int{return (int)$this->ctx->membership()->id;}
 public function table(string $t){return DB::table($t)->where('tenant_id',$this->id());}
 private function insert(string $t,array $d):int{return DB::table($t)->insertGetId(['tenant_id'=>$this->id()]+$d+['created_at'=>AttemptFinalizer::utc(),'updated_at'=>AttemptFinalizer::utc()]);}
 private function fail(string $m):never{throw ValidationException::withMessages(['assessment'=>$m]);}
 private function locked(callable $fn){return DB::transaction(function()use($fn){DB::table('tenants')->where('id',$this->id())->lockForUpdate()->firstOrFail();$this->access->profile();return $fn();},3);}
 public function assignments(){return $this->table('exam_assignments')->where('candidate_profile_id',$this->access->profile()->id);}
 public function assessment(int $id){$e=$this->table('examinations')->where('id',$id)->whereIn('mode',['scheduled','practice'])->whereIn('status',['published','suspended','archived'])->firstOrFail();abort_unless($this->access->modeEnabled($this->id(),$e->mode)&&$this->assignments()->where('examination_id',$id)->exists(),404);return $e;}
 public function listing():array{
  $out=[];foreach($this->table('examinations')->whereIn('id',$this->assignments()->select('examination_id'))->whereIn('status',['published','suspended'])->whereIn('mode',['scheduled','practice'])->orderBy('title')->get() as $e){if(!$this->access->modeEnabled($this->id(),$e->mode))continue;$a=$this->assignments()->where('examination_id',$e->id)->first();$s=$a->exam_schedule_id?$this->table('exam_schedules')->where('id',$a->exam_schedule_id)->where('examination_id',$e->id)->first():null;$out[]=['exam'=>$e,'schedule'=>$s,'availability'=>$this->availability($e,$a,$s)];}return $out;
 }
 public function academicProfile():array{
  $enrolments=$this->table('candidate_academic_enrolments')->where('candidate_profile_id',$this->access->profile()->id)->orderByDesc('id')->limit(100)->get();
  $lookup=function($table,$id){return $id===null?null:$this->table($table)->where('id',$id)->value('name');};
  $out=[];foreach($enrolments as $e){$courses=[];foreach($this->table('candidate_subject_registrations')->where('enrolment_id',$e->id)->where('status','active')->get() as $r){$m=$this->table('programme_subjects')->where('id',$r->programme_subject_id)->first();if($m)$courses[]=$lookup('subjects',$m->subject_id);} $out[]=['programme'=>$lookup('programmes',$e->programme_id),'level'=>$lookup('academic_levels',$e->level_id),'session'=>$lookup('academic_sessions',$e->academic_session_id),'status'=>$e->status,'courses'=>array_values(array_filter($courses))];}return $out;
 }
 public function attempts(){return $this->table('exam_attempts')->where('membership_id',$this->member());}
 public function owned(int $id){$a=$this->attempts()->where('id',$id)->firstOrFail();$e=$this->assessment($a->examination_id);abort_unless($e->mode==='scheduled',404);return $a;}
 private function expiry($a):bool{return $a->expires_at<=AttemptFinalizer::utc();}
 private function event(int $id,string $event,array $meta=[]):void{$this->insert('attempt_events',['exam_attempt_id'=>$id,'event_type'=>$event,'occurred_at'=>AttemptFinalizer::utc(),'metadata'=>json_encode($meta,JSON_THROW_ON_ERROR)]);}
 public function availability($e,$a,$s):array {
  $now=AttemptFinalizer::utc();$attempts=$this->attempts()->where('examination_id',$e->id);$used=$attempts->count();$remaining=max(0,(int)$e->max_attempts-$used);
  $out=fn($state,$message,$resume=null)=>['state'=>$state,'message'=>$message,'remaining'=>$remaining,'resume'=>$resume];
  if($e->mode==='practice')return $out('Practice coming soon','Practice attempts will become available in the next assessment update.');
  $active=$this->attempts()->where('status','in_progress')->where('expires_at','>',$now)->first();
  if($active&&(int)$active->examination_id===(int)$e->id)return $out('In progress','Resume your existing attempt. Its original deadline still applies.',$active->id);
  if($e->status!=='published')return $out(ucfirst($e->status),'Your institution has made this examination unavailable. Contact your examination administrator.');
  if($active)return $out('Another attempt active','Finish your existing assessment before starting another.');
  if(!$a)return $out('Not assigned','Contact your institution to confirm your examination assignment.');
  if($e->programme_subject_id&&!$this->academic->eligibleCandidates($e->programme_subject_id)->where('id',$this->access->profile()->id)->exists())return $out('Course registration required','Contact your institution to verify your course registration.');
  if($a->exam_batch_id||$this->table('exam_access_codes')->where('exam_assignment_id',$a->id)->exists())return $out('Special access required','This assignment requires a centre or access-code workflow. Contact your administrator.');
  if(!$s||$s->status!=='scheduled')return $out('Schedule unavailable','Contact your institution to confirm your assigned examination schedule.');
  if($s->opens_at>$now)return $out('Upcoming','The examination has not opened yet. Return at the opening time shown below.');
  if($s->closes_at<=$now)return $out('Examination window closed','The scheduled closing time has passed. Contact your institution for rescheduling.');
  if(!$remaining)return $out('Attempts exhausted','You have used all permitted attempts. Contact your institution if you need assistance.');
  return $out('Available now','Start only when ready. Your timer starts immediately and cannot be paused.');
 }
 public function summary(int $exam):array{$ids=$this->table('exam_sections')->where('examination_id',$exam)->pluck('id');$manual=$this->table('exam_questions')->whereIn('exam_section_id',$ids)->get();$pools=$this->table('exam_question_pools')->whereIn('exam_section_id',$ids)->get();return ['questions'=>$manual->count()+$pools->sum('question_count'),'marks'=>ExaminationMarks::label(ExaminationMarks::total($manual,$pools)/10000)];}
 public function start(int $exam):int{return $this->locked(function()use($exam){
  $e=$this->assessment($exam);abort_unless($e->mode==='scheduled',404);$a=$this->assignments()->where('examination_id',$exam)->firstOrFail();
  // Expired attempts are finalized before allocating a new attempt. A tenant lock serializes starts, saves and admin changes.
  $active=$this->attempts()->where('status','in_progress')->get();foreach($active as $old){if($this->expiry($old))$this->finalizer->finish($this->id(),$old->id,'expired');else{if((int)$old->examination_id===$exam)return (int)$old->id;$this->fail('Finish your existing assessment before starting another.');}}
  $s=$this->table('exam_schedules')->where('id',$a->exam_schedule_id)->where('examination_id',$exam)->first();$now=CarbonImmutable::now('UTC');$availability=$this->availability($e,$a,$s);if($availability['state']!=='Available now')$this->fail($availability['message']);$previous=$this->attempts()->where('examination_id',$exam);
  $expires=min($now->timestamp+(int)$e->duration_seconds+(int)$a->extra_seconds,CarbonImmutable::parse($s->closes_at,'UTC')->timestamp);if($expires<=$now->timestamp)$this->fail('No examination time remains.');
  $settings=AttemptFinalizer::json($e->settings);$settings['pass_mark']=(float)$e->pass_mark;$settings['cursor']=1;$settings['flags']=[];$settings['title']=$e->title;$settings['instructions']=$e->instructions;$settings['mode']='scheduled';
  $rows=[];$seen=[];$total=0;
  foreach($this->table('exam_sections')->where('examination_id',$exam)->orderBy('position')->get() as $sec){$group=[];
   foreach($this->table('exam_questions')->where('exam_section_id',$sec->id)->orderBy('position')->get() as $m)$group[]=['id'=>$m->question_version_id,'marks'=>$m->marks,'negative_marks'=>$m->negative_marks??null];
   foreach($this->table('exam_question_pools')->where('exam_section_id',$sec->id)->orderBy('id')->get() as $p){$ids=$this->table('exam_pool_versions')->where('pool_id',$p->id)->pluck('question_version_id')->all();if(count($ids)<$p->question_count)$this->fail('A published question pool is incomplete. Contact your administrator.');shuffle($ids);foreach(array_slice($ids,0,$p->question_count) as $v)$group[]=['id'=>$v,'marks'=>$p->marks,'negative_marks'=>$p->negative_marks??null];}
   if(!empty($settings['shuffle_questions']))shuffle($group);
   foreach($group as $g){$v=$this->table('question_versions')->where('id',$g['id'])->firstOrFail();if(isset($seen[$v->question_id]))$this->fail('The examination contains duplicate questions.');$seen[$v->question_id]=true;
    // Scheduled examinations use the frozen publication selection. Never substitute a newly edited version.
    $opts=$this->table('question_options')->where('question_version_id',$v->id)->orderBy('position')->get();$options=$opts->map(fn($o)=>['id'=>(int)$o->id,'body'=>$o->body])->all();if(!empty($settings['shuffle_options']))shuffle($options);
    $key=AttemptFinalizer::json($v->answer_key);$grading=AttemptFinalizer::json($v->grading_config);$type=$v->type;
    if(!in_array($type,['single_choice','multiple_choice','true_false','fill_blank','short_answer','essay'],true))$this->fail('Unsupported question type in published examination.');
    $correct=$opts->where('is_correct',true)->pluck('id')->map(fn($x)=>(int)$x)->values()->all();if(in_array($type,['single_choice','multiple_choice','true_false'],true)&&(count($options)<2||($type==='multiple_choice'?count($correct)<2:count($correct)!==1)))$this->fail('A published question has no valid answer configuration.');if($type==='fill_blank'&&empty($key['accepted']))$this->fail('A published question has no accepted answer.');
    $marks=AttemptFinalizer::units($g['marks']);if($marks<=0)$this->fail('Invalid question marks.');$total+=$marks;
    $rows[]=['question_version_id'=>$v->id,'exam_section_id'=>$sec->id,'position'=>count($rows)+1,'marks'=>AttemptFinalizer::decimal($marks),'question_snapshot'=>json_encode(['type'=>$type,'body'=>$v->body,'options'=>$options,'section'=>$sec->title,'section_instructions'=>AttemptFinalizer::json($sec->settings)['instructions']??'','attachments'=>$this->table('question_attachments')->where('question_version_id',$v->id)->orderBy('position')->pluck('media_file_id')->all()],JSON_THROW_ON_ERROR),'grading_snapshot'=>json_encode(['correct'=>$correct,'accepted'=>$key['accepted']??[],'negative_marks'=>ExaminationMarks::effectivePenalty($g['marks'],$g['negative_marks'],$grading['negative_marks']??0),'explanation'=>$v->explanation],JSON_THROW_ON_ERROR)];
   }
  }
  if(!$rows||count($rows)>1000||$total>999999999999)$this->fail('Invalid examination question quantity or marks.');
  $id=$this->insert('exam_attempts',['examination_id'=>$exam,'membership_id'=>$this->member(),'exam_schedule_id'=>$s->id,'exam_assignment_id'=>$a->id,'attempt_number'=>(int)$previous->max('attempt_number')+1,'status'=>'in_progress','started_at'=>AttemptFinalizer::utc(),'expires_at'=>CarbonImmutable::createFromTimestampUTC($expires)->format('Y-m-d H:i:s'),'last_seen_at'=>AttemptFinalizer::utc(),'settings_snapshot'=>json_encode($settings,JSON_THROW_ON_ERROR),'total_marks'=>AttemptFinalizer::decimal($total)]);
  foreach($rows as $row)$this->insert('attempt_questions',$row+['exam_attempt_id'=>$id]);$this->event($id,'started');app(ActivityLogService::class)->record('candidate_assessments','started','Candidate started examination',newValues:['attempt_id'=>$id,'examination_id'=>$exam]);return $id;
 });}
 private function live($a):void{if($a->status!=='in_progress')$this->fail('This attempt has already been submitted.');$e=$this->assessment($a->examination_id);if($e->status!=='published')$this->fail('The examination is suspended or closed. Your timer continues to run.');}
 public function touch(int $id):array{return $this->locked(function()use($id){$a=$this->owned($id);if($a->status==='in_progress'&&$this->expiry($a)){$this->finalizer->finish($this->id(),$id,'expired');$a=$this->owned($id);}if($a->status==='in_progress')$this->attempts()->where('id',$id)->update(['last_seen_at'=>AttemptFinalizer::utc()]);return ['status'=>$a->status,'expires_at'=>CarbonImmutable::parse($a->expires_at,'UTC')->timestamp,'server_now'=>CarbonImmutable::now('UTC')->timestamp,'available'=>$this->assessment($a->examination_id)->status==='published'];});}
 public function page(int $id,?int $position):array{return $this->locked(function()use($id,$position){
  $state=$this->touch($id);$a=$this->owned($id);if($state['status']!=='in_progress'||!$state['available'])return ['attempt'=>$a,'state'=>$state,'question'=>null];
  $settings=AttemptFinalizer::json($a->settings_snapshot);$pos=!empty($settings['allow_backtracking'])?($position??$settings['cursor']):$settings['cursor'];
  $q=$this->table('attempt_questions')->where('exam_attempt_id',$id)->where('position',$pos)->firstOrFail();$snap=AttemptFinalizer::json($q->question_snapshot);$ans=$this->table('attempt_answers')->where('attempt_question_id',$q->id)->first();
  $nav=$this->table('attempt_questions')->where('exam_attempt_id',$id)->orderBy('position')->get(['id','position']);$answered=$this->table('attempt_answers')->whereIn('attempt_question_id',$nav->pluck('id'))->whereNotNull('response')->get(['attempt_question_id','response'])->filter(fn($r)=>($v=AttemptFinalizer::json($r->response)['value']??null)!==null&&$v!==[]&&$v!=='')->pluck('attempt_question_id')->all();
  return ['attempt'=>$a,'state'=>$state,'question'=>['id'=>$q->id,'position'=>$q->position,'marks'=>$q->marks]+$snap,'settings'=>$settings,'revision'=>$ans?->revision??0,'response'=>$ans?AttemptFinalizer::json($ans->response)['value']??null:null,'nav'=>$nav,'answered'=>$answered];
 });}
 public function save(int $id,int $qid,int $revision,mixed $value,bool $flag,string $action):array{return $this->locked(function()use($id,$qid,$revision,$value,$flag,$action){$a=$this->owned($id);if($a->status==='in_progress'&&$this->expiry($a)){$this->finalizer->finish($this->id(),$id,'expired');return ['status'=>'submitted'];}$this->live($a);$s=AttemptFinalizer::json($a->settings_snapshot);$q=$this->table('attempt_questions')->where('exam_attempt_id',$id)->where('id',$qid)->firstOrFail();$pos=(int)$q->position;if(empty($s['allow_backtracking'])&&$pos!==(int)$s['cursor'])$this->fail('This question is no longer available. Reload the examination.');
  $snap=AttemptFinalizer::json($q->question_snapshot);$type=$snap['type'];if(in_array($type,['single_choice','multiple_choice','true_false'],true)){$value=$value??[];if(!is_array($value)||count($value)>12)$this->fail('Invalid answer selection.');$options=array_column($snap['options'],'id');foreach($value as $v)if(!is_scalar($v)||!ctype_digit((string)$v)||!in_array((int)$v,$options,true))$this->fail('Invalid answer option.');$value=array_values(array_unique(array_map('intval',$value)));if($type!=='multiple_choice'&&count($value)>1)$this->fail('Select one answer.');}else{if($value!==null&&!is_string($value))$this->fail('Invalid text answer.');$value=trim($value??'');if(mb_strlen($value)>12000)$this->fail('Answer is too long.');}
  $old=$this->table('attempt_answers')->where('attempt_question_id',$qid)->first();if((int)($old?->revision??0)!==$revision)$this->fail('This answer changed in another request or tab. Reload before continuing.');$data=['response'=>json_encode(['value'=>$value],JSON_THROW_ON_ERROR),'revision'=>$revision+1,'saved_at'=>AttemptFinalizer::utc(),'updated_at'=>AttemptFinalizer::utc()];if($old)$this->table('attempt_answers')->where('id',$old->id)->update($data);else $this->insert('attempt_answers',['attempt_question_id'=>$qid]+$data);
  $s['flags'][(string)$qid]=$flag;$max=(int)$this->table('attempt_questions')->where('exam_attempt_id',$id)->max('position');$next=match($action){'next'=>min($max,$pos+1),'previous'=>max(1,$pos-1),default=>$pos};if(empty($s['allow_backtracking'])&&$action==='previous')$this->fail('Returning to previous questions is disabled.');$s['cursor']=$next;$this->attempts()->where('id',$id)->update(['settings_snapshot'=>json_encode($s,JSON_THROW_ON_ERROR),'last_seen_at'=>AttemptFinalizer::utc(),'updated_at'=>AttemptFinalizer::utc()]);return ['status'=>'in_progress','revision'=>$revision+1,'position'=>$next];
 });}
 public function submit(int $id):void{$this->locked(function()use($id){$a=$this->owned($id);if($a->status==='in_progress'){$this->finalizer->finish($this->id(),$id,$this->expiry($a)?'expired':'candidate');app(ActivityLogService::class)->record('candidate_assessments','submitted','Candidate submitted examination',newValues:['attempt_id'=>$id]);}});}
 public function attachment(int $id,int $qid,int $media){$state=$this->touch($id);abort_unless($state['status']==='in_progress'&&$state['available'],403);$q=$this->table('attempt_questions')->where('exam_attempt_id',$id)->where('id',$qid)->firstOrFail();$a=$this->owned($id);$s=AttemptFinalizer::json($a->settings_snapshot);abort_unless(!empty($s['allow_backtracking'])||(int)$s['cursor']===(int)$q->position,403);abort_unless(in_array($media,array_map('intval',AttemptFinalizer::json($q->question_snapshot)['attachments']??[]),true),404);$m=$this->table('media_files')->where('id',$media)->where('status','ready')->firstOrFail();abort_unless($m->disk==='local'&&in_array($m->mime_type,['image/jpeg','image/png','image/webp'],true),404);return $m;}
}
