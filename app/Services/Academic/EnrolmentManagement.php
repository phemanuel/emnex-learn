<?php
namespace App\Services\Academic;
use Illuminate\Support\Facades\DB;
use App\Services\Audit\ActivityLogService;
final class EnrolmentManagement {
 public function __construct(private AcademicStructure $a,private ActivityLogService $audit){}
 public function scoped(string $table){return DB::table($table)->where('tenant_id',$this->a->id());}
 public function protected($e,?int $mapping=null,bool $historical=true):bool{
  $candidate=$this->a->row('candidate_profiles',(int)$e->candidate_profile_id);
  $maps=$this->a->curriculumFor($e);
  if($mapping)$maps->where('id',$mapping);
  $exams=$this->scoped('examinations')->whereIn('programme_subject_id',$maps->select('id'));
  if(!$historical)$exams->whereIn('status',['published','suspended']);
  $ids=(clone $exams)->where('status','!=','draft')->select('id');
  if($this->scoped('exam_assignments')->whereIn('examination_id',$ids)->where(function($q)use($candidate){$q->where('candidate_profile_id',$candidate->id)->orWhereIn('candidate_group_id',$this->scoped('candidate_group_members')->where('candidate_profile_id',$candidate->id)->select('candidate_group_id'));})->exists())return true;
  return $this->scoped('exam_attempts')->where('membership_id',$candidate->membership_id)->whereIn('examination_id',$exams->select('id'))->exists();
 }
 public function apply(int $id,array $d):void{
  $e=$this->a->row('candidate_academic_enrolments',$id);$action=$d['action'];
  $regs=$this->a->table('candidate_subject_registrations')->where('enrolment_id',$id);
  if($action==='delete'){
   if($regs->exists()||$this->protected($e))$this->a->fail('action','Enrolment has course or examination history. Deactivate instead where permitted.');
   $this->a->table('candidate_academic_enrolments')->where('id',$id)->delete();$this->audit->record('academic','enrolment_deleted','Unused academic enrolment deleted',oldValues:(array)$e);return;
  }
  if($action==='deactivate'){if($this->protected($e,null,false))$this->a->fail('action','Published or suspended examination assignment/attempt protects this enrolment.');$this->a->save('candidate_academic_enrolments',['id'=>$id],['status'=>'inactive']);return;}
  if($action==='reactivate'){$this->a->enrol((int)$e->candidate_profile_id,$e->programme_id,$e->level_id,$e->academic_session_id);return;}
  if($action==='remove_course'){
   $mapping=(int)($d['mapping_id']??0);$this->a->row('programme_subjects',$mapping);$reg=(clone $regs)->where('programme_subject_id',$mapping)->first();if(!$reg)$this->a->fail('mapping_id','Course is not registered for this enrolment.');if($this->protected($e,$mapping))$this->a->fail('mapping_id','Course has examination history; registration cannot be removed.');$this->a->save('candidate_subject_registrations',['id'=>$reg->id],['status'=>'inactive']);return;
  }
  if($e->status!=='active')$this->a->fail('action','Select active enrolments.');
  if(in_array($action,['register','register_all'],true)){
   $this->a->requireComponent('curriculum');$period=$this->a->dimension('academic_periods',$d['period_id']??null);if($period&&(int)$this->a->row('academic_periods',$period)->academic_session_id!==(int)$e->academic_session_id)$this->a->fail('period_id','Period must belong to the enrolment session.');
   $q=$this->a->curriculumFor($e)->where('academic_period_id',$period)->where('status','active');
   if($action==='register'){$subjects=array_unique(array_map('intval',$d['subject_ids']??[]));if(!$subjects)$this->a->fail('subject_ids','Select at least one course.');$q->whereIn('subject_id',$subjects);}
   $ids=$q->pluck('id');if($ids->isEmpty()||($action==='register'&&$ids->count()!==count($subjects)))$this->a->fail('subject_ids','One or more courses have no matching active curriculum.');foreach($ids as $m)$this->a->register($id,(int)$m);return;
  }
  if(!in_array($action,['correct','transfer','promote'],true))$this->a->fail('action','Unknown operation.');
  $dims=$this->a->enrolmentDimensions(['programme_id'=>$d['programme_id']??$e->programme_id,'level_id'=>$d['level_id']??$e->level_id,'academic_session_id'=>$d['session_id']??$e->academic_session_id]);$p=$dims['programme_id'];$l=$dims['level_id'];$s=$dims['academic_session_id'];$this->a->active('candidate_profiles',(int)$e->candidate_profile_id);$dest=$s?$this->a->active('academic_sessions',$s):null;
  if($p==(int)$e->programme_id&&$l==(int)$e->level_id&&$s==(int)$e->academic_session_id)$this->a->fail('action','Choose a different academic destination.');
  $other=$this->a->table('candidate_academic_enrolments')->where('candidate_profile_id',$e->candidate_profile_id)->where('academic_session_id',$s)->where('id','!=',$id);
  if((clone $other)->where('status','active')->exists()||(clone $other)->where('programme_id',$p)->where('level_id',$l)->exists())$this->a->fail('action','Destination conflicts with an existing enrolment. Review existing records.');
  if($action==='correct'){if($regs->exists()||$this->protected($e))$this->a->fail('action','Existing course or examination history prevents direct correction. Use transfer/promotion where appropriate.');$this->a->save('candidate_academic_enrolments',['id'=>$id],['programme_id'=>$p,'level_id'=>$l,'academic_session_id'=>$s]);return;}
  if($action==='transfer')$this->a->requireComponent('programmes');if($action==='transfer'&&$p==(int)$e->programme_id)$this->a->fail('programme_id','Transfer requires a different programme.');
  if($action==='promote'){$this->a->requireComponent('academic_levels');$this->a->requireComponent('academic_sessions');$source=$this->a->row('academic_sessions',(int)$e->academic_session_id);if($p!=(int)$e->programme_id||$l==(int)$e->level_id||$dest->starts_on<=$source->ends_on)$this->a->fail('action','Promotion requires the same programme, a different level and a later non-overlapping session.');}
  if($action==='transfer'&&$this->protected($e,null,false))$this->a->fail('action','Resolve published or suspended examination assignments before transfer.');
  if($action==='transfer')$this->a->save('candidate_academic_enrolments',['id'=>$id],['status'=>'inactive']);
  $new=$this->a->enrol((int)$e->candidate_profile_id,$p,$l,$s);$this->audit->record('academic',$action,'Academic successor enrolment created',oldValues:['enrolment_id'=>$id],newValues:['enrolment_id'=>$new,'programme_id'=>$p,'level_id'=>$l,'academic_session_id'=>$s]);
 }
}
