@extends('layouts.directeur')

@section('title', 'Détails du bureau')

@section('content')
<div class="px-4 container-fluid">

    {{-- En-tête --}}
    <div class="mt-4 mb-3 d-flex align-items-center justify-content-between">
        <div>
            <h1 class="mb-1 h3">Détails du bureau</h1>
            <p class="mb-0 text-muted small">
                Fiche détaillée du bureau <span class="fw-semibold">{{ $bureau->nom }}</span>.
            </p>
        </div>

        <div class="gap-2 d-flex">
            <a href="{{ route('directeur.bureaux.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i>
                Retour à la liste
            </a>
            <a href="{{ route('directeur.bureaux.edit', $bureau) }}" class="btn btn-primary btn-sm">
                <i class="fas fa-edit me-1"></i>
                Modifier
            </a>
        </div>
    </div>

    <div class="mb-4 row g-4">

        {{-- Colonne gauche : carte identité du bureau --}}
        <div class="col-lg-4">
            <div class="border-0 shadow card h-100">
                <div class="text-center card-body">

                    {{-- Icône / avatar de bureau --}}
                    <div class="mb-3">
                        <div class="mx-auto rounded-circle d-flex align-items-center justify-content-center"
                             style="width: 90px; height: 90px; background: rgba(230, 126, 34, 0.08);">
                            <i class="fas fa-building" style="font-size: 2.5rem; color: #e67e22;"></i>
                        </div>
                    </div>

                    <h5 class="mb-1">{{ $bureau->nom }}</h5>

                    <p class="mb-2 text-muted small">
                        Code interne :
                        <span class="border badge bg-light text-dark">{{ $bureau->codeInterne }}</span>
                    </p>

                    {{-- Statut actif / inactif --}}
                    <p class="mb-3">
                        @if($bureau->actif)
                            <span class="border badge bg-success-subtle text-success border-success-subtle">
                                <i class="fas fa-check-circle me-1"></i> Bureau actif
                            </span>
                        @else
                            <span class="border badge bg-secondary-subtle text-secondary border-secondary-subtle">
                                <i class="fas fa-pause-circle me-1"></i> Bureau inactif
                            </span>
                        @endif
                    </p>

                    <hr>

                    <div class="text-start small text-muted">
                        <p class="mb-1">
                            <i class="fas fa-map-marker-alt me-2 text-secondary"></i>
                            Région :
                            <span class="fw-semibold">
                                {{ optional(optional($bureau->departement)->region)->nom ?? '-' }}
                            </span>
                        </p>
                        <p class="mb-1">
                            <i class="fas fa-map me-2 text-secondary"></i>
                            Département :
                            <span class="fw-semibold">
                                {{ optional($bureau->departement)->nom ?? '-' }}
                            </span>
                        </p>
                        <p class="mb-1">
                            <i class="fas fa-map-pin me-2 text-secondary"></i>
                            Adresse :
                            <span class="fw-semibold">{{ $bureau->adresse }}</span>
                        </p>
                        <p class="mb-1">
                            <i class="fas fa-coins me-2 text-secondary"></i>
                            Zone tarifaire :
                            <span class="fw-semibold">
                                {{ optional($bureau->tarifZone)->nomZone ?? 'Aucune' }}
                            </span>
                        </p>
                        <p class="mb-1">
                            <i class="fas fa-clock me-2 text-secondary"></i>
                            Créé le :
                            <span class="fw-semibold">
                                {{ $bureau->created_at ? $bureau->created_at->format('d/m/Y H:i') : '-' }}
                            </span>
                        </p>
                        <p class="mb-1">
                            <i class="fas fa-history me-2 text-secondary"></i>
                            Dernière mise à jour :
                            <span class="fw-semibold">
                                {{ $bureau->updated_at ? $bureau->updated_at->format('d/m/Y H:i') : '-' }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Colonne droite : infos structurées / futures stats --}}
        <div class="col-lg-8">
            <div class="mb-3 border-0 shadow card">
                <div class="pb-0 bg-white border-0 card-header">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 38px; height: 38px; background: rgba(230, 126, 34, 0.1);">
                            <i class="fas fa-info-circle text-warning"></i>
                        </div>
                        <div>
                            <h2 class="mb-0 h6">Informations générales</h2>
                            <small class="text-muted">
                                Données administratives et de rattachement du bureau.
                            </small>
                        </div>
                    </div>
                </div>

                <div class="mt-3 card-body">
                    <div class="mb-2 row">
                        <div class="col-sm-4 text-muted small">Nom complet</div>
                        <div class="col-sm-8 fw-semibold">{{ $bureau->nom }}</div>
                    </div>

                    <div class="mb-2 row">
                        <div class="col-sm-4 text-muted small">Code interne</div>
                        <div class="col-sm-8">
                            <span class="border badge bg-light text-dark">{{ $bureau->codeInterne }}</span>
                        </div>
                    </div>

                    <div class="mb-2 row">
                        <div class="col-sm-4 text-muted small">Adresse</div>
                        <div class="col-sm-8">{{ $bureau->adresse }}</div>
                    </div>

                    <div class="mb-2 row">
                        <div class="col-sm-4 text-muted small">Région / Département</div>
                        <div class="col-sm-8">
                            {{ optional(optional($bureau->departement)->region)->nom ?? '-' }}
                            @if($bureau->departement)
                                <span class="text-muted">·</span>
                                {{ $bureau->departement->nom }}
                            @endif
                        </div>
                    </div>

                    <div class="mb-2 row">
                        <div class="col-sm-4 text-muted small">Zone tarifaire liée</div>
                        <div class="col-sm-8">
                            @if($bureau->tarifZone)
                                <span class="border badge bg-primary-subtle text-primary border-primary-subtle">
                                    <i class="fas fa-coins me-1"></i>
                                    {{ $bureau->tarifZone->nomZone }}
                                </span>
                            @else
                                <span class="text-muted">Aucune zone tarifaire associée</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

           {{-- Bloc Activité du bureau (courbe) --}}
<div class="border-0 shadow-sm card">
    <div class="pb-0 bg-white border-0 card-header">
        <div class="d-flex align-items-center">
            <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                 style="width: 38px; height: 38px; background: rgba(0, 0, 0, 0.03);">
                <i class="fas fa-chart-line text-secondary"></i>
            </div>
            <div>
                <h2 class="mb-0 h6">Activité du bureau</h2>
                <small class="text-muted">
                    Nombre de colis créés par mois au cours des 12 derniers mois.
                </small>
            </div>
        </div>
    </div>

    <div class="mt-3 card-body">
        <canvas id="bureauActivityChart" height="110"></canvas>
    </div>
</div>
        </div>

    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('bureauActivityChart').getContext('2d');

        const labels = @json($labelsMois);
        const dataValues = @json($valeursColis);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Colis créés',
                    data: dataValues,
                    fill: false,
                    borderColor: 'rgba(230, 126, 34, 1)',
                    backgroundColor: 'rgba(230, 126, 34, 0.2)',
                    tension: 0.3,
                    pointRadius: 4,
                    pointBackgroundColor: 'rgba(230, 126, 34, 1)',
                    pointBorderWidth: 1,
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
                        mode: 'index',
                        intersect: false
                    }
                },
                scales: {
                    x: {
                        title: { display: true, text: 'Mois' }
                    },
                    y: {
                        title: { display: true, text: 'Nombre de colis' },
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    }
                }
            }
        });
    });
</script>
@endpush

@endsection
