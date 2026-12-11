<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {foreach(['exam_questions','exam_question_pools'] as $name)if(!Schema::hasColumn($name,'negative_marks'))Schema::table($name,fn(Blueprint $table)=>$table->decimal('negative_marks',12,4)->nullable()->after('marks'));}
 public function down():void {foreach(['exam_questions','exam_question_pools'] as $name)if(Schema::hasColumn($name,'negative_marks'))Schema::table($name,fn(Blueprint $table)=>$table->dropColumn('negative_marks'));}
};
