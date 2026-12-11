<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{Schema,DB};
return new class extends Migration {
 public function up():void { Schema::table('users',function(Blueprint $t){$t->string('email',255)->nullable()->change();}); }
 public function down():void {
  if(DB::table('users')->whereNull('email')->exists())throw new \RuntimeException('Cannot roll back: student accounts without email exist. Supply real unique emails first or retain this migration.');
  Schema::table('users',function(Blueprint $t){$t->string('email',255)->nullable(false)->change();});
 }
};
