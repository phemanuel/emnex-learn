<?php
namespace App\Http\Middleware;
use App\Models\Tenant;
use App\Services\Tenancy\TenantContext;
use App\Services\Authorization\AccessService;
use App\Services\Audit\ActivityLogService;
use Illuminate\Http\Request;
use Closure;
final class ResolvePlatformTenant {
 public function handle(Request $r,Closure $next){
  $actor=$r->user();$access=app(AccessService::class);
  abort_unless($actor&&$access->isSuperAdmin($actor)&&$access->platform($actor,'oversight.operate')&&$access->platform($actor,'dashboard.view'),403);
  $tenant=Tenant::where('slug',$r->route('tenantSlug'))->firstOrFail();
  $ctx=app(TenantContext::class);$ctx->setPlatform($tenant,(int)$actor->id);
  try { $response=$next($r); if($r->isMethod('GET')&&$response->getStatusCode()<400)app(ActivityLogService::class)->record('oversight','operational_view','Platform support accessed organisation module',newValues:['route'=>$r->route()->getName()]); $response->headers->set('Cache-Control','private, no-store');return $response; }finally{$ctx->clear();}
 }
}
