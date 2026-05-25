@extends('layouts.convoyeur')

@section('title','Tableau de bord Convoyeur')

@section('content')
<div class="px-4 container-fluid">

    <div class="mt-4 mb-3 d-flex justify-content-between align-items-center">
        <div>
            <h1 class="mb-1 h3">Tableau de bord convoyeur</h1>
            <p class="mb-0 text-muted small">
                Vue d’ensemble de tes feuilles de route planifiées et en cours.
            </p>
        </div>
    </div>

    {{-- Cartes de synthèse --}}
    <div class="mb-4 row g-3">
        <div class="col-md-3">
            <div class="border shadow card border-light order-card bg-c-blue h-100">
                <div class="py-3 card-body d-flex align-items-center">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                         style="width: 40px; height: 40px; background: rgba(52, 152, 219, 0.12);">
                        <i class="text-white fas fa-road"></i>
                    </div>
                    <div>
                        <div class="text-white small">Feuilles du jour</div>
                        <div class="fs-4 fw-bold">{{ $stats['feuillesJour'] ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="border shadow border-light order-card bg-c-green card h-100">
                <div class="py-3 card-body d-flex align-items-center">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                         style="width: 40px; height: 40px; background: rgba(241, 196, 15, 0.12);">
                        <i class="text-white fas fa-calendar-check"></i>
                    </div>
                    <div>
                        <div class="text-white small">Planifiées</div>
                        <div class="fs-4 fw-bold">{{ $stats['feuillesPlanifiees'] ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="border shadow border-light order-card bg-c-yellow card h-100">
                <div class="py-3 card-body d-flex align-items-center">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                         style="width: 40px; height: 40px; background: rgba(46, 204, 113, 0.12);">
                        <i class="text-white fas fa-truck-moving"></i>
                    </div>
                    <div>
                        <div class="text-white small">En cours</div>
                        <div class="fs-4 fw-bold">{{ $stats['feuillesEnCours'] ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="border shadow border-light order-card bg-c-pink card h-100">
                <div class="py-3 card-body d-flex align-items-center">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                         style="width: 40px; height: 40px; background: rgba(39, 174, 96, 0.12);">
                        <i class="text-white fas fa-check-circle"></i>
                    </div>
                    <div>
                        <div class="text-white small">Feuilles terminées</div>
                        <div class="fs-4 fw-bold">{{ $stats['feuillesTerminees'] ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Feuilles de route du jour --}}
    <div class="mb-4 border-0 shadow card">
        <div class="pb-0 bg-white border-0 card-header">
            <div class="d-flex align-items-center">
                <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                     style="width: 38px; height: 38px; background: rgba(0, 0, 0, 0.04);">
                    <i class="fas fa-route text-primary"></i>
                </div>
                <div>
                    <h2 class="mb-0 h6">Feuilles de route du jour</h2>
                    <small class="text-muted">
                        Liste des trajets prévus ou en cours pour aujourd’hui.
                    </small>
                </div>
            </div>
        </div>
        <div class="mt-3 card-body">
            @if($feuillesDuJour->isEmpty())
                <p class="mb-0 text-muted small">
                    Aucune feuille de route prévue pour aujourd’hui.
                </p>
            @else
                <div class="table-responsive">
                    <table class="table mb-0 align-middle table-sm table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Départ</th>
                                <th>Arrivée</th>
                                <th>Contenu</th>
                                <th>État</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($feuillesDuJour as $feuille)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ \Carbon\Carbon::parse($feuille->date)->format('d/m/Y') }}</td>
                                    <td>{{ $feuille->bureau_exp ?? $feuille->bureau_depart_id }}</td>
                                    <td>{{ $feuille->bureau_dest ?? $feuille->bureau_arrivee_id }}</td>
                                    <td>{{ $feuille->contenu }}</td>
                                    <td>
                                        @if($feuille->etat === 'EN_COURS')
                                            <span class="border badge bg-warning-subtle text-warning border-warning-subtle">
                                                <i class="fas fa-clock me-1"></i> En cours
                                            </span>
                                        @elseif($feuille->etat === 'TERMINER')
                                            <span class="border badge bg-success-subtle text-success border-success-subtle">
                                                <i class="fas fa-check-circle me-1"></i> Terminée
                                            </span>
                                        @else
                                            <span class="border badge bg-secondary-subtle text-secondary border-secondary-subtle">
                                                <i class="fas fa-calendar-alt me-1"></i> Planifiée
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('convoyeur.feuilles.show', $feuille) }}"
                                           class="btn btn-sm btn-outline-primary"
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

@push('styles')
<style>
    .order-card {
        color: #fff;
        border: none;
        border-radius: 0.5rem;
        box-shadow: 0 1px 3px rgba(4, 26, 55, 0.2);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .order-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(4, 26, 55, 0.25);
    }

    .bg-c-blue {
        background: linear-gradient(45deg, #4099ff, #73b4ff);
    }

    .bg-c-green {
        background: linear-gradient(45deg, #2ed8b6, #59e0c5);
    }

    .bg-c-yellow {
        background: linear-gradient(45deg, #FFB64D, #ffcb80);
    }

    .bg-c-pink {
        background: linear-gradient(45deg, #FF5370, #ff869a);
    }
</style>
@endpush
@endsection
