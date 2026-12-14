<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up():void {
        Schema::create('exam_attendance',function(Blueprint $t){
            $t->id();$t->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $t->foreignId('exam_assignment_id');$t->foreignId('exam_schedule_id');
            $t->foreignId('recorded_by_user_id')->constrained('users')->restrictOnDelete();
            $t->string('status',16);$t->unsignedInteger('revision')->default(1);
            $t->dateTime('checked_in_at')->nullable();$t->dateTime('recorded_at');$t->timestamps();
            $t->unique(['tenant_id','exam_assignment_id'],'exam_attendance_assignment_unique');
            $t->index(['tenant_id','exam_schedule_id','status'],'exam_attendance_schedule_status');
            $t->foreign(['tenant_id','exam_assignment_id'],'exam_attendance_assignment_fk')->references(['tenant_id','id'])->on('exam_assignments')->restrictOnDelete();
            $t->foreign(['tenant_id','exam_schedule_id'],'exam_attendance_schedule_fk')->references(['tenant_id','id'])->on('exam_schedules')->restrictOnDelete();
        });
    }
    public function down():void {Schema::dropIfExists('exam_attendance');}
};
