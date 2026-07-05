@extends('layouts.directeur')

@section('title', 'Zones tarifaires')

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
                                    <i class="fas fa-map-marked-alt fa-2x"></i>
                                </div>
                                <div>
                                    <h1 class="h3 mb-1 fw-bold">Zones tarifaires</h1>
                                    <p class="mb-0 opacity-75">
                                        <i class="fas fa-tags me-1"></i>
                                        Gère les zones utilisées pour appliquer les tarifs de livraison par périmètre géographique
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('directeur.tarifs.create') }}" class="btn btn-light">
                                <i class="fas fa-plus-circle me-2"></i>Nouvelle zone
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
                            <i class="fas fa-globe fa-2x" style="color: #ffd078;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Total zones</h6>
                    <h3 class="fw-bold mb-0" style="color: #b8860b;">{{ $zones->total() }}</h3>
                    <small class="text-muted">Zones tarifaires enregistrées</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #17a2b8;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(23, 162, 184, 0.15);">
                            <i class="fas fa-building fa-2x" style="color: #17a2b8;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Bureaux rattachés</h6>
                    @php
                        $totalBureaux = $zones->sum(function($zone) {
                            return $zone->bureaux()->count();
                        });
                    @endphp
                    <h3 class="fw-bold mb-0" style="color: #17a2b8;">{{ $totalBureaux }}</h3>
                    <small class="text-muted">Bureaux dans ces zones</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #ffc107;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(255, 193, 7, 0.15);">
                            <i class="fas fa-calculator fa-2x" style="color: #ffc107;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Règles tarifaires</h6>
                    @php
                        $totalRegles = $zones->sum(function($zone) {
                            return $zone->regles()->count();
                        });
                    @endphp
                    <h3 class="fw-bold mb-0" style="color: #ffc107;">{{ $totalRegles }}</h3>
                    <small class="text-muted">Règles de prix définies</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Barre de recherche --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body py-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="input-group input-group-sm" style="width: 300px;">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Rechercher une zone...">
                        </div>
                        <div class="text-muted small">
                            <i class="fas fa-map-marked-alt me-1" style="color: #ffd078;"></i>
                            Total : {{ $zones->total() }} zones
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tableau des zones --}}
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="zonesTable">
                            <thead class="table-light">
                                <tr>
                                    <th class="small text-uppercase">Zone</th>
                                    <th class="small text-uppercase">Description</th>
                                    <th class="text-center small text-uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($zones as $zone)
                                    <tr data-search="{{ strtolower($zone->nomZone . ' ' . ($zone->description ?? '')) }}">
                                        <td>
                                            <div class="fw-semibold">
                                                <i class="fas fa-map-marker-alt me-2" style="color: #ffd078;"></i>
                                                {{ $zone->nomZone }}
                                            </div>
                                            <div class="text-muted small">
                                                <i class="fas fa-hashtag me-1" style="font-size: 10px;"></i>ID #{{ $zone->id }}
                                            </div>
                                        </td>
                                        <td>
                                            @if($zone->description)
                                                <span class="text-muted small d-block text-truncate" style="max-width: 450px;">
                                                    <i class="fas fa-align-left me-1" style="color: #ffd078;"></i>
                                                    {{ $zone->description }}
                                                </span>
                                            @else
                                                <span class="text-muted small fst-italic">
                                                    <i class="fas fa-edit me-1"></i>Aucune description renseignée
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('directeur.tarifs.show', $zone->id) }}"
                                                   class="btn btn-sm btn-outline-secondary"
                                                   title="Détails de la zone">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('directeur.tarifs.edit', $zone->id) }}"
                                                   class="btn btn-sm btn-outline-primary"
                                                   title="Modifier la zone">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="{{ route('directeur.tarifs.regles.create', $zone->id) }}"
                                                   class="btn btn-sm"
                                                   style="background: #28a745; color: white;"
                                                   title="Ajouter une règle tarifaire">
                                                    <i class="fas fa-plus-circle"></i>
                                                </a>
                                                  <form action="{{ route('directeur.tarifs.destroy', $zone) }}"
              method="POST"
              class="d-inline"
              id="delete-form-{{ $zone->id }}"
              onsubmit="return confirmDelete({{ $zone->id }}, '{{ $zone->nomZone }}');">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-outline-danger" type="submit" title="Supprimer la zone">
                <i class="fas fa-trash-alt"></i>
            </button>
        </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="empty-row">
                                        <td colspan="3" class="text-center py-5">
                                            <i class="fas fa-map-marked-alt fa-4x mb-3" style="color: #ffd078;"></i>
                                            <h5 class="text-muted">Aucune zone tarifaire</h5>
                                            <p class="text-muted mb-0">Aucune zone n'a été créée pour le moment.</p>
                                            <a href="{{ route('directeur.tarifs.create') }}" class="btn btn-sm mt-3" style="background: #ffd078; color: #2c1a0a;">
                                                <i class="fas fa-plus-circle me-1"></i>Créer une zone
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Pagination --}}
                @if(method_exists($zones, 'links') && $zones->hasPages())
                    <div class="card-footer bg-white border-0 pt-0 pb-4">
                        <div class="d-flex justify-content-center">
                            {{ $zones->links() }}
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

    .form-control:focus {
        border-color: #ffd078;
        box-shadow: 0 0 0 0.2rem rgba(255, 208, 120, 0.25);
    }

    .btn-sm[style*="background: #28a745"]:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(40, 167, 69, 0.3);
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
    // Recherche dynamique
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const tableRows = document.querySelectorAll('#zonesTable tbody tr');

        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                const searchTerm = this.value.toLowerCase();

                tableRows.forEach(row => {
                    if (row.classList.contains('empty-row')) return;

                    const searchData = row.getAttribute('data-search');
                    if (searchData && searchData.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });

                // Afficher un message si aucun résultat
                const visibleRows = Array.from(tableRows).filter(row =>
                    !row.classList.contains('empty-row') && row.style.display !== 'none'
                );

                if (visibleRows.length === 0 && tableRows.length > 0) {
                    let emptyMsg = document.querySelector('.no-result-message');
                    if (!emptyMsg) {
                        const tbody = document.querySelector('#zonesTable tbody');
                        emptyMsg = document.createElement('tr');
                        emptyMsg.className = 'no-result-message';
                        emptyMsg.innerHTML = `
                            <td colspan="3" class="text-center py-4">
                                <i class="fas fa-search fa-2x mb-2 d-block" style="color: #ffd078;"></i>
                                <span class="text-muted">Aucune zone trouvée</span>
                            </td>
                        `;
                        tbody.appendChild(emptyMsg);
                    }
                } else {
                    const emptyMsg = document.querySelector('.no-result-message');
                    if (emptyMsg) emptyMsg.remove();
                }
            });
        }
    });

    // Fonction de confirmation améliorée
    function confirmDelete(id, nomZone) {
        const nbRegles = {{ $zone->regles()->count() ?? 0 }};
        let message = `⚠️ Supprimer la zone "${nomZone}" ?\n\n`;

        if (nbRegles > 0) {
            message += `Cette zone a ${nbRegles} règle(s) tarifaire(s) associée(s).\n`;
            message += `Elles seront également supprimées.\n\n`;
        }

        message += `Cette action est irréversible. Confirmer ?`;

        return confirm(message);
    }

    // Recherche dynamique
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const tableRows = document.querySelectorAll('#zonesTable tbody tr');

        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                const searchTerm = this.value.toLowerCase();

                tableRows.forEach(row => {
                    if (row.classList.contains('empty-row')) return;

                    const searchData = row.getAttribute('data-search');
                    if (searchData && searchData.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });

                // Afficher un message si aucun résultat
                const visibleRows = Array.from(tableRows).filter(row =>
                    !row.classList.contains('empty-row') && row.style.display !== 'none'
                );

                if (visibleRows.length === 0 && tableRows.length > 0) {
                    let emptyMsg = document.querySelector('.no-result-message');
                    if (!emptyMsg) {
                        const tbody = document.querySelector('#zonesTable tbody');
                        emptyMsg = document.createElement('tr');
                        emptyMsg.className = 'no-result-message';
                        emptyMsg.innerHTML = `
                            <td colspan="3" class="text-center py-4">
                                <i class="fas fa-search fa-2x mb-2 d-block" style="color: #ffd078;"></i>
                                <span class="text-muted">Aucune zone trouvée</span>
                            </td>
                        `;
                        tbody.appendChild(emptyMsg);
                    }
                } else {
                    const emptyMsg = document.querySelector('.no-result-message');
                    if (emptyMsg) emptyMsg.remove();
                }
            });
        }
    });
</script>
@endsection
