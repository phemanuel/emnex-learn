<?php
namespace App\Providers;
use App\Services\Tenancy\TenantContext;
use Illuminate\Support\ServiceProvider;
final class EmnexServiceProvider extends ServiceProvider {
    public function boot(): void {
        $router=$this->app['router'];
        $router->aliasMiddleware('platform.permission', \App\Http\Middleware\EnsurePlatformPermission::class);
        \Illuminate\Support\Facades\Blade::if('platformcan', fn(string $code)=>auth()->check() && app(\App\Services\Authorization\AccessService::class)->platform(auth()->user(),$code));
    }
    public function register(): void { $this->app->scoped(TenantContext::class,fn()=>new TenantContext()); }
}
