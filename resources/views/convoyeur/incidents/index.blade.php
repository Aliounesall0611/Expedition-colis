@extends('layouts.convoyeur')

@section('title', 'Mes incidents')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                            <i class="fas fa-exclamation-triangle fa-2x text-white"></i>
                        </div>
                        <div class="text-white">
                            <h1 class="h3 mb-1 fw-bold">Mes incidents signalés</h1>
                            <p class="mb-0 opacity-75">
                                <i class="fas fa-list me-1"></i>
                                Liste des incidents que vous avez signalés
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Cartes statistiques --}}
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #dc3545;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(220, 53, 69, 0.15);">
                            <i class="fas fa-exclamation-triangle fa-2x" style="color: #dc3545;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Total incidents</h6>
                    <h3 class="fw-bold mb-0" style="color: #dc3545;">{{ $incidents->total() }}</h3>
                    <small class="text-muted">Incidents signalés</small>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #ffc107;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(255, 193, 7, 0.15);">
                            <i class="fas fa-clock fa-2x" style="color: #ffc107;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">En attente</h6>
                    <h3 class="fw-bold mb-0" style="color: #ffc107;">{{ $incidentsEnAttente }}</h3>
                    <small class="text-muted">En attente de traitement</small>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #17a2b8;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(23, 162, 184, 0.15);">
                            <i class="fas fa-spinner fa-2x" style="color: #17a2b8;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">En traitement</h6>
                    <h3 class="fw-bold mb-0" style="color: #17a2b8;">{{ $incidentsTraites }}</h3>
                    <small class="text-muted">En cours de traitement</small>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #28a745;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(40, 167, 69, 0.15);">
                            <i class="fas fa-check-circle fa-2x" style="color: #28a745;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Résolus</h6>
                    <h3 class="fw-bold mb-0" style="color: #28a745;">{{ $incidentsResolus }}</h3>
                    <small class="text-muted">Incidents résolus</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Liste des incidents --}}
    @if($incidents->isEmpty())
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-shield-alt fa-4x mb-3" style="color: #28a745;"></i>
                        <h5 class="text-muted">Aucun incident signalé</h5>
                        <p class="text-muted mb-0">
                            Vous n'avez signalé aucun incident pour le moment.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pt-4">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <i class="fas fa-list me-2" style="color: #dc3545;"></i>
                                <span class="fw-semibold">Liste des incidents</span>
                            </div>
                            <div class="text-muted small">
                                Total : {{ $incidents->total() }} incident(s)
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="small text-uppercase">#</th>
                                        <th class="small text-uppercase">Feuille de route</th>
                                        <th class="small text-uppercase">Motif</th>
                                        <th class="small text-uppercase">Statut</th>
                                        <th class="small text-uppercase">Date de signalement</th>
                                        <th class="text-center small text-uppercase">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($incidents as $incident)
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
                                        <tr>
                                            <td class="fw-semibold">#{{ $incident->id }}</td>
                                            <td>
                                                <span class="badge" style="background: rgba(255, 208, 120, 0.15); color: #b8860b;">
                                                    {{ $incident->feuilleRoute->reference ?? 'N/A' }}
                                                </span>
                                            </td>
                                            <td>{{ Str::limit($incident->motif, 60) }}</td>
                                            <td>
                                                <span class="badge {{ $statutBadge }} px-2 py-1">
                                                    <i class="fas {{ $statutIcon }} me-1" style="font-size: 10px;"></i>
                                                    {{ $incident->statut }}
                                                </span>
                                            </td>
                                            <td>
                                                <i class="far fa-calendar-alt me-1" style="color: #ffd078;"></i>
                                                {{ $incident->created_at->format('d/m/Y H:i') }}
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('convoyeur.incidents.show', $incident) }}"
                                                   class="btn btn-sm btn-outline-secondary"
                                                   title="Voir les détails">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0 pt-0">
                        {{ $incidents->links() }}
                    </div>
                </div>
            </div>
        </div>
    @endif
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

    .table tbody tr {
        transition: background-color 0.2s;
    }

    .table tbody tr:hover {
        background-color: rgba(220, 53, 69, 0.05);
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
    }
</style>
@endsection
