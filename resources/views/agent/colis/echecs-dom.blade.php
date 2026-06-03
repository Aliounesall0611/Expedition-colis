@extends('layouts.agent')

@section('title', 'Colis en échec de livraison domicile')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête avec dégradé orange --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                            <i class="fas fa-exclamation-triangle fa-2x text-white"></i>
                        </div>
                        <div class="text-white">
                            <h1 class="h3 mb-1 fw-bold">Colis en échec de livraison</h1>
                            @isset($bureau)
                                <p class="mb-0 opacity-75">
                                    <i class="fas fa-building me-1"></i>
                                    Bureau de rattachement : <strong>{{ $bureau->nom }}</strong>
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

    {{-- États --}}
    @if(! $hasBureau)
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-warning border-0 shadow-sm" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Aucun bureau n'est associé à votre compte agent.
                </div>
            </div>
        </div>
    @elseif($colis->isEmpty())
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-check-circle fa-4x mb-3" style="color: #ffd078;"></i>
                        <h5 class="text-muted">Aucun colis en échec</h5>
                        <p class="text-muted mb-0">Aucun colis en échec de livraison à domicile pour le moment.</p>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if($hasBureau && $colis->isNotEmpty())
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pt-4 pb-0">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <i class="fas fa-list-ul me-2" style="color: #ffd078;"></i>
                                <span class="fw-semibold">Liste des colis en échec</span>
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
                            <table class="table table-hover align-middle mb-0" id="echecTable">
                                <thead class="table-light">
                                    <tr>
                                        <th class="small text-uppercase">Référence</th>
                                        <th class="small text-uppercase">Client</th>
                                        <th class="small text-uppercase">Téléphone</th>
                                        <th class="small text-uppercase">Motif d'échec</th>
                                        <th class="text-end small text-uppercase">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($colis as $c)
                                        @php
                                            $livraison = $c->livraisonDomicile;
                                            $searchData = strtolower($c->reference . ' ' . $c->destinataire_nom . ' ' . $c->destinataire_prenom . ' ' . $c->destinataire_telephone);
                                        @endphp
                                        <tr data-search="{{ $searchData }}">
                                            <td class="fw-semibold">
                                                <i class="fas fa-box me-2" style="color: #ffd078;"></i>
                                                {{ $c->reference }}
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
                                                @if($livraison?->motifEchec)
                                                    <span class="badge bg-danger mb-1">
                                                        <i class="fas fa-times-circle me-1"></i>
                                                        Échec : {{ $livraison->etat ?? 'ECHEC' }}
                                                    </span>
                                                    <div class="small text-muted mt-1">
                                                        <i class="fas fa-comment me-1"></i>
                                                        {{ $livraison->motifEchec }}
                                                    </div>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <div class="btn-group" role="group">
                                                    <button type="button"
                                                            class="btn btn-sm"
                                                            style="background: #28a745; color: white;"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#reprogModal{{ $c->id }}">
                                                        <i class="fas fa-calendar-alt me-1"></i>Reprogrammer
                                                    </button>

                                                    <form action="{{ route('agent.colis.marquer_pret_retrait', $c) }}"
                                                          method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-primary">
                                                            <i class="fas fa-hand-holding-heart me-1"></i>Retrait bureau
                                                        </button>
                                                    </form>

                                                    <form action="{{ route('agent.colis.marquer_retour_origine', $c) }}"
                                                          method="POST" class="d-inline"
                                                          onsubmit="return confirm('Marquer ce colis en retour vers le bureau d\'origine ?');">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-outline-warning">
                                                            <i class="fas fa-undo-alt me-1"></i>Retour origine
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>

                                        {{-- Modal reprogrammation --}}
                                        <div class="modal fade" id="reprogModal{{ $c->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                                <div class="modal-content border-0 shadow-lg">
                                                    <form action="{{ route('agent.colis.reprogrammer_livraison', $c) }}" method="POST">
                                                        @csrf
                                                        <div class="modal-header" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 100%);">
                                                            <h5 class="modal-title text-white">
                                                                <i class="fas fa-calendar-plus me-2"></i>
                                                                Reprogrammer la livraison – {{ $c->reference }}
                                                            </h5>
                                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                        </div>

                                                        <div class="modal-body p-4">
                                                            <div class="row g-3">
                                                                <div class="col-md-8">
                                                                    <label class="form-label fw-semibold">
                                                                        <i class="fas fa-map-marker-alt me-1" style="color: #ffd078;"></i>
                                                                        Adresse de livraison
                                                                    </label>
                                                                    <div class="input-group">
                                                                        <span class="input-group-text" style="background: #ffd078; border: none;">
                                                                            <i class="fas fa-home" style="color: #2c1a0a;"></i>
                                                                        </span>
                                                                        <input type="text"
                                                                               name="adresse"
                                                                               class="form-control"
                                                                               required
                                                                               value="{{ old('adresse', $livraison->adresse ?? '') }}">
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-4">
                                                                    <label class="form-label fw-semibold">
                                                                        <i class="fas fa-location-dot me-1" style="color: #ffd078;"></i>
                                                                        Repère
                                                                    </label>
                                                                    <input type="text"
                                                                           name="repere"
                                                                           class="form-control"
                                                                           value="{{ old('repere', $livraison->repere ?? '') }}">
                                                                </div>

                                                                <div class="col-md-4">
                                                                    <label class="form-label fw-semibold">
                                                                        <i class="fas fa-phone me-1" style="color: #ffd078;"></i>
                                                                        Téléphone client
                                                                    </label>
                                                                    <input type="text"
                                                                           name="telephoneClient"
                                                                           class="form-control"
                                                                           required
                                                                           value="{{ old('telephoneClient', $c->destinataire_telephone) }}">
                                                                </div>

                                                                <div class="col-md-4">
                                                                    <label class="form-label fw-semibold">
                                                                        <i class="fas fa-id-card me-1" style="color: #ffd078;"></i>
                                                                        N° pièce d'identité
                                                                    </label>
                                                                    <input type="text"
                                                                           name="numId"
                                                                           class="form-control"
                                                                           required
                                                                           value="{{ old('numId', $livraison->numId ?? $c->destinataire_num_piece ?? '') }}">
                                                                </div>

                                                                <div class="col-md-4">
                                                                    <label class="form-label fw-semibold">
                                                                        <i class="fas fa-calendar me-1" style="color: #ffd078;"></i>
                                                                        Date de livraison
                                                                    </label>
                                                                    <input type="date"
                                                                           name="date"
                                                                           class="form-control"
                                                                           required
                                                                           value="{{ old('date', optional($livraison)->date ?? now()->toDateString()) }}">
                                                                </div>

                                                                <div class="col-md-6">
                                                                    <label class="form-label fw-semibold">
                                                                        <i class="fas fa-user me-1" style="color: #ffd078;"></i>
                                                                        Livreur
                                                                    </label>
                                                                    <select name="livreur_id" class="form-select" required>
                                                                        <option value="">-- Sélectionner --</option>
                                                                        @foreach($livreurs as $livreur)
                                                                            <option value="{{ $livreur->id }}">
                                                                                {{ $livreur->user->prenom ?? '' }} {{ $livreur->user->nom ?? '' }}
                                                                                ({{ $livreur->zone_couvert }})
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>

                                                                <div class="col-md-6">
                                                                    <label class="form-label fw-semibold">
                                                                        <i class="fas fa-truck me-1" style="color: #ffd078;"></i>
                                                                        Véhicule
                                                                    </label>
                                                                    <select name="vehicule_id" class="form-select" required>
                                                                        <option value="">-- Sélectionner --</option>
                                                                        @foreach($vehicules as $vehicule)
                                                                            <option value="{{ $vehicule->id }}">
                                                                                {{ $vehicule->immatriculation }}
                                                                                ({{ $vehicule->typeVehicule }})
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="modal-footer bg-light">
                                                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                                                <i class="fas fa-times me-1"></i>Annuler
                                                            </button>
                                                            <button type="submit" class="btn" style="background: #28a745; color: white;">
                                                                <i class="fas fa-save me-1"></i>Valider la reprogrammation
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

    .btn-outline-secondary:hover {
        background-color: #ffd078;
        border-color: #ffd078;
        color: #2c1a0a;
    }

    .form-control:focus, .form-select:focus {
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
        const tableRows = document.querySelectorAll('#echecTable tbody tr');

        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                const searchTerm = this.value.toLowerCase();

                tableRows.forEach(row => {
                    if (row.getAttribute('data-search')) {
                        const searchData = row.getAttribute('data-search');
                        if (searchData.includes(searchTerm)) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    }
                });
            });
        }
    });
</script>
@endsection
