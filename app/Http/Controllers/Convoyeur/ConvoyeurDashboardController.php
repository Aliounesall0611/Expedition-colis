<?php

namespace App\Http\Controllers\Convoyeur;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\FeuilleRoute;

class ConvoyeurDashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = Auth::user();
        $convoyeur = $user->convoyeur;

        if(!$convoyeur) {
            abort(403, 'Aucun profil convoyeur associé à cet utilisateur.');
        }

        $today = now()->toDateString();

        // Requête de base : feuilles affectées à ce convoyeur
        $baseQuery = FeuilleRoute::where('convoyeur_id', $convoyeur->id);

        // Feuilles du jour
        $feuillesDuJour = (clone $baseQuery)
            ->whereDate('date', $today)
            ->orderBy('date', 'desc')
            ->get();

        // Stats
        $stats = [
            'feuillesJour'        => $feuillesDuJour->count(),
            'feuillesPlanifiees'  => (clone $baseQuery)->where('etat', 'PANIFIER')->count(),
            'feuillesEnCours'     => (clone $baseQuery)->where('etat', 'EN_COURS')->count(),
            'feuillesTerminees' => (clone $baseQuery)
                                        ->where('etat', 'TERMINER')
                                        ->count(),
        ];

        return view('convoyeur.dashboard', compact('feuillesDuJour', 'stats'));
    }
}
