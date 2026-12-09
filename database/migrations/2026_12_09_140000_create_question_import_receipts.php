<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void{Schema::create('question_import_receipts',function(Blueprint $t){$t->id();$t->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();$t->string('token_hash',64)->unique();$t->foreignId('actor_user_id')->constrained('users')->restrictOnDelete();$t->unsignedInteger('imported_count');$t->timestamps();});}
 public function down():void{Schema::dropIfExists('question_import_receipts');}
};
