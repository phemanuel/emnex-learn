<?php
namespace App\Http\Middleware;
use App\Services\Authorization\AccessService;
use App\Services\Tenancy\TenantContext;
use App\Services\Audit\ActivityLogService;
use Closure;
use Illuminate\Http\Request;
final class EnsurePermission {
 public function handle(Request $request,Closure $next,string $permission){
  if(!app(AccessService::class)->allows(app(TenantContext::class)->membership(),$permission)){
   app(ActivityLogService::class)->record('security','denied','Tenant permission denied',newValues:['permission'=>$permission],outcome:'failed');abort(403);
  }return $next($request);
 }
}
