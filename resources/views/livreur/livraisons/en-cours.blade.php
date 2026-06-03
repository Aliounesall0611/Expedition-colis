@extends('layouts.livreur')

@section('title', "Livraisons en cours")

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête avec dégradé orange --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                            <i class="fas fa-truck-moving fa-2x text-white"></i>
                        </div>
                        <div class="text-white">
                            <h1 class="h3 mb-1 fw-bold">Livraisons en cours</h1>
                            <p class="mb-0 opacity-75">
                                <i class="fas fa-clock me-1"></i>
                                Gestion des livraisons en attente de traitement
                            </p>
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

    @if($errors->any())
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-circle fa-2x me-3"></i>
                        <div>
                            <strong>Veuillez corriger les erreurs suivantes :</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li><i class="fas fa-times-circle me-1"></i>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
    @endif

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
                    <h6 class="text-muted text-uppercase small mb-2">Total en cours</h6>
                    <h3 class="fw-bold mb-0" style="color: #b8860b;">{{ $livraisons->count() }}</h3>
                    <small class="text-muted">Livraisons à traiter</small>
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
                    <h6 class="text-muted text-uppercase small mb-2">À livrer</h6>
                    <h3 class="fw-bold mb-0" style="color: #28a745;">{{ $livraisons->where('etat', 'ASSIGNEE')->count() }}</h3>
                    <small class="text-muted">En attente de départ</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #17a2b8;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(23, 162, 184, 0.15);">
                            <i class="fas fa-money-bill-wave fa-2x" style="color: #17a2b8;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">À encaisser</h6>
                    <h3 class="fw-bold mb-0" style="color: #17a2b8;">
                        {{ $livraisons->filter(function($l) {
                            return $l->colis && $l->colis->modePaiement === 'RECEPTION' && $l->colis->statuPaiement === 'NON_PAYE';
                        })->count() }}
                    </h3>
                    <small class="text-muted">Paiement à la livraison</small>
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
                        <i class="fas fa-check-circle fa-4x mb-3" style="color: #28a745;"></i>
                        <h5 class="text-muted">Aucune livraison en cours</h5>
                        <p class="text-muted mb-0">Vous n'avez aucune livraison à traiter pour le moment.</p>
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
                                <span class="fw-semibold">Liste des livraisons en cours</span>
                                <span class="badge ms-2" style="background: #ffd078; color: #2c1a0a;">
                                    {{ $livraisons->count() }} livraison(s)
                                </span>
                            </div>
                            <div class="input-group input-group-sm" style="width: 250px;">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Rechercher...">
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="livraisonsTable">
                                <thead class="table-light">
                                    <tr>
                                        <th class="small text-uppercase">#</th>
                                        <th class="small text-uppercase">Référence</th>
                                        <th class="small text-uppercase">Client</th>
                                        <th class="small text-uppercase">Téléphone</th>
                                        <th class="small text-uppercase">Adresse</th>
                                        <th class="small text-uppercase">État</th>
                                        <th class="small text-uppercase">Montant</th>
                                        <th class="small text-uppercase">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($livraisons as $livraison)
                                        @php
                                            $colis = $livraison->colis;
                                            $etat = $livraison->etat;
                                            $badgeClass = match($etat) {
                                                'ASSIGNEE' => 'bg-warning',
                                                'EN_COURS' => 'bg-info',
                                                default => 'bg-secondary'
                                            };
                                            $searchData = strtolower($livraison->id . ' ' . ($colis->reference ?? '') . ' ' . ($colis->destinataire_nom ?? '') . ' ' . ($livraison->telephoneClient ?? ''));
                                        @endphp
                                        <tr data-search="{{ $searchData }}">
                                            <td class="fw-semibold text-muted small">#{{ $livraison->id }}</td>
                                            <td class="fw-semibold">
                                                <i class="fas fa-box me-2" style="color: #ffd078;"></i>
                                                {{ $colis->reference ?? '-' }}
                                            </td>
                                            <td>
                                                <div class="d-flex flex-column">
                                                    <span>{{ $colis->destinataire_prenom ?? '' }} {{ $colis->destinataire_nom ?? '' }}</span>
                                                    <small class="text-muted">
                                                        <i class="fas fa-id-card me-1" style="color: #ffd078;"></i>
                                                        {{ $colis->destinataire_num_piece ?? 'N/A' }}
                                                    </small>
                                                </div>
                                            </td>
                                            <td>
                                                <i class="fas fa-phone-alt me-1" style="color: #ffd078;"></i>
                                                {{ $livraison->telephoneClient ?? $colis->destinataire_telephone ?? '-' }}
                                            </td>
                                            <td>
                                                <i class="fas fa-map-marker-alt me-1" style="color: #ffd078;"></i>
                                                <span class="text-truncate d-inline-block" style="max-width: 180px;" title="{{ $livraison->adresse }}">
                                                    {{ Str::limit($livraison->adresse, 25) }}
                                                </span>
                                                @if($livraison->repere)
                                                    <small class="text-muted d-block">({{ $livraison->repere }})</small>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge {{ $badgeClass }}">
                                                    <i class="fas {{ $etat === 'ASSIGNEE' ? 'fa-clock' : 'fa-truck' }} me-1"></i>
                                                    {{ $etat === 'ASSIGNEE' ? 'Assignée' : 'En cours' }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($colis->modePaiement === 'RECEPTION' && $colis->statuPaiement === 'NON_PAYE')
                                                    <span class="fw-semibold" style="color: #17a2b8;">
                                                        {{ number_format($colis->montant, 0, ',', ' ') }} FCFA
                                                    </span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('livreur.livraisons.show', $livraison) }}"
                                                       class="btn btn-sm btn-outline-secondary"
                                                       title="Voir les détails">
                                                        <i class="fas fa-eye"></i>
                                                    </a>

                                                    @if($colis->modePaiement === 'RECEPTION' && $colis->statuPaiement === 'NON_PAYE')
                                                        <button type="button"
                                                                class="btn btn-sm btn-outline-success"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#livrerModal{{ $livraison->id }}"
                                                                title="Livrer avec encaissement">
                                                            <i class="fas fa-money-bill-wave"></i>
                                                        </button>
                                                    @else
                                                        <form action="{{ route('livreur.livraisons.livree', $livraison) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-outline-success"
                                                                    onclick="return confirm('Confirmer la livraison de ce colis ?')"
                                                                    title="Marquer comme livrée">
                                                                <i class="fas fa-check-circle"></i>
                                                            </button>
                                                        </form>
                                                    @endif

                                                    <button type="button"
                                                            class="btn btn-sm btn-outline-danger"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#echecModal{{ $livraison->id }}"
                                                            title="Marquer comme échec">
                                                        <i class="fas fa-times-circle"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>

                                        {{-- Modal pour encaissement + livraison --}}
                                        @if($colis->modePaiement === 'RECEPTION' && $colis->statuPaiement === 'NON_PAYE')
                                        <div class="modal fade" id="livrerModal{{ $livraison->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content border-0 shadow-lg">
                                                    <form action="{{ route('livreur.livraisons.livree', $livraison) }}" method="POST">
                                                        @csrf
                                                        <div class="modal-header" style="background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);">
                                                            <h5 class="modal-title text-white">
                                                                <i class="fas fa-money-bill-wave me-2"></i>Encaissement et livraison
                                                            </h5>
                                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body p-4">
                                                            <div class="mb-3">
                                                                <label class="form-label fw-semibold">Référence colis</label>
                                                                <input type="text" class="form-control" value="{{ $colis->reference }}" disabled>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label fw-semibold">Montant à encaisser (F CFA)</label>
                                                                <div class="input-group">
                                                                    <span class="input-group-text" style="background: #ffd078; color: #2c1a0a;">
                                                                        <i class="fas fa-money-bill-wave"></i>
                                                                    </span>
                                                                    <input type="number"
                                                                           name="montant_encaisse"
                                                                           class="form-control"
                                                                           min="{{ $colis->montant }}"
                                                                           value="{{ $colis->montant }}"
                                                                           required>
                                                                </div>
                                                                <small class="text-muted">Le montant minimum est de {{ number_format($colis->montant, 0, ',', ' ') }} FCFA</small>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                                                            <button type="submit" class="btn" style="background: #28a745; color: white;">
                                                                <i class="fas fa-check-circle me-1"></i>Confirmer livraison
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        @endif

                                        {{-- Modal pour motif d'échec --}}
                                        <div class="modal fade" id="echecModal{{ $livraison->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content border-0 shadow-lg">
                                                    <form action="{{ route('livreur.livraisons.echec', $livraison) }}" method="POST">
                                                        @csrf
                                                        <div class="modal-header" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
                                                            <h5 class="modal-title text-white">
                                                                <i class="fas fa-exclamation-triangle me-2"></i>Motif de l'échec
                                                            </h5>
                                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body p-4">
                                                            <div class="mb-3">
                                                                <label class="form-label fw-semibold">
                                                                    <i class="fas fa-comment me-1" style="color: #dc3545;"></i>
                                                                    Description du motif *
                                                                </label>
                                                                <textarea name="motifEchec"
                                                                          class="form-control"
                                                                          rows="4"
                                                                          required
                                                                          placeholder="Ex: Adresse introuvable, Client absent, Refus du client..."></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                                                            <button type="submit" class="btn" style="background: #dc3545; color: white;">
                                                                <i class="fas fa-paper-plane me-1"></i>Confirmer l'échec
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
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

    .btn-group .btn {
        margin: 0 2px;
        border-radius: 6px;
    }

    .modal-content {
        border-radius: 12px;
        overflow: hidden;
    }

    .form-control:focus {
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
    // Recherche dynamique
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const tableRows = document.querySelectorAll('#livraisonsTable tbody tr');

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
            });
        }
    });
</script>
@endsection
