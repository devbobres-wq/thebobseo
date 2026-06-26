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
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            \App\Http\Middleware\HandleInertiaRequests::class,
            \Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets::class,
            \App\Http\Middleware\SetLocale::class, // 🔥 Added here to run on all web routes
        ]);

        $middleware->api(prepend: [
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        ]);

        // 👇 BYPASS THE CSRF CHECK FOR YOUR API
        $middleware->validateCsrfTokens(except: [
            'api/subscribe',
        ]);

        $middleware->alias([
            'verified' => \App\Http\Middleware\EnsureEmailIsVerified::class,
            'owner'    => \App\Http\Middleware\EnsureOwner::class,
            'not_owner' => \App\Http\Middleware\EnsureNotOwner::class,
        ]);

        // ❌ REMOVED the old appendToGroup('web') with DetectLocale from here
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
