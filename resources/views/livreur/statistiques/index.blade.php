@extends('layouts.livreur')

@section('title', 'Statistiques')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête avec dégradé orange --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="text-white">
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <div class="bg-white bg-opacity-25 rounded-circle p-2">
                                    <i class="fas fa-chart-line fa-2x"></i>
                                </div>
                                <div>
                                    <h1 class="h3 mb-1 fw-bold">Mes statistiques</h1>
                                    <p class="mb-0 opacity-75">
                                        <i class="fas fa-calendar-alt me-1"></i>
                                        Période : <strong>{{ $periode }}</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <form method="GET" action="{{ route('livreur.statistiques') }}" class="d-flex gap-2">
                                <select name="periode" class="form-select form-select-sm" style="background: #ffd078; color: #2c1a0a; border: none;">
                                    <option value="aujourdhui" {{ $periode == 'aujourdhui' ? 'selected' : '' }}>📅 Aujourd'hui</option>
                                    <option value="semaine" {{ $periode == 'semaine' ? 'selected' : '' }}>📆 Cette semaine</option>
                                    <option value="mois" {{ $periode == 'mois' ? 'selected' : '' }}>📊 Ce mois</option>
                                    <option value="annee" {{ $periode == 'annee' ? 'selected' : '' }}>📈 Cette année</option>
                                </select>
                                <button type="submit" class="btn btn-sm btn-light">
                                    <i class="fas fa-sync-alt me-1"></i>Actualiser
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Cartes statistiques --}}
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 card-stats" style="border-top: 4px solid #ffd078; transition: all 0.3s ease;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-boxes fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <i class="fas fa-chart-simple text-muted"></i>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Total livraisons</h6>
                    <h3 class="fw-bold mb-0" style="color: #b8860b;">{{ $total }}</h3>
                    <small class="text-muted">Livraisons assignées</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 card-stats" style="border-top: 4px solid #28a745; transition: all 0.3s ease;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(40, 167, 69, 0.15);">
                            <i class="fas fa-check-circle fa-2x" style="color: #28a745;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Livraisons réussies</h6>
                    <h3 class="fw-bold mb-0" style="color: #28a745;">{{ $livrees }}</h3>
                    <small class="text-muted">Taux de succès : {{ $tauxSucces }}%</small>
                    <div class="progress mt-2" style="height: 4px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $tauxSucces }}%;"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 card-stats" style="border-top: 4px solid #dc3545; transition: all 0.3s ease;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(220, 53, 69, 0.15);">
                            <i class="fas fa-times-circle fa-2x" style="color: #dc3545;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Échecs de livraison</h6>
                    <h3 class="fw-bold mb-0" style="color: #dc3545;">{{ $echecs }}</h3>
                    <small class="text-muted">Taux d'échec : {{ $tauxEchec }}%</small>
                    <div class="progress mt-2" style="height: 4px;">
                        <div class="progress-bar bg-danger" role="progressbar" style="width: {{ $tauxEchec }}%;"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 card-stats" style="border-top: 4px solid #17a2b8; transition: all 0.3s ease;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(23, 162, 184, 0.15);">
                            <i class="fas fa-money-bill-wave fa-2x" style="color: #17a2b8;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Montant encaissé</h6>
                    <h4 class="fw-bold mb-0" style="color: #17a2b8;">{{ number_format($totalEncaisse, 0, ',', ' ') }} FCFA</h4>
                    <small class="text-muted">Livraisons COD payées : {{ $codLivreesPayees }}</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Graphique d'activité --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm card-stats" style="transition: all 0.3s ease;">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 42px; height: 42px; background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-chart-bar fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #b8860b;">Évolution des livraisons</h5>
                            <small class="text-muted">Nombre de livraisons par jour sur la période</small>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="livraisonsChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Détails par zone et performance --}}
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm card-stats" style="transition: all 0.3s ease;">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-map-marker-alt me-2" style="color: #ffd078;"></i>Performances par zone
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="small text-uppercase">Zone</th>
                                    <th class="small text-uppercase">Livraisons</th>
                                    <th class="small text-uppercase">Réussies</th>
                                    <th class="small text-uppercase">Taux</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($performanceParZone as $zone)
                                <tr>
                                    <td class="fw-semibold">
                                        <i class="fas fa-location-dot me-2" style="color: #ffd078;"></i>
                                        {{ $zone['zone'] }}
                                    </td>
                                    <td>{{ $zone['total'] }}</td>
                                    <td class="text-success">{{ $zone['reussies'] }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="fw-semibold">{{ $zone['taux'] }}%</span>
                                            <div class="progress flex-grow-1" style="height: 4px;">
                                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $zone['taux'] }}%;"></div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">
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

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm card-stats" style="transition: all 0.3s ease;">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-chart-pie me-2" style="color: #ffd078;"></i>Répartition des livraisons
                    </h6>
                </div>
                <div class="card-body d-flex justify-content-center">
                    <div style="width: 100%; max-width: 350px;">
                        <canvas id="repartitionChart"></canvas>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 pb-4">
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="d-flex align-items-center justify-content-center gap-2">
                                <span class="badge bg-success" style="width: 12px; height: 12px; padding: 0;"></span>
                                <small>Réussies ({{ $livrees }})</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="d-flex align-items-center justify-content-center gap-2">
                                <span class="badge bg-danger" style="width: 12px; height: 12px; padding: 0;"></span>
                                <small>Échecs ({{ $echecs }})</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="d-flex align-items-center justify-content-center gap-2">
                                <span class="badge bg-secondary" style="width: 12px; height: 12px; padding: 0;"></span>
                                <small>En cours ({{ $total - $livrees - $echecs }})</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 12px !important;
        position: relative;
        overflow: hidden;
    }

    /* Style pour toutes les cartes avec effet de survol */
    .card-stats {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
        cursor: default;
    }

    .card-stats:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 30px rgba(255, 208, 120, 0.4), 0 2px 10px rgba(255, 208, 120, 0.2) !important;
    }

    /* Effet de brillance au survol */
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

    .progress {
        background-color: rgba(0, 0, 0, 0.05);
        border-radius: 10px;
    }

    .table tbody tr {
        transition: background-color 0.2s;
    }

    .table tbody tr:hover {
        background-color: rgba(255, 208, 120, 0.08);
    }

    /* Animation subtile au chargement */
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

        .card-stats:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(255, 208, 120, 0.4), 0 1px 8px rgba(255, 208, 120, 0.2) !important;
        }
    }
</style>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Graphique d'évolution
        const ctx = document.getElementById('livraisonsChart')?.getContext('2d');
        if (ctx) {
            const evolutionData = @json($evolutionParJour);
            const labels = evolutionData.map(item => item.date);
            const valeurs = evolutionData.map(item => item.total);

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Livraisons effectuées',
                        data: valeurs,
                        fill: true,
                        borderColor: '#ffd078',
                        backgroundColor: 'rgba(255, 208, 120, 0.1)',
                        tension: 0.3,
                        pointRadius: 4,
                        pointBackgroundColor: '#ffd078',
                        pointBorderColor: '#2c1a0a',
                        pointBorderWidth: 1,
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        tooltip: {
                            backgroundColor: '#2c1a0a',
                            titleColor: '#ffd078',
                            bodyColor: '#fff'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1, precision: 0 }
                        }
                    }
                }
            });
        }

        // Graphique de répartition
        const ctxPie = document.getElementById('repartitionChart')?.getContext('2d');
        if (ctxPie) {
            new Chart(ctxPie, {
                type: 'doughnut',
                data: {
                    labels: ['Livraisons réussies', 'Échecs', 'En cours'],
                    datasets: [{
                        data: [{{ $livrees }}, {{ $echecs }}, {{ $total - $livrees - $echecs }}],
                        backgroundColor: ['#28a745', '#dc3545', '#6c757d'],
                        borderWidth: 0,
                        hoverOffset: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.parsed || 0;
                                    const total = {{ $total }};
                                    const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                    return `${label}: ${value} (${percentage}%)`;
                                }
                            }
                        }
                    },
                    cutout: '60%'
                }
            });
        }
    });
</script>
@endpush
@endsection
