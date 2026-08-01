<?php
// app/Http/Controllers/Commercant/WalletController.php

namespace App\Http\Controllers\Commercant;

use App\Http\Controllers\Controller;
use App\Models\TransactionWallet;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WalletController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    /**
     * Afficher le wallet
     */
    public function index()
    {
        try {
            $user = Auth::user();
            $entreprise = $user->entreprise;

            $transactions = $entreprise->transactions()
                ->orderBy('created_at', 'desc')
                ->paginate(20);

            $stats = [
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

            return view('commercant.wallet.index', compact('entreprise', 'transactions', 'stats'));
        } catch (\Exception $e) {
            Log::error('Erreur affichage wallet', [
                'message' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);

            return redirect()->back()
                ->with('error', 'Impossible de charger le wallet. Veuillez réessayer.');
        }
    }

    /**
     * Afficher le formulaire de recharge
     */
    public function showRechargeForm()
    {
        return view('commercant.wallet.recharge');
    }

    /**
     * Traiter la recharge - VERSION SIMPLIFIÉE ET CORRIGÉE
     */
    public function recharger(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'montant' => 'required|integer|min:1000|max:1000000',
            'moyen_paiement' => 'required|in:ORANGE_MONEY,WAVE,VIREMENT',
            'numero' => 'required_if:moyen_paiement,ORANGE_MONEY,WAVE|string|max:20',
        ]);

        $user = Auth::user();
        $entreprise = $user->entreprise;

        // Générer une référence unique
        $reference = 'RECH-' . date('YmdHis') . '-' . $entreprise->id . '-' . strtoupper(substr(uniqid(), -6));

        Log::info('🚀 Début recharge', [
            'user' => $user->id,
            'entreprise' => $entreprise->id,
            'montant' => $validated['montant'],
            'moyen' => $validated['moyen_paiement'],
            'reference' => $reference
        ]);

        // Cas du virement bancaire
        if ($validated['moyen_paiement'] === 'VIREMENT') {
            try {
                TransactionWallet::create([
                    'entreprise_id' => $entreprise->id,
                    'montant' => $validated['montant'],
                    'solde_avant' => $entreprise->wallet_balance,
                    'solde_apres' => $entreprise->wallet_balance,
                    'type' => 'credit',
                    'statut' => 'en_attente',
                    'libelle' => 'Recharge par virement',
                    'description' => 'Virement bancaire à confirmer',
                    'reference_externe' => $reference,
                ]);

                return redirect()->route('commercant.wallet.index')
                    ->with('info', 'Veuillez effectuer un virement de ' . number_format($validated['montant'], 0, ',', ' ') . ' FCFA. Réf: ' . $reference);
            } catch (\Exception $e) {
                Log::error('Erreur virement', ['message' => $e->getMessage()]);
                return redirect()->back()->with('error', 'Erreur lors de la création du virement.');
            }
        }

        // Pour Orange Money et Wave, on délègue TOUT au PaymentService
        try {
            // Appeler le service de paiement (qui gère tout : transaction + crédit)
            $resultat = null;

            if ($validated['moyen_paiement'] === 'ORANGE_MONEY') {
                $resultat = $this->paymentService->initierOrangeMoney(
                    $validated['montant'],
                    $validated['numero'],
                    $reference
                );
            } elseif ($validated['moyen_paiement'] === 'WAVE') {
                $resultat = $this->paymentService->initierWave(
                    $validated['montant'],
                    $validated['numero'],
                    $reference
                );
            }

            Log::info('📦 Résultat paiement', ['resultat' => $resultat, 'reference' => $reference]);

            // Vérifier le résultat
            if ($resultat === null) {
                Log::error('❌ Paiement retourné null', ['reference' => $reference]);
                return redirect()->back()
                    ->with('error', 'Erreur lors de l\'initiation du paiement. Veuillez réessayer.');
            }

            // Si c'est un succès (simulation ou paiement immédiat)
            if (isset($resultat['status']) && $resultat['status'] === 'SUCCESS') {
                // Rafraîchir les données de l'entreprise pour avoir le nouveau solde
                $entreprise->refresh();

                $message = 'Recharge de ' . number_format($validated['montant'], 0, ',', ' ') . ' FCFA effectuée avec succès.';
                if (isset($resultat['simulated']) && $resultat['simulated'] === true) {
                    $message .= ' (Mode simulation)';
                }

                Log::info('✅ Recharge réussie', [
                    'reference' => $reference,
                    'nouveau_solde' => $entreprise->wallet_balance
                ]);

                return redirect()->route('commercant.wallet.index')
                    ->with('success', $message);
            }

            // Cas d'un paiement en attente (cas réel)
            return redirect()->route('commercant.wallet.index')
                ->with('info', 'Demande de paiement envoyée. Veuillez confirmer sur votre téléphone. Référence : ' . $reference);

        } catch (\Exception $e) {
            Log::error('💥 Erreur critique recharge', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'reference' => $reference
            ]);

            return redirect()->back()
                ->with('error', 'Une erreur est survenue: ' . $e->getMessage());
        }
    }

    /**
     * Historique des transactions
     */
    public function historique(Request $request)
    {
        try {
            $user = Auth::user();
            $entreprise = $user->entreprise;

            $query = $entreprise->transactions();

            if ($request->has('type') && $request->type) {
                $query->where('type', $request->type);
            }

            if ($request->has('statut') && $request->statut) {
                $query->where('statut', $request->statut);
            }

            if ($request->has('date_debut') && $request->date_debut) {
                $query->whereDate('created_at', '>=', $request->date_debut);
            }

            if ($request->has('date_fin') && $request->date_fin) {
                $query->whereDate('created_at', '<=', $request->date_fin);
            }

            $transactions = $query->orderBy('created_at', 'desc')->paginate(20);

            return view('commercant.wallet.historique', compact('transactions'));

        } catch (\Exception $e) {
            Log::error('Erreur historique', [
                'message' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);

            return redirect()->back()
                ->with('error', 'Impossible de charger l\'historique.');
        }
    }

    /**
     * Annuler une transaction
     */
    public function annuler($id)
    {
        try {
            $user = Auth::user();
            $entreprise = $user->entreprise;

            $transaction = TransactionWallet::where('entreprise_id', $entreprise->id)
                ->where('id', $id)
                ->where('statut', 'en_attente')
                ->first();

            if (!$transaction) {
                return redirect()->back()
                    ->with('error', 'Transaction non trouvée ou déjà traitée.');
            }

            DB::beginTransaction();
            $transaction->statut = 'annule';
            $transaction->save();
            DB::commit();

            return redirect()->route('commercant.wallet.index')
                ->with('success', 'Transaction annulée avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur annulation', ['message' => $e->getMessage()]);
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'annulation.');
        }
    }
}
