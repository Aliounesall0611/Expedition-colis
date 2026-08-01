{{-- resources/views/commercant/wallet/index.blade.php --}}
@extends('commercant.layouts.app')

@section('title', 'Mon Wallet - YONEMAKO')

@section('content')
<div class="container-fluid px-0">

    {{-- En-tête --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                                <i class="fas fa-wallet fa-2x text-white"></i>
                            </div>
                            <div class="text-white">
                                <h1 class="h3 mb-1 fw-bold">Mon Wallet</h1>
                                <p class="mb-0 opacity-75">
                                    <i class="fas fa-coins me-1"></i>
                                    Gérez vos transactions et votre solde
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('commercant.wallet.recharge.form') }}" class="btn btn-light fw-bold" style="border-radius: 50px; padding: 0.5rem 1.5rem;">
                            <i class="fas fa-plus-circle me-2"></i>
                            Recharger
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Solde et statistiques --}}
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small">Solde disponible</span>
                            <h3 class="fw-bold mb-0" style="color: #b8860b;">
                                {{ number_format($stats['solde'], 0, ',', ' ') }} FCFA
                            </h3>
                        </div>
                        <div class="rounded-circle p-3" style="background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-wallet fa-2x" style="color: #ffd078;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small">Total crédits</span>
                            <h3 class="fw-bold mb-0" style="color: #28a745;">
                                +{{ number_format($stats['total_credits'], 0, ',', ' ') }} FCFA
                            </h3>
                        </div>
                        <div class="rounded-circle p-3" style="background: rgba(40, 167, 69, 0.15);">
                            <i class="fas fa-arrow-down fa-2x" style="color: #28a745;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small">Total débits</span>
                            <h3 class="fw-bold mb-0" style="color: #dc3545;">
                                -{{ number_format($stats['total_debits'], 0, ',', ' ') }} FCFA
                            </h3>
                        </div>
                        <div class="rounded-circle p-3" style="background: rgba(220, 53, 69, 0.15);">
                            <i class="fas fa-arrow-up fa-2x" style="color: #dc3545;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small">Nombre de transactions</span>
                            <h3 class="fw-bold mb-0" style="color: #17a2b8;">
                                {{ $transactions->total() }}
                            </h3>
                        </div>
                        <div class="rounded-circle p-3" style="background: rgba(23, 162, 184, 0.15);">
                            <i class="fas fa-exchange-alt fa-2x" style="color: #17a2b8;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Historique des transactions --}}
    <div class="card">
        <div class="card-header bg-white border-0 pt-4">
            <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                <i class="fas fa-history me-2" style="color: #ffd078;"></i>
                Historique des transactions
            </h6>
        </div>
        <div class="card-body">
            @if($transactions->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Libellé</th>
                                <th>Description</th>
                                <th>Montant</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactions as $transaction)
                                <tr>
                                    <td>
                                        <small class="text-muted">
                                            {{ $transaction->created_at->format('d/m/Y H:i') }}
                                        </small>
                                    </td>
                                    <td>{{ $transaction->libelle }}</td>
                                    <td>{{ $transaction->description ?? '-' }}</td>
                                    <td>
                                        @if($transaction->type === 'credit')
                                            <span class="text-success fw-bold">
                                                +{{ number_format($transaction->montant, 0, ',', ' ') }} FCFA
                                            </span>
                                        @else
                                            <span class="text-danger fw-bold">
                                                -{{ number_format(abs($transaction->montant), 0, ',', ' ') }} FCFA
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($transaction->statut === 'complete')
                                            <span class="badge bg-success">Complété</span>
                                        @elseif($transaction->statut === 'en_attente')
                                            <span class="badge bg-warning">En attente</span>
                                        @elseif($transaction->statut === 'echoue')
                                            <span class="badge bg-danger">Échoué</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $transaction->statut }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $transactions->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-exchange-alt fa-4x mb-4" style="color: #ffd078;"></i>
                    <h5 class="text-muted">Aucune transaction</h5>
                    <p class="text-muted">Votre historique de transactions est vide.</p>
                    <a href="{{ route('commercant.wallet.recharge.form') }}" class="btn btn-primary" style="background: #ffd078; border: none; color: #2c1a0a;">
                        <i class="fas fa-plus-circle me-2"></i>
                        Effectuer un premier rechargement
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
