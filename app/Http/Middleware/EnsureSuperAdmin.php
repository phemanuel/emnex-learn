<?php
namespace App\Http\Middleware;
use App\Services\Authorization\AccessService;
use Closure;
use Illuminate\Http\Request;
final class EnsureSuperAdmin {
    public function handle(Request $request, Closure $next) {
        if (!$request->user() || !app(AccessService::class)->isSuperAdmin($request->user())) { app(\App\Services\Audit\ActivityLogService::class)->record('security','denied','Super administrator access denied',outcome:'failed'); abort(403); }
        return $next($request);
    }
}
