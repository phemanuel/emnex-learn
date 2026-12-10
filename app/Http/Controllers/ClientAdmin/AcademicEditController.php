<?php
namespace App\Http\Controllers\ClientAdmin;
use App\Http\Controllers\Controller;
use App\Services\Academic\AcademicStructure as A;
use App\Services\Authorization\ModuleAccess;
use App\Services\Tenancy\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
final class AcademicEditController extends Controller {
 public function __construct(private A $a){}
 public function update(Request $r,string $tenantSlug,string $kind,int $item){
  $named=['faculties','departments','programmes','academic_levels','subjects'];
  $enrol=in_array($kind,['candidate_academic_enrolments','candidate_subject_registrations'],true);
  abort_unless(in_array($kind,[...$named,'academic_sessions','academic_periods','programme_subjects','candidate_academic_enrolments','candidate_subject_registrations'],true),404);
  if($enrol)app(ModuleAccess::class)->require('tenant.academic.enrol_view');
  $this->a->locked($enrol?'tenant.academic.enrol':'tenant.academic.manage',function()use($r,$kind,$item,$named,$enrol){
   $old=$this->a->row($kind,$item);$keys=[];$d=[];
   if(in_array($kind,$named,true)){
    $rules=['code'=>'required|string|max:50|regex:/^[A-Za-z0-9_-]+$/','name'=>'required|string|max:150','status'=>'required|in:active,inactive'];
    $parent=match($kind){'departments'=>['faculty_id','faculties'],'programmes'=>['department_id','departments'],default=>null};
    if($parent)$rules[$parent[0]]='nullable|integer|min:1';
    $d=$r->validate($rules);if($parent){$d[$parent[0]]=$d[$parent[0]]??null;if($d[$parent[0]])$this->a->row($parent[1],(int)$d[$parent[0]]);}
    if($kind==='subjects'){
     if($old->is_locked)$this->a->fail('name','Course is locked. Unlock it through Question Bank.');
     if($d['status']!==$old->status)app(ModuleAccess::class)->require('cbt.question_bank.availability');
    }
    $keys=['code'=>$d['code']];
   }elseif(in_array($kind,['academic_sessions','academic_periods'],true)){
    $rules=['name'=>'required|string|max:150','starts_on'=>'required|date_format:Y-m-d','ends_on'=>'required|date_format:Y-m-d|after_or_equal:starts_on'];
    if($kind==='academic_sessions')$rules['status']='required|in:draft,active,closed';else $rules['academic_session_id']='required|integer|min:1';
    $d=$r->validate($rules);$keys=['name'=>$d['name']];
    if($kind==='academic_sessions'){
     if($this->a->table('academic_periods')->where('academic_session_id',$item)->where(fn($q)=>$q->where('starts_on','<',$d['starts_on'])->orWhere('ends_on','>',$d['ends_on']))->exists())$this->a->fail('starts_on','Existing periods must remain inside the session dates.');
    }else{
     $session=$this->a->row('academic_sessions',(int)$d['academic_session_id']);
     if($d['starts_on']<$session->starts_on||$d['ends_on']>$session->ends_on)$this->a->fail('starts_on','Period must be inside its session.');
     if((int)$old->academic_session_id!==(int)$d['academic_session_id']&&($this->a->table('programme_subjects')->where('academic_period_id',$item)->exists()||$this->has('examinations','academic_period_id',$item)))$this->a->fail('academic_session_id','Referenced periods cannot move to a different session.');
     $keys['academic_session_id']=$d['academic_session_id'];
    }
   }elseif($kind==='programme_subjects'){
    $d=$r->validate(['programme_id'=>'required|integer|min:1','subject_id'=>'required|integer|min:1','level_id'=>'required|integer|min:1','academic_period_id'=>'required|integer|min:1','status'=>'required|in:active,inactive']);
    foreach(['programme_id'=>'programmes','subject_id'=>'subjects','level_id'=>'academic_levels','academic_period_id'=>'academic_periods'] as $k=>$t)$this->a->row($t,(int)$d[$k]);
    $keys=array_diff_key($d,['status'=>true]);
    foreach($keys as $k=>$v)if((int)$old->$k!==(int)$v&&($this->a->table('candidate_subject_registrations')->where('programme_subject_id',$item)->exists()||$this->has('examinations','programme_subject_id',$item)))$this->a->fail($k,'Referenced curriculum cannot be remapped. Create a new entry instead.');
   }else{
    // Academic history is append-only: never move an enrolment or registration to another candidate/course.
    $d=$r->validate(['status'=>'required|in:active,inactive']);
    if($d['status']==='active'){
     if($kind==='candidate_academic_enrolments'){
      foreach(['candidate_profile_id'=>'candidate_profiles','programme_id'=>'programmes','level_id'=>'academic_levels','academic_session_id'=>'academic_sessions'] as $k=>$t)$this->a->active($t,(int)$old->$k);
     }else{
      $e=$this->a->active('candidate_academic_enrolments',(int)$old->enrolment_id);$m=$this->a->active('programme_subjects',(int)$old->programme_subject_id);$period=$this->a->row('academic_periods',(int)$m->academic_period_id);
      if((int)$e->programme_id!==(int)$m->programme_id||(int)$e->level_id!==(int)$m->level_id||(int)$e->academic_session_id!==(int)$period->academic_session_id)$this->a->fail('status','Registration no longer matches curriculum.');
      foreach(['candidate_profile_id'=>'candidate_profiles','programme_id'=>'programmes','level_id'=>'academic_levels','academic_session_id'=>'academic_sessions'] as $k=>$t)$this->a->active($t,(int)$e->$k);
      $this->a->active('subjects',(int)$m->subject_id);
     }
    }
   }
   if($keys&&$this->a->table($kind)->where($keys)->where('id','!=',$item)->exists())$this->a->fail('name','Another record already uses these identifiers.');
   $this->a->save($kind,['id'=>$item],$d);
  });
  $ctx=app(TenantContext::class);return redirect()->route($ctx->routeName('admin.academic.index'),['tenantSlug'=>$tenantSlug,'kind'=>$kind])->with('success','Academic record updated.');
 }
 private function has(string $table,string $column,int $id):bool{return DB::table($table)->where('tenant_id',$this->a->id())->where($column,$id)->exists();}
}
