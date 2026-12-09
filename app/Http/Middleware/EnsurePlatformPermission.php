<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use App\Services\Authorization\AccessService;
use App\Services\Audit\ActivityLogService;
class EnsurePlatformPermission {
 public function handle(Request $request,Closure $next,string $code){
  if(!$request->user() || !app(AccessService::class)->platform($request->user(),$code)){
   app(ActivityLogService::class)->record('security','denied','Platform permission denied',newValues:['permission'=>$code],outcome:'failed'); abort(403);
  } return $next($request);
 }
}
