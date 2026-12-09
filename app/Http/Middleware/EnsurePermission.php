<?php
namespace App\Http\Middleware;
use App\Services\Authorization\AccessService;
use App\Services\Tenancy\TenantContext;
use Closure;
use Illuminate\Http\Request;
final class EnsurePermission {
    public function handle(Request $request, Closure $next, string $permission) {
        abort_unless(app(AccessService::class)->allows(app(TenantContext::class)->membership(),$permission),403);
        return $next($request);
    }
}
