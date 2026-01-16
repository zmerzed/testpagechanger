<?php

use Illuminate\Foundation\Application;
use Symfony\Component\HttpFoundation\Request;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        $middleware->web([
            // Cookies
            // \Illuminate\Cookie\Middleware\EncryptCookies::class,
            // \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,

            // // Sessions (REQUIRED)
            // \Illuminate\Session\Middleware\StartSession::class,
            // \Illuminate\View\Middleware\ShareErrorsFromSession::class,

            // // Security
            // VerifyCsrfToken::class,

            // // Routing
            // \Illuminate\Routing\Middleware\SubstituteBindings::class,

            // Inertia
            HandleInertiaRequests::class,

            // Optional (safe)
            // \Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets::class,
        ]);
    })
    // ->withMiddleware(function (Middleware $middleware) {
    //     $middleware->trustProxies(
    //         at: '*',
    //         headers:
    //             Request::HEADER_X_FORWARDED_FOR |
    //             Request::HEADER_X_FORWARDED_HOST |
    //             Request::HEADER_X_FORWARDED_PORT |
    //             Request::HEADER_X_FORWARDED_PROTO
    //     );
    // })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
