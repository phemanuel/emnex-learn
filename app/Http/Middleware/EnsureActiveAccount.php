<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\Authorization\AccessService;
class EnsureActiveAccount {
 public function handle(Request $request,Closure $next){if($request->user() && !app(AccessService::class)->active($request->user())){Auth::logout();$request->session()->invalidate();$request->session()->regenerateToken();return redirect()->route('login');}return $next($request);}
}
