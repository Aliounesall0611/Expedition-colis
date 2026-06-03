@extends('layouts.directeur')

@section('title', 'Détails du bureau')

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
                                    <i class="fas fa-building fa-2x"></i>
                                </div>
                                <div>
                                    <h1 class="h3 mb-1 fw-bold">Détails du bureau</h1>
                                    <p class="mb-0 opacity-75">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Fiche détaillée du bureau <strong>{{ $bureau->nom }}</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('directeur.bureaux.index') }}" class="btn btn-light">
                                <i class="fas fa-arrow-left me-2"></i>Retour
                            </a>
                            <a href="{{ route('directeur.bureaux.edit', $bureau) }}" class="btn btn-light" style="background: #ffd078; color: #2c1a0a;">
                                <i class="fas fa-edit me-2"></i>Modifier
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Colonne gauche : carte identité du bureau --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    {{-- Icône / avatar de bureau --}}
                    <div class="mb-3">
                        <div class="mx-auto rounded-circle d-flex align-items-center justify-content-center"
                             style="width: 100px; height: 100px; background: linear-gradient(135deg, #ffd078 0%, #ffc844 100%);">
                            <i class="fas fa-building fa-3x" style="color: #2c1a0a;"></i>
                        </div>
                    </div>

                    <h4 class="mb-1 fw-bold" style="color: #b8860b;">{{ $bureau->nom }}</h4>

                    <p class="mb-2">
                        <span class="badge" style="background: rgba(255, 208, 120, 0.15); color: #b8860b;">
                            <i class="fas fa-qrcode me-1"></i>Code : {{ $bureau->codeInterne }}
                        </span>
                    </p>

                    {{-- Statut actif / inactif --}}
                    <p class="mb-3">
                        @if($bureau->actif)
                            <span class="badge bg-success">
                                <i class="fas fa-check-circle me-1"></i> Bureau actif
                            </span>
                        @else
                            <span class="badge bg-secondary">
                                <i class="fas fa-pause-circle me-1"></i> Bureau inactif
                            </span>
                        @endif
                    </p>

                    <hr>

                    <div class="text-start">
                        <h6 class="text-uppercase mb-3" style="color: #b8860b;">
                            <i class="fas fa-info-circle me-2"></i>Informations
                        </h6>

                        <div class="info-item mb-3">
                            <div class="d-flex align-items-center mb-1">
                                <i class="fas fa-map-marker-alt me-2" style="color: #ffd078; width: 20px;"></i>
                                <span class="text-muted small">Région</span>
                            </div>
                            <p class="fw-semibold mb-0 ps-3">
                                {{ optional(optional($bureau->departement)->region)->nom ?? '-' }}
                            </p>
                        </div>

                        <div class="info-item mb-3">
                            <div class="d-flex align-items-center mb-1">
                                <i class="fas fa-map me-2" style="color: #ffd078; width: 20px;"></i>
                                <span class="text-muted small">Département</span>
                            </div>
                            <p class="fw-semibold mb-0 ps-3">
                                {{ optional($bureau->departement)->nom ?? '-' }}
                            </p>
                        </div>

                        <div class="info-item mb-3">
                            <div class="d-flex align-items-center mb-1">
                                <i class="fas fa-map-pin me-2" style="color: #ffd078; width: 20px;"></i>
                                <span class="text-muted small">Adresse</span>
                            </div>
                            <p class="fw-semibold mb-0 ps-3">{{ $bureau->adresse }}</p>
                        </div>

                        <div class="info-item mb-3">
                            <div class="d-flex align-items-center mb-1">
                                <i class="fas fa-coins me-2" style="color: #ffd078; width: 20px;"></i>
                                <span class="text-muted small">Zone tarifaire</span>
                            </div>
                            <p class="fw-semibold mb-0 ps-3">
                                @if($bureau->tarifZone)
                                    <span class="badge" style="background: #17a2b8; color: white;">
                                        <i class="fas fa-tachometer-alt me-1"></i>{{ $bureau->tarifZone->nomZone }}
                                    </span>
                                @else
                                    <span class="text-muted">Aucune zone associée</span>
                                @endif
                            </p>
                        </div>

                        <div class="info-item mb-3">
                            <div class="d-flex align-items-center mb-1">
                                <i class="fas fa-calendar-plus me-2" style="color: #ffd078; width: 20px;"></i>
                                <span class="text-muted small">Créé le</span>
                            </div>
                            <p class="fw-semibold mb-0 ps-3">
                                {{ $bureau->created_at ? $bureau->created_at->format('d/m/Y à H:i') : '-' }}
                            </p>
                        </div>

                        <div class="info-item">
                            <div class="d-flex align-items-center mb-1">
                                <i class="fas fa-history me-2" style="color: #ffd078; width: 20px;"></i>
                                <span class="text-muted small">Dernière mise à jour</span>
                            </div>
                            <p class="fw-semibold mb-0 ps-3">
                                {{ $bureau->updated_at ? $bureau->updated_at->format('d/m/Y à H:i') : '-' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Colonne droite : infos structurées + graphique --}}
        <div class="col-lg-8">
            {{-- Informations générales --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 42px; height: 42px; background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-info-circle fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #b8860b;">Informations générales</h5>
                            <small class="text-muted">Données administratives et de rattachement du bureau</small>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="info-card p-3 rounded" style="background: rgba(255, 208, 120, 0.05);">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-building me-2" style="color: #ffd078;"></i>
                                    <span class="text-muted small">Nom complet</span>
                                </div>
                                <p class="fw-semibold mb-0">{{ $bureau->nom }}</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-card p-3 rounded" style="background: rgba(255, 208, 120, 0.05);">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-qrcode me-2" style="color: #ffd078;"></i>
                                    <span class="text-muted small">Code interne</span>
                                </div>
                                <p class="fw-semibold mb-0">
                                    <span class="badge" style="background: rgba(255, 208, 120, 0.15); color: #b8860b;">
                                        {{ $bureau->codeInterne }}
                                    </span>
                                </p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="info-card p-3 rounded" style="background: rgba(255, 208, 120, 0.05);">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-location-dot me-2" style="color: #ffd078;"></i>
                                    <span class="text-muted small">Adresse complète</span>
                                </div>
                                <p class="fw-semibold mb-0">{{ $bureau->adresse }}</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-card p-3 rounded" style="background: rgba(255, 208, 120, 0.05);">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-globe me-2" style="color: #ffd078;"></i>
                                    <span class="text-muted small">Région</span>
                                </div>
                                <p class="fw-semibold mb-0">{{ optional(optional($bureau->departement)->region)->nom ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-card p-3 rounded" style="background: rgba(255, 208, 120, 0.05);">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-city me-2" style="color: #ffd078;"></i>
                                    <span class="text-muted small">Département</span>
                                </div>
                                <p class="fw-semibold mb-0">{{ optional($bureau->departement)->nom ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="info-card p-3 rounded" style="background: rgba(255, 208, 120, 0.05);">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-tachometer-alt me-2" style="color: #ffd078;"></i>
                                    <span class="text-muted small">Zone tarifaire liée</span>
                                </div>
                                <p class="mb-0">
                                    @if($bureau->tarifZone)
                                        <span class="badge" style="background: #17a2b8; color: white;">
                                            <i class="fas fa-coins me-1"></i>{{ $bureau->tarifZone->nomZone }}
                                        </span>
                                    @else
                                        <span class="text-muted">Aucune zone tarifaire associée</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bloc Activité du bureau (graphique) --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 42px; height: 42px; background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-chart-line fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #b8860b;">Activité du bureau</h5>
                            <small class="text-muted">Nombre de colis créés par mois au cours des 12 derniers mois</small>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    <canvas id="bureauActivityChart" style="height: 300px; width: 100%;"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        transition: transform 0.2s, box-shadow 0.2s;
        border-radius: 12px !important;
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1) !important;
    }

    .info-card {
        transition: all 0.2s ease;
        height: 100%;
    }

    .info-card:hover {
        background: rgba(255, 208, 120, 0.12) !important;
        transform: translateX(5px);
    }

    .info-item {
        transition: all 0.2s ease;
        padding: 8px;
        border-radius: 8px;
    }

    .info-item:hover {
        background: rgba(255, 208, 120, 0.05);
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem !important;
        }

        .info-card {
            margin-bottom: 10px;
        }
    }
</style>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('bureauActivityChart').getContext('2d');

        const labels = @json($labelsMois ?? []);
        const dataValues = @json($valeursColis ?? []);

        if (labels.length === 0 || dataValues.length === 0) {
            // Afficher un message si pas de données
            ctx.canvas.parentElement.innerHTML = `
                <div class="text-center py-5">
                    <i class="fas fa-chart-line fa-3x mb-2" style="color: #ffd078;"></i>
                    <p class="text-muted mb-0">Aucune donnée d'activité disponible pour ce bureau</p>
                </div>
            `;
            return;
        }

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Colis créés',
                    data: dataValues,
                    fill: true,
                    borderColor: '#ffd078',
                    backgroundColor: 'rgba(255, 208, 120, 0.1)',
                    tension: 0.3,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointBackgroundColor: '#ffd078',
                    pointBorderColor: '#2c1a0a',
                    pointBorderWidth: 2,
                    borderWidth: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            boxWidth: 10,
                            font: { size: 12 }
                        }
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: '#2c1a0a',
                        titleColor: '#ffd078',
                        bodyColor: '#fff',
                        borderColor: '#ffd078',
                        borderWidth: 1,
                        callbacks: {
                            label: function(context) {
                                return `📦 Colis créés : ${context.parsed.y}`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: { size: 11 }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            stepSize: 1,
                            callback: function(value) {
                                return value + ' colis';
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    }
                },
                elements: {
                    line: {
                        tension: 0.4
                    }
                }
            }
        });
    });
</script>
@endpush
@endsection
