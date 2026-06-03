<?php

use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\NoCacheHeaders;
use App\Http\Middleware\AuthenticateWithHomeRedirect;
use Illuminate\Foundation\Application;
use Illuminate\Console\Scheduling\Schedule;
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
    })
    ->withSchedule(function (Schedule $schedule) {
        // Tâche planifiée pour vérifier les colis à retourner
        $schedule->command('colis:check-retours')->dailyAt('00:00');

        // Alternative : toutes les heures
        // $schedule->command('colis:check-retours')->hourly();

        // Alternative : toutes les 30 minutes
        // $schedule->command('colis:check-retours')->everyThirtyMinutes();
    })
    ->create();
