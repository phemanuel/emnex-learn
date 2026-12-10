<?php
namespace App\Services\Academic;
use App\Services\Tenancy\TenantContext;
use App\Services\Authorization\ModuleAccess;
use App\Services\Audit\ActivityLogService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
final class AcademicStructure {
 public const TABLES=['faculties','departments','programmes','academic_levels','academic_sessions','academic_periods','programme_subjects','candidate_academic_enrolments','candidate_subject_registrations','academic_configurations','subjects','candidate_profiles'];
 public function __construct(private TenantContext $ctx,private ModuleAccess $access,private ActivityLogService $audit){}
 public function id():int{return (int)$this->ctx->tenant()->id;}
 public function table(string $table){if(!in_array($table,self::TABLES,true))throw new \InvalidArgumentException('Unknown academic table');return DB::table($table)->where('tenant_id',$this->id());}
 public function row(string $table,int $id){return $this->table($table)->where('id',$id)->firstOrFail();}
 public function config():object{return $this->table('academic_configurations')->first()??(object)['structure'=>'exam','subject_label'=>'Subject','programme_label'=>'Programme','level_label'=>'Level','period_label'=>'Semester'];}
 public function fail(string $field,string $message):never{throw ValidationException::withMessages([$field=>$message]);}
 public function locked(string $permission,callable $fn){return DB::transaction(function()use($permission,$fn){DB::table('tenants')->where('id',$this->id())->lockForUpdate()->firstOrFail();$this->access->require('admin.dashboard','tenant.academic.view',$permission);return $fn();},3);}
 public function save(string $table,array $keys,array $values):int{$q=$this->table($table)->where($keys);$existing=$q->first();if($existing){$q->update($values+['updated_at'=>now()]);$id=$existing->id;}else{$id=DB::table($table)->insertGetId(['tenant_id'=>$this->id()]+$keys+$values+['created_at'=>now(),'updated_at'=>now()]);}$this->audit->record('academic',$existing?'updated':'created','Academic record saved',oldValues:$existing?array_intersect_key((array)$existing,$values):[],newValues:['table'=>$table,'id'=>$id]+$keys+$values);return (int)$id;}
 public function active(string $table,int $id){$r=$this->row($table,$id);if(isset($r->status)&&$r->status!=='active')$this->fail($table,'Select an active record.');return $r;}
 public const COMPONENTS=['faculties','departments','programmes','academic_levels','academic_sessions','academic_periods','curriculum'];
 public static function presets(string $type):array{return match($type){'tertiary'=>self::COMPONENTS,'basic'=>['academic_levels','academic_sessions','academic_periods','curriculum'],'professional'=>['programmes','curriculum'],default=>[]};}
 public function components():array{$raw=$this->config()->components??null;return $raw===null?self::COMPONENTS:(json_decode($raw,true)??self::COMPONENTS);}
 public function enabled(string $component):bool{return in_array($component,$this->components(),true);}
 public function formalEnrolmentEnabled():bool{return (bool)array_intersect($this->components(),['curriculum','programmes','academic_levels','academic_sessions']);}
 public function requireComponent(string $component):void{if(!$this->enabled($component))$this->fail('configuration','This academic component is disabled in Institution configuration.');}
 public function configure(array $d,array $components):void{
  if(in_array('academic_periods',$components,true)&&!in_array('academic_sessions',$components,true))$this->fail('components','Academic periods require academic sessions.');
  // Refuse incompatible configuration transitions rather than hiding or reinterpreting existing academic history.
  foreach(['programmes'=>'programme_id','academic_levels'=>'level_id','academic_sessions'=>'academic_session_id','academic_periods'=>'academic_period_id'] as $component=>$col){
   $on=in_array($component,$components,true);if($on===$this->enabled($component))continue;
   foreach($component==='academic_periods'?['programme_subjects']:['programme_subjects','candidate_academic_enrolments'] as $table){
    $q=$this->table($table);if($on)$q->whereNull($col);else $q->whereNotNull($col);
    if($q->exists())$this->fail('components','Existing academic records use a different '.$component.' structure. Keep the current setting or use a separate organisation. No records were changed.');
   }
  }
  if(!in_array('curriculum',$components,true)&&$this->table('programme_subjects')->exists())$this->fail('components','Existing curriculum records must remain accessible; curriculum cannot be disabled for this organisation.');
  if(!array_intersect($components,['curriculum','programmes','academic_levels','academic_sessions'])&&$this->table('candidate_academic_enrolments')->exists())$this->fail('components','Existing academic enrolments must remain accessible.');
  $this->save('academic_configurations',[],$d+['components'=>json_encode(array_values($components),JSON_THROW_ON_ERROR)]);
 }
 public function dimension(string $component,$id):?int{
  if(!$this->enabled($component)){if($id!==null&&$id!=='')$this->fail($component,'Leave this field blank: component is disabled.');return null;}
  if(!$id)$this->fail($component,'Select a valid '.$component.' record.');return (int)$this->active($component,(int)$id)->id;
 }
 public function dimensionBy(string $component,string $column,string $value):?int{
  if(!$this->enabled($component))return $this->dimension($component,$value===''?null:$value);
  $r=$this->table($component)->where($column,$value)->where('status','active')->first();if(!$r)$this->fail($component,'Unknown or inactive '.$component.': '.$value);return (int)$r->id;
 }
 public function enrolmentDimensions(array $d):array{return ['programme_id'=>$this->dimension('programmes',$d['programme_id']??null),'level_id'=>$this->dimension('academic_levels',$d['level_id']??null),'academic_session_id'=>$this->dimension('academic_sessions',$d['academic_session_id']??null)];}
 public function mappingData(array $d):array{
  $this->requireComponent('curriculum');
  $period=$this->dimension('academic_periods',$d['academic_period_id']??null);
  if($period){$session=(int)$this->row('academic_periods',$period)->academic_session_id;if(!empty($d['academic_session_id'])&&(int)$d['academic_session_id']!==$session)$this->fail('academic_session_id','Period belongs to another session.');$d['academic_session_id']=$session;}
  return $this->enrolmentDimensions($d)+['academic_period_id'=>$period,'subject_id'=>(int)$this->active('subjects',(int)$d['subject_id'])->id];
 }
 public function mappingSession($m):?int{return $m->academic_period_id?(int)$this->row('academic_periods',(int)$m->academic_period_id)->academic_session_id:($m->academic_session_id===null?null:(int)$m->academic_session_id);}
 public function curriculumFor($e){$q=$this->table('programme_subjects')->where('programme_id',$e->programme_id)->where('level_id',$e->level_id);return $q->where(function($q)use($e){$q->where(fn($x)=>$x->whereNull('academic_period_id')->where('academic_session_id',$e->academic_session_id));if($e->academic_session_id!==null)$q->orWhereIn('academic_period_id',$this->table('academic_periods')->where('academic_session_id',$e->academic_session_id)->select('id'));});}
 public function enrol(int $candidate,?int $programme,?int $level,?int $session):int{
  $this->active('candidate_profiles',$candidate);$d=$this->enrolmentDimensions(['programme_id'=>$programme,'level_id'=>$level,'academic_session_id'=>$session]);
  if(!$this->formalEnrolmentEnabled())$this->fail('enrolment','Formal enrolment is not enabled. Use candidate groups instead.');
  $keys=['candidate_profile_id'=>$candidate]+$d;$existing=$this->table('candidate_academic_enrolments')->where($keys)->first();
  if($this->table('candidate_academic_enrolments')->where('candidate_profile_id',$candidate)->where('academic_session_id',$session)->where('status','active')->when($existing,fn($q)=>$q->where('id','!=',$existing->id))->exists())$this->fail('enrolment','Candidate already has a different active enrolment in this session. Use correction or transfer.');
  return $this->save('candidate_academic_enrolments',$keys,['status'=>'active']);
 }
 public function register(int $enrolment,int $mapping):int{$this->requireComponent('curriculum');$e=$this->active('candidate_academic_enrolments',$enrolment);$m=$this->active('programme_subjects',$mapping);if(!$this->curriculumFor($e)->where('id',$mapping)->exists())$this->fail('programme_subject_id','Curriculum does not match enrolment programme, level and session.');$this->enrolmentDimensions((array)$e);$this->active('subjects',$m->subject_id);$this->active('candidate_profiles',$e->candidate_profile_id);return $this->save('candidate_subject_registrations',['enrolment_id'=>$enrolment,'programme_subject_id'=>$mapping],['status'=>'active']);}
 public function filters(array $f){$this->requireComponent('curriculum');$q=$this->table('programme_subjects')->where('status','active');foreach(['programme_id'=>'programmes','level_id'=>'academic_levels','academic_period_id'=>'academic_periods','academic_session_id'=>'academic_sessions','department_id'=>'departments','faculty_id'=>'faculties'] as $k=>$t)if(!empty($f[$k]))$this->requireComponent($t);foreach(['programme_id','level_id','academic_period_id'] as $key)if(!empty($f[$key]))$q->where($key,$f[$key]);if(!empty($f['academic_session_id']))$q->where(fn($x)=>$x->where('academic_session_id',$f['academic_session_id'])->orWhereIn('academic_period_id',$this->table('academic_periods')->where('academic_session_id',$f['academic_session_id'])->select('id')));if(!empty($f['department_id'])||!empty($f['faculty_id'])){$p=$this->table('programmes');if(!empty($f['department_id']))$p->where('department_id',$f['department_id']);if(!empty($f['faculty_id']))$p->whereIn('department_id',$this->table('departments')->where('faculty_id',$f['faculty_id'])->select('id'));$q->whereIn('programme_id',$p->select('id'));}return $q->select('subject_id');}
 public function filterRules():array{return array_fill_keys(['faculty_id','department_id','programme_id','level_id','academic_session_id','academic_period_id'],'nullable|integer|min:1');}
 public function eligibleCandidates(int $mapping){$m=$this->active('programme_subjects',$mapping);$session=$this->mappingSession($m);foreach(['programmes'=>$m->programme_id,'academic_levels'=>$m->level_id,'academic_sessions'=>$session,'subjects'=>$m->subject_id] as $table=>$id)if($id!==null)$this->active($table,(int)$id);return $this->table('candidate_profiles')->where('status','active')->whereIn('membership_id',DB::table('tenant_memberships as tm')->join('users as u','u.id','=','tm.user_id')->where('tm.tenant_id',$this->id())->where('tm.status','active')->where('u.status','active')->select('tm.id'))->whereIn('id',$this->table('candidate_academic_enrolments')->where('status','active')->where('programme_id',$m->programme_id)->where('level_id',$m->level_id)->where('academic_session_id',$session)->whereIn('id',$this->table('candidate_subject_registrations')->where('status','active')->where('programme_subject_id',$mapping)->select('enrolment_id'))->select('candidate_profile_id'));}
}
