{{-- resources/views/directeur/transactions/index.blade.php --}}
@extends('layouts.directeur')

@section('title', 'Gestion des transactions')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                                <i class="fas fa-exchange-alt fa-2x text-white"></i>
                            </div>
                            <div class="text-white">
                                <h1 class="h3 mb-1 fw-bold">Gestion des transactions</h1>
                                <p class="mb-0 opacity-75">
                                    <i class="fas fa-coins me-1"></i>
                                    {{ $transactions->total() }} transactions au total
                                </p>
                            </div>
                        </div>
                        <div>
                            <button class="btn btn-light fw-bold" style="border-radius: 50px; padding: 0.5rem 1.5rem;" onclick="window.location.href='{{ route('directeur.transactions.export') }}'">
                                <i class="fas fa-file-export me-2"></i>
                                Exporter
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Statistiques rapides --}}
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 card-stats" style="border-top: 4px solid #ffd078;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted text-uppercase small mb-2">Volume total</h6>
                            <h3 class="fw-bold mb-0" style="color: #b8860b;">
                                {{ number_format($stats['volume_total'], 0, ',', ' ') }} FCFA
                            </h3>
                        </div>
                        <div class="rounded p-3" style="background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-money-bill-wave fa-2x" style="color: #ffd078;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 card-stats" style="border-top: 4px solid #28a745;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted text-uppercase small mb-2">Total crédits</h6>
                            <h3 class="fw-bold mb-0" style="color: #28a745;">
                                +{{ number_format($stats['total_credits'], 0, ',', ' ') }} FCFA
                            </h3>
                        </div>
                        <div class="rounded p-3" style="background: rgba(40, 167, 69, 0.15);">
                            <i class="fas fa-arrow-down fa-2x" style="color: #28a745;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 card-stats" style="border-top: 4px solid #dc3545;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted text-uppercase small mb-2">Total débits</h6>
                            <h3 class="fw-bold mb-0" style="color: #dc3545;">
                                -{{ number_format($stats['total_debits'], 0, ',', ' ') }} FCFA
                            </h3>
                        </div>
                        <div class="rounded p-3" style="background: rgba(220, 53, 69, 0.15);">
                            <i class="fas fa-arrow-up fa-2x" style="color: #dc3545;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 card-stats" style="border-top: 4px solid #17a2b8;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted text-uppercase small mb-2">Transactions</h6>
                            <h3 class="fw-bold mb-0" style="color: #17a2b8;">
                                {{ $stats['nombre_transactions'] }}
                            </h3>
                        </div>
                        <div class="rounded p-3" style="background: rgba(23, 162, 184, 0.15);">
                            <i class="fas fa-list fa-2x" style="color: #17a2b8;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filtres --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('directeur.transactions.index') }}" class="row g-3">
                <div class="col-md-2">
                    <label class="form-label small text-muted">Type</label>
                    <select name="type" class="form-select">
                        <option value="">Tous</option>
                        <option value="credit" {{ request('type') == 'credit' ? 'selected' : '' }}>Crédits</option>
                        <option value="debit" {{ request('type') == 'debit' ? 'selected' : '' }}>Débits</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label small text-muted">Statut</label>
                    <select name="statut" class="form-select">
                        <option value="">Tous</option>
                        <option value="complete" {{ request('statut') == 'complete' ? 'selected' : '' }}>Complété</option>
                        <option value="en_attente" {{ request('statut') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                        <option value="echoue" {{ request('statut') == 'echoue' ? 'selected' : '' }}>Échoué</option>
                        <option value="annule" {{ request('statut') == 'annule' ? 'selected' : '' }}>Annulé</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label small text-muted">Date début</label>
                    <input type="date" name="date_debut" class="form-control" value="{{ request('date_debut') }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label small text-muted">Date fin</label>
                    <input type="date" name="date_fin" class="form-control" value="{{ request('date_fin') }}">
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100" style="background: #ffd078; border: none; color: #2c1a0a;">
                        <i class="fas fa-search me-2"></i> Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Liste des transactions --}}
    <div class="card">
        <div class="card-body p-0">
            @if($transactions->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="small text-uppercase">Date</th>
                                <th class="small text-uppercase">Entreprise</th>
                                <th class="small text-uppercase">Libellé</th>
                                <th class="small text-uppercase">Type</th>
                                <th class="small text-uppercase">Montant</th>
                                <th class="small text-uppercase">Solde après</th>
                                <th class="small text-uppercase">Statut</th>
                                <th class="small text-uppercase">Action</th>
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
                                    <td>
                                        <span class="fw-semibold">{{ $transaction->entreprise->nom_commercial }}</span>
                                        <br>
                                        <small class="text-muted">{{ $transaction->entreprise->email_pro }}</small>
                                    </td>
                                    <td>
                                        {{ $transaction->libelle }}
                                        @if($transaction->description)
                                            <br>
                                            <small class="text-muted">{{ $transaction->description }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($transaction->type === 'credit')
                                            <span class="badge bg-success">
                                                <i class="fas fa-arrow-down me-1"></i> Crédit
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                <i class="fas fa-arrow-up me-1"></i> Débit
                                            </span>
                                        @endif
                                    </td>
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
                                        <span class="fw-bold" style="color: #b8860b;">
                                            {{ number_format($transaction->solde_apres, 0, ',', ' ') }} FCFA
                                        </span>
                                    </td>
                                    <td>
                                        @if($transaction->statut === 'complete')
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle me-1"></i> Complété
                                            </span>
                                        @elseif($transaction->statut === 'en_attente')
                                            <span class="badge bg-warning">
                                                <i class="fas fa-clock me-1"></i> En attente
                                            </span>
                                        @elseif($transaction->statut === 'echoue')
                                            <span class="badge bg-danger">
                                                <i class="fas fa-times-circle me-1"></i> Échoué
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-ban me-1"></i> Annulé
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('directeur.transactions.show', $transaction) }}"
                                           class="btn btn-sm btn-outline-primary" style="border-color: #ffd078; color: #b8860b;">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-3">
                    {{ $transactions->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-exchange-alt fa-4x mb-4" style="color: #ffd078;"></i>
                    <h5 class="text-muted">Aucune transaction trouvée</h5>
                    <p class="text-muted">Ajustez vos filtres pour voir plus de résultats.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .card-stats {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
        cursor: default;
    }

    .card-stats:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 30px rgba(255, 208, 120, 0.3) !important;
    }
</style>
@endpush
