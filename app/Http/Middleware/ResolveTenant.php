<?php
namespace App\Http\Middleware;
use App\Models\Tenant;
use App\Models\TenantMembership;
use App\Services\Tenancy\TenantContext;
use Closure;
use Illuminate\Http\Request;
final class ResolveTenant {
    public function handle(Request $request, Closure $next) {
        $tenant = Tenant::query()->where('slug',$request->route('tenantSlug'))->where('status','active')->firstOrFail();
        $membership = TenantMembership::query()->where('tenant_id',$tenant->id)->where('user_id',$request->user()->id)->where('status','active')->firstOrFail();
        $context = app(TenantContext::class);
        $context->set($tenant,$membership);
        try { return $next($request); } finally { $context->clear(); }
    }
}
