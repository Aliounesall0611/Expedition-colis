<?php
// app/Http/Middleware/VerifyCsrfToken.php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        // Webhooks
        'webhook/*',
        'webhook/orange-money',
        'webhook/wave',

        // Tests et simulations
        'test/*',
        'test/simulate/*',
       // 'test/simulate/orange',
       // 'test/simulate/wave',
        'test/transaction/*',

        // ⚠️ AJOUTER CETTE LIGNE POUR TOUTES LES ROUTES DE TEST
        //'test/transaction/*',
    ];
}
