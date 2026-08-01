@php
    use Illuminate\Support\Str;
@endphp
@extends('layouts.convoyeur')

@section('title', 'Tableau de bord Convoyeur')

@section('content')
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
                            <h1 class="h3 mb-1 fw-bold">Tableau de bord convoyeur</h1>
                            <p class="mb-0 opacity-75">
                                <i class="fas fa-truck-moving me-1"></i>
                                Vue d'ensemble de tes feuilles de route planifiées et en cours
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Cartes de synthèse --}}
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 card-stats" style="border-top: 4px solid #ffd078; transition: all 0.3s ease;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-road fa-2x" style="color: #ffd078;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Feuilles du jour</h6>
                    <h3 class="fw-bold mb-0" style="color: #b8860b;">{{ $stats['feuillesJour'] ?? 0 }}</h3>
                    <small class="text-muted">Trajets prévus aujourd'hui</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 card-stats" style="border-top: 4px solid #17a2b8; transition: all 0.3s ease;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(23, 162, 184, 0.15);">
                            <i class="fas fa-calendar-check fa-2x" style="color: #17a2b8;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Planifiées</h6>
                    <h3 class="fw-bold mb-0" style="color: #17a2b8;">{{ $stats['feuillesPlanifiees'] ?? 0 }}</h3>
                    <small class="text-muted">Feuilles en attente</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 card-stats" style="border-top: 4px solid #ffc107; transition: all 0.3s ease;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(255, 193, 7, 0.15);">
                            <i class="fas fa-truck-moving fa-2x" style="color: #ffc107;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">En cours</h6>
                    <h3 class="fw-bold mb-0" style="color: #ffc107;">{{ $stats['feuillesEnCours'] ?? 0 }}</h3>
                    <small class="text-muted">Trajets en cours</small>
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
                    <h6 class="text-muted text-uppercase small mb-2">Terminées</h6>
                    <h3 class="fw-bold mb-0" style="color: #28a745;">{{ $stats['feuillesTerminees'] ?? 0 }}</h3>
                    <small class="text-muted">Trajets complétés</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Feuilles de route du jour --}}
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm card-stats" style="transition: all 0.3s ease;">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 42px; height: 42px; background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-route fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #b8860b;">Feuilles de route du jour</h5>
                            <small class="text-muted">Liste des trajets prévus ou en cours pour aujourd'hui</small>
                        </div>
                    </div>
                </div>

                <div class="card-body p-0">
                    @if($feuillesDuJour->isEmpty())
                        <div class="text-center py-5">
                            <i class="fas fa-calendar-day fa-3x mb-2" style="color: #ffd078;"></i>
                            <p class="text-muted mb-0">Aucune feuille de route prévue pour aujourd'hui.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="small text-uppercase" style="width: 50px;">#</th>
                                        <th class="small text-uppercase">Date</th>
                                        <th class="small text-uppercase">Départ</th>
                                        <th class="small text-uppercase">Arrivée</th>
                                        <th class="small text-uppercase">Contenu</th>
                                        <th class="small text-uppercase">État</th>
                                        <th class="text-center small text-uppercase">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($feuillesDuJour as $feuille)
                                        @php
                                            $etat = $feuille->etat;
                                            $badgeClass = match($etat) {
                                                'PANIFIER' => 'bg-warning',
                                                'EN_COURS' => 'bg-info',
                                                'TERMINER' => 'bg-success',
                                                default => 'bg-secondary'
                                            };
                                            $badgeIcon = match($etat) {
                                                'PANIFIER' => 'fa-calendar-alt',
                                                'EN_COURS' => 'fa-truck-moving',
                                                'TERMINER' => 'fa-check-circle',
                                                default => 'fa-circle'
                                            };
                                            $etatLabel = match($etat) {
                                                'PANIFIER' => 'Planifiée',
                                                'EN_COURS' => 'En cours',
                                                'TERMINER' => 'Terminée',
                                                default => $etat
                                            };
                                        @endphp
                                        <tr>
                                            <td class="fw-semibold text-muted small">{{ $loop->iteration }}</td>
                                            <td class="small">
                                                <i class="far fa-calendar-alt me-1" style="color: #ffd078;"></i>
                                                {{ \Carbon\Carbon::parse($feuille->date)->format('d/m/Y') }}
                                            </td>
                                            <td>
                                                <i class="fas fa-map-marker-alt me-1" style="color: #ffd078;"></i>
                                                {{ $feuille->bureauDepart->nom ?? $feuille->bureau_exp ?? '-' }}
                                            </td>
                                            <td>
                                                <i class="fas fa-flag-checkered me-1" style="color: #ffd078;"></i>
                                                {{ $feuille->bureauArrivee->nom ?? $feuille->bureau_dest ?? '-' }}
                                            </td>
                                            <td class="small text-truncate" style="max-width: 200px;">
                                                <i class="fas fa-file-alt me-1" style="color: #ffd078;"></i>
                                                {{ Str::limit($feuille->contenu, 40) }}
                                            </td>
                                            <td>
                                                <span class="badge {{ $badgeClass }} px-2 py-1">
                                                    <i class="fas {{ $badgeIcon }} me-1" style="font-size: 10px;"></i>
                                                    {{ $etatLabel }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('convoyeur.feuilles.show', $feuille) }}"
                                                   class="btn btn-sm"
                                                   style="background: #ffd078; color: #2c1a0a;"
                                                   title="Voir la feuille">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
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

        .table {
            font-size: 12px;
        }

        .badge {
            font-size: 10px;
        }

        .btn-sm {
            padding: 4px 8px;
        }

        .card-stats:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(255, 208, 120, 0.4), 0 1px 8px rgba(255, 208, 120, 0.2) !important;
        }
    }
</style>
@endsection
