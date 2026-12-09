<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(
    basePath: dirname(__DIR__)
)
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        $middleware->alias([

            'super.admin' =>
                \App\Http\Middleware\EnsureSuperAdmin::class,

            'tenant' =>
                \App\Http\Middleware\ResolveTenant::class,

            'permission' =>
                \App\Http\Middleware\EnsurePermission::class,

        ]);

        $middleware->redirectGuestsTo(
            fn () => route('login')
        );

        $middleware->redirectUsersTo(
            fn () => route('workspace.index')
        );

        $middleware->web(append: [
            \App\Http\Middleware\EnsureActiveAccount::class,
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();