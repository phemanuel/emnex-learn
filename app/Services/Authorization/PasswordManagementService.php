<?php
namespace App\Services\Authorization;
use App\Models\User;
use App\Services\Audit\ActivityLogService;
use Illuminate\Support\Facades\{DB,Hash};
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
final class PasswordManagementService {
 public function generate(): string { return Str::password(20); }
 // Caller must authorize the operation and hold the target user row lock in a transaction.
 public function rotate(User $user,string $password,bool $temporary): void {
  if (DB::transactionLevel()===0) throw new \LogicException('Password rotation requires a transaction.');
  $user->forceFill(['password'=>Hash::make($password),'must_change_password'=>$temporary,'credential_version'=>(int)$user->credential_version+1,'remember_token'=>Str::random(60)])->save();
  if($user->email!==null) DB::table('password_reset_tokens')->where('email',$user->email)->delete();
  if(config('session.driver')==='database') DB::connection(config('session.connection'))->table(config('session.table','sessions'))->where('user_id',$user->id)->delete();
 }
 public function confirm(User $actor,string $password): void {
  if(!Hash::check($password,$actor->getAuthPassword())) throw ValidationException::withMessages(['current_password'=>'Your current password is incorrect.']);
 }
 public function resetLocked(User $user): string {
  $password=$this->generate();$this->rotate($user,$password,true);
  app(ActivityLogService::class)->record('authentication','administrative_password_reset','Administrator generated a temporary password',$user);
  return $password;
 }
}
