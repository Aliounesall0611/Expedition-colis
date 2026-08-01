{{-- resources/views/commercant/colis/tracking.blade.php --}}
@php
    use Illuminate\Support\Str;

    $statutLibelle = [
        'ENREGISTRE' => 'Enregistré',
        'EN_ATTENTE_EXPEDITION' => 'En attente d\'expédition',
        'EN_EXPEDITION' => 'En cours d\'expédition',
        'ARRIVE_AU_BUREAU_DEST' => 'Arrivé au bureau destinataire',
        'PRET_RETRAIT_BUREAU' => 'Prêt pour retrait',
        'EN_ATTENTE_LIVRAISON_DOM' => 'En attente de livraison à domicile',
        'EN_LIVRAISON_DOM' => 'En cours de livraison à domicile',
        'LIVRE_BUREAU' => 'Livré au bureau',
        'LIVRE_DOMICILE' => 'Livré à domicile',
        'ECHEC_LIVRAISON_DOM' => 'Échec de livraison',
        'EN_RETOUR_ORIGINE' => 'En retour à l\'origine',
        'RETOURNE_ORIGINE' => 'Retourné à l\'origine',
        'ANNULE' => 'Annulé',
    ];

    $statutColors = [
        'ENREGISTRE' => 'secondary',
        'EN_ATTENTE_EXPEDITION' => 'warning',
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
        'ANNULE' => 'danger',
    ];
@endphp
@extends('commercant.layouts.app')

@section('title', 'Suivi - ' . $colis->reference)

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
                                <i class="fas fa-search-location fa-2x text-white"></i>
                            </div>
                            <div class="text-white">
                                <h1 class="h3 mb-1 fw-bold">Suivi du colis</h1>
                                <p class="mb-0 opacity-75">
                                    <i class="fas fa-box me-1"></i>
                                    {{ $colis->reference }}
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('commercant.colis.show', ['coli' => $colis->id]) }}" class="btn btn-light fw-bold" style="border-radius: 50px; padding: 0.5rem 1.5rem;">
                            <i class="fas fa-arrow-left me-2"></i>
                            Retour
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Informations du colis --}}
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-uppercase text-muted small mb-3">
                        <i class="fas fa-info-circle me-2" style="color: #ffd078;"></i>
                        Informations
                    </h6>

                    <div class="mb-3">
                        <small class="text-muted">Statut actuel</small>
                        <div class="mt-1">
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
                                    'ANNULE' => 'danger',
                                ];
                            @endphp
                            <span class="badge bg-{{ $statutColors[$colis->statuCourant] ?? 'secondary' }} px-3 py-2 fs-6">
                                <i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i>
                                {{ $statutLibelle[$colis->statuCourant] ?? $colis->statuCourant }}
                            </span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Destinataire</small>
                        <p class="fw-semibold mb-0">{{ $colis->destinataire_prenom }} {{ $colis->destinataire_nom }}</p>
                        <small class="text-muted">{{ $colis->destinataire_telephone }}</small>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Contenu</small>
                        <p class="fw-semibold mb-0">{{ $colis->contenu }}</p>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Poids</small>
                        <p class="fw-semibold mb-0">{{ $colis->poids }} kg</p>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Montant</small>
                        <p class="fw-bold mb-0" style="color: #b8860b;">
                            {{ number_format($colis->montant, 0, ',', ' ') }} FCFA
                        </p>
                    </div>

                    <div>
                        <small class="text-muted">Trajet</small>
                        <p class="fw-semibold mb-0">
                            <i class="fas fa-flag-checkered me-1" style="color: #ffd078;"></i>
                            {{ $colis->bureauOrigine->nom ?? 'N/A' }}
                            <i class="fas fa-arrow-right mx-2 text-muted"></i>
                            <i class="fas fa-flag me-1" style="color: #ffd078;"></i>
                            {{ $colis->bureauDestinataire->nom ?? 'N/A' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Chronologie de suivi --}}
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-uppercase text-muted small mb-4">
                        <i class="fas fa-timeline me-2" style="color: #ffd078;"></i>
                        Chronologie du colis
                        <span class="badge bg-secondary ms-2">{{ $historique->count() }} étape(s)</span>
                    </h6>

                    @if($historique->count() > 0)
                        <div class="timeline">
                            @foreach($historique as $index => $statut)
                                <div class="d-flex mb-4">
                                    {{-- Icône --}}
                                    <div class="flex-shrink-0">
                                        @if($index === 0)
                                            <div class="rounded-circle p-2" style="background: #ffd078; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-check text-white"></i>
                                            </div>
                                        @else
                                            <div class="rounded-circle p-2" style="background: #e0e0e0; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-circle" style="color: #b8860b; font-size: 0.5rem;"></i>
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Contenu --}}
                                    <div class="flex-grow-1 ms-3">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <p class="fw-semibold mb-0">
                                                    {{ $statutLibelle[$statut->nouveau_status] ?? $statut->nouveau_status ?? 'Statut inconnu' }}
                                                </p>
                                                @if($statut->commentaire)
                                                    <small class="text-muted">{{ $statut->commentaire }}</small>
                                                @endif
                                                @if($statut->ancien_status)
                                                    <small class="text-muted d-block">
                                                        <i class="fas fa-arrow-right me-1"></i>
                                                        Ancien: {{ $statutLibelle[$statut->ancien_status] ?? $statut->ancien_status }}
                                                    </small>
                                                @endif
                                            </div>
                                            <small class="text-muted text-end" style="min-width: 100px;">
                                                {{ \Carbon\Carbon::parse($statut->date)->format('d/m/Y') }}
                                                <br>
                                                {{ \Carbon\Carbon::parse($statut->heure)->format('H:i') }}
                                            </small>
                                        </div>

                                        @if(!$loop->last)
                                            <div class="mt-2" style="border-left: 2px dashed #e0e0e0; height: 20px; margin-left: 20px;"></div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-clock fa-3x mb-3" style="color: #ffd078;"></i>
                            <p class="text-muted">Aucun historique de suivi disponible pour ce colis.</p>
                            <p class="text-muted small">Statut actuel: {{ $statutLibelle[$colis->statuCourant] ?? $colis->statuCourant }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .timeline {
        position: relative;
        padding-left: 0;
    }

    .timeline .d-flex {
        position: relative;
    }

    .timeline .flex-shrink-0 {
        z-index: 1;
    }
</style>
@endsection
