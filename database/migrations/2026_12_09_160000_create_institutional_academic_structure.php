<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
  $base=function(Blueprint $t){$t->id();$t->unsignedBigInteger('tenant_id');$t->foreign('tenant_id', 'fk_acad_'.substr(hash('sha256', $t->getTable().':tenant_id'), 0, 20))->references('id')->on('tenants')->restrictOnDelete();$t->unique(['tenant_id','id'], 'uq_acad_'.substr(hash('sha256', $t->getTable().':tenant_id:id'), 0, 20));$t->timestamps();};
  $fk=function(Blueprint $t,string $column,string $table,bool $nullable=false){$t->unsignedBigInteger($column)->nullable($nullable);$t->foreign(['tenant_id',$column], 'fk_acad_'.substr(hash('sha256', $t->getTable().':'.$column), 0, 20))->references(['tenant_id','id'])->on($table)->restrictOnDelete();};
  $named=function(Blueprint $t)use($base){$base($t);$t->string('code',50);$t->string('name',150);$t->string('status',20)->default('active');$t->unique(['tenant_id','code'], 'uq_acad_'.substr(hash('sha256', $t->getTable().':tenant_id:code'), 0, 20));};
  Schema::create('academic_configurations',function(Blueprint $t)use($base){$base($t);$t->unique('tenant_id','academic_config_tenant_unique');$t->string('structure',20)->default('exam');$t->string('subject_label',40)->default('Subject');$t->string('programme_label',40)->default('Programme');$t->string('level_label',40)->default('Level');$t->string('period_label',40)->default('Semester');});
  Schema::create('faculties',$named);
  Schema::create('departments',function(Blueprint $t)use($named,$fk){$named($t);$fk($t,'faculty_id','faculties',true);});
  Schema::create('programmes',function(Blueprint $t)use($named,$fk){$named($t);$fk($t,'department_id','departments',true);});
  Schema::create('academic_levels',$named);
  Schema::create('programme_subjects',function(Blueprint $t)use($base,$fk){$base($t);$fk($t,'programme_id','programmes');$fk($t,'subject_id','subjects');$fk($t,'level_id','academic_levels');$fk($t,'academic_period_id','academic_periods');$t->string('status',20)->default('active');$t->unique(['tenant_id','programme_id','subject_id','level_id','academic_period_id'],'academic_curriculum_unique');});
  Schema::create('candidate_academic_enrolments',function(Blueprint $t)use($base,$fk){$base($t);$fk($t,'candidate_profile_id','candidate_profiles');$fk($t,'programme_id','programmes');$fk($t,'level_id','academic_levels');$fk($t,'academic_session_id','academic_sessions');$t->string('status',20)->default('active');$t->unique(['tenant_id','candidate_profile_id','academic_session_id','programme_id','level_id'],'academic_enrolment_unique');});
  Schema::create('candidate_subject_registrations',function(Blueprint $t)use($base,$fk){$base($t);$fk($t,'enrolment_id','candidate_academic_enrolments');$fk($t,'programme_subject_id','programme_subjects');$t->string('status',20)->default('active');$t->unique(['tenant_id','enrolment_id','programme_subject_id'],'academic_registration_unique');});
 }
 public function down():void {foreach(['candidate_subject_registrations','candidate_academic_enrolments','programme_subjects','academic_levels','programmes','departments','faculties','academic_configurations'] as $table)Schema::dropIfExists($table);}
};
