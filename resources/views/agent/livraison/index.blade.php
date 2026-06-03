@extends('layouts.agent')

@section('title', 'Livraisons à domicile')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête avec dégradé orange --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                            <i class="fas fa-truck-fast fa-2x text-white"></i>
                        </div>
                        <div class="text-white">
                            <h1 class="h3 mb-1 fw-bold">Colis à livrer à domicile</h1>
                            @isset($bureau)
                                <p class="mb-0 opacity-75">
                                    <i class="fas fa-building me-1"></i>
                                    Bureau destinataire : <strong>{{ $bureau->nom }}</strong>
                                </p>
                            @endisset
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

    <div class="row">
        <div class="col-lg-12">

            @if(! $hasBureau)
                <div class="alert alert-warning border-0 shadow-sm" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Aucun bureau n'est associé à votre compte agent.
                </div>
            @elseif($colis->isEmpty())
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-truck fa-4x mb-3" style="color: #ffd078;"></i>
                        <h5 class="text-muted">Aucune livraison à domicile</h5>
                        <p class="text-muted mb-0">Aucun colis à livrer à domicile pour le moment.</p>
                    </div>
                </div>
            @else
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pt-4 pb-0">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <i class="fas fa-list-ul me-2" style="color: #ffd078;"></i>
                                <span class="fw-semibold">Liste des colis à livrer</span>
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <div class="input-group input-group-sm" style="width: 250px;">
                                    <span class="input-group-text bg-white border-end-0">
                                        <i class="fas fa-search text-muted"></i>
                                    </span>
                                    <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Rechercher...">
                                </div>
                                <span class="badge" style="background: #ffd078; color: #2c1a0a;">
                                    Total : {{ $colis->count() }} colis
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="livraisonsTable">
                                <thead class="table-light">
                                    <tr>
                                        <th class="small text-uppercase" style="width: 50px;">#</th>
                                        <th class="small text-uppercase">Référence</th>
                                        <th class="small text-uppercase">Client</th>
                                        <th class="small text-uppercase">Téléphone</th>
                                        <th class="small text-uppercase">Statut</th>
                                        <th class="small text-uppercase">Mode</th>
                                        <th class="small text-uppercase">Montant</th>
                                        <th class="text-end small text-uppercase">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($colis as $c)
                                        @php
                                            $status = $c->statuCourant;
                                            $badgeClass = match ($status) {
                                                'ARRIVE_AU_BUREAU_DEST'     => 'bg-primary',
                                                'EN_ATTENTE_LIVRAISON_DOM'  => 'bg-warning',
                                                'EN_LIVRAISON_DOM'          => 'bg-info',
                                                'LIVRE_DOMICILE'            => 'bg-success',
                                                'ECHEC_LIVRAISON_DOM'       => 'bg-danger',
                                                default                     => 'bg-secondary',
                                            };
                                            $badgeIcon = match ($status) {
                                                'ARRIVE_AU_BUREAU_DEST'     => 'fa-flag-checkered',
                                                'EN_ATTENTE_LIVRAISON_DOM'  => 'fa-clock',
                                                'EN_LIVRAISON_DOM'          => 'fa-truck',
                                                'LIVRE_DOMICILE'            => 'fa-check-circle',
                                                'ECHEC_LIVRAISON_DOM'       => 'fa-exclamation-circle',
                                                default                     => 'fa-circle',
                                            };
                                            $searchData = strtolower($c->id . ' ' . $c->reference . ' ' . $c->destinataire_nom . ' ' . $c->destinataire_prenom . ' ' . $c->destinataire_telephone);
                                        @endphp
                                        <tr class="livraison-row" data-search="{{ $searchData }}">
                                            <td class="text-muted small fw-semibold">
                                                #{{ $c->id }}
                                            </td>
                                            <td class="fw-semibold">
                                                <a href="{{ route('agent.colis.show', $c) }}" class="text-decoration-none" style="color: #b8860b;">
                                                    <i class="fas fa-box me-1" style="color: #ffd078;"></i>
                                                    {{ $c->reference }}
                                                </a>
                                            </td>
                                            <td>
                                                <div class="d-flex flex-column">
                                                    <span class="fw-semibold">{{ $c->destinataire_prenom }} {{ $c->destinataire_nom }}</span>
                                                    <small class="text-muted">
                                                        <i class="fas fa-id-card me-1" style="color: #ffd078;"></i>
                                                        {{ $c->destinataire_type_piece ?? 'CNI' }} : {{ $c->destinataire_num_piece ?? '-' }}
                                                    </small>
                                                </div>
                                            </td>
                                            <td>
                                                <i class="fas fa-phone-alt me-1" style="color: #ffd078;"></i>
                                                {{ $c->destinataire_telephone }}
                                            </td>
                                            <td>
                                                <span class="badge {{ $badgeClass }} px-2 py-1">
                                                    <i class="fas {{ $badgeIcon }} me-1" style="font-size: 10px;"></i>
                                                    {{ $c->statuCourantLabel ?? $c->statuCourant }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge" style="background: rgba(255, 208, 120, 0.15); color: #b8860b;">
                                                    <i class="fas fa-home me-1"></i>
                                                    {{ $c->modeRetraitLabel ?? $c->modeRetrait }}
                                                </span>
                                            </td>
                                            <td class="fw-semibold" style="color: #b8860b;">
                                                {{ number_format($c->montant, 0, ',', ' ') }} F CFA
                                            </td>
                                            <td class="text-end">
                                                <div class="btn-group" role="group">
                                                    @if(
                                                        $c->modeRetrait === 'DOMICILE'
                                                        && in_array($c->statuCourant, [
                                                            'ARRIVE_AU_BUREAU_DEST',
                                                            'EN_ATTENTE_LIVRAISON_DOM',
                                                            'EN_LIVRAISON_DOM'
                                                        ])
                                                    )
                                                        <a href="{{ route('agent.colis.livraison.create', $c) }}"
                                                           class="btn btn-sm"
                                                           style="background: #ffc107; color: #2c1a0a;">
                                                            <i class="fas fa-truck me-1"></i>Préparer
                                                        </a>
                                                    @endif

                                                    <a href="{{ route('agent.colis.show', $c) }}"
                                                       class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-eye me-1"></i>Voir
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Pagination --}}
                    @if(method_exists($colis, 'links') && $colis->hasPages())
                        <div class="card-footer bg-white border-0 pt-0 pb-4">
                            <div class="d-flex justify-content-end">
                                {{ $colis->links() }}
                            </div>
                        </div>
                    @endif
                </div>
            @endif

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

    .btn-outline-primary {
        border-color: #ffd078;
        color: #b8860b;
    }

    .btn-outline-primary:hover {
        background-color: #ffd078;
        border-color: #ffd078;
        color: #2c1a0a;
    }

    .btn-sm[style*="background: #ffc107"]:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(255, 193, 7, 0.3);
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem !important;
        }

        .btn-group {
            display: flex;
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
    }
</style>

<script>
    // Recherche dynamique
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const tableRows = document.querySelectorAll('.livraison-row');

        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                const searchTerm = this.value.toLowerCase();

                tableRows.forEach(row => {
                    const searchData = row.getAttribute('data-search');
                    if (searchData && searchData.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });

                // Afficher un message si aucun résultat
                const visibleRows = Array.from(tableRows).filter(row => row.style.display !== 'none');
                const tbody = document.querySelector('#livraisonsTable tbody');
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
                        tbody.appendChild(noResult);
                    }
                } else if (existingMsg) {
                    existingMsg.remove();
                }
            });
        }
    });
</script>
@endsection
