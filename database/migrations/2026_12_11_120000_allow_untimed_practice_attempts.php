<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up():void { Schema::table('exam_attempts',fn(Blueprint $t)=>$t->dateTime('expires_at')->nullable()->change()); }
 public function down():void { if(DB::table('exam_attempts')->whereNull('expires_at')->exists())throw new RuntimeException('Untimed attempts exist. Preserve their history; restore a database backup instead.'); Schema::table('exam_attempts',fn(Blueprint $t)=>$t->dateTime('expires_at')->nullable(false)->change()); }
};
