{{-- resources/views/commercant/dashboard/index.blade.php --}}
@extends('commercant.layouts.app')

@section('title', 'Tableau de bord - Commerçant')

@section('content')
<div class="container-fluid px-0">

    {{-- En-tête avec dégradé orange --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                                <i class="fas fa-chart-line fa-2x text-white"></i>
                            </div>
                            <div class="text-white">
                                <h1 class="h3 mb-1 fw-bold">Tableau de bord</h1>
                                <p class="mb-0 opacity-75">
                                    <i class="fas fa-calendar-alt me-1"></i>
                                    {{ \Carbon\Carbon::now()->locale('fr')->translatedFormat('l d F Y') }}
                                </p>
                            </div>
                        </div>

                        @if($isPremium)
                            <div class="bg-white bg-opacity-20 px-4 py-2 rounded-pill">
                                <i class="fas fa-crown me-2 text-white"></i>
                                <span class="text-dark fw-bold">
                                    Premium - {{ $joursRestants }} jours restants
                                </span>
                            </div>
                        @else
                            <a href="{{ route('commercant.abonnement.offres') }}"
                               class="btn btn-light fw-bold"
                               style="background: white; color: #2c1a0a; border: none; border-radius: 50px; padding: 0.5rem 1.5rem;">
                                <i class="fas fa-crown me-2" style="color: #ffd078;"></i>
                                Passer Premium
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Cartes de statistiques --}}
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="stat-label">Total colis</span>
                        <h3 class="stat-number mb-0">{{ number_format($stats['total_colis'], 0, ',', ' ') }}</h3>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-boxes"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="stat-card" style="border-left-color: #28a745;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="stat-label">En cours</span>
                        <h3 class="stat-number mb-0" style="color: #28a745;">{{ number_format($stats['colis_en_cours'], 0, ',', ' ') }}</h3>
                    </div>
                    <div class="stat-icon" style="background: rgba(40, 167, 69, 0.15); color: #28a745;">
                        <i class="fas fa-spinner"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="stat-card" style="border-left-color: #17a2b8;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="stat-label">Livrés</span>
                        <h3 class="stat-number mb-0" style="color: #17a2b8;">{{ number_format($stats['colis_livres'], 0, ',', ' ') }}</h3>
                    </div>
                    <div class="stat-icon" style="background: rgba(23, 162, 184, 0.15); color: #17a2b8;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="stat-card" style="border-left-color: #dc3545;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="stat-label">Retournés</span>
                        <h3 class="stat-number mb-0" style="color: #dc3545;">{{ number_format($stats['colis_retournes'], 0, ',', ' ') }}</h3>
                    </div>
                    <div class="stat-icon" style="background: rgba(220, 53, 69, 0.15); color: #dc3545;">
                        <i class="fas fa-undo-alt"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Wallet et Activité récente --}}
    <div class="row g-4">
        {{-- Wallet --}}
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body p-4">
                    <h6 class="text-uppercase text-muted small mb-3">
                        <i class="fas fa-wallet me-2" style="color: #ffd078;"></i>
                        Mon Wallet
                    </h6>
                    <div class="text-center py-3" style="background: linear-gradient(135deg, #ffd078, #f0a500); border-radius: 12px;">
                        <span class="text-white-50 small">Solde disponible</span>
                        <h2 class="text-white fw-bold mb-0">{{ number_format($walletStats['solde'], 0, ',', ' ') }} FCFA</h2>
                    </div>

                    <div class="row mt-3 g-2">
                        <div class="col-6">
                            <div class="p-3 rounded text-center" style="background: rgba(40, 167, 69, 0.08);">
                                <small class="text-muted d-block">Crédits</small>
                                <span class="fw-bold" style="color: #28a745;">
                                    +{{ number_format($walletStats['total_credits'], 0, ',', ' ') }} FCFA
                                </span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded text-center" style="background: rgba(220, 53, 69, 0.08);">
                                <small class="text-muted d-block">Débits</small>
                                <span class="fw-bold" style="color: #dc3545;">
                                    -{{ number_format($walletStats['total_debits'], 0, ',', ' ') }} FCFA
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2 mt-3">
                        <a href="{{ route('commercant.wallet.recharge.form') }}"
                           class="btn btn-primary">
                            <i class="fas fa-plus-circle me-2"></i> Recharger
                        </a>
                        <a href="{{ route('commercant.wallet.index') }}"
                           class="btn btn-outline-primary">
                            Voir l'historique
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Derniers colis --}}
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                            <i class="fas fa-clock me-2" style="color: #ffd078;"></i>
                            Derniers colis
                        </h6>
                        <a href="{{ route('commercant.colis.index') }}" class="text-decoration-none" style="color: #ffd078;">
                            Voir tout <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if($derniersColis->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Référence</th>
                                        <th>Destinataire</th>
                                        <th>Statut</th>
                                        <th>Montant</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($derniersColis as $colis)
                                        <tr>
                                            <td>
                                                <span class="fw-bold" style="color: #2c1a0a;">{{ $colis->reference }}</span>
                                            </td>
                                            <td>{{ $colis->destinataire_prenom }} {{ $colis->destinataire_nom }}</td>
                                            <td>
                                                @php
                                                    $statutColors = [
                                                        'ENREGISTRE' => 'secondary',
                                                        'EN_EXPEDITION' => 'info',
                                                        'ARRIVE_AU_BUREAU_DEST' => 'primary',
                                                        'PRET_RETRAIT_BUREAU' => 'warning',
                                                        'LIVRE_BUREAU' => 'success',
                                                        'LIVRE_DOMICILE' => 'success',
                                                        'ECHEC_LIVRAISON_DOM' => 'danger',
                                                        'EN_RETOUR_ORIGINE' => 'danger',
                                                    ];
                                                @endphp
                                                <span class="badge bg-{{ $statutColors[$colis->statuCourant] ?? 'secondary' }}">
                                                    {{ $colis->statuCourant }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="fw-bold">{{ number_format($colis->montant, 0, ',', ' ') }} FCFA</span>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    {{ \Carbon\Carbon::parse($colis->dateCreation)->format('d/m/Y') }}
                                                </small>
                                            </td>
                                            <td>
                                                <a href="{{ route('commercant.colis.show', $colis) }}"
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-box-open fa-3x mb-3" style="color: #ffd078;"></i>
                            <p class="text-muted">Vous n'avez pas encore de colis.</p>
                            <a href="{{ route('commercant.colis.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus-circle me-2"></i> Créer mon premier colis
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Dernières transactions --}}
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-exchange-alt me-2" style="color: #ffd078;"></i>
                        Dernières transactions
                    </h6>
                </div>
                <div class="card-body">
                    @if($dernieresTransactions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Libellé</th>
                                        <th>Montant</th>
                                        <th>Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($dernieresTransactions as $transaction)
                                        <tr>
                                            <td>
                                                <small class="text-muted">
                                                    {{ $transaction->created_at->format('d/m/Y H:i') }}
                                                </small>
                                            </td>
                                            <td>{{ $transaction->libelle }}</td>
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
                                                @else
                                                    <span class="badge bg-danger">Échoué</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-exchange-alt fa-3x mb-3" style="color: #ffd078;"></i>
                            <p class="text-muted">Aucune transaction pour le moment.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .stat-card {
        animation: fadeInUp 0.5s ease forwards;
    }
    .stat-card:nth-child(1) { animation-delay: 0.05s; }
    .stat-card:nth-child(2) { animation-delay: 0.1s; }
    .stat-card:nth-child(3) { animation-delay: 0.15s; }
    .stat-card:nth-child(4) { animation-delay: 0.2s; }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@endpush
