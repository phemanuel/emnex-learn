<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {Schema::create('ai_grading_requests',function(Blueprint $t){$t->id();$t->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();$t->unsignedBigInteger('attempt_question_id');$t->unsignedBigInteger('actor_id');$t->string('status',20);$t->string('model',100);$t->decimal('suggested_score',12,4)->nullable();$t->timestamps();$t->index(['tenant_id','created_at'],'ai_grade_tenant_date');});}
 public function down():void {Schema::dropIfExists('ai_grading_requests');}
};
