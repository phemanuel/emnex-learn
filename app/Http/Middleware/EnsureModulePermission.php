<?php
namespace App\Http\Middleware;
use App\Services\Authorization\ModuleAccess;
use Illuminate\Http\Request;
use Closure;
final class EnsureModulePermission {
 public function handle(Request $r,Closure $next,string $permission){app(ModuleAccess::class)->require($permission);return $next($r);}
}
