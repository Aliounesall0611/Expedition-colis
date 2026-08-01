<?php
// app/Http/Controllers/Commercant/AbonnementController.php

namespace App\Http\Controllers\Commercant;

use App\Http\Controllers\Controller;
use App\Models\Abonnement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbonnementController extends Controller
{
    /**
     * Afficher les offres Premium
     */
    public function offres()
    {
        $user = Auth::user();
        $entreprise = $user->entreprise;

        $offres = [
            [
                'nom' => 'Standard',
                'prix' => 15000,
                'periodes' => ['mensuel' => 15000, 'trimestriel' => 42000, 'annuel' => 150000],
                'features' => [
                    'Export CSV des colis',
                    'Étiquettes d\'expédition en lot',
                    '50 colis par mois inclus',
                    'Support par email',
                ],
            ],
            [
                'nom' => 'Business',
                'prix' => 35000,
                'periodes' => ['mensuel' => 35000, 'trimestriel' => 95000, 'annuel' => 350000],
                'features' => [
                    'Export CSV et Excel des colis',
                    'Étiquettes d\'expédition en lot',
                    '200 colis par mois inclus',
                    'API d\'intégration',
                    'Gestion multi-agents',
                    'Statistiques avancées',
                    'Support prioritaire',
                ],
            ],
            [
                'nom' => 'Enterprise',
                'prix' => 75000,
                'periodes' => ['mensuel' => 75000, 'trimestriel' => 195000, 'annuel' => 750000],
                'features' => [
                    'Export CSV et Excel des colis',
                    'Étiquettes d\'expédition en lot',
                    'Colis illimités',
                    'API d\'intégration complète',
                    'Gestion multi-agents illimitée',
                    'Statistiques avancées avec rapports',
                    'Intégration e-commerce',
                    'Livraison prioritaire',
                    'Support dédié 24/7',
                ],
            ],
        ];

        return view('commercant.abonnement.offres', compact('offres', 'entreprise'));
    }

    /**
     * Souscrire à un abonnement
     */
    public function souscrire(Request $request)
    {
        $request->validate([
            'forfait' => 'required|in:standard,business,enterprise',
            'periode' => 'required|in:mensuel,trimestriel,annuel',
        ]);

        $user = Auth::user();
        $entreprise = $user->entreprise;

        // Définir les prix selon le forfait et la période
        $tarifs = [
            'standard' => ['mensuel' => 15000, 'trimestriel' => 42000, 'annuel' => 150000],
            'business' => ['mensuel' => 35000, 'trimestriel' => 95000, 'annuel' => 350000],
            'enterprise' => ['mensuel' => 75000, 'trimestriel' => 195000, 'annuel' => 750000],
        ];

        $montant = $tarifs[$request->forfait][$request->periode];
        $tva = 18;
        $montantTTC = $montant + ($montant * $tva / 100);

        // Vérifier si le wallet a assez de solde
        if ($entreprise->wallet_balance < $montantTTC) {
            return redirect()->back()
                ->with('error', 'Solde insuffisant. Veuillez recharger votre wallet. Solde actuel : ' . $entreprise->solde_formate);
        }

        // Déterminer la durée
        $duree = [
            'mensuel' => 1,
            'trimestriel' => 3,
            'annuel' => 12,
        ];

        $dateDebut = now();
        $dateFin = now()->addMonths($duree[$request->periode]);

        // Créer l'abonnement
        $abonnement = Abonnement::create([
            'entreprise_id' => $entreprise->id,
            'type' => $request->periode,
            'forfait' => $request->forfait,
            'montant_ht' => $montant,
            'montant_ttc' => $montantTTC,
            'tva' => $tva,
            'date_debut' => $dateDebut,
            'date_fin' => $dateFin,
            'statut_paiement' => 'paye',
            'reference_paiement' => 'ABO-' . strtoupper(uniqid()),
            'moyen_paiement' => 'wallet',
        ]);

        // Débiter le wallet
        $entreprise->debiterWallet(
            $montantTTC,
            'Abonnement ' . $request->forfait . ' (' . $request->periode . ')'
        );

        // Mettre à jour le statut de l'entreprise
        $entreprise->statut_compte = 'premium_actif';
        $entreprise->premium_debut_at = $dateDebut;
        $entreprise->premium_expire_at = $dateFin;
        $entreprise->save();

        return redirect()->route('commercant.dashboard')
            ->with('success', 'Abonnement souscrit avec succès ! Votre compte est maintenant Premium.');
    }

    /**
     * Historique des abonnements
     */
    public function historique()
    {
        $user = Auth::user();
        $entreprise = $user->entreprise;

        $abonnements = $entreprise->abonnements()
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('commercant.abonnement.historique', compact('abonnements'));
    }
}
