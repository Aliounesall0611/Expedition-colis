{{-- resources/views/commercant/colis/show.blade.php --}}
@extends('commercant.layouts.app')

@section('title', 'Colis - ' . $colis->reference)

@section('content')
<div class="container-fluid px-0">

    {{-- En-tête --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                                <i class="fas fa-box fa-2x text-white"></i>
                            </div>
                            <div class="text-white">
                                <h1 class="h3 mb-1 fw-bold">{{ $colis->reference }}</h1>
                                <p class="mb-0 opacity-75">
                                    <i class="fas fa-calendar-alt me-1"></i>
                                    Créé le {{ \Carbon\Carbon::parse($colis->dateCreation)->format('d/m/Y') }}
                                </p>
                            </div>
                        </div>
                        <div>
                            @php
                                $statutColors = [
                                    'ENREGISTRE' => 'secondary',
                                    'EN_EXPEDITION' => 'info',
                                    'ARRIVE_AU_BUREAU_DEST' => 'primary',
                                    'PRET_RETRAIT_BUREAU' => 'warning',
                                    'EN_ATTENTE_LIVRAISON_DOM' => 'info',
                                    'EN_LIVRAISON_DOM' => 'primary',
                                    'LIVRE_BUREAU' => 'success',
                                    'LIVRE_DOMICILE' => 'success',
                                    'ECHEC_LIVRAISON_DOM' => 'danger',
                                    'EN_RETOUR_ORIGINE' => 'danger',
                                    'RETOURNE_ORIGINE' => 'secondary',
                                ];
                            @endphp
                            <span class="badge px-4 py-2 fs-6" style="background: {{ $statutColors[$colis->statuCourant] ?? 'secondary' }}; color: white;">
                                {{ $colis->statuCourant_label }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Informations --}}
    <div class="row g-4">
        {{-- Expéditeur --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-uppercase text-muted small mb-3">
                        <i class="fas fa-user me-2" style="color: #ffd078;"></i>
                        Expéditeur
                    </h6>
                    <p class="mb-1"><strong>{{ $colis->expediteur_prenom }} {{ $colis->expediteur_nom }}</strong></p>
                    <p class="mb-0 text-muted"><i class="fas fa-phone me-2"></i>{{ $colis->expediteur_telephone }}</p>
                </div>
            </div>
        </div>

        {{-- Destinataire --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-uppercase text-muted small mb-3">
                        <i class="fas fa-user-check me-2" style="color: #ffd078;"></i>
                        Destinataire
                    </h6>
                    <p class="mb-1"><strong>{{ $colis->destinataire_prenom }} {{ $colis->destinataire_nom }}</strong></p>
                    <p class="mb-0 text-muted"><i class="fas fa-phone me-2"></i>{{ $colis->destinataire_telephone }}</p>
                    @if($colis->destinataire_type_piece)
                        <p class="mb-0 text-muted small mt-1">
                            <i class="fas fa-id-card me-2"></i>
                            {{ $colis->destinataire_type_piece }}: {{ $colis->destinataire_num_piece }}
                        </p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Détails du colis --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-uppercase text-muted small mb-3">
                        <i class="fas fa-info-circle me-2" style="color: #ffd078;"></i>
                        Détails du colis
                    </h6>
                    <div class="row g-2">
                        <div class="col-6">
                            <small class="text-muted">Contenu</small>
                            <p class="fw-semibold">{{ $colis->contenu }}</p>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Poids</small>
                            <p class="fw-semibold">{{ $colis->poids }} kg</p>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Nature</small>
                            <p class="fw-semibold">{{ $colis->natureColis_label }}</p>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Mode de retrait</small>
                            <p class="fw-semibold">{{ $colis->modeRetrait_label }}</p>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Mode de paiement</small>
                            <p class="fw-semibold">{{ $colis->modePaiement_label }}</p>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Statut paiement</small>
                            <p class="fw-semibold">
                                @if($colis->statuPaiement === 'PAYE')
                                    <span class="text-success"><i class="fas fa-check-circle me-1"></i> {{ $colis->statuPaiement_label }}</span>
                                @else
                                    <span class="text-warning"><i class="fas fa-clock me-1"></i> {{ $colis->statuPaiement_label }}</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-12">
                            <small class="text-muted">Montant</small>
                            <p class="fw-bold fs-5" style="color: #b8860b;">
                                {{ number_format($colis->montant, 0, ',', ' ') }} FCFA
                            </p>
                        </div>
                        @if($colis->adresse_livraison)
                            <div class="col-12">
                                <small class="text-muted">Adresse de livraison</small>
                                <p class="fw-semibold">{{ $colis->adresse_livraison }}</p>
                            </div>
                        @endif
                        @if($colis->repere_livraison)
                            <div class="col-12">
                                <small class="text-muted">Point de repère</small>
                                <p class="fw-semibold">{{ $colis->repere_livraison }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Suivi --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-uppercase text-muted small mb-3">
                        <i class="fas fa-timeline me-2" style="color: #ffd078;"></i>
                        Suivi
                    </h6>
                    <div class="d-grid gap-2">
                        <a href="{{ route('commercant.colis.tracking', ['reference' => $colis->reference]) }}"
                           class="btn btn-primary" style="background: #ffd078; border: none; color: #2c1a0a;">
                            <i class="fas fa-search me-2"></i>
                            Suivre ce colis
                        </a>
                        <button onclick="window.print()" class="btn btn-outline-secondary">
                            <i class="fas fa-print me-2"></i>
                            Imprimer
                        </button>
                    </div>

                    <hr>

                    <div class="small text-muted">
                        <div class="d-flex justify-content-between">
                            <span>Bureau d'origine</span>
                            <span class="fw-semibold">{{ $colis->bureauOrigine->nom ?? 'N/A' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mt-1">
                            <span>Bureau destinataire</span>
                            <span class="fw-semibold">{{ $colis->bureauDestinataire->nom ?? 'N/A' }}</span>
                        </div>
                        @if($colis->dateArriveDest)
                            <div class="d-flex justify-content-between mt-1">
                                <span>Date d'arrivée prévue</span>
                                <span class="fw-semibold">{{ \Carbon\Carbon::parse($colis->dateArriveDest)->format('d/m/Y') }}</span>
                            </div>
                        @endif
                        @if($colis->dateRetrait)
                            <div class="d-flex justify-content-between mt-1">
                                <span>Date de retrait</span>
                                <span class="fw-semibold">{{ \Carbon\Carbon::parse($colis->dateRetrait)->format('d/m/Y') }}</span>
                            </div>
                        @endif
                        @if($colis->dateRetourInitie)
                            <div class="d-flex justify-content-between mt-1">
                                <span>Date de retour initié</span>
                                <span class="fw-semibold">{{ \Carbon\Carbon::parse($colis->dateRetourInitie)->format('d/m/Y') }}</span>
                            </div>
                        @endif
                        <div class="d-flex justify-content-between mt-1">
                            <span>Date limite de retrait</span>
                            <span class="fw-semibold">{{ \Carbon\Carbon::parse($colis->datelimite)->format('d/m/Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Historique des statuts --}}
    @if(isset($historique) && $historique->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-uppercase text-muted small mb-3">
                        <i class="fas fa-history me-2" style="color: #ffd078;"></i>
                        Historique du suivi
                    </h6>
                    <div class="timeline">
                        @foreach($historique as $item)
                            <div class="d-flex mb-3">
                                <div class="me-3 text-center" style="min-width: 40px;">
                                    <div class="rounded-circle p-2" style="background: rgba(255, 208, 120, 0.2);">
                                        <i class="fas fa-circle" style="color: #ffd078; font-size: 0.6rem;"></i>
                                    </div>
                                    @if(!$loop->last)
                                        <div style="width: 2px; height: 20px; background: #ffd078; margin: 0 auto;"></div>
                                    @endif
                                </div>
                                <div>
                                    <p class="mb-0 fw-semibold">{{ $item->libelle ?? $item->statu }}</p>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i') }}</small>
                                    @if($item->commentaire)
                                        <p class="mb-0 small text-muted">{{ $item->commentaire }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Actions --}}
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('commercant.colis.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>
                            Retour à la liste
                        </a>
                        @if(in_array($colis->statuCourant, ['ENREGISTRE', 'EN_EXPEDITION']))
                            <form action="{{ route('commercant.colis.annuler', $colis->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Êtes-vous sûr de vouloir annuler ce colis ?')">
                                    <i class="fas fa-times me-2"></i>
                                    Annuler le colis
                                </button>
                            </form>
                        @endif
                        <a href="{{ route('commercant.colis.tracking', ['reference' => $colis->reference]) }}" class="btn btn-primary" style="background: #ffd078; border: none; color: #2c1a0a;">
                            <i class="fas fa-search me-2"></i>
                            Suivre en détail
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .timeline {
        position: relative;
        padding-left: 10px;
    }
    .timeline::before {
        content: '';
        position: absolute;
        left: 20px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #ffd078;
        opacity: 0.3;
    }
</style>
@endsection
