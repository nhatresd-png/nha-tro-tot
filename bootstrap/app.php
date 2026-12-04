<?php

use App\Http\Middleware\AdminAuthenticate;
use App\Http\Middleware\EnsureTenantAuthenticated;
use App\Http\Middleware\LandlordAuthenticate;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->validateCsrfTokens(except: [
            'admin/logout',
            'dang-xuat',
            'landlord/logout',
            'api/chat/*',
            'api/ai-search',
            'api/payment/*',
        ]);

        $middleware->alias([
            'admin' => AdminAuthenticate::class,
            'landlord' => LandlordAuthenticate::class,
            'tenant' => EnsureTenantAuthenticated::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
