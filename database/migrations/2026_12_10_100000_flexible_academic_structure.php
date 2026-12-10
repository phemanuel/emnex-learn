<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
  // MySQL DDL is not transactional. Each ALTER is independently retryable.
  if(!Schema::hasColumn('academic_configurations','components')) DB::statement('ALTER TABLE academic_configurations ADD components JSON NULL');
  if(!Schema::hasColumn('programme_subjects','academic_session_id')) DB::statement('ALTER TABLE programme_subjects ADD academic_session_id BIGINT UNSIGNED NULL, ADD CONSTRAINT fk_acad_map_session FOREIGN KEY (tenant_id,academic_session_id) REFERENCES academic_sessions (tenant_id,id) ON DELETE RESTRICT');
  DB::statement('UPDATE programme_subjects m JOIN academic_periods p ON p.tenant_id=m.tenant_id AND p.id=m.academic_period_id SET m.academic_session_id=p.academic_session_id WHERE m.academic_session_id IS NULL');
  foreach(['programme_subjects'=>['programme_id','level_id','academic_period_id'],'candidate_academic_enrolments'=>['programme_id','level_id','academic_session_id']] as $table=>$columns){
   foreach($columns as $col){
    $info=DB::selectOne('SELECT IS_NULLABLE AS n FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND COLUMN_NAME=?',[$table,$col]);
    if($info->n==='YES')continue;
    // The previous corrected migration used these deterministic constraint names.
    $target=['programme_id'=>'programmes','level_id'=>'academic_levels','academic_period_id'=>'academic_periods','academic_session_id'=>'academic_sessions'][$col];
    $fk=DB::selectOne('SELECT CONSTRAINT_NAME AS n FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND COLUMN_NAME=? AND REFERENCED_TABLE_NAME=?',[$table,$col,$target]);
    if(!$fk)throw new RuntimeException('Missing academic foreign key: '.$table.'.'.$col);
    $name=$fk->n;$newName='fk_flex_'.substr(hash('sha256',$table.':'.$col),0,20);if(!preg_match('/^[A-Za-z0-9_]+$/',$name))throw new RuntimeException('Unexpected constraint name.');
    DB::statement("ALTER TABLE `$table` DROP FOREIGN KEY `$name`, MODIFY `$col` BIGINT UNSIGNED NULL, ADD CONSTRAINT `$newName` FOREIGN KEY (`tenant_id`,`$col`) REFERENCES `$target` (`tenant_id`,`id`) ON DELETE RESTRICT");
   }
  }
  // NULL values bypass normal MySQL unique indexes; normalized keys close that gap.
  foreach(['programme_subjects'=>['programme_id','level_id','academic_session_id','academic_period_id'],'candidate_academic_enrolments'=>['programme_id','level_id','academic_session_id']] as $table=>$cols){
   $prefix=$table==='programme_subjects'?'map':'enr';$parts=[];$keys=[];
   foreach($cols as $col){$key='norm_'.$col;$keys[]=$key;if(!Schema::hasColumn($table,$key))$parts[]="ADD `$key` BIGINT UNSIGNED GENERATED ALWAYS AS (COALESCE(`$col`,0)) STORED";}
   $index='uq_acad_'.$prefix.'_nullable';$exists=DB::selectOne('SELECT COUNT(*) AS n FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND INDEX_NAME=?',[$table,$index]);
   if(!$exists->n)$parts[]='ADD UNIQUE INDEX '.$index.' (tenant_id,'.($prefix==='map'?'subject_id':'candidate_profile_id').','.implode(',',$keys).')';
   if($parts)DB::statement('ALTER TABLE `'.$table.'` '.implode(', ',$parts));
  }
 }
 public function down():void {throw new RuntimeException('Restore the pre-upgrade database backup to roll back this migration; optional academic records cannot be safely converted to mandatory relationships.');}
};
