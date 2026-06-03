@extends('layouts.livreur')

@section('title', 'Résultat recherche colis')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête avec dégradé orange --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                            <i class="fas fa-box-open fa-2x text-white"></i>
                        </div>
                        <div class="text-white">
                            <h1 class="h3 mb-1 fw-bold">Résultat de la recherche</h1>
                            <p class="mb-0 opacity-75">
                                <i class="fas fa-hashtag me-1"></i>
                                Colis : <strong>{{ $colis->reference }}</strong>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Colonne gauche : Informations colis --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 42px; height: 42px; background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-box fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #b8860b;">Informations colis</h5>
                            <small class="text-muted">Détails du colis</small>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="info-item mb-3">
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-user me-2" style="color: #ffd078; width: 20px;"></i>
                            <span class="text-muted small">Destinataire</span>
                        </div>
                        <p class="fw-semibold mb-0 ps-3">
                            {{ $colis->destinataire_prenom }} {{ $colis->destinataire_nom }}
                        </p>
                    </div>

                    <div class="info-item mb-3">
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-phone-alt me-2" style="color: #ffd078; width: 20px;"></i>
                            <span class="text-muted small">Téléphone</span>
                        </div>
                        <p class="fw-semibold mb-0 ps-3">
                            <a href="tel:{{ $colis->destinataire_telephone }}" class="text-decoration-none">
                                {{ $colis->destinataire_telephone }}
                            </a>
                        </p>
                    </div>

                    <div class="info-item mb-3">
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-tag me-2" style="color: #ffd078; width: 20px;"></i>
                            <span class="text-muted small">Contenu</span>
                        </div>
                        <p class="fw-semibold mb-0 ps-3">{{ $colis->contenu }}</p>
                    </div>

                    <div class="info-item mb-3">
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-weight-hanging me-2" style="color: #ffd078; width: 20px;"></i>
                            <span class="text-muted small">Poids</span>
                        </div>
                        <p class="fw-semibold mb-0 ps-3">{{ $colis->poids }} kg</p>
                    </div>

                    <div class="info-item mb-3">
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-truck me-2" style="color: #ffd078; width: 20px;"></i>
                            <span class="text-muted small">Mode de retrait</span>
                        </div>
                        <p class="fw-semibold mb-0 ps-3">
                            @if($colis->modeRetrait === 'DOMICILE')
                                <span class="badge" style="background: #17a2b8; color: white;">
                                    <i class="fas fa-home me-1"></i>Livraison à domicile
                                </span>
                            @else
                                <span class="badge" style="background: #6c757d; color: white;">
                                    <i class="fas fa-building me-1"></i>Retrait au bureau
                                </span>
                            @endif
                        </p>
                    </div>

                    <div class="info-item mb-3">
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-credit-card me-2" style="color: #ffd078; width: 20px;"></i>
                            <span class="text-muted small">Mode de paiement</span>
                        </div>
                        <p class="fw-semibold mb-0 ps-3">
                            @if($colis->modePaiement === 'RECEPTION')
                                <span class="badge bg-warning text-dark">
                                    <i class="fas fa-money-bill-wave me-1"></i>Paiement à la livraison
                                </span>
                            @else
                                <span class="badge bg-info">
                                    <i class="fas fa-credit-card me-1"></i>Payé à l'envoi
                                </span>
                            @endif
                            <span class="badge {{ $colis->statuPaiement === 'PAYE' ? 'bg-success' : 'bg-secondary' }} ms-1">
                                {{ $colis->statuPaiement === 'PAYE' ? 'Payé' : 'Non payé' }}
                            </span>
                        </p>
                    </div>

                    <div class="info-item">
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-money-bill-wave me-2" style="color: #ffd078; width: 20px;"></i>
                            <span class="text-muted small">Montant</span>
                        </div>
                        <p class="fw-semibold mb-0 ps-3" style="color: #b8860b;">
                            {{ number_format($colis->montant, 0, ',', ' ') }} F CFA
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Colonne droite : Informations livraison --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 42px; height: 42px; background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-truck fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #b8860b;">Informations livraison</h5>
                            <small class="text-muted">Détails de la livraison à domicile</small>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="info-item mb-3">
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-map-marker-alt me-2" style="color: #ffd078; width: 20px;"></i>
                            <span class="text-muted small">Adresse</span>
                        </div>
                        <p class="fw-semibold mb-0 ps-3">{{ $livraison->adresse }}</p>
                    </div>

                    <div class="info-item mb-3">
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-location-dot me-2" style="color: #ffd078; width: 20px;"></i>
                            <span class="text-muted small">Repère</span>
                        </div>
                        <p class="fw-semibold mb-0 ps-3">{{ $livraison->repere ?: '-' }}</p>
                    </div>

                    <div class="info-item mb-3">
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-phone-alt me-2" style="color: #ffd078; width: 20px;"></i>
                            <span class="text-muted small">Téléphone client</span>
                        </div>
                        <p class="fw-semibold mb-0 ps-3">
                            <a href="tel:{{ $livraison->telephoneClient }}" class="text-decoration-none">
                                {{ $livraison->telephoneClient }}
                            </a>
                        </p>
                    </div>

                    <div class="info-item mb-3">
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-calendar-alt me-2" style="color: #ffd078; width: 20px;"></i>
                            <span class="text-muted small">Date prévue</span>
                        </div>
                        <p class="fw-semibold mb-0 ps-3">
                            {{ \Carbon\Carbon::parse($livraison->date)->format('d/m/Y') }}
                        </p>
                    </div>

                    <div class="info-item mb-3">
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-tag me-2" style="color: #ffd078; width: 20px;"></i>
                            <span class="text-muted small">État de la livraison</span>
                        </div>
                        <div class="ps-3">
                            @php
                                $etat = $livraison->etat;
                                $badgeClass = match($etat) {
                                    'ASSIGNEE' => 'bg-warning',
                                    'EN_COURS' => 'bg-info',
                                    'LIVRE' => 'bg-success',
                                    'ECHEC' => 'bg-danger',
                                    default => 'bg-secondary'
                                };
                                $badgeIcon = match($etat) {
                                    'ASSIGNEE' => 'fa-clock',
                                    'EN_COURS' => 'fa-truck',
                                    'LIVRE' => 'fa-check-circle',
                                    'ECHEC' => 'fa-times-circle',
                                    default => 'fa-circle'
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }} px-3 py-2">
                                <i class="fas {{ $badgeIcon }} me-1"></i>
                                {{ $etat }}
                            </span>
                        </div>
                    </div>

                    @if($livraison->etat === 'ECHEC' && $livraison->motifEchec)
                        <div class="info-item">
                            <div class="d-flex align-items-center mb-1">
                                <i class="fas fa-comment me-2" style="color: #dc3545; width: 20px;"></i>
                                <span class="text-muted small">Motif de l'échec</span>
                            </div>
                            <div class="alert alert-danger mt-1 mb-0" style="background: rgba(220, 53, 69, 0.1); border: none;">
                                <i class="fas fa-exclamation-circle me-1"></i>
                                {{ $livraison->motifEchec }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Actions --}}
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div>
                            <i class="fas fa-info-circle me-2" style="color: #ffd078;"></i>
                            <span class="text-muted">Vous pouvez consulter les détails complets de cette livraison</span>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('livreur.dashboard') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Tableau de bord
                            </a>
                            <a href="{{ route('livreur.livraisons.show', $livraison) }}" class="btn" style="background: #ffd078; color: #2c1a0a;">
                                <i class="fas fa-eye me-2"></i>Voir la livraison
                            </a>
                        </div>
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

    .info-item {
        transition: all 0.2s ease;
        padding: 8px;
        border-radius: 8px;
    }

    .info-item:hover {
        background: rgba(255, 208, 120, 0.05);
    }

    .btn-outline-secondary:hover {
        background-color: #ffd078;
        border-color: #ffd078;
        color: #2c1a0a;
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem !important;
        }

        .d-flex.flex-wrap.justify-content-between {
            flex-direction: column;
            align-items: stretch !important;
        }

        .d-flex.flex-wrap.justify-content-between .btn {
            width: 100%;
        }
    }
</style>
@endsection
