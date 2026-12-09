<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::table('permissions',function(Blueprint $t){
   $t->string('module_code',100)->nullable();
   $t->string('feature_code')->nullable();
   $t->string('action_code',100)->nullable();
   $t->boolean('is_implemented')->default(false);
   $t->index(['scope','module_code']);
  });
 }
 public function down(): void {
  Schema::table('permissions',function(Blueprint $t){$t->dropIndex(['scope','module_code']);$t->dropColumn(['module_code','feature_code','action_code','is_implemented']);});
 }
};
