<?php
namespace App\Services\Cbt;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
final class QuestionRepositoryControls {
 public const TABLES=['subjects'=>'subjects','topics'=>'topics','banks'=>'question_banks','questions'=>'questions'];
 public function __construct(private \App\Services\Tenancy\TenantContext $ctx){}
 private function table(string $table){return DB::table($table)->where('tenant_id',$this->ctx->tenant()->id);}
 public function row(string $kind,int $id){abort_unless(isset(self::TABLES[$kind]),404);return $this->table(self::TABLES[$kind])->where('id',$id)->firstOrFail();}
 private function fail(string $message):never{throw ValidationException::withMessages(['repository'=>$message]);}
 public function chain(string $kind,int $id):array{
  $r=$this->row($kind,$id);$r->_repository_kind=$kind;$rows=[$r];
  if($kind==='questions')return array_merge($rows,$this->placement($r->question_bank_id,$r->topic_id));
  if($kind==='topics'){ $seen=[$id=>true];while($r->parent_id){if(isset($seen[$r->parent_id]))$this->fail('Invalid topic hierarchy.');$seen[$r->parent_id]=true;$r=$this->row('topics',$r->parent_id);$r->_repository_kind='topics';$rows[]=$r;} }
  if(in_array($kind,['topics','banks'],true)&&$r->subject_id){$subject=$this->row('subjects',$r->subject_id);$subject->_repository_kind='subjects';$rows[]=$subject;}
  return $rows;
 }
 public function placement(int $bank,?int $topic):array{return array_merge($this->chain('banks',$bank),$topic?$this->chain('topics',$topic):[]);}
 public function assertEditable(array $rows):void{foreach($rows as $r)if($r->is_locked)$this->fail('This question or its classification is locked. Unlock it first.');}
 public function exclusionReason(int $id,string $mode):?string{
  return $this->exclusionForRows($this->chain('questions',$id),$mode);
 }
 public function exclusionForRows(array $rows,string $mode):?string{
  if($rows[0]->status!=='active')return 'inactive';
  foreach($rows as $r)if(($r->status??'active')==='inactive')return 'inactive';
  foreach($rows as $r)if(!$r->is_enabled)return 'disabled';
  foreach($rows as $r)if(!in_array($r->access_mode,[$mode,'both'],true))return 'access';
  return null;
 }
 public function diagnostic(array $rows,string $mode):?array{
  $reason=$this->exclusionForRows($rows,$mode);if($reason===null)return null;
  foreach($rows as $i=>$r){
   $blocked=match($reason){'inactive'=>($i===0&&$r->status!=='active')||($r->status??'active')==='inactive','disabled'=>!$r->is_enabled,'access'=>!in_array($r->access_mode,[$mode,'both'],true),default=>false};if(!$blocked)continue;
   $kind=$r->_repository_kind??'questions';$type=['subjects'=>'Subject','topics'=>'Topic','banks'=>'Question bank','questions'=>'Question'][$kind];
   $name=$kind==='questions'?'Question #'.$r->id:($r->name??$type.' #'.$r->id);
   $setting=match($reason){'access'=>['exam'=>'Examination only','practice'=>'Practice only','both'=>'Examination and practice'][$r->access_mode]??'Unknown access mode','disabled'=>'Disabled',default=>ucfirst($r->status??'inactive')};
   $target=$mode==='exam'?'Examination only':'Practice only';
   $instruction=match($reason){'access'=>"Open More actions → Access mode → select $target or Examination and practice, only if authorised → Save access.",'disabled'=>'Open More actions → Enable, if appropriate.',default=>$kind==='questions'?'Review the question and set its status to Active if approved.':'Open More actions → Enable, if appropriate.'};
   return ['reason'=>$reason,'kind'=>$kind,'id'=>(int)$r->id,'name'=>$name,'type'=>$type,'setting'=>$setting,'instruction'=>$instruction,'message'=>"Restricted by $name ($type) — $setting. $instruction"];
  }return null;
 }
 public function questionDiagnostic(int $id,string $mode):?array{return $this->diagnostic($this->chain('questions',$id),$mode);}
 public function eligible(int $id,string $mode):bool{return in_array($mode,['exam','practice'],true)&&$this->exclusionReason($id,$mode)===null;}
 public function query(string $kind,int $id){$this->row($kind,$id);$q=$this->table('questions');return match($kind){'subjects'=>$q->whereIn('question_bank_id',$this->table('question_banks')->where('subject_id',$id)->select('id')),'topics'=>$q->where('topic_id',$id),'banks'=>$q->where('question_bank_id',$id),'questions'=>$q->where('id',$id)};}
 public function references($q):bool{$versions=$this->table('question_versions')->where('question_id',$q->id)->select('id');return (\Illuminate\Support\Facades\Schema::hasTable('exam_pool_versions')&&$this->table('exam_pool_versions')->whereIn('question_version_id',clone $versions)->exists())||$this->table('attempt_questions')->whereIn('question_version_id',clone $versions)->exists()||$this->table('exam_questions')->whereIn('question_version_id',clone $versions)->exists()||$this->table('exam_question_pools')->where('question_bank_id',$q->question_bank_id)->where(fn($p)=>$p->whereNull('topic_id')->orWhere('topic_id',$q->topic_id))->exists();}
 public function deleteQuestion(int $id):bool{$q=$this->row('questions',$id);foreach($this->chain('questions',$id) as $r)if($r->is_locked)return false;if($this->references($q))return false;$versions=$this->table('question_versions')->where('question_id',$id)->select('id');$this->table('question_attachments')->whereIn('question_version_id',clone $versions)->delete();$this->table('question_options')->whereIn('question_version_id',clone $versions)->delete();$this->table('question_versions')->where('question_id',$id)->delete();$this->query('questions',$id)->delete();return true;}
 public function change(string $kind,int $id,string $action,?string $mode=null):void{$rows=$this->chain($kind,$id);$r=array_shift($rows);if(in_array($action,['lock','unlock'],true))$this->assertEditable($rows);$data=match($action){'lock'=>['is_locked'=>true],'unlock'=>['is_locked'=>false],'enable'=>['is_enabled'=>true]+(in_array($kind,['subjects','banks'],true)?['status'=>'active']:[]),'disable'=>['is_enabled'=>false],'mode'=>['access_mode'=>$mode]};$this->table(self::TABLES[$kind])->where('id',$id)->update($data+['updated_at'=>now()]);}
 public function deleteClassification(string $kind,int $id):void{$this->assertEditable($this->chain($kind,$id));if($this->query($kind,$id)->exists())$this->fail('Remove eligible questions first.');if($kind==='subjects'&&($this->table('topics')->where('subject_id',$id)->exists()||$this->table('question_banks')->where('subject_id',$id)->exists()||$this->table('exam_sections')->where('subject_id',$id)->exists()))$this->fail('Subject still has dependent records.');if($kind==='topics'&&($this->table('topics')->where('parent_id',$id)->exists()||$this->table('exam_question_pools')->where('topic_id',$id)->exists()))$this->fail('Topic still has dependent records.');if($kind==='banks'&&$this->table('exam_question_pools')->where('question_bank_id',$id)->exists())$this->fail('Bank is referenced by an examination pool.');$this->table(self::TABLES[$kind])->where('id',$id)->delete();}
}
