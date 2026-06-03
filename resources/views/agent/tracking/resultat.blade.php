@extends('layouts.agent')

@section('title', 'Détails tracking')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête avec dégradé --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div class="text-white">
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <div class="bg-white bg-opacity-25 rounded-circle p-2">
                                    <i class="fas fa-search-location fa-2x"></i>
                                </div>
                                <div>
                                    <h1 class="h3 mb-1 fw-bold">Détails du colis</h1>
                                    <p class="mb-0 opacity-75">
                                        <i class="fas fa-hashtag me-1"></i>
                                        Référence : <strong>{{ $colis->reference }}</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('agent.tracking.form') }}" class="btn btn-light">
                                <i class="fas fa-search me-2"></i>Nouvelle recherche
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Carte principale --}}
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="card border-0 shadow">
                {{-- En-tête de la carte avec statut --}}
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <i class="fas fa-box me-2" style="color: #ffd078;"></i>
                            <span class="fw-semibold">Dossier colis</span>
                        </div>
                        <div>
                            @php
                                $status = $colis->statuCourant;
                                $badgeClass = match ($status) {
                                    'ENREGISTRE'               => 'bg-secondary',
                                    'EN_EXPEDITION'            => 'bg-info',
                                    'ARRIVE_AU_BUREAU_DEST',
                                    'PRET_RETRAIT_BUREAU'      => 'bg-primary',
                                    'LIVRE_BUREAU',
                                    'LIVRE_DOMICILE'           => 'bg-success',
                                    'ECHEC_LIVRAISON_DOM',
                                    'EN_RETOUR_ORIGINE',
                                    'RETOURNE_ORIGINE'         => 'bg-danger',
                                    default                    => 'bg-light text-dark',
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }} px-3 py-2">
                                <i class="fas fa-circle me-1" style="font-size: 6px;"></i>
                                {{ $colis->statuCourantLabel ?? $colis->statuCourant }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    {{-- Ligne 1 : infos générales + dates --}}
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <div class="bg-light rounded p-3 h-100">
                                <h6 class="text-uppercase mb-3" style="color: #b8860b;">
                                    <i class="fas fa-info-circle me-2"></i>Informations générales
                                </h6>
                                <div class="row mb-2">
                                    <div class="col-sm-5 text-muted">Nature :</div>
                                    <div class="col-sm-7 fw-semibold">{{ $colis->natureColisLabel ?? $colis->natureColis }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-sm-5 text-muted">Contenu :</div>
                                    <div class="col-sm-7 fw-semibold">{{ $colis->contenu }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-sm-5 text-muted">Poids :</div>
                                    <div class="col-sm-7 fw-semibold">{{ $colis->poids }} kg</div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-5 text-muted">Mode retrait :</div>
                                    <div class="col-sm-7 fw-semibold">{{ $colis->modeRetraitLabel ?? $colis->modeRetrait }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="bg-light rounded p-3 h-100">
                                <h6 class="text-uppercase mb-3" style="color: #b8860b;">
                                    <i class="fas fa-calendar-alt me-2"></i>Dates clés
                                </h6>
                                <div class="row mb-2">
                                    <div class="col-sm-5 text-muted">Création :</div>
                                    <div class="col-sm-7 fw-semibold">{{ $colis->dateCreation?->format('d/m/Y') ?? $colis->dateCreation }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-sm-5 text-muted">Arrivée dest. :</div>
                                    <div class="col-sm-7 fw-semibold">{{ $colis->dateArriveDest?->format('d/m/Y') ?? $colis->dateArriveDest ?? '-' }}</div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-5 text-muted">Limite retrait :</div>
                                    <div class="col-sm-7 fw-semibold text-warning">{{ $colis->datelimite?->format('d/m/Y') ?? $colis->datelimite ?? '-' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr>

                    {{-- Ligne 2 : trajet + paiement --}}
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <div class="bg-light rounded p-3 h-100">
                                <h6 class="text-uppercase mb-3" style="color: #b8860b;">
                                    <i class="fas fa-route me-2"></i>Trajet
                                </h6>
                                <div class="row mb-2">
                                    <div class="col-sm-4 text-muted">Origine :</div>
                                    <div class="col-sm-8 fw-semibold">{{ optional($colis->bureauOrigine)->nom ?? '-' }}</div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-4 text-muted">Destination :</div>
                                    <div class="col-sm-8 fw-semibold">{{ optional($colis->bureauDestinataire)->nom ?? '-' }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="bg-light rounded p-3 h-100">
                                <h6 class="text-uppercase mb-3" style="color: #b8860b;">
                                    <i class="fas fa-money-bill-wave me-2"></i>Paiement
                                </h6>
                                <div class="row mb-2">
                                    <div class="col-sm-4 text-muted">Montant :</div>
                                    <div class="col-sm-8 fw-semibold text-success">{{ number_format($colis->montant, 0, ',', ' ') }} F CFA</div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-sm-4 text-muted">Mode :</div>
                                    <div class="col-sm-8 fw-semibold">{{ $colis->modePaiementLabel ?? $colis->modePaiement }}</div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-4 text-muted">Statut :</div>
                                    <div class="col-sm-8">
                                        <span class="badge {{ $colis->statuPaiement === 'PAYE' ? 'bg-success' : 'bg-warning' }}">
                                            {{ $colis->statuPaiementLabel ?? $colis->statuPaiement }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr>

                    {{-- Ligne 3 : expéditeur / destinataire --}}
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <div class="bg-light rounded p-3 h-100">
                                <h6 class="text-uppercase mb-3" style="color: #b8860b;">
                                    <i class="fas fa-user me-2"></i>Expéditeur
                                </h6>
                                <div class="row mb-2">
                                    <div class="col-sm-4 text-muted">Nom :</div>
                                    <div class="col-sm-8 fw-semibold">{{ $colis->expediteur_prenom ?? '-' }} {{ $colis->expediteur_nom ?? '' }}</div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-4 text-muted">Téléphone :</div>
                                    <div class="col-sm-8 fw-semibold">{{ $colis->expediteur_telephone ?? '-' }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="bg-light rounded p-3 h-100">
                                <h6 class="text-uppercase mb-3" style="color: #b8860b;">
                                    <i class="fas fa-user-check me-2"></i>Destinataire
                                </h6>
                                <div class="row mb-2">
                                    <div class="col-sm-4 text-muted">Nom :</div>
                                    <div class="col-sm-8 fw-semibold">{{ $colis->destinataire_prenom }} {{ $colis->destinataire_nom }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-sm-4 text-muted">Téléphone :</div>
                                    <div class="col-sm-8 fw-semibold">{{ $colis->destinataire_telephone }}</div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-4 text-muted">Pièce :</div>
                                    <div class="col-sm-8 fw-semibold">{{ $colis->destinataire_type_piece ?? '-' }} n°{{ $colis->destinataire_num_piece ?? '-' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                {{-- Footer --}}
                <div class="card-footer bg-light border-0 py-3">
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        Pour plus de détails (historique des mouvements, tentatives de livraison, etc.),
                        consultez le module interne de suivi des colis.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text);
        alert('Lien copié dans le presse-papier !');
    }
</script>

<style>
    .bg-light {
        background-color: #f8f9fa !important;
    }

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

    code {
        font-size: 11px;
        word-break: break-all;
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem !important;
        }
    }
</style>
@endsection
