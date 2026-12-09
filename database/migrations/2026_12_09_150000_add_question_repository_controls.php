<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {foreach(['subjects','topics','question_banks','questions'] as $name) Schema::table($name,function(Blueprint $t)use($name){$t->boolean('is_locked')->default(false);$t->boolean('is_enabled')->default(true);$t->string('access_mode',20)->default($name==='questions'?'exam':'both');});}
 public function down():void {foreach(['subjects','topics','question_banks','questions'] as $name) Schema::table($name,fn(Blueprint $t)=>$t->dropColumn(['is_locked','is_enabled','access_mode']));}
};
