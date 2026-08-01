<?php
// app/Http/Controllers/Directeur/GestionTransactionController.php

namespace App\Http\Controllers\Directeur;

use App\Http\Controllers\Controller;
use App\Models\TransactionWallet;
use App\Models\Entreprise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GestionTransactionController extends Controller
{
    /**
     * Liste des transactions
     */
    public function index(Request $request)
    {
        $query = TransactionWallet::with(['entreprise.gerant', 'colis']);

        // Filtres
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

        // Statistiques
        $stats = [
            'volume_total' => TransactionWallet::where('statut', 'complete')->sum('montant'),
            'total_credits' => TransactionWallet::where('type', 'credit')->where('statut', 'complete')->sum('montant'),
            'total_debits' => abs(TransactionWallet::where('type', 'debit')->where('statut', 'complete')->sum('montant')),
            'nombre_transactions' => TransactionWallet::count(),
        ];

        return view('directeur.transactions.index', compact('transactions', 'stats'));
    }

    /**
     * Détail d'une transaction
     */
    public function show($id)
    {
        $transaction = TransactionWallet::with(['entreprise.gerant', 'colis'])->findOrFail($id);
        return view('directeur.transactions.show', compact('transaction'));
    }

    /**
     * Mettre à jour le statut d'une transaction
     */
    public function updateStatus(Request $request, $id)
    {
        $transaction = TransactionWallet::findOrFail($id);

        $request->validate([
            'statut' => 'required|in:complete,echoue,annule',
        ]);

        $transaction->statut = $request->statut;
        $transaction->save();

        // Si la transaction est complétée, mettre à jour le solde
        if ($request->statut === 'complete' && $transaction->statut_avant !== 'complete') {
            $entreprise = $transaction->entreprise;

            if ($transaction->type === 'credit') {
                $entreprise->wallet_balance += $transaction->montant;
            } else {
                $entreprise->wallet_balance -= abs($transaction->montant);
            }
            $entreprise->save();
        }

        return redirect()->route('directeur.transactions.show', $transaction)
            ->with('success', 'Statut de la transaction mis à jour.');
    }

    /**
     * Supprimer une transaction
     */
    public function destroy($id)
    {
        $transaction = TransactionWallet::findOrFail($id);

        // Vérifier que la transaction n'est pas complétée
        if ($transaction->statut === 'complete') {
            return redirect()->back()->with('error', 'Impossible de supprimer une transaction complétée.');
        }

        $transaction->delete();

        return redirect()->route('directeur.transactions.index')
            ->with('success', 'Transaction supprimée avec succès.');
    }

    /**
     * Statistiques des transactions
     */
    public function statistiques(Request $request)
    {
        // Évolution des transactions (7 derniers jours)
        $evolution = TransactionWallet::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(CASE WHEN type = "credit" AND statut = "complete" THEN montant ELSE 0 END) as credits'),
            DB::raw('SUM(CASE WHEN type = "debit" AND statut = "complete" THEN montant ELSE 0 END) as debits')
        )
        ->where('created_at', '>=', now()->subDays(30))
        ->groupBy('date')
        ->orderBy('date', 'asc')
        ->get();

        // Répartition par type
        $typeRepartition = TransactionWallet::select(
            'type',
            DB::raw('SUM(montant) as total')
        )
        ->where('statut', 'complete')
        ->groupBy('type')
        ->get();

        // Top 10 commerçants
        $topCommercants = Entreprise::select(
            'entreprises.id',
            'entreprises.nom_commercial',
            DB::raw('SUM(transactions_wallet.montant) as total')
        )
        ->join('transactions_wallet', 'entreprises.id', '=', 'transactions_wallet.entreprise_id')
        ->where('transactions_wallet.statut', 'complete')
        ->groupBy('entreprises.id', 'entreprises.nom_commercial')
        ->orderBy('total', 'desc')
        ->limit(10)
        ->get();

        // Répartition par statut
        $statutRepartition = TransactionWallet::select(
            'statut',
            DB::raw('COUNT(*) as total')
        )
        ->groupBy('statut')
        ->get()
        ->map(function($item) {
            $colors = [
                'complete' => '#28a745',
                'en_attente' => '#ffc107',
                'echoue' => '#dc3545',
                'annule' => '#6c757d',
            ];
            $labels = [
                'complete' => 'Complété',
                'en_attente' => 'En attente',
                'echoue' => 'Échoué',
                'annule' => 'Annulé',
            ];
            return [
                'label' => $labels[$item->statut] ?? $item->statut,
                'total' => $item->total,
                'color' => $colors[$item->statut] ?? '#6c757d',
            ];
        });

        return view('directeur.transactions.statistiques', compact(
            'evolution',
            'typeRepartition',
            'topCommercants',
            'statutRepartition'
        ));
    }

    /**
     * Exporter les transactions
     */
    public function export(Request $request)
    {
        // À implémenter avec Laravel Excel
        return redirect()->back()->with('info', 'Export en cours de développement.');
    }
}