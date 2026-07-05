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
            <div class="card border-0 shadow-sm h-100 card-stats" style="border-top: 4px solid #ffd078;">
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
            <div class="card border-0 shadow-sm h-100 card-stats" style="border-top: 4px solid #28a745;">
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
            <div class="card border-0 shadow-sm h-100 card-stats" style="border-top: 4px solid #17a2b8;">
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
            <div class="card border-0 shadow-sm h-100 card-stats" style="border-top: 4px solid #dc3545;">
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

    {{-- Graphiques statistiques --}}
    <div class="row g-4 mt-2">
        {{-- Graphique 1: Colis par mode de paiement --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100 card-stats">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-money-bill-wave me-2" style="color: #ffd078;"></i>
                        Colis par mode de règlement
                    </h6>
                </div>
                <div class="card-body d-flex justify-content-center align-items-center">
                    <div style="width: 100%; height: 280px;">
                        <canvas id="modePaiementChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Graphique 2: Colis par statut de paiement --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100 card-stats">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-receipt me-2" style="color: #ffd078;"></i>
                        Colis par statut de paiement
                    </h6>
                </div>
                <div class="card-body d-flex justify-content-center align-items-center">
                    <div style="width: 100%; height: 280px;">
                        <canvas id="statutPaiementChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Graphique 3: Colis par mode de retrait --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100 card-stats">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-route me-2" style="color: #ffd078;"></i>
                        Colis par mode de retrait
                    </h6>
                </div>
                <div class="card-body d-flex justify-content-center align-items-center">
                    <div style="width: 100%; height: 280px;">
                        <canvas id="modeRetraitChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Graphique principal: Colis par statut courant + Colis par date --}}
    <div class="row g-4 mt-2">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100 card-stats">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-chart-pie me-2" style="color: #ffd078;"></i>
                        Colis par statut courant
                    </h6>
                </div>
                <div class="card-body d-flex justify-content-center align-items-center">
                    <div style="width: 100%; height: 350px;">
                        <canvas id="statutCourantChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100 card-stats">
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
                    <div style="width: 100%; height: 280px;">
                        <canvas id="colisParDateChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Détails des colis par date (tableau) --}}
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm card-stats">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-list-alt me-2" style="color: #ffd078;"></i>
                        Détail des colis par date
                    </h6>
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
                                        <td>
                                            <i class="far fa-calendar-alt me-2" style="color: #ffd078;"></i>
                                            {{ \Carbon\Carbon::parse($ligne->dateCreation)->format('d/m/Y') }}
                                        </td>
                                        <td class="text-end">
                                            <span class="badge" style="background: #ffd078; color: #2c1a0a; font-size: 14px;">
                                                {{ number_format($ligne->total, 0, ',', ' ') }} colis
                                            </span>
                                        </td>
                                    </tr>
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
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 12px !important;
        position: relative;
        overflow: hidden;
    }

    .card-stats {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
        cursor: default;
    }

    .card-stats:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 30px rgba(255, 208, 120, 0.4), 0 2px 10px rgba(255, 208, 120, 0.2) !important;
    }

    .card-stats::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        border-radius: 12px;
        background: linear-gradient(135deg, rgba(255, 208, 120, 0.05), transparent);
        opacity: 0;
        transition: opacity 0.3s ease;
        pointer-events: none;
        z-index: 0;
    }

    .card-stats:hover::before {
        opacity: 1;
    }

    .card-stats > * {
        position: relative;
        z-index: 1;
    }

    .table tbody tr {
        transition: background-color 0.2s;
    }

    .table tbody tr:hover {
        background-color: rgba(255, 208, 120, 0.08);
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

    .card-stats:nth-child(2) {
        animation-delay: 0.1s;
    }
    .card-stats:nth-child(3) {
        animation-delay: 0.2s;
    }
    .card-stats:nth-child(4) {
        animation-delay: 0.3s;
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem !important;
        }

        .card-header .d-flex {
            flex-direction: column;
            align-items: flex-start !important;
        }

        .card-stats:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(255, 208, 120, 0.4), 0 1px 8px rgba(255, 208, 120, 0.2) !important;
        }
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Couleurs personnalisées
    const colors = {
        orange: '#ffd078',
        orangeLight: 'rgba(255, 208, 120, 0.8)',
        orangeVeryLight: 'rgba(255, 208, 120, 0.2)',
        green: '#28a745',
        blue: '#17a2b8',
        red: '#dc3545',
        yellow: '#ffc107',
        purple: '#6f42c1',
        teal: '#20c997',
        pink: '#e83e8c',
        indigo: '#6610f2'
    };

    const colorPalette = [
        colors.orangeLight,
        colors.green,
        colors.blue,
        colors.red,
        colors.yellow,
        colors.purple,
        colors.teal,
        colors.pink,
        colors.indigo
    ];

    // 1. Graphique: Colis par mode de paiement
    const modePaiementData = @json($parModePaiement);
    const modePaiementLabels = @json($modePaiementLabels);

    if (document.getElementById('modePaiementChart') && modePaiementData.length > 0) {
        const labels = modePaiementData.map(item => modePaiementLabels[item.modePaiement] || item.modePaiement);
        const data = modePaiementData.map(item => item.total);

        new Chart(document.getElementById('modePaiementChart'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Nombre de colis',
                    data: data,
                    backgroundColor: colorPalette.slice(0, data.length),
                    borderColor: colorPalette.slice(0, data.length).map(c => c.replace('0.8', '1')),
                    borderWidth: 2,
                    borderRadius: 8,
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
                                return `${context.parsed.y} colis`;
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

    // 2. Graphique: Colis par statut de paiement
    const statutPaiementData = @json($parStatutPaiement);
    const statutPaiementLabels = @json($statutPaiementLabels);

    if (document.getElementById('statutPaiementChart') && statutPaiementData.length > 0) {
        const labels = statutPaiementData.map(item => statutPaiementLabels[item.statuPaiement] || item.statuPaiement);
        const data = statutPaiementData.map(item => item.total);
        const backgroundColor = statutPaiementData.map(item =>
            item.statuPaiement === 'PAYE' ? colors.green : colors.orangeLight
        );

        new Chart(document.getElementById('statutPaiementChart'), {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: backgroundColor,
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
                                return `${context.label}: ${context.parsed} colis (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
    }

    // 3. Graphique: Colis par mode de retrait
    const modeRetraitData = @json($parModeRetrait);
    const modeRetraitLabels = @json($modeRetraitLabels);

    if (document.getElementById('modeRetraitChart') && modeRetraitData.length > 0) {
        const labels = modeRetraitData.map(item => modeRetraitLabels[item.modeRetrait] || item.modeRetrait);
        const data = modeRetraitData.map(item => item.total);
        const backgroundColor = modeRetraitData.map(item =>
            item.modeRetrait === 'DOMICILE' ? colors.blue : colors.orangeLight
        );

        new Chart(document.getElementById('modeRetraitChart'), {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: backgroundColor,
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
                                return `${context.label}: ${context.parsed} colis (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
    }

    // 4. Graphique: Colis par statut courant
    const statutCourantData = @json($parStatut);
    const statutLabels = @json($statutLabels);

    if (document.getElementById('statutCourantChart') && statutCourantData.length > 0) {
        const labels = statutCourantData.map(item => statutLabels[item.statuCourant] || item.statuCourant);
        const data = statutCourantData.map(item => item.total);

        new Chart(document.getElementById('statutCourantChart'), {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: colorPalette.slice(0, data.length),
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
                            boxWidth: 14,
                            boxHeight: 14,
                            usePointStyle: true,
                            pointStyle: 'circle',
                            font: { size: 11 }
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
                                return `${context.label}: ${context.parsed} colis (${percentage}%)`;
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
    }

    // 5. Graphique: Colis par date de création
    const colisParDateData = @json($colisParDate);

    if (document.getElementById('colisParDateChart') && colisParDateData.length > 0) {
        const labels = colisParDateData.map(item => {
            const date = new Date(item.dateCreation);
            return date.toLocaleDateString('fr-FR', { day: '2-digit', month: '2-digit' });
        });
        const data = colisParDateData.map(item => item.total);

        // Dégradé pour l'aire sous la courbe
        const gradient = document.getElementById('colisParDateChart').getContext('2d')
            .createLinearGradient(0, 0, 0, 250);
        gradient.addColorStop(0, 'rgba(255, 208, 120, 0.3)');
        gradient.addColorStop(1, 'rgba(255, 208, 120, 0.01)');

        new Chart(document.getElementById('colisParDateChart'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Nombre de colis',
                    data: data,
                    fill: true,
                    backgroundColor: gradient,
                    borderColor: '#ffd078',
                    borderWidth: 3,
                    pointRadius: 4,
                    pointBackgroundColor: '#ffd078',
                    pointBorderColor: '#2c1a0a',
                    pointBorderWidth: 1,
                    tension: 0.4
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
                                return `${context.parsed.y} colis`;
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
});
</script>
@endpush
@endsection
