<?php
// routes/api.php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// ============================================
// ROUTES API POUR LES COMMERCANTS
// ============================================

Route::prefix('v1')->group(function () {

    // Routes publiques
    Route::get('/tarif/calculer', [App\Http\Controllers\PublicTarifController::class, 'calculerApi'])
        ->name('api.tarif.calculer');

    Route::get('/suivi/{reference}', [App\Http\Controllers\PublicTrackingController::class, 'showApi'])
        ->name('api.tracking.show');

    // Routes protégées par API Key
    Route::middleware(['api.auth'])->group(function () {

        // Colis
        Route::get('/colis', [App\Http\Controllers\Api\Commercant\ColisController::class, 'index']);
        Route::post('/colis', [App\Http\Controllers\Api\Commercant\ColisController::class, 'store']);
        Route::get('/colis/{reference}', [App\Http\Controllers\Api\Commercant\ColisController::class, 'show']);
        Route::get('/colis/{reference}/tracking', [App\Http\Controllers\Api\Commercant\ColisController::class, 'tracking']);

        // Wallet
        Route::get('/wallet', [App\Http\Controllers\Api\Commercant\WalletController::class, 'index']);
        Route::get('/wallet/transactions', [App\Http\Controllers\Api\Commercant\WalletController::class, 'transactions']);
        Route::post('/wallet/recharge', [App\Http\Controllers\Api\Commercant\WalletController::class, 'recharge']);

        // Statistiques
        Route::get('/statistiques', [App\Http\Controllers\Api\Commercant\DashboardController::class, 'statistiques']);
        Route::get('/statistiques/colis', [App\Http\Controllers\Api\Commercant\DashboardController::class, 'statistiquesColis']);

        // Profil
        Route::get('/profile', [App\Http\Controllers\Api\Commercant\ProfileController::class, 'index']);
        Route::put('/profile', [App\Http\Controllers\Api\Commercant\ProfileController::class, 'update']);
    });
});