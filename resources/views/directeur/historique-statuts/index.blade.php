@extends('layouts.directeur')

@section('title', 'Liste des colis')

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
                                    <i class="fas fa-boxes fa-2x"></i>
                                </div>
                                <div>
                                    <h1 class="h3 mb-1 fw-bold">Liste des colis</h1>
                                    <p class="mb-0 opacity-75">
                                        <i class="fas fa-tags me-1"></i>
                                        Vue d'ensemble de tous les colis et de leur statut actuel
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <span class="badge bg-white text-dark px-3 py-2">
                                <i class="fas fa-box me-2"></i>
                                Total : {{ $colis->total() }} colis
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Message succès --}}
    @if(session('success'))
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle fa-2x me-3"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
    @endif

    {{-- Cartes statistiques --}}
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #ffd078;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-boxes fa-2x" style="color: #ffd078;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Total colis</h6>
                    <h3 class="fw-bold mb-0" style="color: #b8860b;">{{ number_format($stats['total_colis']) }}</h3>
                    <small class="text-muted">Colis enregistrés</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #28a745;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(40, 167, 69, 0.15);">
                            <i class="fas fa-calendar-day fa-2x" style="color: #28a745;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Créés aujourd'hui</h6>
                    <h3 class="fw-bold mb-0" style="color: #28a745;">{{ number_format($stats['colis_aujourdhui']) }}</h3>
                    <small class="text-muted">Colis du jour</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #17a2b8;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(23, 162, 184, 0.15);">
                            <i class="fas fa-history fa-2x" style="color: #17a2b8;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Changements de statut</h6>
                    <h3 class="fw-bold mb-0" style="color: #17a2b8;">{{ number_format($stats['total_historiques']) }}</h3>
                    <small class="text-muted">Évolutions enregistrées</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #ffc107;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(255, 193, 7, 0.15);">
                            <i class="fas fa-tags fa-2x" style="color: #ffc107;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Statuts distincts</h6>
                    <h3 class="fw-bold mb-0" style="color: #ffc107;">{{ number_format($stats['par_statut']->count()) }}</h3>
                    <small class="text-muted">Types de statuts</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Barre de recherche et filtres --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body py-3">
                    <form method="GET" action="{{ route('directeur.historique-statuts.index') }}" class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="d-flex flex-wrap gap-2">
                            <div class="input-group input-group-sm" style="width: 250px;">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" name="reference" class="form-control border-start-0"
                                       placeholder="Référence colis..." value="{{ request('reference') }}">
                            </div>
                            <select name="statut" class="form-select form-select-sm" style="width: auto;">
                                <option value="">Tous les statuts</option>
                                @foreach($statuts as $statut)
                                    <option value="{{ $statut }}" {{ request('statut') == $statut ? 'selected' : '' }}>
                                        {{ $statut }}
                                    </option>
                                @endforeach
                            </select>
                            <select name="bureau_id" class="form-select form-select-sm" style="width: auto;">
                                <option value="">Tous les bureaux</option>
                                @foreach($bureaux as $bureau)
                                    <option value="{{ $bureau->id }}" {{ request('bureau_id') == $bureau->id ? 'selected' : '' }}>
                                        {{ $bureau->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-sm" style="background: #ffd078; color: #2c1a0a;">
                                <i class="fas fa-filter me-1"></i>Filtrer
                            </button>
                            <a href="{{ route('directeur.historique-statuts.index') }}" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-undo"></i>
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Tableau des colis --}}
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="small text-uppercase">Référence</th>
                                    <th class="small text-uppercase">Bureau origine</th>
                                    <th class="small text-uppercase">Agent</th>
                                    <th class="small text-uppercase">Date création</th>
                                    <th class="small text-uppercase">Statut actuel</th>
                                    <th class="text-end small text-uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($colis as $item)
                                    <tr>
                                        <td class="fw-semibold">
                                            <i class="fas fa-box me-2" style="color: #ffd078;"></i>
                                            {{ $item->reference }}
                                        </td>
                                        <td>
                                            @if($item->bureauOrigine)
                                                <span class="badge" style="background: rgba(23, 162, 184, 0.15); color: #17a2b8;">
                                                    <i class="fas fa-building me-1"></i>{{ $item->bureauOrigine->nom }}
                                                </span>
                                            @else
                                                <span class="text-muted">Non défini</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($item->agent && $item->agent->user)
                                                <small>
                                                    <i class="fas fa-user me-1" style="color: #ffd078;"></i>
                                                    {{ $item->agent->user->prenom ?? '' }} {{ $item->agent->user->nom ?? '' }}
                                                </small>
                                            @else
                                                <span class="text-muted">Non défini</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge" style="background: rgba(255, 208, 120, 0.15); color: #b8860b;">
                                                <i class="fas fa-calendar-alt me-1"></i>
                                                {{ \Carbon\Carbon::parse($item->dateCreation)->format('d/m/Y') }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-warning text-dark">{{ $item->statuCourant }}</span>
                                        </td>

                                        <td class="text-end">
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('directeur.historique-statuts.show', $item->id) }}"
                                                   class="btn btn-sm btn-outline-primary"
                                                   title="Voir l'historique du colis">
                                                    <i class="fas fa-history"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5">
                                            <i class="fas fa-boxes fa-4x mb-3" style="color: #ffd078;"></i>
                                            <h5 class="text-muted">Aucun colis</h5>
                                            <p class="text-muted mb-0">Aucun colis n'a été enregistré pour le moment.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Pagination --}}
                @if($colis->hasPages())
                    <div class="card-footer bg-white border-0 pt-0 pb-4">
                        <div class="d-flex justify-content-end">
                            {{ $colis->appends(request()->query())->links() }}
                        </div>
                    </div>
                @endif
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

    .form-control:focus, .form-select:focus {
        border-color: #ffd078;
        box-shadow: 0 0 0 0.2rem rgba(255, 208, 120, 0.25);
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem !important;
        }

        .btn-group {
            flex-direction: column;
            gap: 5px;
        }

        .btn-group .btn {
            margin: 0;
        }

        .table {
            font-size: 12px;
        }
    }
</style>
@endsection
