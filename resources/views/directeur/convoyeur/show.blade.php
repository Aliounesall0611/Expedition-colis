@extends('layouts.directeur')

@section('title', 'Détails du convoyeur')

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
                                    <i class="fas fa-truck-moving fa-2x"></i>
                                </div>
                                <div>
                                    <h1 class="h3 mb-1 fw-bold">Détails du convoyeur</h1>
                                    <p class="mb-0 opacity-75">
                                        <i class="fas fa-user-tie me-1"></i>
                                        Convoyeur : <strong>{{ $convoyeur->user->prenom }} {{ $convoyeur->user->nom }}</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('directeur.convoyeurs.index') }}" class="btn btn-light">
                                <i class="fas fa-arrow-left me-2"></i>Retour
                            </a>
                            <a href="{{ route('directeur.convoyeurs.edit', $convoyeur) }}" class="btn btn-light" style="background: #ffd078; color: #2c1a0a;">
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
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    {{-- Avatar --}}
                    <div class="mb-3">
                        <div class="mx-auto rounded-circle d-flex align-items-center justify-content-center"
                             style="width: 100px; height: 100px; background: linear-gradient(135deg, #ffd078 0%, #ffc844 100%);">
                            <i class="fas fa-truck-moving fa-3x" style="color: #2c1a0a;"></i>
                        </div>
                    </div>

                    <h4 class="mb-1 fw-bold" style="color: #b8860b;">{{ $convoyeur->user->prenom }} {{ $convoyeur->user->nom }}</h4>

                    <p class="mb-2">
                        <span class="badge" style="background: rgba(255, 208, 120, 0.15); color: #b8860b;">
                            <i class="fas fa-id-card me-1"></i>Matricule : {{ $convoyeur->matricule }}
                        </span>
                    </p>

                    <p class="mb-3">
                        <i class="fas fa-envelope me-2" style="color: #ffd078;"></i>
                        <a href="mailto:{{ $convoyeur->user->email }}" class="text-decoration-none">{{ $convoyeur->user->email }}</a>
                    </p>

                    <hr>

                    <div class="text-start">
                        <h6 class="text-uppercase mb-3" style="color: #b8860b;">
                            <i class="fas fa-info-circle me-2"></i>Informations
                        </h6>

                        <div class="info-item mb-3">
                            <div class="d-flex align-items-center mb-1">
                                <i class="fas fa-id-card me-2" style="color: #ffd078; width: 20px;"></i>
                                <span class="text-muted small">Numéro de permis</span>
                            </div>
                            <p class="fw-semibold mb-0 ps-3">
                                <i class="fas fa-address-card me-1"></i>{{ $convoyeur->num_permis }}
                            </p>
                        </div>

                        <div class="info-item mb-3">
                            <div class="d-flex align-items-center mb-1">
                                <i class="fas fa-calendar-alt me-2" style="color: #ffd078; width: 20px;"></i>
                                <span class="text-muted small">Date d'expiration du permis</span>
                            </div>
                            <p class="fw-semibold mb-0 ps-3">
                                @php
                                    $expiration = \Carbon\Carbon::parse($convoyeur->exp_permis);
                                    $estExpire = $expiration->isPast();
                                    $estProche = $expiration->diffInDays(now()) <= 30 && !$estExpire;
                                @endphp
                                @if($estExpire)
                                    <span class="badge bg-danger">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $expiration->format('d/m/Y') }}
                                    </span>
                                    <span class="text-muted ms-1">(Expiré)</span>
                                @elseif($estProche)
                                    <span class="badge bg-warning text-dark">
                                        <i class="fas fa-clock me-1"></i>{{ $expiration->format('d/m/Y') }}
                                    </span>
                                    <span class="text-muted ms-1">(Expire bientôt)</span>
                                @else
                                    <span class="badge bg-success">
                                        <i class="fas fa-check-circle me-1"></i>{{ $expiration->format('d/m/Y') }}
                                    </span>
                                @endif
                            </p>
                        </div>

                        <div class="info-item mb-3">
                            <div class="d-flex align-items-center mb-1">
                                <i class="fas fa-calendar-plus me-2" style="color: #ffd078; width: 20px;"></i>
                                <span class="text-muted small">Membre depuis</span>
                            </div>
                            <p class="fw-semibold mb-0 ps-3">
                                {{ $convoyeur->created_at ? $convoyeur->created_at->format('d/m/Y') : '-' }}
                            </p>
                        </div>

                        <div class="info-item">
                            <div class="d-flex align-items-center mb-1">
                                <i class="fas fa-user-clock me-2" style="color: #ffd078; width: 20px;"></i>
                                <span class="text-muted small">Dernière mise à jour</span>
                            </div>
                            <p class="fw-semibold mb-0 ps-3">
                                {{ $convoyeur->updated_at ? $convoyeur->updated_at->format('d/m/Y H:i') : '-' }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 pb-4">
                    <hr>
                    <div class="text-center">
                        <small class="text-muted">
                            <i class="fas fa-shield-alt me-1" style="color: #ffd078;"></i>
                            Statut : Actif
                        </small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Colonne droite : infos véhicule et activités --}}
        <div class="col-lg-8">
            {{-- Véhicule principal --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 42px; height: 42px; background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-car-side fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #b8860b;">Véhicule principal</h5>
                            <small class="text-muted">Informations sur le type de véhicule et l'immatriculation</small>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="info-card p-3 rounded" style="background: rgba(255, 208, 120, 0.05);">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-truck me-2" style="color: #ffd078;"></i>
                                    <span class="text-muted small">Type de véhicule</span>
                                </div>
                                <p class="fw-semibold mb-0">
                                    <span class="badge" style="background: rgba(23, 162, 184, 0.15); color: #17a2b8;">
                                        <i class="fas fa-car me-1"></i>{{ $convoyeur->typeVehicule }}
                                    </span>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-card p-3 rounded" style="background: rgba(255, 208, 120, 0.05);">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-plate me-2" style="color: #ffd078;"></i>
                                    <span class="text-muted small">Immatriculation</span>
                                </div>
                                <p class="fw-semibold mb-0">
                                    <span class="badge bg-secondary">
                                        <i class="fas fa-car-side me-1"></i>{{ $convoyeur->immatriculation }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Activité du convoyeur --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 42px; height: 42px; background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-chart-line fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #b8860b;">Activité du convoyeur</h5>
                            <small class="text-muted">Feuilles de route assignées et statut</small>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        {{-- Total feuilles de route --}}
                        <div class="col-md-6">
                            <div class="stat-card p-3 rounded" style="background: rgba(255, 208, 120, 0.05); border: 1px solid rgba(255, 208, 120, 0.15);">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted small">Feuilles de route</span>
                                    <i class="fas fa-route fa-2x" style="color: #ffd078;"></i>
                                </div>
                                <div class="fs-2 fw-bold" style="color: #b8860b;">{{ $totalFeuilles }}</div>
                                <div class="text-muted small mt-1">
                                    Nombre total de feuilles de route assignées à ce convoyeur
                                </div>
                            </div>
                        </div>

                        {{-- Feuilles en cours --}}
                        <div class="col-md-6">
                            <div class="stat-card p-3 rounded" style="background: rgba(23, 162, 184, 0.05); border: 1px solid rgba(23, 162, 184, 0.15);">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted small">En cours</span>
                                    <i class="fas fa-truck-moving fa-2x text-info"></i>
                                </div>
                                <div class="fs-2 fw-bold text-info">{{ $feuillesEnCours }}</div>
                                <div class="text-muted small mt-1">
                                    Feuilles de route actuellement actives / en circulation
                                </div>
                            </div>
                        </div>

                        {{-- Feuilles terminées --}}
                        <div class="col-md-6">
                            <div class="stat-card p-3 rounded" style="background: rgba(40, 167, 69, 0.05); border: 1px solid rgba(40, 167, 69, 0.15);">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted small">Terminées</span>
                                    <i class="fas fa-check-circle fa-2x text-success"></i>
                                </div>
                                <div class="fs-2 fw-bold text-success">{{ $feuillesTerminees }}</div>
                                <div class="text-muted small mt-1">
                                    Feuilles de route clôturées avec succès
                                </div>
                            </div>
                        </div>

                        {{-- Feuilles de ce mois-ci --}}
                        <div class="col-md-6">
                            <div class="stat-card p-3 rounded" style="background: rgba(255, 193, 7, 0.05); border: 1px solid rgba(255, 193, 7, 0.15);">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted small">Ce mois-ci</span>
                                    <i class="fas fa-calendar-alt fa-2x text-warning"></i>
                                </div>
                                <div class="fs-2 fw-bold text-warning">{{ $feuillesMois }}</div>
                                <div class="text-muted small mt-1">
                                    Depuis le {{ \Carbon\Carbon::now()->startOfMonth()->format('d/m/Y') }}
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Barre de progression du taux d'activité --}}
                    @php
                        $tauxActivite = $totalFeuilles > 0 ? round(($feuillesTerminees / $totalFeuilles) * 100, 1) : 0;
                    @endphp
                    <div class="mt-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small">Taux de complétion</span>
                            <span class="fw-semibold" style="color: #b8860b;">{{ $tauxActivite }}%</span>
                        </div>
                        <div class="progress" style="height: 8px; background-color: rgba(255, 208, 120, 0.2); border-radius: 10px;">
                            <div class="progress-bar" role="progressbar"
                                 style="width: {{ $tauxActivite }}%; background: linear-gradient(90deg, #ffd078 0%, #ffc844 100%); border-radius: 10px;"
                                 aria-valuenow="{{ $tauxActivite }}" aria-valuemin="0" aria-valuemax="100">
                            </div>
                        </div>
                        <div class="text-muted small mt-1">
                            {{ $feuillesTerminees }} feuilles terminées sur {{ $totalFeuilles }} au total
                        </div>
                    </div>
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

    .info-item {
        transition: all 0.2s ease;
        padding: 8px;
        border-radius: 8px;
    }

    .info-item:hover {
        background: rgba(255, 208, 120, 0.05);
    }

    .info-card {
        transition: all 0.2s ease;
        height: 100%;
    }

    .info-card:hover {
        background: rgba(255, 208, 120, 0.12) !important;
        transform: translateX(5px);
    }

    .stat-card {
        transition: all 0.3s ease;
        height: 100%;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .progress {
        overflow: hidden;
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
    }
</style>
@endsection
