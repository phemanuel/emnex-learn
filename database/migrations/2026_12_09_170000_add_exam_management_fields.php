<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
  Schema::table('examinations',function(Blueprint $t){$t->string('code',80)->nullable();$t->unique(['tenant_id','code'],'uq_exam_code');$t->unsignedBigInteger('programme_subject_id')->nullable();$t->foreign(['tenant_id','programme_subject_id'],'fk_exam_curriculum')->references(['tenant_id','id'])->on('programme_subjects')->restrictOnDelete();});
  Schema::create('exam_pool_versions',function(Blueprint $t){$t->id();$t->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();$t->unsignedBigInteger('pool_id');$t->unsignedBigInteger('question_version_id');$t->foreign(['tenant_id','pool_id'],'fk_epv_pool')->references(['tenant_id','id'])->on('exam_question_pools')->restrictOnDelete();$t->foreign(['tenant_id','question_version_id'],'fk_epv_version')->references(['tenant_id','id'])->on('question_versions')->restrictOnDelete();$t->unique(['tenant_id','pool_id','question_version_id'],'uq_epv_version');$t->timestamps();});
 }
 public function down():void {Schema::dropIfExists('exam_pool_versions');Schema::table('examinations',function(Blueprint $t){$t->dropForeign('fk_exam_curriculum');$t->dropUnique('uq_exam_code');$t->dropColumn(['code','programme_subject_id']);});}
};
