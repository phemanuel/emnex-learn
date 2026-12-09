<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
class EnsureActiveAccount {
 public function handle(Request $request,Closure $next){
  if($request->user()){
   $user=User::query()->find($request->user()->id);
   if(!$user||$user->status!=='active'||(int)$user->credential_version!==(int)$request->session()->get('eduvelis_credential_version',0)){
    Auth::logout();$request->session()->invalidate();$request->session()->regenerateToken();return redirect()->route('login');
   }
   if($user->must_change_password&&!$request->routeIs('password.change','password.change.update','logout')) return redirect()->route('password.change');
  }
  return $next($request);
 }
}
