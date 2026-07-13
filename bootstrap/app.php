<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        apiPrefix: 'api',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Send unauthenticated visitors of guarded admin pages to the login screen.
        $middleware->redirectGuestsTo(fn () => route('admin.login'));

        $middleware->alias([
            'optional.sanctum' => \App\Http\Middleware\OptionalSanctum::class,
            'resolve.locale'   => \App\Http\Middleware\ResolveLocale::class,
            'resolve.geo'      => \App\Http\Middleware\ResolveGeo::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
