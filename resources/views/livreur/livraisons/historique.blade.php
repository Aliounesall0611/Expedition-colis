@extends('layouts.livreur')

@section('title', "Historique des livraisons")

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête avec dégradé orange --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                            <i class="fas fa-history fa-2x text-white"></i>
                        </div>
                        <div class="text-white">
                            <h1 class="h3 mb-1 fw-bold">Historique des livraisons</h1>
                            <p class="mb-0 opacity-75">
                                <i class="fas fa-calendar-alt me-1"></i>
                                Consultez l'ensemble de vos livraisons passées
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Cartes statistiques --}}
    @if(!$livraisons->isEmpty())
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #ffd078;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-boxes fa-2x" style="color: #ffd078;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Total livraisons</h6>
                    <h3 class="fw-bold mb-0" style="color: #b8860b;">{{ $livraisons->total() }}</h3>
                    <small class="text-muted">Toutes livraisons confondues</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #28a745;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(40, 167, 69, 0.15);">
                            <i class="fas fa-check-circle fa-2x" style="color: #28a745;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Livraisons réussies</h6>
                    <h3 class="fw-bold mb-0" style="color: #28a745;">
                        {{ $livraisons->where('etat', 'LIVRE')->count() }}
                    </h3>
                    <small class="text-muted">Livraisons effectuées avec succès</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #dc3545;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(220, 53, 69, 0.15);">
                            <i class="fas fa-times-circle fa-2x" style="color: #dc3545;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Livraisons en échec</h6>
                    <h3 class="fw-bold mb-0" style="color: #dc3545;">
                        {{ $livraisons->where('etat', 'ECHEC')->count() }}
                    </h3>
                    <small class="text-muted">Livraisons non abouties</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Filtres --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body py-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="d-flex gap-2">
                            <div class="input-group input-group-sm" style="width: 250px;">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Rechercher...">
                            </div>
                            <select id="filterStatus" class="form-select form-select-sm" style="width: auto;">
                                <option value="all">Tous les statuts</option>
                                <option value="LIVRE">Livrées</option>
                                <option value="ECHEC">Échecs</option>
                            </select>
                        </div>
                        <div class="text-muted small">
                            <i class="fas fa-history me-1" style="color: #ffd078;"></i>
                            Total : {{ $livraisons->total() }} livraisons
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($livraisons->isEmpty())
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-history fa-4x mb-3" style="color: #ffd078;"></i>
                        <h5 class="text-muted">Aucun historique</h5>
                        <p class="text-muted mb-0">Aucune livraison n'a été enregistrée pour le moment.</p>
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
                            <div class="d-flex align-items-center">
                                <i class="fas fa-list-ul me-2" style="color: #ffd078;"></i>
                                <span class="fw-semibold">Liste des livraisons</span>
                                <span class="badge ms-2" style="background: #ffd078; color: #2c1a0a;">
                                    {{ $livraisons->total() }} livraison(s)
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="historiqueTable">
                                <thead class="table-light">
                                    <tr>
                                        <th class="small text-uppercase">#</th>
                                        <th class="small text-uppercase">Référence</th>
                                        <th class="small text-uppercase">Client</th>
                                        <th class="small text-uppercase">Adresse</th>
                                        <th class="small text-uppercase">Statut</th>
                                        <th class="small text-uppercase">Motif échec</th>
                                        <th class="small text-uppercase">Date</th>
                                        <th class="text-end small text-uppercase">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($livraisons as $livraison)
                                        @php
                                            $colis = $livraison->colis;
                                            $etat = $livraison->etat;
                                            $badgeClass = match($etat) {
                                                'LIVRE' => 'bg-success',
                                                'ECHEC' => 'bg-danger',
                                                default => 'bg-secondary'
                                            };
                                            $badgeIcon = match($etat) {
                                                'LIVRE' => 'fa-check-circle',
                                                'ECHEC' => 'fa-times-circle',
                                                default => 'fa-circle'
                                            };
                                            $etatLabel = match($etat) {
                                                'LIVRE' => 'Livrée',
                                                'ECHEC' => 'Échec',
                                                default => $etat
                                            };
                                            $searchData = strtolower($livraison->id . ' ' . ($colis->reference ?? '') . ' ' . ($colis->destinataire_nom ?? '') . ' ' . ($livraison->adresse ?? ''));
                                        @endphp
                                        <tr data-status="{{ $etat }}" data-search="{{ $searchData }}">
                                            <td class="fw-semibold text-muted small">#{{ $livraison->id }}</td>
                                            <td class="fw-semibold">
                                                <i class="fas fa-box me-2" style="color: #ffd078;"></i>
                                                {{ $colis->reference ?? '-' }}
                                            </td>
                                            <td>
                                                <div class="d-flex flex-column">
                                                    <span>{{ $colis->destinataire_prenom ?? '' }} {{ $colis->destinataire_nom ?? '' }}</span>
                                                    <small class="text-muted">
                                                        <i class="fas fa-phone-alt me-1" style="color: #ffd078;"></i>
                                                        {{ $livraison->telephoneClient ?? $colis->destinataire_telephone ?? '-' }}
                                                    </small>
                                                </div>
                                            </td>
                                            <td>
                                                <i class="fas fa-map-marker-alt me-1" style="color: #ffd078;"></i>
                                                <span class="text-truncate d-inline-block" style="max-width: 180px;" title="{{ $livraison->adresse }}">
                                                    {{ Str::limit($livraison->adresse, 30) }}
                                                </span>
                                                @if($livraison->repere)
                                                    <small class="text-muted d-block">({{ $livraison->repere }})</small>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge {{ $badgeClass }}">
                                                    <i class="fas {{ $badgeIcon }} me-1"></i>
                                                    {{ $etatLabel }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($etat === 'ECHEC')
                                                    <span class="text-danger small" title="{{ $livraison->motifEchec }}">
                                                        <i class="fas fa-comment me-1"></i>
                                                        {{ Str::limit($livraison->motifEchec, 30) }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <i class="far fa-calendar-alt me-1" style="color: #ffd078;"></i>
                                                {{ \Carbon\Carbon::parse($livraison->date)->format('d/m/Y') }}
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('livreur.livraisons.show', $livraison) }}"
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
                </div>

                {{-- Pagination --}}
                <div class="mt-4 d-flex justify-content-center">
                    {{ $livraisons->links() }}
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
        background-color: rgba(255, 208, 120, 0.05);
    }

    .btn-outline-secondary:hover {
        background-color: #ffd078;
        border-color: #ffd078;
        color: #2c1a0a;
    }

    .form-control:focus, .form-select:focus {
        border-color: #ffd078;
        box-shadow: 0 0 0 0.2rem rgba(255, 208, 120, 0.25);
    }

    .pagination {
        margin-bottom: 0;
    }

    .page-item.active .page-link {
        background-color: #ffd078;
        border-color: #ffd078;
        color: #2c1a0a;
    }

    .page-link {
        color: #b8860b;
    }

    .page-link:hover {
        background-color: rgba(255, 208, 120, 0.1);
        color: #b8860b;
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

<script>
    // Recherche et filtres dynamiques
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const filterStatus = document.getElementById('filterStatus');
        const tableRows = document.querySelectorAll('#historiqueTable tbody tr');

        function filterTable() {
            const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';
            const statusFilter = filterStatus ? filterStatus.value : 'all';

            tableRows.forEach(row => {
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
            const visibleRows = Array.from(tableRows).filter(row => row.style.display !== 'none');
            const container = document.querySelector('#historiqueTable tbody');
            const existingMsg = document.querySelector('.no-result-message');

            if (visibleRows.length === 0 && tableRows.length > 0) {
                if (!existingMsg) {
                    const noResult = document.createElement('tr');
                    noResult.className = 'no-result-message';
                    noResult.innerHTML = `
                        <td colspan="8" class="text-center py-4">
                            <i class="fas fa-search fa-2x mb-2 d-block" style="color: #ffd078;"></i>
                            <span class="text-muted">Aucune livraison trouvée</span>
                        </td>
                    `;
                    container.appendChild(noResult);
                }
            } else if (existingMsg) {
                existingMsg.remove();
            }
        }

        if (searchInput) searchInput.addEventListener('keyup', filterTable);
        if (filterStatus) filterStatus.addEventListener('change', filterTable);
    });
</script>
@endsection
