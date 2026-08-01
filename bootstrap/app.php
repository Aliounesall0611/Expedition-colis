<?php

use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\NoCacheHeaders;
use App\Http\Middleware\AuthenticateWithHomeRedirect;
use App\Http\Middleware\VerifierPremium;
use App\Http\Middleware\AuthenticateApi;
use Illuminate\Foundation\Application;
use Illuminate\Console\Scheduling\Schedule;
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
        // Aliases des middlewares existants
        $middleware->alias([
            'role' => RoleMiddleware::class,
            'no-cache' => NoCacheHeaders::class,
            'auth-home' => AuthenticateWithHomeRedirect::class,
            'premium' => VerifierPremium::class,
            'api.auth' => AuthenticateApi::class,
        ]);

        // Middlewares globaux (optionnels)
        $middleware->append([
            // \App\Http\Middleware\TrustHosts::class,
            // \App\Http\Middleware\TrustProxies::class,
        ]);

        // Groupe de middlewares pour l'API
        $middleware->api([
            \Illuminate\Routing\Middleware\ThrottleRequests::class.':api',
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ]);

        // Groupe de middlewares pour le web
        $middleware->web([
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            // ✅ Le middleware CSRF est déjà inclus par défaut dans Laravel
            // Pas besoin de l'ajouter manuellement ici
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Illuminate\Auth\AuthenticationException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Non authentifié.'], 401);
            }
            return redirect()->route('commercant.login');
        });

        $exceptions->render(function (\Illuminate\Auth\Access\AuthorizationException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Non autorisé.'], 403);
            }
            return redirect()->back()->with('error', 'Vous n\'êtes pas autorisé à effectuer cette action.');
        });
    })
    ->withSchedule(function (Schedule $schedule): void {
        // 1. Vérification des colis à retourner
        $schedule->command('colis:check-retours')
            ->dailyAt('00:00')
            ->withoutOverlapping()
            ->runInBackground()
            ->emailOutputOnFailure('admin@votre-site.com');

        // 2. Vérification des abonnements Premium expirés
        $schedule->command('premium:check-expiration')
            ->dailyAt('01:00')
            ->withoutOverlapping()
            ->runInBackground();

        // 3. Génération des rapports hebdomadaires
        $schedule->command('premium:generate-report')
            ->weekly()
            ->sundays()
            ->at('23:00')
            ->withoutOverlapping()
            ->runInBackground();

        // 4. Nettoyage des anciennes notifications
        $schedule->command('notifications:clean-old')
            ->monthly()
            ->withoutOverlapping();

        // 5. Nettoyage des sessions expirées
        $schedule->command('session:gc')
            ->dailyAt('03:00')
            ->withoutOverlapping();

        // 6. Vérification des clés API expirées
        $schedule->command('api:clean-expired-keys')
            ->dailyAt('04:00')
            ->withoutOverlapping()
            ->runInBackground();

        // 7. Envoi des rappels de renouvellement
        $schedule->command('premium:send-renewal-reminders')
            ->dailyAt('08:00')
            ->withoutOverlapping()
            ->runInBackground();

        // 8. Nettoyage des logs
        $schedule->command('log:clear')
            ->weekly()
            ->withoutOverlapping();

        // 9. Optimisation du cache
        $schedule->command('optimize:clear')
            ->weekly()
            ->withoutOverlapping();
    })
    ->create();
