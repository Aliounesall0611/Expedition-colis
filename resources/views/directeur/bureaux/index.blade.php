@extends('layouts.directeur')

@section('title', 'Liste des bureaux')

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
                                    <i class="fas fa-building fa-2x"></i>
                                </div>
                                <div>
                                    <h1 class="h3 mb-1 fw-bold">Liste des bureaux</h1>
                                    <p class="mb-0 opacity-75">
                                        <i class="fas fa-network-wired me-1"></i>
                                        Vue d'ensemble des bureaux du réseau
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('directeur.bureaux.create') }}" class="btn btn-light">
                                <i class="fas fa-plus-circle me-2"></i>Nouveau bureau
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
                            <i class="fas fa-building fa-2x" style="color: #ffd078;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Total bureaux</h6>
                    <h3 class="fw-bold mb-0" style="color: #b8860b;">{{ $bureaux->total() }}</h3>
                    <small class="text-muted">Bureaux enregistrés</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #28a745;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(40, 167, 69, 0.15);">
                            <i class="fas fa-check-circle fa-2x" style="color: #28a745;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Bureaux actifs</h6>
                    <h3 class="fw-bold mb-0" style="color: #28a745;">{{ $bureaux->where('actif', true)->count() }}</h3>
                    <small class="text-muted">En service</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #dc3545;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(220, 53, 69, 0.15);">
                            <i class="fas fa-pause-circle fa-2x" style="color: #dc3545;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Bureaux inactifs</h6>
                    <h3 class="fw-bold mb-0" style="color: #dc3545;">{{ $bureaux->where('actif', false)->count() }}</h3>
                    <small class="text-muted">Temporairement désactivés</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #17a2b8;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(23, 162, 184, 0.15);">
                            <i class="fas fa-tag fa-2x" style="color: #17a2b8;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Zones tarifaires</h6>
                    <h3 class="fw-bold mb-0" style="color: #17a2b8;">{{ $bureaux->whereNotNull('tarif_zone_id')->count() }}</h3>
                    <small class="text-muted">Bureaux avec zone définie</small>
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
                                <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Rechercher un bureau...">
                            </div>
                            <select id="filterStatus" class="form-select form-select-sm" style="width: auto;">
                                <option value="all">Tous les statuts</option>
                                <option value="active">Actifs</option>
                                <option value="inactive">Inactifs</option>
                            </select>
                        </div>
                        <div class="text-muted small">
                            <i class="fas fa-building me-1" style="color: #ffd078;"></i>
                            Total : {{ $bureaux->total() }} bureaux
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tableau des bureaux --}}
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="bureauxTable">
                            <thead class="table-light">
                                <tr>
                                    <th class="small text-uppercase">Nom</th>
                                    <th class="small text-uppercase">Région</th>
                                    <th class="small text-uppercase">Département</th>
                                    <th class="small text-uppercase">Code interne</th>
                                    <th class="text-center small text-uppercase">Statut</th>
                                    <th class="small text-uppercase">Zone tarifaire</th>
                                    <th class="text-end small text-uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bureaux as $bureau)
                                    <tr data-status="{{ $bureau->actif ? 'active' : 'inactive' }}"
                                        data-search="{{ strtolower($bureau->nom . ' ' . ($bureau->codeInterne ?? '') . ' ' . optional(optional($bureau->departement)->region)->nom . ' ' . optional($bureau->departement)->nom) }}">
                                        <td class="fw-semibold">
                                            <i class="fas fa-building me-2" style="color: #ffd078;"></i>
                                            {{ $bureau->nom }}
                                        </td>
                                        <td>
                                            <i class="fas fa-map-marker-alt me-1" style="color: #ffd078;"></i>
                                            {{ optional(optional($bureau->departement)->region)->nom ?? '-' }}
                                        </td>
                                        <td>
                                            <i class="fas fa-city me-1" style="color: #ffd078;"></i>
                                            {{ optional($bureau->departement)->nom ?? '-' }}
                                        </td>
                                        <td>
                                            <span class="badge" style="background: rgba(255, 208, 120, 0.15); color: #b8860b;">
                                                <i class="fas fa-qrcode me-1"></i>{{ $bureau->codeInterne }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            @if($bureau->actif)
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check-circle me-1"></i> Actif
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    <i class="fas fa-pause-circle me-1"></i> Inactif
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($bureau->tarifZone)
                                                <span class="badge" style="background: #17a2b8; color: white;">
                                                    <i class="fas fa-tachometer-alt me-1"></i>{{ $bureau->tarifZone->nomZone }}
                                                </span>
                                            @else
                                                <span class="text-muted">Non définie</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('directeur.bureaux.show', $bureau) }}"
                                                   class="btn btn-sm btn-outline-secondary"
                                                   title="Voir les détails">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('directeur.bureaux.edit', $bureau) }}"
                                                   class="btn btn-sm btn-outline-primary"
                                                   title="Modifier ce bureau">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('directeur.bureaux.destroy', $bureau) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Supprimer définitivement ce bureau ? Cette action est irréversible.');"
                                                      class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="btn btn-sm btn-outline-danger"
                                                            title="Supprimer ce bureau">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="empty-row">
                                        <td colspan="7" class="text-center py-5">
                                            <i class="fas fa-building fa-4x mb-3" style="color: #ffd078;"></i>
                                            <h5 class="text-muted">Aucun bureau</h5>
                                            <p class="text-muted mb-0">Aucun bureau n'a été enregistré pour le moment.</p>
                                            <a href="{{ route('directeur.bureaux.create') }}" class="btn btn-sm mt-3" style="background: #ffd078; color: #2c1a0a;">
                                                <i class="fas fa-plus-circle me-1"></i>Ajouter un bureau
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Pagination --}}
                @if($bureaux->hasPages())
                    <div class="card-footer bg-white border-0 pt-0 pb-4">
                        <div class="d-flex justify-content-end">
                            {{ $bureaux->links() }}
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
        const filterStatus = document.getElementById('filterStatus');
        const tableRows = document.querySelectorAll('#bureauxTable tbody tr');

        function filterTable() {
            const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';
            const statusFilter = filterStatus ? filterStatus.value : 'all';

            tableRows.forEach(row => {
                // Vérifier si c'est la ligne "empty"
                if (row.classList.contains('empty-row')) return;

                let showByStatus = true;
                let showBySearch = true;

                // Filtre par statut
                if (statusFilter !== 'all') {
                    const rowStatus = row.getAttribute('data-status');
                    showByStatus = rowStatus === statusFilter;
                }

                // Filtre par recherche
                if (searchTerm) {
                    const searchData = row.getAttribute('data-search');
                    showBySearch = searchData && searchData.includes(searchTerm);
                }

                row.style.display = (showByStatus && showBySearch) ? '' : 'none';
            });

            // Afficher un message si aucun résultat
            const visibleRows = Array.from(tableRows).filter(row =>
                !row.classList.contains('empty-row') && row.style.display !== 'none'
            );

            if (visibleRows.length === 0 && tableRows.length > 0) {
                let emptyMsg = document.querySelector('.no-result-message');
                if (!emptyMsg) {
                    const tbody = document.querySelector('#bureauxTable tbody');
                    emptyMsg = document.createElement('tr');
                    emptyMsg.className = 'no-result-message';
                    emptyMsg.innerHTML = `
                        <td colspan="7" class="text-center py-4">
                            <i class="fas fa-search fa-2x mb-2 d-block" style="color: #ffd078;"></i>
                            <span class="text-muted">Aucun bureau trouvé</span>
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
        if (filterStatus) filterStatus.addEventListener('change', filterTable);
    });
</script>
@endsection
