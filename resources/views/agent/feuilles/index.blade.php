@extends('layouts.agent')

@section('title', 'Mes sacs / feuilles de route')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête avec dégradé --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="text-white">
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <div class="bg-white bg-opacity-25 rounded-circle p-2">
                                    <i class="fas fa-sack-dollar fa-2x"></i>
                                </div>
                                <div>
                                    <h1 class="h3 mb-1 fw-bold">Mes sacs de colis</h1>
                                    <p class="mb-0 opacity-75">
                                        <i class="fas fa-building me-1"></i>
                                        Bureau : <strong>{{ $bureau->nom }}</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('agent.feuilles.create') }}" class="btn btn-light">
                                <i class="fas fa-plus-circle me-2"></i>Préparer un nouveau sac
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Messages flash --}}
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

    @if(session('error'))
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                        <div>{{ session('error') }}</div>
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
                    <h6 class="text-muted text-uppercase small mb-2">Total des sacs</h6>
                    <h3 class="fw-bold mb-0">{{ $feuilles->count() }}</h3>
                    <small class="text-muted">Sacs créés et reçus</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #28a745;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(40, 167, 69, 0.15);">
                            <i class="fas fa-arrow-up fa-2x text-success"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Sacs créés</h6>
                    <h3 class="fw-bold mb-0 text-success">{{ $sacsCrees ?? 0 }}</h3>
                    <small class="text-muted">Depuis votre bureau</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #0dcaf0;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(13, 202, 240, 0.15);">
                            <i class="fas fa-arrow-down fa-2x text-info"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Sacs reçus</h6>
                    <h3 class="fw-bold mb-0 text-info">{{ $sacsRecus ?? 0 }}</h3>
                    <small class="text-muted">Réceptionnés à votre bureau</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Carte liste des sacs --}}
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                                <i class="fas fa-history me-2"></i>Historique des sacs
                            </h6>
                            <small class="text-muted">
                                <span class="badge bg-light text-dark me-1">
                                    <i class="fas fa-arrow-up text-success me-1"></i>Créés: {{ $sacsCrees ?? 0 }}
                                </span>
                                <span class="badge bg-light text-dark">
                                    <i class="fas fa-arrow-down text-info me-1"></i>Reçus: {{ $sacsRecus ?? 0 }}
                                </span>
                            </small>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <div class="input-group input-group-sm" style="width: 250px;">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Rechercher une référence...">
                            </div>
                            <span class="badge" style="background: #ffd078; color: #2c1a0a;">
                                Total : {{ $feuilles->count() }} sacs
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="sacTable">
                            <thead class="table-light">
                                <tr>
                                    <th class="small text-uppercase">Référence</th>
                                    <th class="small text-uppercase">Type</th>
                                    <th class="small text-uppercase">Date</th>
                                    <th class="small text-uppercase">Bureau départ</th>
                                    <th class="small text-uppercase">Bureau destination</th>
                                    <th class="small text-uppercase">Convoyeur</th>
                                    <th class="small text-uppercase">État</th>
                                    <th class="text-end small text-uppercase">Nb colis</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($feuilles as $f)
                                    @php
                                        $etat = $f->etat;
                                        $badgeClass = match ($etat) {
                                            'EN_PREPARATION', 'PANIFIER' => 'bg-secondary',
                                            'EN_COURS'       => 'bg-info',
                                            'ARRIVE', 'TERMINER'         => 'bg-success',
                                            'ANNULE'         => 'bg-danger',
                                            default          => 'bg-light text-dark',
                                        };
                                        $badgeIcon = match ($etat) {
                                            'EN_PREPARATION', 'PANIFIER' => 'fa-clock',
                                            'EN_COURS'       => 'fa-truck',
                                            'ARRIVE', 'TERMINER'         => 'fa-check-circle',
                                            'ANNULE'         => 'fa-ban',
                                            default          => 'fa-circle',
                                        };

                                        // Déterminer si le sac a été créé ou reçu par ce bureau
                                        $estCree = $f->bureau_depart_id == $bureau->id;
                                        $estRecu = $f->bureau_arrivee_id == $bureau->id;

                                        $typeLabel = $estCree ? 'Créé' : 'Reçu';
                                        $typeColor = $estCree ? 'success' : 'info';
                                    @endphp
                                    <tr class="sac-row" data-reference="{{ strtolower($f->reference) }}">
                                        <td class="fw-semibold">
                                            <i class="fas fa-box me-2" style="color: #ffd078;"></i>
                                            {{ $f->reference }}
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $typeColor }}-subtle text-{{ $typeColor }} border border-{{ $typeColor }}-subtle">
                                                <i class="fas fa-{{ $estCree ? 'arrow-up' : 'arrow-down' }} me-1"></i>
                                                {{ $typeLabel }}
                                            </span>
                                        </td>
                                        <td class="small">
                                            <i class="far fa-calendar-alt me-1 text-muted"></i>
                                            {{ $f->date ? \Carbon\Carbon::parse($f->date)->format('d/m/Y') : '-' }}
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-flag-checkered me-1" style="color: #ffd078;"></i>
                                                {{ optional($f->bureauDepart)->nom ?? '-' }}
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-map-marker-alt me-1" style="color: #ffd078;"></i>
                                                {{ optional($f->bureauArrivee)->nom ?? '-' }}
                                            </div>
                                        </td>
                                        <td>
    @if($f->convoyeur)
        <div class="d-flex align-items-center">
            <div class="rounded-circle bg-light p-1 me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; border: 2px solid #ffd078;">
                <i class="fas fa-user text-secondary" style="font-size: 14px;"></i>
            </div>
            <div>
                <span class="fw-semibold small">{{ $f->convoyeur->nom }} {{ $f->convoyeur->prenom ?? '' }}</span>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-info" style="font-size: 8px; padding: 2px 6px;">
                        <i class="fas fa-truck me-1" style="font-size: 8px;"></i>Convoyeur
                    </span>
                </div>
            </div>
        </div>
    @else
        <span class="text-muted">
            <i class="fas fa-user-slash me-1"></i>Non affecté
        </span>
    @endif
</td>
                                        <td>
                                            <span class="badge {{ $badgeClass }} px-2 py-1">
                                                <i class="fas {{ $badgeIcon }} me-1" style="font-size: 10px;"></i>
                                                {{ $f->etatLabel ?? $f->etat }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <span class="badge" style="background: #f8f9fa; color: #b8860b; border: 1px solid #ffd078;">
                                                <i class="fas fa-boxes me-1"></i>{{ $f->colis()->count() }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="empty-row">
                                        <td colspan="8" class="text-center py-5">
                                            <i class="fas fa-box-open fa-4x mb-3" style="color: #ffd078;"></i>
                                            <h5 class="text-muted">Aucun sac</h5>
                                            <p class="text-muted mb-0">Vous n'avez encore créé ou reçu aucun sac.</p>
                                            <a href="{{ route('agent.feuilles.create') }}" class="btn btn-sm mt-3" style="background: #ffd078; color: #2c1a0a;">
                                                <i class="fas fa-plus-circle me-1"></i>Créer mon premier sac
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Pagination --}}
                @if(method_exists($feuilles, 'links') && $feuilles->hasPages())
                    <div class="card-footer bg-white border-0 pt-0 pb-4">
                        <div class="d-flex justify-content-end">
                            {{ $feuilles->links() }}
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
        cursor: pointer;
    }

    .table tbody tr:hover {
        background-color: rgba(255, 208, 120, 0.05);
    }

    .badge {
        font-weight: 500;
    }

    .form-control:focus {
        border-color: #ffd078;
        box-shadow: 0 0 0 0.2rem rgba(255, 208, 120, 0.25);
    }

    /* Couleurs Bootstrap Subtle */
    .bg-success-subtle {
        background-color: rgba(40, 167, 69, 0.15) !important;
    }
    .bg-info-subtle {
        background-color: rgba(13, 202, 240, 0.15) !important;
    }
    .text-success {
        color: #28a745 !important;
    }
    .text-info {
        color: #0dcaf0 !important;
    }
    .border-success-subtle {
        border-color: rgba(40, 167, 69, 0.3) !important;
    }
    .border-info-subtle {
        border-color: rgba(13, 202, 240, 0.3) !important;
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem !important;
        }

        .table {
            font-size: 12px;
        }

        .table td, .table th {
            padding: 0.5rem;
        }
    }
</style>

@push('scripts')
<script>
    // Recherche dynamique
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const sacRows = document.querySelectorAll('.sac-row');

        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                const searchTerm = this.value.toLowerCase();

                sacRows.forEach(row => {
                    const reference = row.getAttribute('data-reference');
                    if (reference && reference.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });

                // Vérifier si aucun résultat
                const visibleRows = document.querySelectorAll('.sac-row[style="display: none;"]');
                const emptyRow = document.querySelector('.empty-row');

                if (visibleRows.length === sacRows.length && sacRows.length > 0) {
                    if (!document.querySelector('.no-result-row')) {
                        const tbody = document.querySelector('#sacTable tbody');
                        const noResult = document.createElement('tr');
                        noResult.className = 'no-result-row';
                        noResult.innerHTML = `
                            <td colspan="8" class="text-center py-4">
                                <i class="fas fa-search fa-2x mb-2 d-block" style="color: #ffd078;"></i>
                                <span class="text-muted">Aucun sac trouvé pour "${searchTerm}"</span>
                            </td>
                        `;
                        tbody.appendChild(noResult);
                    }
                } else {
                    const noResultRow = document.querySelector('.no-result-row');
                    if (noResultRow) noResultRow.remove();
                }
            });
        }
    });
</script>
@endpush
@endsection
