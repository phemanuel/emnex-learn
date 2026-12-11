<?php
namespace App\Services\Authorization;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
final class StudentLoginIdentity {
 public static function normalize(string $value):?string {
  $value=strtoupper(trim($value));
  return preg_match('~\A[A-Z0-9][A-Z0-9._/-]{0,79}\z~D',$value)===1?$value:null;
 }
 // Unique database index arbitrates allocations even across concurrent institutions.
 public function allocate(int $userId,string $number):string {
  $current=DB::table('users')->where('id',$userId)->value('student_login_id');
  if($current!==null)return $current;
  $preferred=self::normalize($number);
  for($i=0;$i<100;$i++){
   $id=$i===0&&$preferred!==null?$preferred:'EV-U'.$userId.($i===0?'':'-'.$i);
   try {
    $changed=DB::table('users')->where('id',$userId)->whereNull('student_login_id')->update(['student_login_id'=>$id,'updated_at'=>now()]);
    if($changed===1)return $id;
    $current=DB::table('users')->where('id',$userId)->lockForUpdate()->value('student_login_id');
    if($current!==null)return $current;
    throw new \RuntimeException('Student account no longer exists.');
   } catch(QueryException $e){
    if((int)($e->errorInfo[1]??0)!==1062||!str_contains($e->getMessage(),'users_student_login_id_uq'))throw $e;
   }
  }
  throw new \RuntimeException('Unable to allocate a unique student login ID. Contact platform support.');
 }
 public function resolve(string $identifier):?int {
  $id=self::normalize($identifier);if($id===null)return null;
  $user=DB::table('users as u')->where('u.student_login_id',$id)->where('u.status','active')->whereExists(function($q){
   $q->selectRaw('1')->from('candidate_profiles as c')->join('tenant_memberships as m',function($j){$j->on('m.id','=','c.membership_id')->on('m.tenant_id','=','c.tenant_id');})->join('tenants as t','t.id','=','c.tenant_id')->whereColumn('m.user_id','u.id')->where('c.status','active')->where('m.status','active')->where('t.status','active');
  })->value('u.id');return $user===null?null:(int)$user;
 }
}
