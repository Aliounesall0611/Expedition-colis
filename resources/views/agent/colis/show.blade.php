@extends('layouts.agent')

@section('title', 'Détail du colis')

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

    {{-- En-tête avec dégradé orange --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="text-white">
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <div class="bg-white bg-opacity-25 rounded-circle p-2">
                                    <i class="fas fa-box fa-2x"></i>
                                </div>
                                <div>
                                    <h1 class="h3 mb-1 fw-bold">Dossier d'expédition</h1>
                                    <p class="mb-0 opacity-75">
                                        <i class="fas fa-hashtag me-1"></i>Référence : {{ $coli->reference }}
                                    </p>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap gap-4 mt-3">
                                <div>
                                    <i class="fas fa-calendar-alt me-2"></i>
                                    Créé le {{ $coli->dateCreation?->format('d/m/Y') ?? $coli->dateCreation }}
                                </div>
                                <div>
                                    <i class="fas fa-building me-2"></i>
                                    Bureau origine : {{ optional($coli->bureauOrigine)->nom ?? '-' }}
                                </div>
                            </div>
                        </div>

                        <div class="text-end">
                            @php
                                $status = $coli->statuCourant;
                                $badgeClass = match ($status) {
                                    'ENREGISTRE'                => 'bg-secondary',
                                    'EN_EXPEDITION'             => 'bg-info',
                                    'ARRIVE_AU_BUREAU_DEST',
                                    'PRET_RETRAIT_BUREAU'       => 'bg-primary',
                                    'LIVRE_BUREAU',
                                    'LIVRE_DOMICILE'            => 'bg-success',
                                    'ECHEC_LIVRAISON_DOM',
                                    'EN_RETOUR_ORIGINE',
                                    'RETOURNE_ORIGINE'          => 'bg-danger',
                                    default                     => 'bg-light text-dark',
                                };
                            @endphp

                            <div class="mb-3">
                                <span class="badge {{ $badgeClass }} px-4 py-2 text-uppercase fs-6 shadow-sm">
                                    <i class="fas fa-circle me-1" style="font-size: 8px;"></i>
                                    {{ $coli->statuCourantLabel ?? $coli->statuCourant }}
                                </span>
                            </div>

                            <div class="d-flex gap-2 flex-wrap justify-content-end">
                                {{-- ⭐ NOUVEAU BOUTON : Télécharger le reçu PDF --}}
                                <a href="{{ route('agent.colis.download-recu', $coli) }}"
                                   class="btn btn-success btn-sm"
                                   target="_blank">
                                    <i class="fas fa-file-pdf me-1"></i> Reçu PDF
                                </a>

                                @if($coli->statuCourant === 'ENREGISTRE')
                                    <a href="{{ route('agent.colis.edit', $coli) }}" class="btn btn-light btn-sm">
                                        <i class="fas fa-edit me-1"></i> Modifier
                                    </a>
                                    <form action="{{ route('agent.colis.destroy', $coli) }}"
                                          method="POST"
                                          onsubmit="return confirm('Voulez-vous vraiment supprimer ce colis ?');"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash-alt me-1"></i> Supprimer
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('agent.colis.index') }}" class="btn btn-outline-light btn-sm">
                                    <i class="fas fa-arrow-left me-1"></i> Retour
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Cartes statistiques --}}
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #ffd078;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-2" style="background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-money-bill-wave fa-2x" style="color: #ffd078;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Montant total</h6>
                    <h3 class="fw-bold mb-2" style="color: #b8860b;">{{ number_format($coli->montant, 0, ',', ' ') }} <small class="fs-6">F CFA</small></h3>
                    <div class="d-flex gap-2">
                        <span class="badge" style="background: #ffd078; color: #2c1a0a;">
                            <i class="fas fa-credit-card me-1"></i>{{ $coli->modePaiementLabel ?? $coli->modePaiement }}
                        </span>
                        <span class="badge bg-light text-dark">
                            <i class="fas fa-check-circle me-1"></i>{{ $coli->statuPaiementLabel ?? $coli->statuPaiement }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #ffd078;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-2" style="background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-weight-hanging fa-2x" style="color: #ffd078;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Caractéristiques</h6>
                    <h4 class="fw-bold mb-1">{{ $coli->poids }} <small class="fs-6">kg</small></h4>
                    <p class="text-muted small mb-0">
                        {{ $coli->natureColisLabel ?? $coli->natureColis }} •
                        Retrait : {{ $coli->modeRetraitLabel ?? $coli->modeRetrait }}
                    </p>
                    <p class="text-truncate small mb-0 mt-2" title="{{ $coli->contenu }}">
                        <i class="fas fa-tag me-1" style="color: #ffd078;"></i>{{ $coli->contenu }}
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #ffd078;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-2" style="background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-route fa-2x" style="color: #ffd078;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Acheminement</h6>
                    <div class="mb-2">
                        <small class="text-muted">Origine</small>
                        <div class="fw-semibold">{{ optional($coli->bureauOrigine)->nom ?? '-' }}</div>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted">Destination</small>
                        <div class="fw-semibold">{{ optional($coli->bureauDestinataire)->nom ?? '-' }}</div>
                    </div>
                    <div>
                        <small class="text-muted">Limite retrait</small>
                        <div class="fw-semibold" style="color: #b8860b;">
                            <i class="fas fa-hourglass-half me-1"></i>
                            {{ $coli->datelimite?->format('d/m/Y') ?? $coli->datelimite }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Section principale avec deux colonnes --}}
    <div class="row g-4">
        {{-- Colonne de gauche --}}
        <div class="col-lg-8">
            {{-- Cartes expéditeur/destinataire --}}
            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white border-0 pt-4 pb-0">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded p-2" style="background: rgba(255, 208, 120, 0.15);">
                                    <i class="fas fa-user-circle" style="color: #ffd078;"></i>
                                </div>
                                <h6 class="text-uppercase mb-0" style="color: #b8860b;">Expéditeur</h6>
                            </div>
                        </div>
                        <div class="card-body pt-3">
                            <div class="mb-3">
                                <label class="text-muted small text-uppercase d-block mb-1">Nom complet</label>
                                <p class="fw-semibold mb-0 fs-5">
                                    {{ $coli->expediteur_prenom ?? '-' }} {{ $coli->expediteur_nom ?? '' }}
                                </p>
                            </div>
                            <div>
                                <label class="text-muted small text-uppercase d-block mb-1">Téléphone</label>
                                <p class="fw-semibold mb-0">
                                    <i class="fas fa-phone-alt me-2" style="color: #ffd078;"></i>
                                    {{ $coli->expediteur_telephone ?? '-' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white border-0 pt-4 pb-0">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded p-2" style="background: rgba(255, 208, 120, 0.15);">
                                    <i class="fas fa-user-check" style="color: #ffd078;"></i>
                                </div>
                                <h6 class="text-uppercase mb-0" style="color: #b8860b;">Destinataire</h6>
                            </div>
                        </div>
                        <div class="card-body pt-3">
                            <div class="mb-3">
                                <label class="text-muted small text-uppercase d-block mb-1">Nom complet</label>
                                <p class="fw-semibold mb-0 fs-5">
                                    {{ $coli->destinataire_prenom }} {{ $coli->destinataire_nom }}
                                </p>
                            </div>
                            <div class="mb-2">
                                <label class="text-muted small text-uppercase d-block mb-1">Téléphone</label>
                                <p class="fw-semibold mb-0">
                                    <i class="fas fa-phone-alt me-2" style="color: #ffd078;"></i>
                                    {{ $coli->destinataire_telephone }}
                                </p>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <label class="text-muted small text-uppercase d-block mb-1">Type pièce</label>
                                    <p class="small fw-semibold mb-0">{{ $coli->destinataire_type_piece ?? '-' }}</p>
                                </div>
                                <div class="col-6">
                                    <label class="text-muted small text-uppercase d-block mb-1">N° pièce</label>
                                    <p class="small fw-semibold mb-0">{{ $coli->destinataire_num_piece ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Colonne de droite --}}
        <div class="col-lg-4">
            {{-- QR Code --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body text-center">
                    <div class="rounded p-3" style="background: rgba(255, 208, 120, 0.1);">
                        @if(isset($qrCode) && $qrCode)
                            <img src="data:image/png;base64,{{ $qrCode }}"
                                 alt="QR Code de suivi"
                                 class="img-fluid mb-2"
                                 style="width: 150px; height: 150px;">
                        @elseif(isset($qrCodeUrl) && $qrCodeUrl)
                            <img src="{{ $qrCodeUrl }}"
                                 alt="QR Code de suivi"
                                 class="img-fluid mb-2"
                                 style="width: 150px; height: 150px;">
                        @else
                            <div class="bg-white rounded p-3 mb-2">
                                <i class="fas fa-qrcode fa-4x" style="color: #ffd078;"></i>
                            </div>
                        @endif

                        <p class="small text-muted mb-2">
                            <i class="fas fa-qrcode me-1" style="color: #ffd078;"></i>
                            Scanner pour suivre votre colis
                        </p>

                        @if(isset($qrCode) || isset($qrCodeUrl))
                            <div class="btn-group w-100" role="group">
                                <a href="{{ route('agent.colis.download-qrcode', $coli) }}"
                                   class="btn btn-sm"
                                   style="background: #ffd078; color: #2c1a0a;">
                                    <i class="fas fa-download me-1"></i>Télécharger
                                </a>
                                <a href="{{ route('agent.colis.print-label', $coli) }}"
                                   class="btn btn-sm btn-outline-secondary"
                                   target="_blank">
                                    <i class="fas fa-print me-1"></i>Imprimer
                                </a>
                            </div>
                        @endif

                        <div class="mt-2">
                            <small class="text-muted">
                                <i class="fas fa-link me-1" style="color: #ffd078;"></i>
                                <a href="{{ route('agent.tracking.rechercher', ['reference' => $coli->reference]) }}"
                                   target="_blank"
                                   class="text-decoration-none" style="color: #b8860b;">
                                    {{ $coli->reference }}
                                </a>
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Dates clés --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-calendar-alt" style="color: #ffd078;"></i>
                        <h6 class="text-uppercase mb-0" style="color: #b8860b;">Dates importantes</h6>
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span class="text-muted">Création</span>
                        <span class="fw-semibold">
                            <i class="far fa-calendar me-1" style="color: #ffd078;"></i>
                            {{ $coli->dateCreation?->format('d/m/Y') ?? $coli->dateCreation }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span class="text-muted">Arrivée bureau dest.</span>
                        <span class="fw-semibold">
                            <i class="fas fa-flag-checkered me-1" style="color: #ffd078;"></i>
                            {{ $coli->dateArriveDest?->format('d/m/Y') ?? $coli->dateArriveDest ?? 'Non défini' }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-2">
                        <span class="text-muted">Limite retrait</span>
                        <span class="fw-semibold" style="color: #b8860b;">
                            <i class="fas fa-hourglass-end me-1"></i>
                            {{ $coli->datelimite?->format('d/m/Y') ?? $coli->datelimite }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Informations système --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-microchip" style="color: #ffd078;"></i>
                        <h6 class="text-uppercase mb-0" style="color: #b8860b;">Système</h6>
                    </div>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <small class="text-muted text-uppercase d-block">Créé par</small>
                        <div class="fw-semibold">
                            <i class="fas fa-user me-1" style="color: #ffd078;"></i>
                            {{ optional($coli->agent->user ?? null)->nom ?? 'N/A' }}
                        </div>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted text-uppercase d-block">ID colis</small>
                        <div class="fw-semibold">
                            <i class="fas fa-hashtag me-1" style="color: #ffd078;"></i>#{{ $coli->id }}
                        </div>
                    </div>
                    <div>
                        <small class="text-muted text-uppercase d-block">Dernière MAJ</small>
                        <div class="small">
                            <i class="far fa-clock me-1" style="color: #ffd078;"></i>
                            {{ $coli->updated_at?->format('d/m/Y H:i') ?? $coli->updated_at }}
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

    .btn-outline-secondary:hover {
        background-color: #ffd078;
        border-color: #ffd078;
        color: #2c1a0a;
    }

    .btn-success {
        background-color: #28a745;
        border-color: #28a745;
    }

    .btn-success:hover {
        background-color: #218838;
        border-color: #1e7e34;
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem !important;
        }

        .fs-5 {
            font-size: 1rem !important;
        }

        .d-flex.gap-2 {
            gap: 0.5rem !important;
        }
    }
</style>
@endsection
