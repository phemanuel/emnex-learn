<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {Schema::create('exam_centre_incidents',function(Blueprint $t){
 $t->id();$t->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();$t->unsignedBigInteger('exam_schedule_id');$t->unsignedBigInteger('exam_assignment_id')->nullable();$t->unsignedBigInteger('exam_hall_id')->nullable();
 $t->text('candidate_label')->nullable();$t->text('hall_label')->nullable();$t->string('category',40);$t->string('severity',20);$t->text('description');$t->string('status',20)->default('open');$t->unsignedInteger('revision')->default(1);
 $t->foreignId('reported_by_user_id')->constrained('users')->restrictOnDelete();$t->foreignId('reviewed_by_user_id')->nullable()->constrained('users')->restrictOnDelete();$t->text('review_note')->nullable();$t->dateTime('reported_at');$t->dateTime('reviewed_at')->nullable();$t->timestamps();
 $t->foreign(['tenant_id','exam_schedule_id'],'eci_schedule_fk')->references(['tenant_id','id'])->on('exam_schedules')->restrictOnDelete();
 $t->foreign(['tenant_id','exam_assignment_id'],'eci_assignment_fk')->references(['tenant_id','id'])->on('exam_assignments')->restrictOnDelete();
 $t->foreign(['tenant_id','exam_hall_id'],'eci_hall_fk')->references(['tenant_id','id'])->on('exam_halls')->restrictOnDelete();
 $t->index(['tenant_id','exam_schedule_id','exam_hall_id','status'],'eci_scope_idx');
 });} public function down():void{Schema::dropIfExists('exam_centre_incidents');}
};
