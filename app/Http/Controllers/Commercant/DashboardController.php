<?php
// app/Http/Controllers/Commercant/DashboardController.php

namespace App\Http\Controllers\Commercant;

use App\Http\Controllers\Controller;
use App\Models\coli; // ← Attention : 'coli' avec 'i' minuscule !
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    /**
     * Afficher le dashboard du commerçant - VERSION CORRIGÉE
     */
    public function index()
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return redirect()->route('login')->with('error', 'Veuillez vous connecter.');
            }

            $entreprise = $user->entreprise;

            if (!$entreprise) {
                return redirect()->route('commercant.profil.edit')
                    ->with('error', 'Veuillez compléter votre profil entreprise.');
            }

            // 🔍 Vérification des données
            $totalGlobal = coli::count();
            $totalUser = coli::where('expediteur_id', $user->id)->count();

            Log::info('📊 Dashboard Commerçant', [
                'user_id' => $user->id,
                'total_colis_global' => $totalGlobal,
                'total_colis_user' => $totalUser,
                'entreprise_id' => $entreprise->id
            ]);

            // ============================================================
            // 📦 STATISTIQUES DES COLIS - UNIQUEMENT POUR CET UTILISATEUR
            // ============================================================

            $stats = [
                // ✅ TOTAL DES COLIS DE L'UTILISATEUR
                'total_colis' => coli::where('expediteur_id', $user->id)->count(),

                // ✅ COLIS EN COURS DE L'UTILISATEUR
                'colis_en_cours' => coli::where('expediteur_id', $user->id)
                    ->whereIn('statuCourant', [
                        'ENREGISTRE',
                        'EN_EXPEDITION',
                        'EN_ATTENTE_LIVRAISON_DOM',
                        'EN_LIVRAISON_DOM'
                    ])
                    ->count(),

                // ✅ COLIS LIVRÉS DE L'UTILISATEUR
                'colis_livres' => coli::where('expediteur_id', $user->id)
                    ->whereIn('statuCourant', [
                        'LIVRE_BUREAU',
                        'LIVRE_DOMICILE'
                    ])
                    ->count(),

                // ✅ COLIS RETOURNÉS DE L'UTILISATEUR
                'colis_retournes' => coli::where('expediteur_id', $user->id)
                    ->whereIn('statuCourant', [
                        'EN_RETOUR_ORIGINE',
                        'RETOURNE_ORIGINE'
                    ])
                    ->count(),

                // ✅ COLIS ANNULÉS DE L'UTILISATEUR
                'colis_annules' => coli::where('expediteur_id', $user->id)
                    ->where('statuCourant', 'ANNULE')
                    ->count(),
            ];

            // ✅ DERNIERS COLIS DE L'UTILISATEUR (5 derniers)
            $derniersColis = coli::where('expediteur_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            // ✅ DERNIÈRES TRANSACTIONS DU WALLET (UNIQUEMENT CELLES DE L'ENTREPRISE)
            $dernieresTransactions = $entreprise->transactions()
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            // ⭐ Vérifier si le compte est Premium
            $isPremium = $entreprise->isPremium();
            $joursRestants = $isPremium ? now()->diffInDays($entreprise->premium_expire_at) : 0;

            // 💳 STATISTIQUES DU WALLET
            $walletStats = [
                'solde' => $entreprise->wallet_balance,
                'total_credits' => $entreprise->transactions()
                    ->where('type', 'credit')
                    ->where('statut', 'complete')
                    ->sum('montant'),
                'total_debits' => abs($entreprise->transactions()
                    ->where('type', 'debit')
                    ->where('statut', 'complete')
                    ->sum('montant')),
            ];

            // 📊 Statistiques pour graphiques (UNIQUEMENT L'UTILISATEUR)
            $colisParMois = $this->getColisParMois($user->id);
            $colisParStatut = $this->getColisParStatut($user->id);

            // 🔍 LOG DE VÉRIFICATION
            Log::info('📊 Statistiques calculées', [
                'user_id' => $user->id,
                'stats' => $stats
            ]);

            return view('commercant.dashboard.index', compact(
                'user',
                'entreprise',
                'stats',
                'derniersColis',
                'dernieresTransactions',
                'isPremium',
                'joursRestants',
                'walletStats',
                'colisParMois',
                'colisParStatut'
            ));

        } catch (\Exception $e) {
            Log::error('❌ Erreur dashboard commerçant', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id()
            ]);

            return redirect()->back()
                ->with('error', 'Impossible de charger le dashboard. Veuillez réessayer.');
        }
    }

    /**
     * Statistiques des colis par mois (UNIQUEMENT L'UTILISATEUR)
     */
    private function getColisParMois($userId)
    {
        try {
            return coli::where('expediteur_id', $userId)
                ->select(
                    DB::raw('YEAR(dateCreation) as annee'),
                    DB::raw('MONTH(dateCreation) as mois'),
                    DB::raw('COUNT(*) as total')
                )
                ->groupBy('annee', 'mois')
                ->orderBy('annee', 'desc')
                ->orderBy('mois', 'desc')
                ->limit(12)
                ->get();
        } catch (\Exception $e) {
            Log::error('Erreur stats par mois', ['message' => $e->getMessage()]);
            return collect([]);
        }
    }

    /**
     * Statistiques des colis par statut (UNIQUEMENT L'UTILISATEUR)
     */
    private function getColisParStatut($userId)
    {
        try {
            return coli::where('expediteur_id', $userId)
                ->select('statuCourant', DB::raw('COUNT(*) as total'))
                ->groupBy('statuCourant')
                ->get();
        } catch (\Exception $e) {
            Log::error('Erreur stats par statut', ['message' => $e->getMessage()]);
            return collect([]);
        }
    }

    /**
     * 🔍 DIAGNOSTIC - Voir les statistiques réelles
     */
    public function diagnostique()
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['error' => 'Non connecté'], 401);
        }

        $totalGlobal = coli::count();
        $totalUser = coli::where('expediteur_id', $user->id)->count();

        return response()->json([
            'user_id' => $user->id,
            'total_colis_db' => $totalGlobal,
            'mes_colis_total' => $totalUser,
            'stats_corrigees' => [
                'total_colis' => $totalUser,
                'en_cours' => coli::where('expediteur_id', $user->id)->whereIn('statuCourant', ['ENREGISTRE', 'EN_EXPEDITION'])->count(),
                'livres' => coli::where('expediteur_id', $user->id)->whereIn('statuCourant', ['LIVRE_BUREAU', 'LIVRE_DOMICILE'])->count(),
                'retournes' => coli::where('expediteur_id', $user->id)->whereIn('statuCourant', ['EN_RETOUR_ORIGINE', 'RETOURNE_ORIGINE'])->count(),
            ],
            'repartition_par_expediteur' => coli::select('expediteur_id', DB::raw('count(*) as total'))
                ->groupBy('expediteur_id')
                ->get()
                ->map(function($item) {
                    return [
                        'expediteur_id' => $item->expediteur_id ?? 'null',
                        'total' => $item->total
                    ];
                })
        ]);
    }
}