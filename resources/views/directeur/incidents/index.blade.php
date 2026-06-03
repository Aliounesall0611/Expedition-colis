@extends('layouts.directeur')

@section('title', 'Gestion des incidents')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="text-white">
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <div class="bg-white bg-opacity-25 rounded-circle p-2">
                                    <i class="fas fa-exclamation-triangle fa-2x"></i>
                                </div>
                                <div>
                                    <h1 class="h3 mb-1 fw-bold">Gestion des incidents</h1>
                                    <p class="mb-0 opacity-75">
                                        Liste des incidents signalés par les convoyeurs
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('directeur.incidents.export', request()->query()) }}" class="btn btn-light">
                                <i class="fas fa-download me-2"></i>Exporter
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Cartes statistiques avec liens de filtrage --}}
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <a href="{{ route('directeur.incidents.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #ffd078; cursor: pointer;">
                    <div class="card-body">
                        <h6 class="text-muted text-uppercase small mb-2">Total incidents</h6>
                        <h3 class="fw-bold mb-0" style="color: #b8860b;">{{ $stats['total'] }}</h3>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('directeur.incidents.index', ['statut' => 'EN_ATTENTE']) }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #ffc107; cursor: pointer;">
                    <div class="card-body">
                        <h6 class="text-muted text-uppercase small mb-2">En attente</h6>
                        <h3 class="fw-bold mb-0 text-warning">{{ $stats['en_attente'] }}</h3>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('directeur.incidents.index', ['statut' => 'EN_TRAITEMENT']) }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #17a2b8; cursor: pointer;">
                    <div class="card-body">
                        <h6 class="text-muted text-uppercase small mb-2">En traitement</h6>
                        <h3 class="fw-bold mb-0 text-info">{{ $stats['en_traitement'] }}</h3>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('directeur.incidents.index', ['statut' => 'RESOLU']) }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #28a745; cursor: pointer;">
                    <div class="card-body">
                        <h6 class="text-muted text-uppercase small mb-2">Résolus</h6>
                        <h3 class="fw-bold mb-0 text-success">{{ $stats['resolus'] }}</h3>
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- Filtres --}}
    <div class="row mb-4">
        <div class="col-12">
            <form method="GET" action="{{ route('directeur.incidents.index') }}" class="card border-0 shadow-sm">
                <div class="card-body py-3">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label small">Statut</label>
                            <select name="statut" class="form-select form-select-sm">
                                <option value="all" {{ request('statut') == 'all' ? 'selected' : '' }}>Tous</option>
                                <option value="EN_ATTENTE" {{ request('statut') == 'EN_ATTENTE' ? 'selected' : '' }}>En attente</option>
                                <option value="EN_TRAITEMENT" {{ request('statut') == 'EN_TRAITEMENT' ? 'selected' : '' }}>En traitement</option>
                                <option value="RESOLU" {{ request('statut') == 'RESOLU' ? 'selected' : '' }}>Résolu</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small">Période</label>
                            <select name="date_range" class="form-select form-select-sm">
                                <option value="all" {{ request('date_range') == 'all' ? 'selected' : '' }}>Toutes</option>
                                <option value="today" {{ request('date_range') == 'today' ? 'selected' : '' }}>Aujourd'hui</option>
                                <option value="week" {{ request('date_range') == 'week' ? 'selected' : '' }}>Cette semaine</option>
                                <option value="month" {{ request('date_range') == 'month' ? 'selected' : '' }}>Ce mois</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-sm" style="background: #ffd078; color: #2c1a0a;">
                                <i class="fas fa-filter me-1"></i>Filtrer
                            </button>
                            <a href="{{ route('directeur.incidents.index') }}" class="btn btn-sm btn-outline-secondary ms-2">
                                <i class="fas fa-undo me-1"></i>Réinitialiser
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Liste des incidents --}}
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Feuille</th>
                                    <th>Convoyeur</th>
                                    <th>Motif</th>
                                    <th>Statut</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($incidents as $incident)
                                <tr>
                                    <td class="small">
                                        {{ $incident->date_signalement?->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="fw-semibold">
                                        <i class="fas fa-road me-1" style="color: #ffd078;"></i>
                                        {{ $incident->feuilleRoute?->reference ?? '-' }}
                                    </td>
                                    <td>
                                        <i class="fas fa-user me-1" style="color: #ffd078;"></i>
                                        {{ $incident->convoyeur?->user?->prenom ?? '' }}
                                        {{ $incident->convoyeur?->user?->nom ?? '-' }}
                                    </td>
                                    <td class="small text-truncate" style="max-width: 250px;">
                                        <i class="fas fa-comment me-1" style="color: #ffd078;"></i>
                                        {{ Str::limit($incident->motif, 50) }}
                                    </td>
                                    <td>
                                        @if($incident->statut === 'EN_ATTENTE')
                                            <span class="badge bg-warning">
                                                <i class="fas fa-clock me-1"></i>En attente
                                            </span>
                                        @elseif($incident->statut === 'EN_TRAITEMENT')
                                            <span class="badge bg-info">
                                                <i class="fas fa-spinner fa-spin me-1"></i>En traitement
                                            </span>
                                        @else
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle me-1"></i>Résolu
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('directeur.incidents.show', $incident) }}"
                                           class="btn btn-sm" style="background: #ffd078; color: #2c1a0a;">
                                            <i class="fas fa-eye me-1"></i>Voir
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="fas fa-check-circle fa-3x mb-2" style="color: #28a745;"></i>
                                        <p class="text-muted mb-0">Aucun incident à afficher</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($incidents->hasPages())
                <div class="card-footer bg-white">
                    <div class="d-flex justify-content-end">
                        {{ $incidents->links() }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    .card a {
        transition: transform 0.2s ease;
    }
    .card a:hover {
        transform: translateY(-2px);
    }
    .table tbody tr {
        transition: background-color 0.2s;
    }
    .table tbody tr:hover {
        background-color: rgba(255, 208, 120, 0.05);
    }
</style>
@endsection
