<?php
// app/Http/Controllers/Directeur/GestionCommercantController.php

namespace App\Http\Controllers\Directeur;

use App\Http\Controllers\Controller;
use App\Models\Entreprise;
use App\Models\User;
use App\Models\coli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GestionCommercantController extends Controller
{
    public function dashboard()
    {
        // Statistiques générales
        $statistiques = [
            'total' => Entreprise::count(),
            'premium_actif' => Entreprise::where('statut_compte', 'premium_actif')->count(),
            'premium_essai' => Entreprise::where('statut_compte', 'premium_essai')->count(),
            'gratuit' => Entreprise::where('statut_compte', 'gratuit')->count(),
            'suspendu' => Entreprise::where('statut_compte', 'suspendu')->count(),
            'expire' => Entreprise::where('statut_compte', 'expire')->count(),
        ];

        // Top 10 commerçants les plus actifs
        $topCommercants = Entreprise::with(['gerant'])
            ->withCount(['users as total_colis' => function($query) {
                $query->whereHas('colisExpedies');
            }])
            ->orderBy('total_colis', 'desc')
            ->limit(10)
            ->get();

        // Dernières inscriptions
        $dernieresInscriptions = Entreprise::with('gerant')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Inscriptions par mois (pour le graphique)
        $inscriptionsParMois = Entreprise::select(
             DB::raw("strftime('%Y-%m', created_at) as mois"),
            DB::raw('COUNT(*) as total')
        )
        ->groupBy('mois')
        ->orderBy('mois', 'desc')
        ->limit(12)
        ->get()
        ->reverse()
        ->values();

        // Répartition des statuts (pour le graphique)
        $statutsRepartition = [
            [
                'label' => 'Premium Actif',
                'total' => $statistiques['premium_actif'],
                'color' => '#28a745'
            ],
            [
                'label' => 'Période d\'essai',
                'total' => $statistiques['premium_essai'],
                'color' => '#ffc107'
            ],
            [
                'label' => 'Gratuit',
                'total' => $statistiques['gratuit'],
                'color' => '#6c757d'
            ],
            [
                'label' => 'Suspendu',
                'total' => $statistiques['suspendu'],
                'color' => '#dc3545'
            ],
            [
                'label' => 'Expiré',
                'total' => $statistiques['expire'],
                'color' => '#fd7e14'
            ],
        ];

        return view('directeur.commercants.dashboard', compact(
            'statistiques',
            'topCommercants',
            'dernieresInscriptions',
            'inscriptionsParMois',
            'statutsRepartition'
        ));
    }

    public function index(Request $request)
    {
        $query = Entreprise::with('gerant');

        // Filtres
        if ($request->has('statut') && $request->statut) {
            $query->where('statut_compte', $request->statut);
        }

        if ($request->has('recherche') && $request->recherche) {
            $query->where(function($q) use ($request) {
                $q->where('nom_commercial', 'like', '%' . $request->recherche . '%')
                  ->orWhere('email_pro', 'like', '%' . $request->recherche . '%')
                  ->orWhere('ninea', 'like', '%' . $request->recherche . '%')
                  ->orWhereHas('gerant', function($sub) use ($request) {
                      $sub->where('nom', 'like', '%' . $request->recherche . '%')
                          ->orWhere('prenom', 'like', '%' . $request->recherche . '%')
                          ->orWhere('email', 'like', '%' . $request->recherche . '%');
                  });
            });
        }

        $entreprises = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('directeur.commercants.index', compact('entreprises'));
    }

    public function show($id)
    {
        $entreprise = Entreprise::with(['gerant', 'abonnements', 'transactions'])
            ->findOrFail($id);

        // Statistiques du commerçant
        $stats = [
            'total_colis' => coli::where('expediteur_id', $entreprise->gerant_id)->count(),
            'colis_mois' => coli::where('expediteur_id', $entreprise->gerant_id)
                ->whereMonth('created_at', now()->month)
                ->count(),
            'colis_livres' => coli::where('expediteur_id', $entreprise->gerant_id)
                ->whereIn('statuCourant', ['LIVRE_BUREAU', 'LIVRE_DOMICILE'])
                ->count(),
            'total_credits' => $entreprise->transactions()->where('type', 'credit')->sum('montant'),
            'total_debits' => abs($entreprise->transactions()->where('type', 'debit')->sum('montant')),
        ];

        return view('directeur.commercants.show', compact('entreprise', 'stats'));
    }
}