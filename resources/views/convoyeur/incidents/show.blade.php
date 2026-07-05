@extends('layouts.convoyeur')

@section('title', 'Détail de l\'incident #' . $incident->id)

@section('content')
<div class="container-fluid px-4 py-4">

    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                                <i class="fas fa-exclamation-triangle fa-2x text-white"></i>
                            </div>
                            <div class="text-white">
                                <h1 class="h3 mb-1 fw-bold">Détail de l'incident</h1>
                                <p class="mb-0 opacity-75">
                                    <i class="fas fa-hashtag me-1"></i>
                                    #{{ $incident->id }} - {{ $incident->feuilleRoute->reference ?? 'N/A' }}
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('convoyeur.incidents.index') }}" class="btn btn-light">
                            <i class="fas fa-arrow-left me-1"></i> Retour
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">
                        <i class="fas fa-info-circle me-2" style="color: #dc3545;"></i>
                        Informations de l'incident
                    </h5>

                    <div class="row mb-3">
                        <div class="col-md-3 fw-semibold">Statut</div>
                        <div class="col-md-9">
                            @php
                                $statutBadge = match($incident->statut) {
                                    'EN_ATTENTE' => 'bg-warning',
                                    'TRAITE' => 'bg-info',
                                    'RESOLU' => 'bg-success',
                                    default => 'bg-secondary'
                                };
                                $statutIcon = match($incident->statut) {
                                    'EN_ATTENTE' => 'fa-clock',
                                    'TRAITE' => 'fa-spinner',
                                    'RESOLU' => 'fa-check-circle',
                                    default => 'fa-circle'
                                };
                            @endphp
                            <span class="badge {{ $statutBadge }} px-3 py-2">
                                <i class="fas {{ $statutIcon }} me-1"></i>
                                {{ $incident->statut }}
                            </span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3 fw-semibold">Date de signalement</div>
                        <div class="col-md-9">
                            {{ $incident->created_at->format('d/m/Y à H:i') }}
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3 fw-semibold">Motif</div>
                        <div class="col-md-9">
                            <div class="p-3 bg-light rounded">
                                {{ $incident->motif }}
                            </div>
                        </div>
                    </div>

                    @if($incident->statut !== 'EN_ATTENTE')
                        <div class="row mb-3">
                            <div class="col-md-3 fw-semibold">Date de traitement</div>
                            <div class="col-md-9">
                                {{ $incident->updated_at->format('d/m/Y à H:i') }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">
                        <i class="fas fa-truck me-2" style="color: #ffd078;"></i>
                        Feuille de route
                    </h5>

                    @if($incident->feuilleRoute)
                        <div class="mb-3">
                            <div class="fw-semibold">Référence</div>
                            <div class="badge" style="background: rgba(255, 208, 120, 0.15); color: #b8860b;">
                                {{ $incident->feuilleRoute->reference }}
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="fw-semibold">Bureau départ</div>
                            <div>{{ $incident->feuilleRoute->bureauDepart->nom ?? 'N/A' }}</div>
                        </div>

                        <div class="mb-3">
                            <div class="fw-semibold">Bureau arrivée</div>
                            <div>{{ $incident->feuilleRoute->bureauArrivee->nom ?? 'N/A' }}</div>
                        </div>

                        <div class="mb-3">
                            <div class="fw-semibold">Date</div>
                            <div>{{ $incident->feuilleRoute->date->format('d/m/Y') }}</div>
                        </div>

                        <a href="{{ route('convoyeur.feuilles.show', $incident->feuilleRoute) }}"
                           class="btn btn-outline-secondary w-100">
                            <i class="fas fa-eye me-1"></i> Voir la feuille
                        </a>
                    @else
                        <p class="text-muted">Aucune feuille associée</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border-radius: 12px !important;
    }

    .bg-light {
        background-color: #f8f9fa !important;
    }
</style>
@endsection
