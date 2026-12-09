<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::table('users', function(Blueprint $t){$t->string('status',20)->default('active')->index();});
  Schema::table('platform_roles', function(Blueprint $t){$t->boolean('is_active')->default(true); $t->text('description')->nullable();});
  Schema::table('permissions', function(Blueprint $t){$t->string('scope',20)->default('tenant');});
  foreach(['activity_logs','platform_activity_logs'] as $table) Schema::table($table,function(Blueprint $t){$t->string('module',80)->default('legacy');$t->text('description')->nullable();$t->uuid('request_id')->nullable();$t->string('user_agent',500)->nullable();$t->string('outcome',20)->default('success');$t->index(['module','created_at']);});
 }
 public function down(): void {
  foreach(['activity_logs','platform_activity_logs'] as $table) Schema::table($table,function(Blueprint $t){$t->dropIndex(['module','created_at']);$t->dropColumn(['module','description','request_id','user_agent','outcome']);});
  Schema::table('permissions',fn(Blueprint $t)=>$t->dropColumn('scope'));
  Schema::table('platform_roles',fn(Blueprint $t)=>$t->dropColumn(['is_active','description']));
  Schema::table('users',function(Blueprint $t){$t->dropIndex(['status']);$t->dropColumn('status');});
 }
};
