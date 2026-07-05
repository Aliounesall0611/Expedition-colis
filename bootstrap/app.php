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
            'role' => RoleMiddleware::class,
            'no-cache' => NoCacheHeaders::class,
            'auth-home' => AuthenticateWithHomeRedirect::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->withSchedule(function (Schedule $schedule) {
        // === TÂCHES PLANIFIÉES ===

        // 1. Vérification des colis à retourner - Tous les jours à minuit
        $schedule->command('colis:check-retours')
            ->dailyAt('00:00')
            ->withoutOverlapping()
            ->runInBackground()
            ->emailOutputOnFailure('admin@votre-site.com');

        // 2. Alternative : Toutes les 6 heures (si vous voulez plus de fréquence)
        // $schedule->command('colis:check-retours')
        //     ->everySixHours()
        //     ->withoutOverlapping();

        // 3. Alternative : À 8h, 12h, 18h (pour les horaires de bureau)
        // $schedule->command('colis:check-retours')
        //     ->dailyAt('08:00')
        //     ->dailyAt('12:00')
        //     ->dailyAt('18:00')
        //     ->withoutOverlapping();

        // 4. Alternative : Toutes les 30 minutes (pour une réactivité maximale)
        // $schedule->command('colis:check-retours')
        //     ->everyThirtyMinutes()
        //     ->withoutOverlapping()
        //     ->runInBackground();

        // 5. Nettoyer les anciennes notifications (optionnel)
        $schedule->command('notifications:clean-old')
            ->weekly()
            ->withoutOverlapping();

        // 6. Backup de la base de données (optionnel)
        // $schedule->command('backup:run')
        //     ->daily()
        //     ->at('02:00');
    })
    ->create();