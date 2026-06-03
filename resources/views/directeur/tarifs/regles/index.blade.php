@extends('layouts.directeur')

@section('title', 'Liste des règles de tarif')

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
                                    <i class="fas fa-balance-scale fa-2x"></i>
                                </div>
                                <div>
                                    <h1 class="h3 mb-1 fw-bold">Règles de tarif</h1>
                                    <p class="mb-0 opacity-75">
                                        <i class="fas fa-calculator me-1"></i>
                                        Gestion de toutes les règles de tarification par zone et tranche de poids
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('directeur.tarifs.index') }}" class="btn btn-light">
                                <i class="fas fa-map-marked-alt me-2"></i>Zones tarifaires
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Message de succès --}}
    @if (session('success'))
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
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #ffd078;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-list-ol fa-2x" style="color: #ffd078;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Total règles</h6>
                    <h3 class="fw-bold mb-0" style="color: #b8860b;">{{ $regles->total() }}</h3>
                    <small class="text-muted">Règles de tarification</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #17a2b8;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(23, 162, 184, 0.15);">
                            <i class="fas fa-globe fa-2x" style="color: #17a2b8;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Zones couvertes</h6>
                    <h3 class="fw-bold mb-0" style="color: #17a2b8;">{{ $zones->count() }}</h3>
                    <small class="text-muted">Zones tarifaires</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #ffc107;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(255, 193, 7, 0.15);">
                            <i class="fas fa-chart-line fa-2x" style="color: #ffc107;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Tranches de poids</h6>
                    <h3 class="fw-bold mb-0" style="color: #ffc107;">{{ $regles->count() }}</h3>
                    <small class="text-muted">Tranches définies</small>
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
                                <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Rechercher par zone...">
                            </div>
                            <select id="filterZone" class="form-select form-select-sm" style="width: auto;">
                                <option value="all">Toutes les zones</option>
                                @foreach($zones as $zone)
                                    <option value="{{ $zone->nomZone }}">{{ $zone->nomZone }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="d-flex gap-2 align-items-center">
                            <div class="text-muted small">
                                <i class="fas fa-balance-scale me-1" style="color: #ffd078;"></i>
                                Total : {{ $regles->total() }} règles
                            </div>
                            <div class="border-start ps-3">
                                <select id="select-zone-pour-regle" class="form-select form-select-sm" style="min-width: 180px;">
                                    <option value="">+ Nouvelle règle pour...</option>
                                    @foreach($zones as $zone)
                                        <option value="{{ route('directeur.tarifs.regles.create', $zone->id) }}">
                                            {{ $zone->nomZone }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="button" class="btn btn-sm" id="btnAddRule" style="background: #28a745; color: white;">
                                <i class="fas fa-plus-circle me-1"></i>Ajouter
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tableau des règles --}}
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-list-ul me-2" style="color: #ffd078;"></i>
                        <span class="fw-semibold">Liste de toutes les règles</span>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if ($regles->isEmpty())
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-4x mb-3" style="color: #ffd078;"></i>
                            <h5 class="text-muted">Aucune règle de tarif</h5>
                            <p class="text-muted mb-0">Aucune règle de tarif enregistrée pour le moment.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="reglesTable">
                                <thead class="table-light">
                                    <tr>
                                        <th class="small text-uppercase" style="width: 60px;">#</th>
                                        <th class="small text-uppercase">Zone</th>
                                        <th class="small text-uppercase">Poids min</th>
                                        <th class="small text-uppercase">Poids max</th>
                                        <th class="small text-uppercase">Prix (FCFA)</th>
                                        <th class="text-center small text-uppercase" style="width: 100px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($regles as $regle)
                                        <tr data-zone="{{ $regle->tarifZone->nomZone ?? '-' }}"
                                            data-search="{{ strtolower(($regle->tarifZone->nomZone ?? '') . ' ' . ($regle->tarifZone->description ?? '')) }}">
                                            <td class="fw-semibold text-muted small">
                                                {{ $loop->iteration + ($regles->currentPage() - 1) * $regles->perPage() }}
                                            </td>
                                            <td>
                                                <div class="fw-semibold">
                                                    <i class="fas fa-map-marker-alt me-1" style="color: #ffd078;"></i>
                                                    {{ $regle->tarifZone->nomZone ?? '-' }}
                                                </div>
                                                @if($regle->tarifZone && $regle->tarifZone->description)
                                                    <div class="text-muted small text-truncate" style="max-width: 250px;">
                                                        {{ $regle->tarifZone->description }}
                                                    </div>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge" style="background: rgba(255, 208, 120, 0.15); color: #b8860b;">
                                                    {{ $regle->poids_min ?? $regle->poidsMin }} kg
                                                </span>
                                             </td>
                                            <td>
                                                <span class="badge" style="background: rgba(255, 208, 120, 0.15); color: #b8860b;">
                                                    {{ $regle->poids_max ?? $regle->poidsMax }} kg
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
                                                        <button type="submit"
                                                                class="btn btn-sm btn-outline-danger"
                                                                title="Supprimer la règle">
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

                {{-- Pagination --}}
                @if($regles->hasPages())
                    <div class="card-footer bg-white border-0 pt-0 pb-4">
                        <div class="d-flex justify-content-center">
                            {{ $regles->links() }}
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

<script>
    // Redirection pour ajouter une règle
    document.getElementById('btnAddRule')?.addEventListener('click', function() {
        const select = document.getElementById('select-zone-pour-regle');
        const url = select.value;
        if (!url) {
            alert("Merci de sélectionner une zone avant d'ajouter une règle.");
            return;
        }
        window.location.href = url;
    });

    // Recherche et filtres dynamiques
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const filterZone = document.getElementById('filterZone');
        const tableRows = document.querySelectorAll('#reglesTable tbody tr');

        function filterTable() {
            const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';
            const zoneFilter = filterZone ? filterZone.value : 'all';

            tableRows.forEach(row => {
                let showByZone = true;
                let showBySearch = true;

                if (zoneFilter !== 'all') {
                    const rowZone = row.getAttribute('data-zone');
                    showByZone = rowZone === zoneFilter;
                }

                if (searchTerm) {
                    const searchData = row.getAttribute('data-search');
                    showBySearch = searchData && searchData.includes(searchTerm);
                }

                row.style.display = (showByZone && showBySearch) ? '' : 'none';
            });
        }

        if (searchInput) searchInput.addEventListener('keyup', filterTable);
        if (filterZone) filterZone.addEventListener('change', filterTable);
    });
</script>
@endsection
