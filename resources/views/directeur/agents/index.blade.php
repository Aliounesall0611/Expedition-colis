@extends('layouts.directeur')

@section('title', 'Liste des agents')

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
                                    <i class="fas fa-users fa-2x"></i>
                                </div>
                                <div>
                                    <h1 class="h3 mb-1 fw-bold">Liste des agents</h1>
                                    <p class="mb-0 opacity-75">
                                        <i class="fas fa-building me-1"></i>
                                        Vue d'ensemble des agents et de leur bureau d'affectation
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('directeur.agents.create') }}" class="btn btn-light">
                                <i class="fas fa-user-plus me-2"></i>Nouvel agent
                            </a>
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
                            <i class="fas fa-users fa-2x" style="color: #ffd078;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Total agents</h6>
                    <h3 class="fw-bold mb-0" style="color: #b8860b;">{{ $agents->total() }}</h3>
                    <small class="text-muted">Agents enregistrés</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #28a745;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(40, 167, 69, 0.15);">
                            <i class="fas fa-user-check fa-2x" style="color: #28a745;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Agents actifs</h6>
                    <h3 class="fw-bold mb-0" style="color: #28a745;">{{ $agents->count() }}</h3>
                    <small class="text-muted">En service</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #17a2b8;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(23, 162, 184, 0.15);">
                            <i class="fas fa-building fa-2x" style="color: #17a2b8;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Bureaux couverts</h6>
                    <h3 class="fw-bold mb-0" style="color: #17a2b8;">{{ $agents->pluck('bureau_id')->unique()->count() }}</h3>
                    <small class="text-muted">Bureaux avec agent</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #ffc107;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(255, 193, 7, 0.15);">
                            <i class="fas fa-id-card fa-2x" style="color: #ffc107;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Matricules uniques</h6>
                    <h3 class="fw-bold mb-0" style="color: #ffc107;">{{ $agents->count() }}</h3>
                    <small class="text-muted">Identifiants uniques</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Barre de recherche et filtres --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body py-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="d-flex gap-2">
                            <div class="input-group input-group-sm" style="width: 300px;">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Rechercher un agent...">
                            </div>
                            <select id="filterBureau" class="form-select form-select-sm" style="width: auto;">
                                <option value="all">Tous les bureaux</option>
                                @foreach($bureaux ?? [] as $bureau)
                                    <option value="{{ $bureau->id }}">{{ $bureau->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="text-muted small">
                            <i class="fas fa-users me-1" style="color: #ffd078;"></i>
                            Total : {{ $agents->total() }} agents
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tableau des agents --}}
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="agentsTable">
                            <thead class="table-light">
                                <tr>
                                    <th class="small text-uppercase">Nom</th>
                                    <th class="small text-uppercase">Prénom</th>
                                    <th class="small text-uppercase">Email</th>
                                    <th class="small text-uppercase">Matricule</th>
                                    <th class="small text-uppercase">Bureau affecté</th>
                                    <th class="small text-uppercase">Code bureau</th>
                                    <th class="text-end small text-uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($agents as $agent)
                                    <tr data-bureau="{{ $agent->bureau_id }}"
                                        data-search="{{ strtolower($agent->user->nom . ' ' . $agent->user->prenom . ' ' . $agent->user->email . ' ' . $agent->matricule) }}">
                                        <td class="fw-semibold">
                                            <i class="fas fa-user me-2" style="color: #ffd078;"></i>
                                            {{ $agent->user->nom }}
                                        </td>
                                        <td>{{ $agent->user->prenom }}</td>
                                        <td>
                                            <a href="mailto:{{ $agent->user->email }}" class="text-decoration-none">
                                                <i class="fas fa-envelope me-1" style="color: #ffd078;"></i>
                                                {{ $agent->user->email }}
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge" style="background: rgba(255, 208, 120, 0.15); color: #b8860b;">
                                                <i class="fas fa-id-card me-1"></i>{{ $agent->matricule }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($agent->bureau)
                                                <span class="badge" style="background: rgba(23, 162, 184, 0.15); color: #17a2b8;">
                                                    <i class="fas fa-building me-1"></i>{{ $agent->bureau->nom }}
                                                </span>
                                            @else
                                                <span class="text-muted">Non affecté</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $agent->bureau->codeInterne ?? '-' }}</span>
                                        </td>
                                        <td class="text-end">
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('directeur.agents.show', $agent) }}"
                                                   class="btn btn-sm btn-outline-secondary"
                                                   title="Voir les détails">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('directeur.agents.edit', $agent) }}"
                                                   class="btn btn-sm btn-outline-primary"
                                                   title="Modifier cet agent">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('directeur.agents.destroy', $agent) }}"
                                                      method="POST"
                                                      class="d-inline"
                                                      onsubmit="return confirm('Supprimer définitivement cet agent ? Cette action est irréversible.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="btn btn-sm btn-outline-danger"
                                                            title="Supprimer cet agent">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="empty-row">
                                        <td colspan="7" class="text-center py-5">
                                            <i class="fas fa-users fa-4x mb-3" style="color: #ffd078;"></i>
                                            <h5 class="text-muted">Aucun agent</h5>
                                            <p class="text-muted mb-0">Aucun agent n'a été enregistré pour le moment.</p>
                                            <a href="{{ route('directeur.agents.create') }}" class="btn btn-sm mt-3" style="background: #ffd078; color: #2c1a0a;">
                                                <i class="fas fa-user-plus me-1"></i>Ajouter un agent
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Pagination --}}
                @if($agents->hasPages())
                    <div class="card-footer bg-white border-0 pt-0 pb-4">
                        <div class="d-flex justify-content-end">
                            {{ $agents->links() }}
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

        .d-flex.justify-content-between {
            flex-direction: column;
            align-items: flex-start !important;
        }
    }
</style>

<script>
    // Recherche et filtres dynamiques
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const filterBureau = document.getElementById('filterBureau');
        const tableRows = document.querySelectorAll('#agentsTable tbody tr');

        function filterTable() {
            const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';
            const bureauFilter = filterBureau ? filterBureau.value : 'all';

            tableRows.forEach(row => {
                // Vérifier si c'est la ligne "empty"
                if (row.classList.contains('empty-row')) return;

                let showByBureau = true;
                let showBySearch = true;

                // Filtre par bureau
                if (bureauFilter !== 'all') {
                    const rowBureau = row.getAttribute('data-bureau');
                    showByBureau = rowBureau === bureauFilter;
                }

                // Filtre par recherche
                if (searchTerm) {
                    const searchData = row.getAttribute('data-search');
                    showBySearch = searchData && searchData.includes(searchTerm);
                }

                row.style.display = (showByBureau && showBySearch) ? '' : 'none';
            });

            // Afficher un message si aucun résultat
            const visibleRows = Array.from(tableRows).filter(row =>
                !row.classList.contains('empty-row') && row.style.display !== 'none'
            );

            if (visibleRows.length === 0 && tableRows.length > 0) {
                let emptyMsg = document.querySelector('.no-result-message');
                if (!emptyMsg) {
                    const tbody = document.querySelector('#agentsTable tbody');
                    emptyMsg = document.createElement('tr');
                    emptyMsg.className = 'no-result-message';
                    emptyMsg.innerHTML = `
                        <td colspan="7" class="text-center py-4">
                            <i class="fas fa-search fa-2x mb-2 d-block" style="color: #ffd078;"></i>
                            <span class="text-muted">Aucun agent trouvé</span>
                        </td>
                    `;
                    tbody.appendChild(emptyMsg);
                }
            } else {
                const emptyMsg = document.querySelector('.no-result-message');
                if (emptyMsg) emptyMsg.remove();
            }
        }

        if (searchInput) searchInput.addEventListener('keyup', filterTable);
        if (filterBureau) filterBureau.addEventListener('change', filterTable);
    });
</script>
@endsection
