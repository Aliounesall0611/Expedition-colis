<?php

use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\NoCacheHeaders;
use App\Http\Middleware\AuthenticateWithHomeRedirect;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role'=>RoleMiddleware::class,
            'no-cache'=>NoCacheHeaders::class,
            'auth-home'=>AuthenticateWithHomeRedirect::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();