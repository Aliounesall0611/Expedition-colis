@extends('layouts.directeur')

@section('title', 'Statistiques globales')

@section('content')
@php
    use App\Models\coli;

    $statutLabels         = coli::statutLabels();
    $modeRetraitLabels    = coli::modeRetraitLabels();
    $modePaiementLabels   = coli::modePaiementLabels();
    $statutPaiementLabels = coli::statutPaiementLabels();

    $periodeLabels = [
        'last_10_days' => '10 derniers jours',
        'this_month' => 'Ce mois-ci',
        'last_month' => 'Mois dernier',
        'this_year' => 'Cette année',
        'last_year' => 'Année dernière'
    ];
@endphp

<div class="container-fluid px-4 py-4">

    {{-- En-tête avec dégradé orange --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                            <i class="fas fa-chart-line fa-2x text-white"></i>
                        </div>
                        <div class="text-white">
                            <h1 class="h3 mb-1 fw-bold">Statistiques globales</h1>
                            <p class="mb-0 opacity-75">
                                <i class="fas fa-calendar-alt me-1"></i>
                                {{ \Carbon\Carbon::now()->locale('fr')->translatedFormat('l d F Y') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Cartes de statistiques --}}
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #ffd078;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-box-open fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <i class="fas fa-chart-simple text-muted"></i>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Total colis</h6>
                    <h3 class="fw-bold mb-0" style="color: #b8860b;">{{ number_format($totalColis, 0, ',', ' ') }}</h3>
                    <small class="text-muted">Tous les colis enregistrés</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #28a745;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(40, 167, 69, 0.15);">
                            <i class="fas fa-calendar-day fa-2x" style="color: #28a745;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Colis créés aujourd'hui</h6>
                    <h3 class="fw-bold mb-0" style="color: #28a745;">{{ number_format($colisAujourdHui, 0, ',', ' ') }}</h3>
                    <small class="text-muted">Activité du jour</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #17a2b8;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(23, 162, 184, 0.15);">
                            <i class="fas fa-calendar-alt fa-2x" style="color: #17a2b8;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Colis créés ce mois-ci</h6>
                    <h3 class="fw-bold mb-0" style="color: #17a2b8;">{{ number_format($colisMois, 0, ',', ' ') }}</h3>
                    <small class="text-muted">Performance mensuelle</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #dc3545;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(220, 53, 69, 0.15);">
                            <i class="fas fa-undo-alt fa-2x" style="color: #dc3545;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Colis retournés</h6>
                    <h3 class="fw-bold mb-0" style="color: #dc3545;">{{ number_format($colisRetournes, 0, ',', ' ') }}</h3>
                    <div class="mt-2">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">Taux de retour</span>
                            <span class="fw-semibold" style="color: #dc3545;">{{ $tauxRetour }}%</span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-danger" role="progressbar"
                                 style="width: {{ min($tauxRetour, 100) }}%;"
                                 aria-valuenow="{{ $tauxRetour }}" aria-valuemin="0" aria-valuemax="100">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bloc stats détaillées --}}
    <div class="row g-4 mt-2 align-items-stretch">
        {{-- Colonne gauche : 3 cartes --}}
        <div class="col-lg-6 d-flex flex-column gap-4">
            {{-- 1) Colis par mode de paiement --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-money-bill-wave me-2" style="color: #ffd078;"></i>
                        Colis par mode de règlement
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="small text-uppercase">Mode de règlement</th>
                                    <th class="text-end small text-uppercase">Nombre</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($parModePaiement as $ligne)
                                    <tr>
                                        <td>
                                            <i class="fas fa-credit-card me-2" style="color: #ffd078;"></i>
                                            {{ $modePaiementLabels[$ligne->modePaiement] ?? $ligne->modePaiement }}
                                        </td>
                                        <td class="text-end fw-semibold">
                                            <span class="badge" style="background: #ffd078; color: #2c1a0a;">
                                                {{ number_format($ligne->total, 0, ',', ' ') }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center py-4 text-muted">
                                            <i class="fas fa-chart-simple fa-2x mb-2 d-block" style="color: #ffd078;"></i>
                                            Aucune donnée disponible
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- 2) Colis par statut de paiement --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-receipt me-2" style="color: #ffd078;"></i>
                        Colis par statut de paiement
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="small text-uppercase">Statut de paiement</th>
                                    <th class="text-end small text-uppercase">Nombre</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($parStatutPaiement as $ligne)
                                    <tr>
                                        <td>
                                            @if($ligne->statuPaiement === 'PAYE')
                                                <i class="fas fa-check-circle me-2" style="color: #28a745;"></i>
                                            @else
                                                <i class="fas fa-clock me-2" style="color: #ffc107;"></i>
                                            @endif
                                            {{ $statutPaiementLabels[$ligne->statuPaiement] ?? $ligne->statuPaiement }}
                                        </td>
                                        <td class="text-end fw-semibold">
                                            <span class="badge" style="background: #ffd078; color: #2c1a0a;">
                                                {{ number_format($ligne->total, 0, ',', ' ') }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center py-4 text-muted">
                                            <i class="fas fa-chart-simple fa-2x mb-2 d-block" style="color: #ffd078;"></i>
                                            Aucune donnée disponible
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- 3) Colis par mode de retrait --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-route me-2" style="color: #ffd078;"></i>
                        Colis par mode de retrait
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="small text-uppercase">Mode de retrait</th>
                                    <th class="text-end small text-uppercase">Nombre</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($parModeRetrait as $ligne)
                                    <tr>
                                        <td>
                                            @if($ligne->modeRetrait === 'DOMICILE')
                                                <i class="fas fa-home me-2" style="color: #28a745;"></i>
                                            @else
                                                <i class="fas fa-building me-2" style="color: #17a2b8;"></i>
                                            @endif
                                            {{ $modeRetraitLabels[$ligne->modeRetrait] ?? $ligne->modeRetrait }}
                                        </td>
                                        <td class="text-end fw-semibold">
                                            <span class="badge" style="background: #ffd078; color: #2c1a0a;">
                                                {{ number_format($ligne->total, 0, ',', ' ') }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center py-4 text-muted">
                                            <i class="fas fa-chart-simple fa-2x mb-2 d-block" style="color: #ffd078;"></i>
                                            Aucune donnée disponible
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Colonne droite : Graphique --}}
        <div class="col-lg-6 d-flex">
            <div class="card border-0 shadow-sm w-100">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-chart-pie me-2" style="color: #ffd078;"></i>
                        Colis par statut courant
                    </h6>
                </div>
                <div class="card-body d-flex justify-content-center align-items-center" style="min-height: 400px;">
                    <div style="width: 100%; height: 380px;">
                        <canvas id="statutCourantChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Colis par date de création --}}
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                            <i class="fas fa-calendar-alt me-2" style="color: #ffd078;"></i>
                            Colis par date de création
                        </h6>
                        <form method="GET" action="{{ route('directeur.statistiques.index') }}" class="d-flex align-items-center gap-2">
                            <label for="periode" class="text-muted small">Période :</label>
                            <select name="periode" id="periode" class="form-select form-select-sm" style="width: auto; background: #ffd078; color: #2c1a0a; border: none;" onchange="this.form.submit()">
                                <option value="last_10_days" {{ $periode === 'last_10_days' ? 'selected' : '' }}>📅 10 derniers jours</option>
                                <option value="this_month" {{ $periode === 'this_month' ? 'selected' : '' }}>📆 Ce mois-ci</option>
                                <option value="last_month" {{ $periode === 'last_month' ? 'selected' : '' }}>📆 Mois dernier</option>
                                <option value="this_year" {{ $periode === 'this_year' ? 'selected' : '' }}>📅 Cette année</option>
                                <option value="last_year" {{ $periode === 'last_year' ? 'selected' : '' }}>📅 Année dernière</option>
                            </select>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="small text-uppercase">Date</th>
                                    <th class="text-end small text-uppercase">Nombre de colis</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($colisParDate as $ligne)
                                    <tr>
                                        <td>>
                                            <i class="far fa-calendar-alt me-2" style="color: #ffd078;"></i>
                                            {{ \Carbon\Carbon::parse($ligne->dateCreation)->format('d/m/Y') }}
                                         </td>
                                        <td class="text-end">
                                            <span class="badge" style="background: #ffd078; color: #2c1a0a; font-size: 14px;">
                                                {{ number_format($ligne->total, 0, ',', ' ') }} colis
                                            </span>
                                        </td>
                                    </table>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center py-4 text-muted">
                                            <i class="fas fa-chart-line fa-2x mb-2 d-block" style="color: #ffd078;"></i>
                                            Aucune donnée disponible pour cette période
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
    .card {
        transition: transform 0.2s, box-shadow 0.2s;
        border-radius: 12px !important;
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1) !important;
    }

    .table tbody tr {
        transition: background-color 0.2s;
    }

    .table tbody tr:hover {
        background-color: rgba(255, 208, 120, 0.05);
    }

    .progress {
        background-color: rgba(220, 53, 69, 0.2);
        border-radius: 10px;
    }

    select.form-select-sm {
        cursor: pointer;
        transition: all 0.2s ease;
    }

    select.form-select-sm:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(255, 208, 120, 0.3);
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem !important;
        }

        .card-header .d-flex {
            flex-direction: column;
            align-items: flex-start !important;
        }
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const canvas = document.getElementById('statutCourantChart');

    if (!canvas) {
        console.error('Canvas #statutCourantChart non trouvé');
        return;
    }

    if (typeof Chart === 'undefined') {
        console.error('Chart.js non chargé');
        return;
    }

    const statutLabels = @json($statutLabels);
    const parStatut = @json($parStatut);

    if (!parStatut || parStatut.length === 0) {
        console.warn('Aucune donnée pour le graphique');
        return;
    }

    const labels = parStatut.map(item => statutLabels[item.statuCourant] || item.statuCourant);
    const data = parStatut.map(item => item.total);
    const total = data.reduce((a, b) => a + b, 0);

    const backgroundColors = [
        'rgba(255, 208, 120, 0.8)',
        'rgba(255, 193, 7, 0.8)',
        'rgba(40, 167, 69, 0.8)',
        'rgba(23, 162, 184, 0.8)',
        'rgba(220, 53, 69, 0.8)',
        'rgba(102, 126, 234, 0.8)',
    ];

    new Chart(canvas, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: backgroundColors.slice(0, data.length),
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
                    display: true,
                    position: 'bottom',
                    labels: {
                        padding: 12,
                        boxWidth: 14,
                        boxHeight: 14,
                        usePointStyle: true,
                        pointStyle: 'circle',
                        font: { size: 12 }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed || 0;
                            const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                            return `${label}: ${value} colis (${percentage}%)`;
                        }
                    }
                }
            },
            layout: {
                padding: {
                    top: 10,
                    bottom: 10
                }
            }
        }
    });
});
</script>
@endpush
@endsection
