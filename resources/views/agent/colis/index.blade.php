@extends('layouts.agent')

@section('title', 'Mes colis')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- Messages flash --}}
    @if(session('success'))
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
    @endif

    {{-- En-tête avec dégradé orange --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="text-white">
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <div class="bg-white bg-opacity-25 rounded-circle p-2">
                                    <i class="fas fa-boxes fa-2x"></i>
                                </div>
                                <div>
                                    <h1 class="h3 mb-1 fw-bold">Gestion des colis</h1>
                                    @isset($bureau)
                                        <p class="mb-0 opacity-75">
                                            <i class="fas fa-building me-1"></i>Bureau : {{ $bureau->nom }}
                                        </p>
                                    @endisset
                                </div>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('agent.colis.create') }}" class="btn btn-light">
                                <i class="fas fa-plus-circle me-2"></i>Nouveau colis
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Messages d'état --}}
    @if(! $hasBureau)
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-warning border-0 shadow-sm" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Aucun bureau n'est associé à votre compte agent. Veuillez contacter l'administrateur.
                </div>
            </div>
        </div>
    @elseif($colis->isEmpty())
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-inbox fa-4x mb-3" style="color: #ffd078;"></i>
                        <h5 class="text-muted">Aucun colis enregistré</h5>
                        <p class="text-muted mb-3">Vous n'avez encore enregistré aucun colis pour ce bureau.</p>
                        <a href="{{ route('agent.colis.create') }}" class="btn" style="background: #ffd078; color: #2c1a0a;">
                            <i class="fas fa-plus-circle me-2"></i>Enregistrer mon premier colis
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if($hasBureau && $colis->isNotEmpty())
        {{-- ALERTE : Colis à mettre en guichet --}}
        @php
            $nbColisArrives = \App\Models\Coli::where('bureau_destinataire_id', $bureau->id)
                ->where('statuCourant', 'ARRIVE_AU_BUREAU_DEST')
                ->whereNull('dateRetourInitie')
                ->count();
        @endphp

        @if($nbColisArrives > 0)
            <div class="row mb-4">
                <div class="col-12">
                    <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-box-open fa-2x me-3" style="color: #ffd078;"></i>
                            <div>
                                <strong class="d-block">{{ $nbColisArrives }} colis arrivés en attente de mise en guichet</strong>
                                <small>Ces colis sont au bureau mais pas encore disponibles pour le retrait.</small>
                            </div>
                            <div class="ms-auto">
                                <form action="{{ route('agent.colis.mettre-pret-retrait-masse') }}" method="POST"
                                      onsubmit="return confirm('Confirmer la mise en guichet de tous ces colis ?');">
                                    @csrf
                                    <button type="submit" class="btn" style="background: #ffd078; color: #2c1a0a;">
                                        <i class="fas fa-check-double me-1"></i>Tout mettre en guichet
                                    </button>
                                </form>
                            </div>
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
                                <i class="fas fa-box fa-2x" style="color: #ffd078;"></i>
                            </div>
                        </div>
                        <h6 class="text-muted text-uppercase small mb-2">Total colis</h6>
                        <h3 class="fw-bold mb-0">{{ $colis->total() }}</h3>
                        <small class="text-muted">Colis enregistrés</small>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #ffd078;">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="rounded p-3" style="background: rgba(255, 208, 120, 0.15);">
                                <i class="fas fa-money-bill-wave fa-2x" style="color: #ffd078;"></i>
                            </div>
                        </div>
                        <h6 class="text-muted text-uppercase small mb-2">Montant total</h6>
                        <h4 class="fw-bold mb-0">{{ number_format($colis->sum('montant'), 0, ',', ' ') }}</h4>
                        <small class="text-muted">F CFA</small>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #ffd078;">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="rounded p-3" style="background: rgba(255, 208, 120, 0.15);">
                                <i class="fas fa-truck fa-2x" style="color: #ffd078;"></i>
                            </div>
                        </div>
                        <h6 class="text-muted text-uppercase small mb-2">En cours</h6>
                        @php
                            $enCours = $colis->filter(fn($c) =>
                                $c->statuCourant !== 'LIVRE_BUREAU' &&
                                $c->statuCourant !== 'LIVRE_DOMICILE' &&
                                $c->statuCourant !== 'RETOURNE_ORIGINE'
                            )->count();
                        @endphp
                        <h3 class="fw-bold mb-0">{{ $enCours }}</h3>
                        <small class="text-muted">Colis non clôturés</small>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #ffd078;">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="rounded p-3" style="background: rgba(255, 208, 120, 0.15);">
                                <i class="fas fa-check-circle fa-2x" style="color: #ffd078;"></i>
                            </div>
                        </div>
                        <h6 class="text-muted text-uppercase small mb-2">Taux de livraison</h6>
                        @php
                            $total = $colis->count();
                            $livres = $colis->filter(fn($c) =>
                                $c->statuCourant === 'LIVRE_BUREAU' ||
                                $c->statuCourant === 'LIVRE_DOMICILE'
                            )->count();
                            $taux = $total > 0 ? round(($livres / $total) * 100) : 0;
                        @endphp
                        <h3 class="fw-bold mb-0">{{ $taux }}%</h3>
                        <small class="text-muted">{{ $livres }}/{{ $total }} livrés</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Filtres rapides --}}
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body py-3">
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn btn-sm active" data-filter="all" style="background: #ffd078; color: #2c1a0a; border: none;">
                                <i class="fas fa-list me-1"></i>Tous
                            </button>
                            <button class="btn btn-sm btn-outline-secondary" data-filter="ENREGISTRE">
                                <i class="fas fa-clock me-1"></i>Enregistrés
                            </button>
                            <button class="btn btn-sm btn-outline-secondary" data-filter="EN_EXPEDITION">
                                <i class="fas fa-truck me-1"></i>En expédition
                            </button>
                            <button class="btn btn-sm btn-outline-secondary" data-filter="ARRIVE_AU_BUREAU_DEST,PRET_RETRAIT_BUREAU">
                                <i class="fas fa-flag-checkered me-1"></i>Arrivés
                            </button>
                            <button class="btn btn-sm btn-outline-secondary" data-filter="LIVRE_BUREAU,LIVRE_DOMICILE">
                                <i class="fas fa-check-circle me-1"></i>Livrés
                            </button>
                            <div class="ms-auto">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white border-end-0">
                                        <i class="fas fa-search text-muted"></i>
                                    </span>
                                    <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Rechercher...">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Liste des colis --}}
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pt-4 pb-0">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <i class="fas fa-list-ul me-2" style="color: #ffd078;"></i>
                                <span class="fw-semibold">Liste des colis</span>
                                <span class="text-muted small ms-2">
                                    ({{ $colis->firstItem() }}–{{ $colis->lastItem() }} sur {{ $colis->total() }})
                                </span>
                            </div>
                            <div>
                                <button class="btn btn-sm btn-outline-secondary" onclick="window.print()">
                                    <i class="fas fa-print me-1"></i>Imprimer
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="card-body pt-3">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="colisTable">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-muted small text-uppercase">#</th>
                                        <th class="text-muted small text-uppercase">Référence</th>
                                        <th class="text-muted small text-uppercase">Destinataire</th>
                                        <th class="text-muted small text-uppercase">Colis</th>
                                        <th class="text-muted small text-uppercase">Poids</th>
                                        <th class="text-muted small text-uppercase">Montant</th>
                                        <th class="text-muted small text-uppercase">Statut</th>
                                        <th class="text-muted small text-uppercase">Création</th>
                                        <th class="text-end text-muted small text-uppercase">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($colis as $c)
                                        <tr data-status="{{ $c->statuCourant }}">
                                            <td class="text-muted small fw-semibold">
                                                #{{ $c->id }}
                                            </td>
                                            <td>
                                                <div class="fw-semibold">
                                                    <a href="{{ route('agent.colis.show', $c) }}" class="text-decoration-none" style="color: #b8860b;">
                                                        {{ $c->reference }}
                                                    </a>
                                                </div>
                                                <div class="small text-muted">
                                                    <i class="fas fa-map-marker-alt me-1"></i>
                                                    {{ optional($c->bureauDestinataire)->nom ?? 'Bureau inconnu' }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="fw-semibold">
                                                    {{ $c->destinataire_prenom }} {{ $c->destinataire_nom }}
                                                </div>
                                                <div class="small text-muted">
                                                    <i class="fas fa-phone-alt me-1"></i>
                                                    {{ $c->destinataire_telephone }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="small">
                                                    <i class="fas fa-tag me-1 text-muted"></i>
                                                    {{ Str::limit($c->contenu, 30) }}
                                                </div>
                                                <div class="small text-muted">
                                                    {{ $c->natureColisLabel ?? $c->natureColis }}
                                                </div>
                                            </td>
                                            <td class="small">
                                                <i class="fas fa-weight-hanging me-1 text-muted"></i>
                                                {{ $c->poids }} kg
                                            </td>
                                            <td class="small fw-semibold" style="color: #b8860b;">
                                                {{ number_format($c->montant, 0, ',', ' ') }} FCFA
                                            </td>
                                            <td>
                                                @php
                                                    $status = $c->statuCourant;
                                                    $badgeClass = match ($status) {
                                                        'ENREGISTRE'           => 'bg-secondary',
                                                        'EN_EXPEDITION'        => 'bg-info',
                                                        'ARRIVE_AU_BUREAU_DEST',
                                                        'PRET_RETRAIT_BUREAU'  => 'bg-primary',
                                                        'LIVRE_BUREAU',
                                                        'LIVRE_DOMICILE'       => 'bg-success',
                                                        'ECHEC_LIVRAISON_DOM',
                                                        'EN_RETOUR_ORIGINE',
                                                        'RETOURNE_ORIGINE'     => 'bg-danger',
                                                        default                => 'bg-light text-dark',
                                                    };
                                                @endphp
                                                <span class="badge {{ $badgeClass }} px-2 py-1">
                                                    <i class="fas fa-circle me-1" style="font-size: 6px;"></i>
                                                    {{ $c->statuCourantLabel ?? $c->statuCourant }}
                                                </span>
                                            </td>
                                            <td class="small text-muted">
                                                <i class="far fa-calendar-alt me-1"></i>
                                                {{ $c->dateCreation?->format('d/m/Y') ?? $c->dateCreation }}
                                            </td>
                                            <td class="text-end">
                                                <div class="btn-group" role="group">
                                                    {{-- Bouton Détails --}}
                                                    <a href="{{ route('agent.colis.show', $c) }}"
                                                       class="btn btn-sm"
                                                       style="background: #ffd078; color: #2c1a0a;"
                                                       title="Détails">
                                                        <i class="fas fa-eye"></i>
                                                    </a>

                                                    {{-- Bouton Modifier (uniquement pour ENREGISTRE) --}}
                                                    @if($c->statuCourant === 'ENREGISTRE')
                                                        <a href="{{ route('agent.colis.edit', $c) }}"
                                                           class="btn btn-sm btn-outline-warning"
                                                           title="Modifier">
                                                            <i class="fas fa-edit"></i>
                                                        </a>

                                                        <form action="{{ route('agent.colis.destroy', $c) }}"
                                                              method="POST"
                                                              class="d-inline"
                                                              onsubmit="return confirm('Supprimer définitivement ce colis ?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                    class="btn btn-sm btn-outline-danger"
                                                                    title="Supprimer">
                                                                <i class="fas fa-trash-alt"></i>
                                                            </button>
                                                        </form>
                                                    @endif

                                                    {{-- Bouton Guichet (colis arrivés normaux) --}}
                                                    @if($c->statuCourant === 'ARRIVE_AU_BUREAU_DEST' && !$c->dateRetourInitie)
                                                        <form action="{{ route('agent.colis.mettre-pret-retrait-masse') }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-success" title="Mettre en guichet"
                                                                    onclick="return confirm('Mettre ce colis à disposition au guichet ?');">
                                                                <i class="fas fa-check-circle me-1"></i>Guichet
                                                            </button>
                                                        </form>
                                                    @endif

                                                    {{-- Bouton Réceptionner le retour (retours arrivés au bureau d'origine) --}}
                                                    @if($c->statuCourant === 'ARRIVE_AU_BUREAU_DEST' && $c->dateRetourInitie)
                                                        <form action="{{ route('agent.colis.confirmer-reception-retour', $c) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-info" title="Réceptionner le retour"
                                                                    onclick="return confirm('Confirmer la réception définitive de ce colis retourné ?');">
                                                                <i class="fas fa-check-double me-1"></i>Réceptionner
                                                            </button>
                                                        </form>
                                                    @endif

                                                    {{-- Bouton Initier retour (colis PRET_RETRAIT_BUREAU avec date dépassée) --}}
                                                    @if($c->statuCourant === 'PRET_RETRAIT_BUREAU' && $c->datelimite < now())
                                                        <button type="button"
                                                                class="btn btn-sm btn-danger"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#retourModal{{ $c->id }}"
                                                                title="Initier retour">
                                                            <i class="fas fa-undo-alt me-1"></i>Retour
                                                        </button>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                    @endforeach
                                </tbody>
                            <tr>
                        </div>
                    </div>

                    @if(method_exists($colis, 'links') && $colis->hasPages())
                        <div class="card-footer bg-white border-0 pt-0 pb-4">
                            <div class="d-flex justify-content-end">
                                {{ $colis->links() }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>

{{-- Modals pour initier le retour --}}
@foreach($colis as $c)
    @if($c->statuCourant === 'PRET_RETRAIT_BUREAU' && $c->datelimite < now())
        <div class="modal fade" id="retourModal{{ $c->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg">
                    <form action="{{ route('agent.retours.initier', $c) }}" method="POST">
                        @csrf
                        <div class="modal-header" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
                            <h5 class="modal-title text-white">
                                <i class="fas fa-undo-alt me-2"></i>Initier le retour du colis
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Colis concerné</label>
                                <input type="text" class="form-control" value="{{ $c->reference }}" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-comment me-1" style="color: #dc3545;"></i>
                                    Motif du retour <span class="text-danger">*</span>
                                </label>
                                <select name="motif_retour" class="form-select" required>
                                    <option value="">-- Sélectionner un motif --</option>
                                    <option value="NON_RETIRE_BUREAU">🏢 Non retiré au bureau (délai dépassé)</option>
                                    <option value="ECHEC_LIVRAISON_DOMICILE">🏠 Échec de livraison à domicile</option>
                                    <option value="REFUS_CLIENT">❌ Refus du client</option>
                                    <option value="ADRESSE_INEXACTE">📍 Adresse inexacte</option>
                                    <option value="CLIENT_ABSENT">🚪 Client absent après plusieurs tentatives</option>
                                    <option value="AUTRE">📝 Autre motif</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Commentaire (optionnel)</label>
                                <textarea name="commentaire" class="form-control" rows="3" placeholder="Informations complémentaires..."></textarea>
                            </div>
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <small>Cette action marquera le colis comme "En retour vers le bureau d'origine".</small>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn" style="background: #dc3545; color: white;">
                                <i class="fas fa-paper-plane me-1"></i>Confirmer le retour
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endforeach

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

    .btn-group .btn {
        margin: 0 2px;
        border-radius: 6px;
    }

    .btn-group .btn:first-child {
        margin-left: 0;
    }

    .btn-group .btn:last-child {
        margin-right: 0;
    }

    .btn-outline-secondary:hover {
        background-color: #ffd078;
        border-color: #ffd078;
        color: #2c1a0a;
    }

    .form-control:focus {
        border-color: #ffd078;
        box-shadow: 0 0 0 0.2rem rgba(255, 208, 120, 0.25);
    }

    .modal-content {
        border-radius: 12px;
        overflow: hidden;
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem !important;
        }

        .table {
            font-size: 12px;
        }

        .btn-group .btn {
            padding: 0.25rem 0.5rem;
        }
    }
</style>

<script>
    // Filtrage dynamique
    document.addEventListener('DOMContentLoaded', function() {
        const filterButtons = document.querySelectorAll('[data-filter]');
        const searchInput = document.getElementById('searchInput');
        const tableRows = document.querySelectorAll('#colisTable tbody tr');

        function filterTable() {
            const activeFilter = document.querySelector('[data-filter].active');
            const filterValue = activeFilter ? activeFilter.getAttribute('data-filter') : 'all';
            const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';

            tableRows.forEach(row => {
                let showByStatus = false;

                if (filterValue === 'all') {
                    showByStatus = true;
                } else {
                    const status = row.getAttribute('data-status');
                    const statuses = filterValue.split(',');
                    showByStatus = statuses.includes(status);
                }

                let showBySearch = true;
                if (searchTerm) {
                    const rowText = row.textContent.toLowerCase();
                    showBySearch = rowText.includes(searchTerm);
                }

                row.style.display = (showByStatus && showBySearch) ? '' : 'none';
            });

            // Afficher un message si aucun résultat
            const visibleRows = Array.from(tableRows).filter(row => row.style.display !== 'none');
            if (visibleRows.length === 0 && tableRows.length > 0) {
                if (!document.querySelector('.no-result-message')) {
                    const tbody = document.querySelector('#colisTable tbody');
                    const noResult = document.createElement('tr');
                    noResult.className = 'no-result-message';
                    noResult.innerHTML = `
                        <td colspan="9" class="text-center py-4">
                            <i class="fas fa-search fa-2x mb-2 d-block" style="color: #ffd078;"></i>
                            <span class="text-muted">Aucun colis trouvé</span>
                        </td>
                    `;
                    tbody.appendChild(noResult);
                }
            } else {
                const noResult = document.querySelector('.no-result-message');
                if (noResult) noResult.remove();
            }
        }

        // Filtres par statut
        filterButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                filterButtons.forEach(b => {
                    b.classList.remove('active');
                    b.style.background = '';
                    b.style.color = '';
                });
                this.classList.add('active');
                this.style.background = '#ffd078';
                this.style.color = '#2c1a0a';
                filterTable();
            });
        });

        // Recherche
        if (searchInput) {
            searchInput.addEventListener('keyup', filterTable);
        }
    });
</script>
@endsection
