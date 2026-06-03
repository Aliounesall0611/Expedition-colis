@extends('layouts.directeur')

@section('title', 'Détails zone tarifaire')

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
                                    <i class="fas fa-map-marked-alt fa-2x"></i>
                                </div>
                                <div>
                                    <h1 class="h3 mb-1 fw-bold">Zone tarifaire : {{ $tarif_zone->nomZone }}</h1>
                                    <p class="mb-0 opacity-75">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Visualise les informations de la zone et les règles tarifaires associées
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('directeur.tarifs.index') }}" class="btn btn-light">
                                <i class="fas fa-arrow-left me-2"></i>Retour
                            </a>
                            <a href="{{ route('directeur.tarifs.edit', ['tarif_zone' => $tarif_zone->id]) }}"
                               class="btn btn-light" style="background: #ffd078; color: #2c1a0a;">
                                <i class="fas fa-edit me-2"></i>Modifier
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">

        {{-- Carte infos principales --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 42px; height: 42px; background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-info-circle fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #b8860b;">Informations générales</h5>
                            <small class="text-muted">Détails d'identification de la zone tarifaire</small>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="info-item mb-3">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-tag me-2" style="color: #ffd078; width: 20px;"></i>
                            <span class="text-muted small">Nom de la zone</span>
                        </div>
                        <p class="fw-semibold mb-0 ps-3">{{ $tarif_zone->nomZone }}</p>
                    </div>

                    <div class="info-item mb-3">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-align-left me-2" style="color: #ffd078; width: 20px;"></i>
                            <span class="text-muted small">Description</span>
                        </div>
                        <p class="mb-0 ps-3">
                            @if($tarif_zone->description)
                                {{ $tarif_zone->description }}
                            @else
                                <span class="text-muted fst-italic">Aucune description renseignée</span>
                            @endif
                        </p>
                    </div>

                    <div class="info-item mb-3">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-hashtag me-2" style="color: #ffd078; width: 20px;"></i>
                            <span class="text-muted small">Identifiant</span>
                        </div>
                        <p class="fw-semibold mb-0 ps-3">#{{ $tarif_zone->id }}</p>
                    </div>

                    <div class="info-item">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-calendar-plus me-2" style="color: #ffd078; width: 20px;"></i>
                            <span class="text-muted small">Créée le</span>
                        </div>
                        <p class="fw-semibold mb-0 ps-3">
                            {{ $tarif_zone->created_at ? $tarif_zone->created_at->format('d/m/Y H:i') : '-' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Carte statistiques règles --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                                 style="width: 42px; height: 42px; background: rgba(40, 167, 69, 0.15);">
                                <i class="fas fa-balance-scale fa-2x" style="color: #28a745;"></i>
                            </div>
                            <div>
                                <h5 class="mb-0" style="color: #b8860b;">Résumé des règles tarifaires</h5>
                                <small class="text-muted">Vue globale sur la couverture poids / prix de la zone</small>
                            </div>
                        </div>
                        <a href="{{ route('directeur.tarifs.regles.create', ['tarif_zone' => $tarif_zone->id]) }}"
                           class="btn btn-sm" style="background: #28a745; color: white;">
                            <i class="fas fa-plus-circle me-1"></i>Ajouter une règle
                        </a>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        {{-- Nombre de règles --}}
                        <div class="col-md-4">
                            <div class="stat-card p-3 rounded text-center" style="background: rgba(255, 208, 120, 0.05); border: 1px solid rgba(255, 208, 120, 0.15);">
                                <div class="mb-2">
                                    <i class="fas fa-list-ol fa-2x" style="color: #ffd078;"></i>
                                </div>
                                <div class="text-muted small mb-1">Nombre de règles</div>
                                <div class="fs-2 fw-bold" style="color: #b8860b;">{{ $nombreRegles }}</div>
                                <div class="text-muted small">Règles de tarification définies</div>
                            </div>
                        </div>

                        {{-- Plage de poids --}}
                        <div class="col-md-4">
                            <div class="stat-card p-3 rounded text-center" style="background: rgba(23, 162, 184, 0.05); border: 1px solid rgba(23, 162, 184, 0.15);">
                                <div class="mb-2">
                                    <i class="fas fa-weight-hanging fa-2x text-info"></i>
                                </div>
                                <div class="text-muted small mb-1">Plage de poids</div>
                                @if($nombreRegles > 0)
                                    <div class="fw-bold" style="color: #17a2b8;">
                                        {{ $poidsMin }} kg – {{ $poidsMax }} kg
                                    </div>
                                    <div class="text-muted small mt-1">Couverture globale</div>
                                @else
                                    <div class="text-muted small fst-italic">Aucune règle définie</div>
                                @endif
                            </div>
                        </div>

                        {{-- Plage de prix --}}
                        <div class="col-md-4">
                            <div class="stat-card p-3 rounded text-center" style="background: rgba(255, 193, 7, 0.05); border: 1px solid rgba(255, 193, 7, 0.15);">
                                <div class="mb-2">
                                    <i class="fas fa-money-bill-wave fa-2x text-warning"></i>
                                </div>
                                <div class="text-muted small mb-1">Plage de prix</div>
                                @if($nombreRegles > 0)
                                    <div class="fw-bold" style="color: #ffc107;">
                                        {{ number_format($prixMin, 0, ',', ' ') }} – {{ number_format($prixMax, 0, ',', ' ') }} FCFA
                                    </div>
                                    <div class="text-muted small mt-1">Tarifs min et max</div>
                                @else
                                    <div class="text-muted small fst-italic">Aucune règle définie</div>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if($nombreRegles === 0)
                        <div class="mt-4 alert" style="background: rgba(255, 208, 120, 0.1); border: none; border-radius: 10px;">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-info-circle fa-2x me-3" style="color: #ffd078;"></i>
                                <div class="small">
                                    <strong class="d-block mb-1">Aucune règle configurée</strong>
                                    Aucune règle n'est encore configurée pour cette zone.
                                    Clique sur <strong>"Ajouter une règle"</strong> pour commencer.
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Tableau des règles tarifaires --}}
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 42px; height: 42px; background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-list-ul fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #b8860b;">Règles tarifaires de la zone</h5>
                            <small class="text-muted">Détail des tranches de poids et des prix appliqués</small>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($tarif_zone->regles->isEmpty())
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-3x mb-2" style="color: #ffd078;"></i>
                            <p class="text-muted mb-0">Aucune règle tarifaire définie pour cette zone pour le moment.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="small text-uppercase" style="width: 60px;">#</th>
                                        <th class="small text-uppercase">Poids min (kg)</th>
                                        <th class="small text-uppercase">Poids max (kg)</th>
                                        <th class="small text-uppercase">Prix (FCFA)</th>
                                        <th class="text-center small text-uppercase" style="width: 100px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($tarif_zone->regles as $regle)
                                        <tr>
                                            <td class="fw-semibold">
                                                <i class="fas fa-hashtag me-1" style="color: #ffd078;"></i>{{ $regle->id }}
                                            </td>
                                            <td>
                                                <span class="badge" style="background: rgba(255, 208, 120, 0.15); color: #b8860b;">
                                                    {{ $regle->poidsMin }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge" style="background: rgba(255, 208, 120, 0.15); color: #b8860b;">
                                                    {{ $regle->poidsMax }}
                                                </span>
                                            </td>
                                            <td class="fw-semibold" style="color: #b8860b;">
                                                {{ number_format($regle->prix, 0, ',', ' ') }} FCFA
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('directeur.regles.edit', $regle->id) }}"
                                                       class="btn btn-sm btn-outline-primary"
                                                       title="Modifier la règle">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('directeur.regles.destroy', $regle->id) }}"
                                                          method="POST"
                                                          class="d-inline"
                                                          onsubmit="return confirm('⚠️ Supprimer cette règle tarifaire ? Cette action est irréversible.');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-outline-danger" type="submit" title="Supprimer">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </form>
                                                </div>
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

    .stat-card {
        transition: all 0.3s ease;
        height: 100%;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .table tbody tr {
        transition: background-color 0.2s;
    }

    .table tbody tr:hover {
        background-color: rgba(255, 208, 120, 0.05);
    }

    .btn-group .btn {
        margin: 0 2px;
        border-radius: 6px;
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem !important;
        }

        .stat-card {
            margin-bottom: 10px;
        }

        .btn-group {
            flex-direction: column;
            gap: 5px;
        }

        .btn-group .btn {
            margin: 0;
        }
    }
</style>
@endsection
