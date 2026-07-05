@extends('layouts.directeur')

@section('title', 'Détails de l\'agent')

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
                                    <i class="fas fa-user-tie fa-2x"></i>
                                </div>
                                <div>
                                    <h1 class="h3 mb-1 fw-bold">Détails de l'agent</h1>
                                    <p class="mb-0 opacity-75">
                                        <i class="fas fa-id-card me-1"></i>
                                        Agent : <strong>{{ $agent->user->prenom }} {{ $agent->user->nom }}</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('directeur.agents.index') }}" class="btn btn-light">
                                <i class="fas fa-arrow-left me-2"></i>Retour
                            </a>
                            <a href="{{ route('directeur.agents.edit', $agent) }}" class="btn btn-light" style="background: #ffd078; color: #2c1a0a;">
                                <i class="fas fa-edit me-2"></i>Modifier
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- Colonne gauche : identité --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100 card-stats">
                <div class="card-body text-center p-4">
                    {{-- Avatar --}}
                    <div class="mb-3">
                        <div class="mx-auto rounded-circle d-flex align-items-center justify-content-center"
                             style="width: 100px; height: 100px; background: linear-gradient(135deg, #ffd078 0%, #ffc844 100%);">
                            <i class="fas fa-user-tie fa-3x" style="color: #2c1a0a;"></i>
                        </div>
                    </div>

                    <h4 class="mb-1 fw-bold" style="color: #b8860b;">{{ $agent->user->prenom }} {{ $agent->user->nom }}</h4>

                    <p class="mb-2">
                        <span class="badge" style="background: rgba(255, 208, 120, 0.15); color: #b8860b;">
                            <i class="fas fa-id-card me-1"></i>Matricule : {{ $agent->matricule }}
                        </span>
                    </p>

                    <p class="mb-3">
                        <i class="fas fa-envelope me-2" style="color: #ffd078;"></i>
                        <a href="mailto:{{ $agent->user->email }}" class="text-decoration-none">{{ $agent->user->email }}</a>
                    </p>

                    <hr>

                    <div class="text-start">
                        <h6 class="text-uppercase mb-3" style="color: #b8860b;">
                            <i class="fas fa-info-circle me-2"></i>Informations
                        </h6>

                        <div class="info-item mb-3">
                            <div class="d-flex align-items-center mb-1">
                                <i class="fas fa-building me-2" style="color: #ffd078; width: 20px;"></i>
                                <span class="text-muted small">Bureau d'affectation</span>
                            </div>
                            <p class="fw-semibold mb-0 ps-3">
                                @if($agent->bureau)
                                    <span class="badge" style="background: rgba(23, 162, 184, 0.15); color: #17a2b8;">
                                        <i class="fas fa-building me-1"></i>{{ $agent->bureau->nom }}
                                    </span>
                                    <span class="badge bg-secondary ms-1">{{ $agent->bureau->codeInterne }}</span>
                                @else
                                    <span class="text-muted">Non affecté</span>
                                @endif
                            </p>
                        </div>

                        <div class="info-item mb-3">
                            <div class="d-flex align-items-center mb-1">
                                <i class="fas fa-calendar-plus me-2" style="color: #ffd078; width: 20px;"></i>
                                <span class="text-muted small">Date d'arrivée</span>
                            </div>
                            <p class="fw-semibold mb-0 ps-3">
                                {{ $agent->created_at ? $agent->created_at->format('d/m/Y') : '-' }}
                            </p>
                        </div>

                        <div class="info-item">
                            <div class="d-flex align-items-center mb-1">
                                <i class="fas fa-user-clock me-2" style="color: #ffd078; width: 20px;"></i>
                                <span class="text-muted small">Agent depuis</span>
                            </div>
                            <p class="fw-semibold mb-0 ps-3">
                                {{ $agent->user->created_at ? $agent->user->created_at->diffForHumans() : '-' }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 pb-4">
                    <hr>
                    <div class="text-center">
                        <small class="text-muted">
                            <i class="fas fa-shield-alt me-1" style="color: #ffd078;"></i>
                            Compte actif
                        </small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Colonne droite : statistiques activité --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100 card-stats">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 42px; height: 42px; background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-chart-line fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #b8860b;">Activité de l'agent</h5>
                            <small class="text-muted">Nombre de colis traités, livrés, retournés et activité du mois</small>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    <div class="row g-3">
                        {{-- Colis traités --}}
                        <div class="col-md-6">
                            <div class="stat-card p-3 rounded" style="background: rgba(255, 208, 120, 0.05); border: 1px solid rgba(255, 208, 120, 0.15);">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted small">Colis traités</span>
                                    <i class="fas fa-box-open fa-2x" style="color: #ffd078;"></i>
                                </div>
                                <div class="fs-2 fw-bold" style="color: #b8860b;">{{ $totalColis }}</div>
                                <div class="text-muted small mt-1">
                                    Tous statuts confondus, depuis son arrivée
                                </div>
                            </div>
                        </div>

                        {{-- Colis livrés --}}
                        <div class="col-md-6">
                            <div class="stat-card p-3 rounded" style="background: rgba(40, 167, 69, 0.05); border: 1px solid rgba(40, 167, 69, 0.15);">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted small">Colis livrés</span>
                                    <i class="fas fa-check-circle fa-2x text-success"></i>
                                </div>
                                <div class="fs-2 fw-bold text-success">{{ $colisLivres }}</div>
                                <div class="text-muted small mt-1">
                                    Livraisons finalisées avec succès
                                </div>
                            </div>
                        </div>

                        {{-- Colis retournés --}}
                        <div class="col-md-6">
                            <div class="stat-card p-3 rounded" style="background: rgba(220, 53, 69, 0.05); border: 1px solid rgba(220, 53, 69, 0.15);">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted small">Colis retournés</span>
                                    <i class="fas fa-undo-alt fa-2x text-danger"></i>
                                </div>
                                <div class="fs-2 fw-bold text-danger">{{ $colisRetournes }}</div>
                                <div class="text-muted small mt-1">
                                    Retours associés à cet agent
                                </div>
                            </div>
                        </div>

                        {{-- Colis ce mois-ci --}}
                        <div class="col-md-6">
                            <div class="stat-card p-3 rounded" style="background: rgba(23, 162, 184, 0.05); border: 1px solid rgba(23, 162, 184, 0.15);">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted small">Colis ce mois-ci</span>
                                    <i class="fas fa-calendar-alt fa-2x text-info"></i>
                                </div>
                                <div class="fs-2 fw-bold text-info">{{ $colisMois }}</div>
                                <div class="text-muted small mt-1">
                                    Depuis le {{ \Carbon\Carbon::now()->startOfMonth()->format('d/m/Y') }}
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Barre de progression du taux de réussite en VERT --}}
                    @php
                        $tauxReussite = $totalColis > 0 ? round(($colisLivres / $totalColis) * 100, 1) : 0;
                    @endphp
                    <div class="mt-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small">Taux de réussite</span>
                            <span class="fw-bold fs-5" style="color: #28a745;">
                                <i class="fas fa-check-circle me-1"></i>{{ $tauxReussite }}%
                            </span>
                        </div>
                        <div class="progress" style="height: 10px; background-color: rgba(40, 167, 69, 0.15); border-radius: 10px;">
                            <div class="progress-bar" role="progressbar"
                                 style="width: {{ $tauxReussite }}%; background: linear-gradient(90deg, #28a745 0%, #20c997 100%); border-radius: 10px; transition: width 0.8s ease;"
                                 aria-valuenow="{{ $tauxReussite }}" aria-valuemin="0" aria-valuemax="100">
                            </div>
                        </div>
                        <div class="text-muted small mt-2">
                            <i class="fas fa-info-circle me-1" style="color: #28a745;"></i>
                            {{ $colisLivres }} colis livrés sur {{ $totalColis }} traités
                        </div>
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

    .info-item {
        transition: all 0.2s ease;
        padding: 8px;
        border-radius: 8px;
    }

    .info-item:hover {
        background: rgba(255, 208, 120, 0.08);
    }

    .stat-card {
        transition: all 0.3s ease;
        height: 100%;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    }

    .progress {
        overflow: hidden;
        border-radius: 10px;
    }

    .progress-bar {
        transition: width 0.8s ease;
    }

    /* Animation de pulsation pour le taux de réussite */
    @keyframes pulseGreen {
        0% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.05);
        }
        100% {
            transform: scale(1);
        }
    }

    .fs-5.fw-bold.text-success {
        animation: pulseGreen 2s ease-in-out infinite;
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

    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem !important;
        }

        .stat-card {
            margin-bottom: 10px;
        }

        .fs-2 {
            font-size: 1.75rem !important;
        }

        .card-stats:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(255, 208, 120, 0.4), 0 1px 8px rgba(255, 208, 120, 0.2) !important;
        }

        .fs-5.fw-bold.text-success {
            animation: none;
        }
    }
</style>
@endpush
@endsection
