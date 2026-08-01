<?php
// app/Http/Middleware/VerifierPremium.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerifierPremium
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        // Vérifier que l'utilisateur est connecté
        if (!$user) {
            return redirect()->route('commercant.login')
                ->with('error', 'Veuillez vous connecter pour accéder à cette page.');
        }

        // Vérifier que c'est un commerçant
        if (!$user->isCommercant()) {
            abort(403, 'Accès réservé aux commerçants.');
        }

        // Vérifier que l'utilisateur a une entreprise
        if (!$user->entreprise) {
            return redirect()->route('commercant.dashboard')
                ->with('error', 'Vous n\'avez pas d\'entreprise associée à votre compte.');
        }

        $entreprise = $user->entreprise;

        // Si le compte est suspendu
        if ($entreprise->statut_compte === 'suspendu') {
            Auth::logout();
            return redirect()->route('commercant.login')
                ->with('error', 'Votre compte a été suspendu. Veuillez contacter le support.');
        }

        // Si le compte est en période d'essai, on autorise
        if ($entreprise->statut_compte === 'premium_essai') {
            return $next($request);
        }

        // Si le compte est Premium actif et valide
        if ($entreprise->statut_compte === 'premium_actif' && $entreprise->premium_expire_at && $entreprise->premium_expire_at->isFuture()) {
            return $next($request);
        }

        // Si le compte est expiré, on le passe en statut "expire"
        if ($entreprise->statut_compte === 'premium_actif' && $entreprise->premium_expire_at && $entreprise->premium_expire_at->isPast()) {
            $entreprise->statut_compte = 'expire';
            $entreprise->save();

            return redirect()->route('commercant.abonnement.offres')
                ->with('error', 'Votre abonnement Premium a expiré. Veuillez renouveler pour accéder à cette fonctionnalité.');
        }

        // Si le compte est gratuit ou expiré
        return redirect()->route('commercant.abonnement.offres')
            ->with('error', 'Cette fonctionnalité est réservée aux comptes Premium. Souscrivez à un abonnement pour y accéder.');
    }
}
