<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{Schema,DB};
use App\Services\Authorization\StudentLoginIdentity;
return new class extends Migration {
 public function up():void {
  if(!Schema::hasColumn('users','student_login_id'))Schema::table('users',fn(Blueprint $t)=>$t->string('student_login_id',80)->nullable());
  if(!Schema::hasIndex('users','users_student_login_id_uq'))Schema::table('users',fn(Blueprint $t)=>$t->unique('student_login_id','users_student_login_id_uq'));
  DB::table('candidate_profiles as c')->join('tenant_memberships as m',function($j){$j->on('m.id','=','c.membership_id')->on('m.tenant_id','=','c.tenant_id');})->select('c.id','c.candidate_number','m.user_id')->chunkById(500,function($rows){foreach($rows as $r)app(StudentLoginIdentity::class)->allocate((int)$r->user_id,$r->candidate_number);},'c.id','id');
 }
 public function down():void {throw new \RuntimeException('Student login IDs are issued credentials. Restore a pre-update backup rather than dropping them.');}
};
