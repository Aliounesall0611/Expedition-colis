{{-- resources/views/directeur/commercants/dashboard.blade.php --}}
@extends('layouts.directeur')

@section('title', 'Gestion des commerçants')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête avec dégradé orange --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                                <i class="fas fa-store fa-2x text-white"></i>
                            </div>
                            <div class="text-white">
                                <h1 class="h3 mb-1 fw-bold">Gestion des commerçants</h1>
                                <p class="mb-0 opacity-75">
                                    <i class="fas fa-users me-1"></i>
                                    {{ $statistiques['total'] }} commerçants inscrits
                                </p>
                            </div>
                        </div>
                        <div>
                            <button class="btn btn-light fw-bold" style="border-radius: 50px; padding: 0.5rem 1.5rem;" onclick="window.location.href='{{ route('directeur.commercants.export') }}'">
                                <i class="fas fa-file-export me-2"></i>
                                Exporter
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Cartes de statistiques des commerçants --}}
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 card-stats" style="border-top: 4px solid #ffd078;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-users fa-2x" style="color: #ffd078;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Total commerçants</h6>
                    <h3 class="fw-bold mb-0" style="color: #b8860b;">{{ number_format($statistiques['total']) }}</h3>
                    <small class="text-muted">Tous les comptes</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 card-stats" style="border-top: 4px solid #28a745;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(40, 167, 69, 0.15);">
                            <i class="fas fa-crown fa-2x" style="color: #28a745;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Premium actifs</h6>
                    <h3 class="fw-bold mb-0" style="color: #28a745;">{{ number_format($statistiques['premium_actif']) }}</h3>
                    <small class="text-muted">Abonnements valides</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 card-stats" style="border-top: 4px solid #17a2b8;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(23, 162, 184, 0.15);">
                            <i class="fas fa-clock fa-2x" style="color: #17a2b8;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">En période d'essai</h6>
                    <h3 class="fw-bold mb-0" style="color: #17a2b8;">{{ number_format($statistiques['premium_essai']) }}</h3>
                    <small class="text-muted">Essai Premium</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 card-stats" style="border-top: 4px solid #dc3545;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(220, 53, 69, 0.15);">
                            <i class="fas fa-exclamation-triangle fa-2x" style="color: #dc3545;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">À surveiller</h6>
                    <h3 class="fw-bold mb-0" style="color: #dc3545;">
                        {{ number_format($statistiques['suspendu'] + $statistiques['expire']) }}
                    </h3>
                    <small class="text-muted">Suspendus / Expirés</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Graphiques spécifiques aux commerçants --}}
    <div class="row g-4 mt-2">
        {{-- Évolution des inscriptions --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100 card-stats">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-chart-line me-2" style="color: #ffd078;"></i>
                        Évolution des inscriptions
                    </h6>
                </div>
                <div class="card-body">
                    <div style="width: 100%; height: 300px;">
                        <canvas id="inscriptionsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Répartition des statuts --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100 card-stats">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-chart-pie me-2" style="color: #ffd078;"></i>
                        Répartition des statuts
                    </h6>
                </div>
                <div class="card-body d-flex justify-content-center align-items-center">
                    <div style="width: 100%; height: 280px;">
                        <canvas id="statutsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Top commerçants --}}
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm card-stats">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-trophy me-2" style="color: #ffd078;"></i>
                        Top 10 commerçants les plus actifs
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="small text-uppercase">#</th>
                                    <th class="small text-uppercase">Commerçant</th>
                                    <th class="small text-uppercase">Entreprise</th>
                                    <th class="small text-uppercase">Colis</th>
                                    <th class="small text-uppercase">Statut</th>
                                    <th class="small text-uppercase">Wallet</th>
                                    <th class="small text-uppercase">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topCommercants as $index => $commercant)
                                    <tr>
                                        <td>
                                            <span class="fw-bold" style="color: #b8860b;">
                                                @if($index == 0) 🥇
                                                @elseif($index == 1) 🥈
                                                @elseif($index == 2) 🥉
                                                @else #{{ $index + 1 }}
                                                @endif
                                            </span>
                                        </td>
                                        <td>
                                            <span class="fw-semibold">{{ $commercant->gerant->prenom }} {{ $commercant->gerant->nom }}</span>
                                            <br>
                                            <small class="text-muted">{{ $commercant->gerant->email }}</small>
                                        </td>
                                        <td>{{ $commercant->nom_commercial }}</td>
                                        <td>
                                            <span class="fw-bold">{{ number_format($commercant->total_colis) }}</span>
                                        </td>
                                        <td>
                                            @if($commercant->statut_compte === 'premium_actif')
                                                <span class="badge bg-success">
                                                    <i class="fas fa-crown me-1"></i> Premium
                                                </span>
                                            @elseif($commercant->statut_compte === 'premium_essai')
                                                <span class="badge bg-warning">
                                                    <i class="fas fa-clock me-1"></i> Essai
                                                </span>
                                            @elseif($commercant->statut_compte === 'suspendu')
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-ban me-1"></i> Suspendu
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    <i class="fas fa-user me-1"></i> Gratuit
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="fw-bold" style="color: #b8860b;">
                                                {{ number_format($commercant->wallet_balance, 0, ',', ' ') }} FCFA
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('directeur.commercants.show', $commercant) }}"
                                               class="btn btn-sm btn-outline-primary" style="border-color: #ffd078; color: #b8860b;">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">
                                            <i class="fas fa-store fa-2x mb-2 d-block" style="color: #ffd078;"></i>
                                            Aucun commerçant inscrit
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Dernières inscriptions --}}
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm card-stats">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-user-plus me-2" style="color: #ffd078;"></i>
                        Dernières inscriptions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="small text-uppercase">Date</th>
                                    <th class="small text-uppercase">Commerçant</th>
                                    <th class="small text-uppercase">Entreprise</th>
                                    <th class="small text-uppercase">Statut</th>
                                    <th class="small text-uppercase">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($dernieresInscriptions as $inscription)
                                    <tr>
                                        <td>
                                            <small class="text-muted">
                                                {{ $inscription->created_at->format('d/m/Y H:i') }}
                                            </small>
                                        </td>
                                        <td>
                                            <span class="fw-semibold">{{ $inscription->gerant->prenom }} {{ $inscription->gerant->nom }}</span>
                                            <br>
                                            <small class="text-muted">{{ $inscription->gerant->email }}</small>
                                        </td>
                                        <td>{{ $inscription->nom_commercial }}</td>
                                        <td>
                                            @if($inscription->statut_compte === 'premium_actif')
                                                <span class="badge bg-success">Premium</span>
                                            @elseif($inscription->statut_compte === 'premium_essai')
                                                <span class="badge bg-warning">Essai</span>
                                            @else
                                                <span class="badge bg-secondary">Gratuit</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('directeur.commercants.show', $inscription) }}"
                                               class="btn btn-sm btn-outline-primary" style="border-color: #ffd078; color: #b8860b;">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            <i class="fas fa-user-plus fa-2x mb-2 d-block" style="color: #ffd078;"></i>
                                            Aucune inscription récente
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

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

    .card-stats {
        animation: fadeInUp 0.6s ease forwards;
    }

    .card-stats:nth-child(2) { animation-delay: 0.1s; }
    .card-stats:nth-child(3) { animation-delay: 0.2s; }
    .card-stats:nth-child(4) { animation-delay: 0.3s; }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const colors = {
        orange: '#ffd078',
        green: '#28a745',
        blue: '#17a2b8',
        red: '#dc3545',
        yellow: '#ffc107',
        purple: '#6f42c1'
    };

    // 1. Graphique: Évolution des inscriptions
    const inscriptionsData = @json($inscriptionsParMois);

    if (document.getElementById('inscriptionsChart') && inscriptionsData.length > 0) {
        const labels = inscriptionsData.map(item => item.mois);
        const data = inscriptionsData.map(item => item.total);

        new Chart(document.getElementById('inscriptionsChart'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Nouvelles inscriptions',
                    data: data,
                    backgroundColor: 'rgba(255, 208, 120, 0.8)',
                    borderColor: '#ffd078',
                    borderWidth: 2,
                    borderRadius: 6,
                    barPercentage: 0.6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#2c1a0a',
                        titleColor: '#ffd078',
                        bodyColor: '#fff',
                        callbacks: {
                            label: function(context) {
                                return `${context.parsed.y} inscriptions`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            precision: 0
                        }
                    }
                }
            }
        });
    }

    // 2. Graphique: Répartition des statuts
    const statutsData = @json($statutsRepartition);

    if (document.getElementById('statutsChart') && statutsData.length > 0) {
        const labels = statutsData.map(item => item.label);
        const data = statutsData.map(item => item.total);
        const backgroundColors = statutsData.map(item => item.color);

        new Chart(document.getElementById('statutsChart'), {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: backgroundColors,
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 12,
                            usePointStyle: true,
                            pointStyle: 'circle',
                            font: { size: 12 }
                        }
                    },
                    tooltip: {
                        backgroundColor: '#2c1a0a',
                        titleColor: '#ffd078',
                        bodyColor: '#fff',
                        callbacks: {
                            label: function(context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = total > 0 ? ((context.parsed / total) * 100).toFixed(1) : 0;
                                return `${context.label}: ${context.parsed} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
    }
});
</script>
@endpush
@endsection
