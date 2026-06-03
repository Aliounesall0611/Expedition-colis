@extends('layouts.directeur')

@section('title', 'Liste des livreurs')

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
                                    <i class="fas fa-motorcycle fa-2x"></i>
                                </div>
                                <div>
                                    <h1 class="h3 mb-1 fw-bold">Liste des livreurs</h1>
                                    <p class="mb-0 opacity-75">
                                        <i class="fas fa-truck-fast me-1"></i>
                                        Vue d'ensemble des livreurs et de leurs zones de couverture
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('directeur.livreur.create') }}" class="btn btn-light">
                                <i class="fas fa-motorcycle me-2"></i>Nouveau livreur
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
                    <h6 class="text-muted text-uppercase small mb-2">Total livreurs</h6>
                    <h3 class="fw-bold mb-0" style="color: #b8860b;">{{ $livreur->total() }}</h3>
                    <small class="text-muted">Livreurs enregistrés</small>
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
                    <h6 class="text-muted text-uppercase small mb-2">En service</h6>
                    <h3 class="fw-bold mb-0" style="color: #28a745;">{{ $livreur->count() }}</h3>
                    <small class="text-muted">Livreurs actifs</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #17a2b8;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(23, 162, 184, 0.15);">
                            <i class="fas fa-truck-fast fa-2x" style="color: #17a2b8;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Types de véhicules</h6>
                    @php
                        $typesVehicules = $livreur->pluck('typeVehicule')->unique()->count();
                    @endphp
                    <h3 class="fw-bold mb-0" style="color: #17a2b8;">{{ $typesVehicules }}</h3>
                    <small class="text-muted">Véhicules différents</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #ffc107;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(255, 193, 7, 0.15);">
                            <i class="fas fa-map-marker-alt fa-2x" style="color: #ffc107;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Zones couvertes</h6>
                    @php
                        $zonesCouvertes = $livreur->pluck('zone_couvert')->unique()->count();
                    @endphp
                    <h3 class="fw-bold mb-0" style="color: #ffc107;">{{ $zonesCouvertes }}</h3>
                    <small class="text-muted">Secteurs desservis</small>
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
                                <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Rechercher un livreur...">
                            </div>
                            <select id="filterZone" class="form-select form-select-sm" style="width: auto;">
                                <option value="all">Toutes les zones</option>
                                @foreach($livreur->pluck('zone_couvert')->unique() as $zone)
                                    <option value="{{ $zone }}">{{ $zone }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="text-muted small">
                            <i class="fas fa-motorcycle me-1" style="color: #ffd078;"></i>
                            Total : {{ $livreur->total() }} livreurs
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tableau des livreurs --}}
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="livreursTable">
                            <thead class="table-light">
                                <tr>
                                    <th class="small text-uppercase">Nom</th>
                                    <th class="small text-uppercase">Prénom</th>
                                    <th class="small text-uppercase">Email</th>
                                    <th class="small text-uppercase">Zone couverte</th>
                                    <th class="small text-uppercase">Véhicule</th>
                                    <th class="small text-uppercase">Capacité max</th>
                                    <th class="text-end small text-uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($livreur as $liv)
                                    <tr data-zone="{{ $liv->zone_couvert }}"
                                        data-search="{{ strtolower($liv->user->nom . ' ' . $liv->user->prenom . ' ' . $liv->user->email . ' ' . $liv->zone_couvert . ' ' . $liv->typeVehicule) }}">
                                        <td class="fw-semibold">
                                            <i class="fas fa-user me-2" style="color: #ffd078;"></i>
                                            {{ $liv->user->nom }}
                                        </td>
                                        <td>{{ $liv->user->prenom }}</td>
                                        <td>
                                            <a href="mailto:{{ $liv->user->email }}" class="text-decoration-none">
                                                <i class="fas fa-envelope me-1" style="color: #ffd078;"></i>
                                                {{ $liv->user->email }}
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge" style="background: rgba(255, 193, 7, 0.15); color: #ffc107;">
                                                <i class="fas fa-map-marker-alt me-1"></i>{{ $liv->zone_couvert }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge" style="background: rgba(23, 162, 184, 0.15); color: #17a2b8;">
                                                <i class="fas fa-truck me-1"></i>{{ $liv->typeVehicule }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-weight-hanging me-1"></i>{{ $liv->capaciteMax }} kg
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('directeur.livreur.show', $liv) }}"
                                                   class="btn btn-sm btn-outline-secondary"
                                                   title="Voir les détails">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('directeur.livreur.edit', $liv) }}"
                                                   class="btn btn-sm btn-outline-primary"
                                                   title="Modifier ce livreur">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('directeur.livreur.destroy', $liv) }}"
                                                      method="POST"
                                                      class="d-inline"
                                                      onsubmit="return confirm('Supprimer définitivement ce livreur ? Cette action est irréversible.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="btn btn-sm btn-outline-danger"
                                                            title="Supprimer ce livreur">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="empty-row">
                                        <td colspan="7" class="text-center py-5">
                                            <i class="fas fa-motorcycle fa-4x mb-3" style="color: #ffd078;"></i>
                                            <h5 class="text-muted">Aucun livreur</h5>
                                            <p class="text-muted mb-0">Aucun livreur n'a été enregistré pour le moment.</p>
                                            <a href="{{ route('directeur.livreur.create') }}" class="btn btn-sm mt-3" style="background: #ffd078; color: #2c1a0a;">
                                                <i class="fas fa-plus-circle me-1"></i>Ajouter un livreur
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Pagination --}}
                @if($livreur->hasPages())
                    <div class="card-footer bg-white border-0 pt-0 pb-4">
                        <div class="d-flex justify-content-center">
                            {{ $livreur->links() }}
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

        .badge {
            font-size: 10px;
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
        const filterZone = document.getElementById('filterZone');
        const tableRows = document.querySelectorAll('#livreursTable tbody tr');

        function filterTable() {
            const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';
            const zoneFilter = filterZone ? filterZone.value : 'all';

            tableRows.forEach(row => {
                // Vérifier si c'est la ligne "empty"
                if (row.classList.contains('empty-row')) return;

                let showByZone = true;
                let showBySearch = true;

                // Filtre par zone
                if (zoneFilter !== 'all') {
                    const rowZone = row.getAttribute('data-zone');
                    showByZone = rowZone === zoneFilter;
                }

                // Filtre par recherche
                if (searchTerm) {
                    const searchData = row.getAttribute('data-search');
                    showBySearch = searchData && searchData.includes(searchTerm);
                }

                row.style.display = (showByZone && showBySearch) ? '' : 'none';
            });

            // Afficher un message si aucun résultat
            const visibleRows = Array.from(tableRows).filter(row =>
                !row.classList.contains('empty-row') && row.style.display !== 'none'
            );

            if (visibleRows.length === 0 && tableRows.length > 0) {
                let emptyMsg = document.querySelector('.no-result-message');
                if (!emptyMsg) {
                    const tbody = document.querySelector('#livreursTable tbody');
                    emptyMsg = document.createElement('tr');
                    emptyMsg.className = 'no-result-message';
                    emptyMsg.innerHTML = `
                        <td colspan="7" class="text-center py-4">
                            <i class="fas fa-search fa-2x mb-2 d-block" style="color: #ffd078;"></i>
                            <span class="text-muted">Aucun livreur trouvé</span>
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
        if (filterZone) filterZone.addEventListener('change', filterTable);
    });
</script>
@endsection
