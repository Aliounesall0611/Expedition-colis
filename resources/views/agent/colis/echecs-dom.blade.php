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

                                                    {{-- NOUVEAU BOUTON RETOUR AVEC MODAL --}}
                                                    <button type="button"
                                                            class="btn btn-sm btn-outline-warning"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#retourModal{{ $c->id }}">
                                                        <i class="fas fa-undo-alt me-1"></i>Retour origine
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>

                                        {{-- MODAL REPROGRAMMATION --}}
                                        <div class="modal fade" id="reprogModal{{ $c->id }}" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="true">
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

                                        {{-- MODAL RETOUR ORIGINE AVEC INFORMATIONS COMPLÈTES --}}
                                        <div class="modal fade" id="retourModal{{ $c->id }}" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="true">
                                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                                <div class="modal-content border-0 shadow-lg">
                                                    <form action="{{ route('agent.retours.initier', $c) }}" method="POST">
                                                        @csrf
                                                        <div class="modal-header" style="background: linear-gradient(135deg, #dc3545 0%, #8b0000 100%);">
                                                            <h5 class="modal-title text-white">
                                                                <i class="fas fa-undo-alt me-2"></i>
                                                                Retour vers l'origine – {{ $c->reference }}
                                                            </h5>
                                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                        </div>

                                                        <div class="modal-body p-4">
                                                            {{-- Informations récapitulatives du colis --}}
                                                            <div class="alert alert-info border-0">
                                                                <div class="row g-3">
                                                                    {{-- En-tête --}}
                                                                    <div class="col-12">
                                                                        <div class="d-flex align-items-center justify-content-between">
                                                                            <h6 class="mb-0">
                                                                                <i class="fas fa-box me-2" style="color: #dc3545;"></i>
                                                                                Informations du colis
                                                                            </h6>
                                                                            <span class="badge" style="background: #dc3545; color: white;">
                                                                                {{ $c->reference }}
                                                                            </span>
                                                                        </div>
                                                                        <hr>
                                                                    </div>

                                                                    {{-- EXPÉDITEUR --}}
                                                                    <div class="col-12">
                                                                        <div class="d-flex align-items-center mb-2">
                                                                            <i class="fas fa-user-tie me-2" style="color: #dc3545;"></i>
                                                                            <strong class="text-uppercase" style="color: #dc3545;">Expéditeur</strong>
                                                                        </div>
                                                                        <div class="row g-2">
                                                                            <div class="col-md-6">
                                                                                <small class="text-muted d-block">Nom complet</small>
                                                                                <strong>{{ $c->expediteur_prenom }} {{ $c->expediteur_nom }}</strong>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <small class="text-muted d-block">Téléphone</small>
                                                                                <strong><i class="fas fa-phone me-1"></i> {{ $c->expediteur_telephone }}</strong>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    {{-- DESTINATAIRE --}}
                                                                    <div class="col-12 mt-2">
                                                                        <div class="d-flex align-items-center mb-2">
                                                                            <i class="fas fa-user me-2" style="color: #28a745;"></i>
                                                                            <strong class="text-uppercase" style="color: #28a745;">Destinataire</strong>
                                                                        </div>
                                                                        <div class="row g-2">
                                                                            <div class="col-md-6">
                                                                                <small class="text-muted d-block">Nom complet</small>
                                                                                <strong>{{ $c->destinataire_prenom }} {{ $c->destinataire_nom }}</strong>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <small class="text-muted d-block">Téléphone</small>
                                                                                <strong><i class="fas fa-phone me-1"></i> {{ $c->destinataire_telephone }}</strong>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <small class="text-muted d-block">Pièce d'identité</small>
                                                                                <strong>{{ $c->destinataire_type_piece ?? 'CNI' }} : {{ $c->destinataire_num_piece ?? '-' }}</strong>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <small class="text-muted d-block">Mode de retrait</small>
                                                                                <strong>{{ $c->modeRetrait }}</strong>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    {{-- BUREAUX --}}
                                                                    <div class="col-12 mt-2">
                                                                        <div class="d-flex align-items-center mb-2">
                                                                            <i class="fas fa-building me-2" style="color: #ffd078;"></i>
                                                                            <strong class="text-uppercase" style="color: #b8860b;">Bureaux</strong>
                                                                        </div>
                                                                        <div class="row g-2">
                                                                            <div class="col-md-6">
                                                                                <small class="text-muted d-block">Bureau d'origine</small>
                                                                                <strong><i class="fas fa-arrow-right me-1" style="color: #dc3545;"></i> {{ $c->bureauOrigine->nom ?? 'Non défini' }}</strong>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <small class="text-muted d-block">Bureau actuel</small>
                                                                                <strong><i class="fas fa-location-dot me-1" style="color: #28a745;"></i> {{ $c->bureauDestinataire->nom ?? 'Non défini' }}</strong>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    {{-- DÉTAILS DU COLIS --}}
                                                                    <div class="col-12 mt-2">
                                                                        <div class="d-flex align-items-center mb-2">
                                                                            <i class="fas fa-boxes me-2" style="color: #ffd078;"></i>
                                                                            <strong class="text-uppercase" style="color: #b8860b;">Détails du colis</strong>
                                                                        </div>
                                                                        <div class="row g-2">
                                                                            <div class="col-md-4">
                                                                                <small class="text-muted d-block">Contenu</small>
                                                                                <strong>{{ $c->contenu }}</strong>
                                                                            </div>
                                                                            <div class="col-md-4">
                                                                                <small class="text-muted d-block">Poids</small>
                                                                                <strong>{{ $c->poids }} kg</strong>
                                                                            </div>
                                                                            <div class="col-md-4">
                                                                                <small class="text-muted d-block">Nature</small>
                                                                                <strong>{{ $c->natureColis }}</strong>
                                                                            </div>
                                                                            <div class="col-md-4">
                                                                                <small class="text-muted d-block">Statut actuel</small>
                                                                                <span class="badge bg-warning text-dark">{{ $c->statuCourant }}</span>
                                                                            </div>
                                                                            <div class="col-md-4">
                                                                                <small class="text-muted d-block">Date de création</small>
                                                                                <strong>{{ \Carbon\Carbon::parse($c->dateCreation)->format('d/m/Y') }}</strong>
                                                                            </div>
                                                                            <div class="col-md-4">
                                                                                <small class="text-muted d-block">Montant</small>
                                                                                <strong>{{ number_format($c->montant, 0, ',', ' ') }} F CFA</strong>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    {{-- MOTIF D'ÉCHEC --}}
                                                                    @if($c->livraisonDomicile)
                                                                        <div class="col-12 mt-2">
                                                                            <div class="d-flex align-items-center mb-2">
                                                                                <i class="fas fa-exclamation-circle me-2" style="color: #dc3545;"></i>
                                                                                <strong class="text-uppercase" style="color: #dc3545;">Motif d'échec</strong>
                                                                            </div>
                                                                            <div class="alert alert-danger border-0 mb-0">
                                                                                <i class="fas fa-comment me-2"></i>
                                                                                {{ $c->livraisonDomicile->motifEchec ?? 'Non spécifié' }}
                                                                            </div>
                                                                        </div>
                                                                    @endif

                                                                    {{-- STATUTS DE PAIEMENT --}}
                                                                    <div class="col-12 mt-2">
                                                                        <div class="row g-2">
                                                                            <div class="col-md-6">
                                                                                <small class="text-muted d-block">Mode de paiement</small>
                                                                                <strong>{{ $c->modePaiement }}</strong>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <small class="text-muted d-block">Statut de paiement</small>
                                                                                <span class="badge {{ $c->statuPaiement === 'PAYE' ? 'bg-success' : 'bg-danger' }}">
                                                                                    {{ $c->statuPaiement }}
                                                                                </span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            {{-- Formulaire de retour --}}
                                                            <div class="row g-3 mt-2">
                                                                <div class="col-md-12">
                                                                    <label class="form-label fw-semibold">
                                                                        <i class="fas fa-info-circle me-1" style="color: #dc3545;"></i>
                                                                        Motif du retour *
                                                                    </label>
                                                                    <select name="motif_retour" class="form-select" required>
                                                                        <option value="">-- Sélectionner un motif --</option>
                                                                        <option value="NON_RETIRE_BUREAU">Non retiré au bureau (délai dépassé)</option>
                                                                        <option value="ECHEC_LIVRAISON_DOMICILE">Échec de livraison à domicile</option>
                                                                        <option value="REFUS_CLIENT">Refus du client</option>
                                                                        <option value="ADRESSE_INEXACTE">Adresse inexacte</option>
                                                                        <option value="CLIENT_ABSENT">Client absent après plusieurs tentatives</option>
                                                                        <option value="AUTRE">Autre motif</option>
                                                                    </select>
                                                                </div>

                                                                <div class="col-md-12">
                                                                    <label class="form-label fw-semibold">
                                                                        <i class="fas fa-comment me-1" style="color: #dc3545;"></i>
                                                                        Commentaire (optionnel)
                                                                    </label>
                                                                    <textarea name="commentaire" class="form-control" rows="3" placeholder="Informations complémentaires sur le retour..."></textarea>
                                                                </div>

                                                                <div class="col-md-12">
                                                                    <div class="alert alert-warning border-0">
                                                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                                                        <strong>Information :</strong> Le retour sera ajouté à un sac de colis existant ou un nouveau sac sera créé pour le transport vers le bureau d'origine.
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="modal-footer bg-light">
                                                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                                                <i class="fas fa-times me-1"></i>Annuler
                                                            </button>
                                                            <button type="submit" class="btn" style="background: #dc3545; color: white;">
                                                                <i class="fas fa-undo-alt me-1"></i>Initier le retour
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
        transition: all 0.3s ease;
    }

    .btn-group .btn:hover {
        transform: translateY(-2px);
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

    /* Correction spécifique pour les modals - ÉVITE LE CLIGNOTEMENT */
    .modal.fade {
        transition: none !important;
    }

    .modal.fade .modal-dialog {
        transition: none !important;
        -webkit-transform: none !important;
        transform: none !important;
    }

    .modal.fade .modal-dialog {
        -webkit-transform: none !important;
        transform: none !important;
    }

    /* Empêcher les conflits avec les hover */
    .modal-open .card,
    .modal-open .table tbody tr {
        transform: none !important;
        transition: none !important;
    }

    /* Assurer la visibilité du modal */
    .modal-backdrop.show {
        opacity: 0.5 !important;
    }

    .modal.show .modal-dialog {
        transform: none !important;
    }

    /* Ajouter un style pour le contenu du modal */
    .modal-content {
        position: relative !important;
        will-change: auto !important;
    }

    /* Forcer le rendu GPU pour éviter le clignotement */
    .modal-dialog {
        -webkit-backface-visibility: hidden !important;
        backface-visibility: hidden !important;
        -webkit-perspective: 1000 !important;
        perspective: 1000 !important;
    }

    /* Style pour le modal de retour */
    .modal .alert-info {
        background-color: #f8f9fa !important;
        border-left: 4px solid #dc3545 !important;
        border-radius: 8px !important;
    }

    .modal .alert-info .row {
        padding: 5px 0;
    }

    .modal .alert-info hr {
        margin: 10px 0;
        border-color: rgba(220, 53, 69, 0.2);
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
            width: 100%;
        }

        .table {
            font-size: 12px;
        }

        .modal-dialog {
            margin: 10px;
        }

        .modal .alert-info .row > div {
            margin-bottom: 8px;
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

        // Correction pour les modals - ÉVITE LE CLIGNOTEMENT
        const modals = document.querySelectorAll('.modal');
        modals.forEach(modal => {
            modal.addEventListener('show.bs.modal', function(event) {
                // Forcer le reflow pour éviter le clignotement
                this.offsetHeight;

                // Ajuster la position
                const dialog = this.querySelector('.modal-dialog');
                if (dialog) {
                    dialog.style.marginTop = '5vh';
                    dialog.style.marginBottom = '5vh';
                }
            });

            modal.addEventListener('shown.bs.modal', function() {
                // Désactiver le scroll du body
                document.body.style.overflow = 'hidden';
                // Focus sur le premier input
                const firstInput = this.querySelector('input, select, textarea');
                if (firstInput) {
                    setTimeout(() => firstInput.focus(), 100);
                }
            });

            modal.addEventListener('hidden.bs.modal', function() {
                document.body.style.overflow = '';
            });
        });

        // Gestion de la soumission du formulaire de retour
        document.querySelectorAll('form[action*="retours.initier"]').forEach(form => {
            form.addEventListener('submit', function(e) {
                const motif = this.querySelector('select[name="motif_retour"]');
                if (motif && !motif.value) {
                    e.preventDefault();
                    alert('Veuillez sélectionner un motif de retour.');
                    motif.focus();
                }
            });
        });

        // Gestion de la soumission du formulaire de reprogrammation
        document.querySelectorAll('form[action*="reprogrammer_livraison"]').forEach(form => {
            form.addEventListener('submit', function(e) {
                const btn = this.querySelector('button[type="submit"]');
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Traitement...';
                }
            });
        });
    });
</script>
@endsection
