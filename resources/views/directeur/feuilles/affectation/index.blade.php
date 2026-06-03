@extends('layouts.directeur')

@section('title', 'Feuilles de route à affecter')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête avec dégradé orange --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                            <i class="fas fa-route fa-2x text-white"></i>
                        </div>
                        <div class="text-white">
                            <h1 class="h3 mb-1 fw-bold">Feuilles de route à affecter</h1>
                            <p class="mb-0 opacity-75">
                                <i class="fas fa-truck-moving me-1"></i>
                                Sélectionnez une feuille de route pour l'assigner à un convoyeur
                            </p>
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
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #ffd078;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-boxes fa-2x" style="color: #ffd078;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Total sacs</h6>
                    <h3 class="fw-bold mb-0" style="color: #b8860b;">{{ $feuilles->count() }}</h3>
                    <small class="text-muted">Sacs en attente d'affectation</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #17a2b8;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(23, 162, 184, 0.15);">
                            <i class="fas fa-truck fa-2x" style="color: #17a2b8;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Trajets uniques</h6>
                    @php
                        $trajetsUniques = $feuilles->map(function($f) {
                            return optional($f->bureauDepart)->id . '-' . optional($f->bureauArrivee)->id;
                        })->unique()->count();
                    @endphp
                    <h3 class="fw-bold mb-0" style="color: #17a2b8;">{{ $trajetsUniques }}</h3>
                    <small class="text-muted">Destinations différentes</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #ffc107;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(255, 193, 7, 0.15);">
                            <i class="fas fa-calendar-alt fa-2x" style="color: #ffc107;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Départs cette semaine</h6>
                    @php
                        $departsSemaine = $feuilles->filter(function($f) {
                            return $f->date && \Carbon\Carbon::parse($f->date)->isCurrentWeek();
                        })->count();
                    @endphp
                    <h3 class="fw-bold mb-0" style="color: #ffc107;">{{ $departsSemaine }}</h3>
                    <small class="text-muted">À organiser</small>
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
                                <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Rechercher une référence...">
                            </div>
                            <select id="filterDepart" class="form-select form-select-sm" style="width: auto;">
                                <option value="all">Tous les départs</option>
                                @foreach($feuilles->pluck('bureauDepart.nom')->unique() as $nom)
                                    <option value="{{ $nom }}">{{ $nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="text-muted small">
                            <i class="fas fa-route me-1" style="color: #ffd078;"></i>
                            Total : {{ $feuilles->count() }} feuilles
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tableau des feuilles de route --}}
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-list-ul me-2" style="color: #ffd078;"></i>
                        <span class="fw-semibold">Sacs en attente d'affectation</span>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="feuillesTable">
                            <thead class="table-light">
                                <tr>
                                    <th class="small text-uppercase">Référence</th>
                                    <th class="small text-uppercase">Date</th>
                                    <th class="small text-uppercase">Bureau départ</th>
                                    <th class="small text-uppercase">Bureau arrivée</th>
                                    <th class="small text-uppercase">État</th>
                                    <th class="text-end small text-uppercase">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($feuilles as $f)
                                    @php
                                        $etat = $f->etat;
                                        $badgeClass = match($etat) {
                                            'PANIFIER' => 'bg-warning',
                                            'EN_COURS' => 'bg-primary',
                                            'TERMINER' => 'bg-success',
                                            default => 'bg-secondary'
                                        };
                                        $badgeIcon = match($etat) {
                                            'PANIFIER' => 'fa-clock',
                                            'EN_COURS' => 'fa-truck',
                                            'TERMINER' => 'fa-check-circle',
                                            default => 'fa-circle'
                                        };

                                        // Libellés lisibles pour les états
                                        $etatLabels = [
                                            'PANIFIER' => '📋 Planifié',
                                            'EN_COURS' => '🚚 En cours de transport',
                                            'TERMINER' => '✅ Terminé',
                                        ];
                                    @endphp
                                    <tr data-depart="{{ optional($f->bureauDepart)->nom ?? '' }}"
                                        data-search="{{ strtolower($f->reference . ' ' . optional($f->bureauDepart)->nom . ' ' . optional($f->bureauArrivee)->nom) }}">
                                        <td class="fw-semibold">
                                            <i class="fas fa-box me-2" style="color: #ffd078;"></i>
                                            {{ $f->reference }}
                                        </td>
                                        <td>
                                            <i class="far fa-calendar-alt me-1" style="color: #ffd078;"></i>
                                            {{ $f->date ? \Carbon\Carbon::parse($f->date)->format('d/m/Y') : '-' }}
                                        </td>
                                        <td>
                                            <i class="fas fa-map-marker-alt me-1" style="color: #ffd078;"></i>
                                            {{ optional($f->bureauDepart)->nom ?? '-' }}
                                        </td>
                                        <td>
                                            <i class="fas fa-flag-checkered me-1" style="color: #ffd078;"></i>
                                            {{ optional($f->bureauArrivee)->nom ?? '-' }}
                                        </td>
                                        <td>
                                            <span class="badge {{ $badgeClass }} px-2 py-1">
                                                <i class="fas {{ $badgeIcon }} me-1" style="font-size: 10px;"></i>
                                                {{ $etatLabels[$etat] ?? $etat }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('directeur.feuilles.affectation.edit', $f) }}"
                                               class="btn btn-sm"
                                               style="background: #ffd078; color: #2c1a0a;">
                                                <i class="fas fa-user-check me-1"></i>Affecter
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="empty-row">
                                        <td colspan="6" class="text-center py-5">
                                            <i class="fas fa-inbox fa-4x mb-3" style="color: #ffd078;"></i>
                                            <h5 class="text-muted">Aucune feuille de route</h5>
                                            <p class="text-muted mb-0">Aucun sac en attente d'affectation pour le moment.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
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

    .form-control:focus, .form-select:focus {
        border-color: #ffd078;
        box-shadow: 0 0 0 0.2rem rgba(255, 208, 120, 0.25);
    }

    .btn-sm[style*="background: #ffd078"]:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(255, 208, 120, 0.3);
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

        .btn-sm {
            padding: 4px 8px;
            font-size: 11px;
        }

        .d-flex.justify-content-between {
            flex-direction: column;
            align-items: flex-start !important;
            gap: 10px;
        }
    }
</style>

<script>
    // Recherche et filtres dynamiques
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const filterDepart = document.getElementById('filterDepart');
        const tableRows = document.querySelectorAll('#feuillesTable tbody tr');

        function filterTable() {
            const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';
            const departFilter = filterDepart ? filterDepart.value : 'all';

            tableRows.forEach(row => {
                if (row.classList.contains('empty-row')) return;

                let showByDepart = true;
                let showBySearch = true;

                if (departFilter !== 'all') {
                    const rowDepart = row.getAttribute('data-depart');
                    showByDepart = rowDepart === departFilter;
                }

                if (searchTerm) {
                    const searchData = row.getAttribute('data-search');
                    showBySearch = searchData && searchData.includes(searchTerm);
                }

                row.style.display = (showByDepart && showBySearch) ? '' : 'none';
            });

            const visibleRows = Array.from(tableRows).filter(row =>
                !row.classList.contains('empty-row') && row.style.display !== 'none'
            );

            if (visibleRows.length === 0 && tableRows.length > 0) {
                let emptyMsg = document.querySelector('.no-result-message');
                if (!emptyMsg) {
                    const tbody = document.querySelector('#feuillesTable tbody');
                    emptyMsg = document.createElement('tr');
                    emptyMsg.className = 'no-result-message';
                    emptyMsg.innerHTML = `
                        <td colspan="6" class="text-center py-4">
                            <i class="fas fa-search fa-2x mb-2 d-block" style="color: #ffd078;"></i>
                            <span class="text-muted">Aucune feuille trouvée</span>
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
        if (filterDepart) filterDepart.addEventListener('change', filterTable);
    });
</script>
@endsection
