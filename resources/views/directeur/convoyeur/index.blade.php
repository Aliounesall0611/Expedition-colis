@extends('layouts.directeur')

@section('title', 'Liste des convoyeurs')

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
                                    <i class="fas fa-truck-moving fa-2x"></i>
                                </div>
                                <div>
                                    <h1 class="h3 mb-1 fw-bold">Liste des convoyeurs</h1>
                                    <p class="mb-0 opacity-75">
                                        <i class="fas fa-users me-1"></i>
                                        Vue d'ensemble des convoyeurs et de leurs informations de conduite
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('directeur.convoyeurs.create') }}" class="btn btn-light">
                                <i class="fas fa-truck-moving me-2"></i>Nouveau convoyeur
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
                    <h6 class="text-muted text-uppercase small mb-2">Total convoyeurs</h6>
                    <h3 class="fw-bold mb-0" style="color: #b8860b;">{{ $convoyeurs->total() }}</h3>
                    <small class="text-muted">Convoyeurs enregistrés</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #17a2b8;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(23, 162, 184, 0.15);">
                            <i class="fas fa-truck fa-2x" style="color: #17a2b8;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Types de véhicules</h6>
                    <h3 class="fw-bold mb-0" style="color: #17a2b8;">{{ $convoyeurs->pluck('typeVehicule')->unique()->count() }}</h3>
                    <small class="text-muted">Véhicules différents</small>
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
                    <h6 class="text-muted text-uppercase small mb-2">Permis valides</h6>
                    @php
                        $permisValides = $convoyeurs->filter(function($c) {
                            return \Carbon\Carbon::parse($c->exp_permis)->isFuture();
                        })->count();
                    @endphp
                    <h3 class="fw-bold mb-0" style="color: #ffc107;">{{ $permisValides }}</h3>
                    <small class="text-muted">Permis non expirés</small>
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
                    <h3 class="fw-bold mb-0" style="color: #28a745;">{{ $convoyeurs->count() }}</h3>
                    <small class="text-muted">Convoyeurs actifs</small>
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
                                <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Rechercher un convoyeur...">
                            </div>
                            <select id="filterVehicule" class="form-select form-select-sm" style="width: auto;">
                                <option value="all">Tous les véhicules</option>
                                @foreach($convoyeurs->pluck('typeVehicule')->unique() as $type)
                                    <option value="{{ $type }}">{{ $type }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="text-muted small">
                            <i class="fas fa-truck-moving me-1" style="color: #ffd078;"></i>
                            Total : {{ $convoyeurs->total() }} convoyeurs
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tableau des convoyeurs --}}
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="convoyeursTable">
                            <thead class="table-light">
                                <tr>
                                    <th class="small text-uppercase">Nom</th>
                                    <th class="small text-uppercase">Prénom</th>
                                    <th class="small text-uppercase">Email</th>
                                    <th class="small text-uppercase">Matricule</th>
                                    <th class="small text-uppercase">N° permis</th>
                                    <th class="small text-uppercase">Expiration</th>
                                    <th class="small text-uppercase">Véhicule</th>
                                    <th class="small text-uppercase">Immatriculation</th>
                                    <th class="text-end small text-uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($convoyeurs as $convoyeur)
                                    @php
                                        $expiration = \Carbon\Carbon::parse($convoyeur->exp_permis);
                                        $estExpire = $expiration->isPast();
                                        $estProche = $expiration->diffInDays(now()) <= 30 && !$estExpire;
                                    @endphp
                                    <tr data-vehicule="{{ $convoyeur->typeVehicule }}"
                                        data-search="{{ strtolower($convoyeur->user->nom . ' ' . $convoyeur->user->prenom . ' ' . $convoyeur->user->email . ' ' . $convoyeur->matricule . ' ' . $convoyeur->immatriculation) }}">
                                        <td class="fw-semibold">
                                            <i class="fas fa-user me-2" style="color: #ffd078;"></i>
                                            {{ $convoyeur->user->nom }}
                                        </td>
                                        <td>{{ $convoyeur->user->prenom }}</td>
                                        <td>
                                            <a href="mailto:{{ $convoyeur->user->email }}" class="text-decoration-none">
                                                <i class="fas fa-envelope me-1" style="color: #ffd078;"></i>
                                                {{ $convoyeur->user->email }}
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge" style="background: rgba(255, 208, 120, 0.15); color: #b8860b;">
                                                <i class="fas fa-id-card me-1"></i>{{ $convoyeur->matricule }}
                                            </span>
                                        </td>
                                        <td>{{ $convoyeur->num_permis }}</td>
                                        <td>
                                            @if($estExpire)
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-exclamation-circle me-1"></i>{{ \Carbon\Carbon::parse($convoyeur->exp_permis)->format('d/m/Y') }}
                                                </span>
                                            @elseif($estProche)
                                                <span class="badge bg-warning text-dark">
                                                    <i class="fas fa-clock me-1"></i>{{ \Carbon\Carbon::parse($convoyeur->exp_permis)->format('d/m/Y') }}
                                                </span>
                                            @else
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check-circle me-1"></i>{{ \Carbon\Carbon::parse($convoyeur->exp_permis)->format('d/m/Y') }}
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge" style="background: rgba(23, 162, 184, 0.15); color: #17a2b8;">
                                                <i class="fas fa-truck me-1"></i>{{ $convoyeur->typeVehicule }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-car-side me-1"></i>{{ $convoyeur->immatriculation }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('directeur.convoyeurs.show', $convoyeur) }}"
                                                   class="btn btn-sm btn-outline-secondary"
                                                   title="Voir les détails">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('directeur.convoyeurs.edit', $convoyeur) }}"
                                                   class="btn btn-sm btn-outline-primary"
                                                   title="Modifier ce convoyeur">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('directeur.convoyeurs.destroy', $convoyeur) }}"
                                                      method="POST"
                                                      class="d-inline"
                                                      onsubmit="return confirm('Supprimer définitivement ce convoyeur ? Cette action est irréversible.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="btn btn-sm btn-outline-danger"
                                                            title="Supprimer ce convoyeur">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="empty-row">
                                        <td colspan="9" class="text-center py-5">
                                            <i class="fas fa-truck-moving fa-4x mb-3" style="color: #ffd078;"></i>
                                            <h5 class="text-muted">Aucun convoyeur</h5>
                                            <p class="text-muted mb-0">Aucun convoyeur n'a été enregistré pour le moment.</p>
                                            <a href="{{ route('directeur.convoyeurs.create') }}" class="btn btn-sm mt-3" style="background: #ffd078; color: #2c1a0a;">
                                                <i class="fas fa-plus-circle me-1"></i>Ajouter un convoyeur
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Pagination --}}
                @if($convoyeurs->hasPages())
                    <div class="card-footer bg-white border-0 pt-0 pb-4">
                        <div class="d-flex justify-content-end">
                            {{ $convoyeurs->links() }}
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
        const filterVehicule = document.getElementById('filterVehicule');
        const tableRows = document.querySelectorAll('#convoyeursTable tbody tr');

        function filterTable() {
            const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';
            const vehiculeFilter = filterVehicule ? filterVehicule.value : 'all';

            tableRows.forEach(row => {
                // Vérifier si c'est la ligne "empty"
                if (row.classList.contains('empty-row')) return;

                let showByVehicule = true;
                let showBySearch = true;

                // Filtre par type de véhicule
                if (vehiculeFilter !== 'all') {
                    const rowVehicule = row.getAttribute('data-vehicule');
                    showByVehicule = rowVehicule === vehiculeFilter;
                }

                // Filtre par recherche
                if (searchTerm) {
                    const searchData = row.getAttribute('data-search');
                    showBySearch = searchData && searchData.includes(searchTerm);
                }

                row.style.display = (showByVehicule && showBySearch) ? '' : 'none';
            });

            // Afficher un message si aucun résultat
            const visibleRows = Array.from(tableRows).filter(row =>
                !row.classList.contains('empty-row') && row.style.display !== 'none'
            );

            if (visibleRows.length === 0 && tableRows.length > 0) {
                let emptyMsg = document.querySelector('.no-result-message');
                if (!emptyMsg) {
                    const tbody = document.querySelector('#convoyeursTable tbody');
                    emptyMsg = document.createElement('tr');
                    emptyMsg.className = 'no-result-message';
                    emptyMsg.innerHTML = `
                        <td colspan="9" class="text-center py-4">
                            <i class="fas fa-search fa-2x mb-2 d-block" style="color: #ffd078;"></i>
                            <span class="text-muted">Aucun convoyeur trouvé</span>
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
        if (filterVehicule) filterVehicule.addEventListener('change', filterTable);
    });
</script>
@endsection
