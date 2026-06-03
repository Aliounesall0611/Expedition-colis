@extends('layouts.agent')

@section('title', 'Confirmer le retrait du colis')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête avec dégradé orange --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                            <i class="fas fa-check-double fa-2x text-white"></i>
                        </div>
                        <div class="text-white">
                            <h1 class="h3 mb-1 fw-bold">Confirmation de retrait</h1>
                            <p class="mb-0 opacity-75">
                                <i class="fas fa-shield-alt me-1"></i>
                                Vérification finale avant remise du colis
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

    {{-- Carte principale --}}
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm">
                {{-- En-tête de la carte --}}
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <i class="fas fa-box me-2" style="color: #ffd078;"></i>
                            <span class="fw-semibold">Dossier colis</span>
                        </div>
                        <div>
                            @php
                                $status = $colis->statuCourant;
                                $badgeClass = match ($status) {
                                    'ENREGISTRE' => 'bg-secondary',
                                    'EN_EXPEDITION' => 'bg-info',
                                    'ARRIVE_AU_BUREAU_DEST',
                                    'PRET_RETRAIT_BUREAU' => 'bg-primary',
                                    'LIVRE_BUREAU',
                                    'LIVRE_DOMICILE' => 'bg-success',
                                    'ECHEC_LIVRAISON_DOM',
                                    'EN_RETOUR_ORIGINE',
                                    'RETOURNE_ORIGINE' => 'bg-danger',
                                    default => 'bg-light text-dark',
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
                    {{-- Bloc expéditeur / destinataire --}}
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <div class="rounded p-3 h-100" style="background: rgba(255, 208, 120, 0.08);">
                                <h6 class="text-uppercase mb-3" style="color: #b8860b;">
                                    <i class="fas fa-user me-2"></i>Expéditeur
                                </h6>
                                <div class="mb-2">
                                    <small class="text-muted text-uppercase d-block">Nom complet</small>
                                    <span class="fw-semibold">
                                        {{ $colis->expediteur_prenom ?? '-' }} {{ $colis->expediteur_nom ?? '' }}
                                    </span>
                                </div>
                                <div>
                                    <small class="text-muted text-uppercase d-block">Téléphone</small>
                                    <span class="fw-semibold">
                                        <i class="fas fa-phone-alt me-1" style="color: #ffd078;"></i>
                                        {{ $colis->expediteur_telephone ?? '-' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="rounded p-3 h-100" style="background: rgba(255, 208, 120, 0.08);">
                                <h6 class="text-uppercase mb-3" style="color: #b8860b;">
                                    <i class="fas fa-user-check me-2"></i>Destinataire
                                </h6>
                                <div class="mb-2">
                                    <small class="text-muted text-uppercase d-block">Nom complet</small>
                                    <span class="fw-semibold">
                                        {{ $colis->destinataire_prenom }} {{ $colis->destinataire_nom }}
                                    </span>
                                </div>
                                <div class="mb-2">
                                    <small class="text-muted text-uppercase d-block">Téléphone</small>
                                    <span class="fw-semibold">
                                        <i class="fas fa-phone-alt me-1" style="color: #ffd078;"></i>
                                        {{ $colis->destinataire_telephone }}
                                    </span>
                                </div>
                                <div class="mb-2">
                                    <small class="text-muted text-uppercase d-block">Type de pièce</small>
                                    <span class="fw-semibold">{{ $colis->destinataire_type_piece ?? '-' }}</span>
                                </div>
                                <div>
                                    <small class="text-muted text-uppercase d-block">N° pièce enregistré</small>
                                    <span class="fw-semibold" style="color: #b8860b;">
                                        <i class="fas fa-id-card me-1"></i>
                                        {{ $colis->destinataire_num_piece ?? '-' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr>

                    {{-- Bloc colis --}}
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <h6 class="text-uppercase mb-3" style="color: #b8860b;">
                                <i class="fas fa-box me-2"></i>Détails du colis
                            </h6>
                            <div class="row mb-2">
                                <div class="col-5 text-muted">Contenu :</div>
                                <div class="col-7 fw-semibold">{{ $colis->contenu }}</div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-5 text-muted">Poids :</div>
                                <div class="col-7 fw-semibold">{{ $colis->poids }} kg</div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-5 text-muted">Nature :</div>
                                <div class="col-7 fw-semibold">{{ $colis->natureColisLabel ?? $colis->natureColis }}</div>
                            </div>
                            <div class="row">
                                <div class="col-5 text-muted">Mode retrait :</div>
                                <div class="col-7 fw-semibold">{{ $colis->modeRetraitLabel ?? $colis->modeRetrait }}</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <h6 class="text-uppercase mb-3" style="color: #b8860b;">
                                <i class="fas fa-map-marked-alt me-2"></i>Bureaux
                            </h6>
                            <div class="row mb-2">
                                <div class="col-5 text-muted">Origine :</div>
                                <div class="col-7 fw-semibold">{{ optional($colis->bureauOrigine)->nom ?? '-' }}</div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-5 text-muted">Destination :</div>
                                <div class="col-7 fw-semibold">{{ optional($colis->bureauDestinataire)->nom ?? '-' }}</div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-5 text-muted">Enregistrement :</div>
                                <div class="col-7 fw-semibold">{{ $colis->dateCreation?->format('d/m/Y') ?? $colis->dateCreation }}</div>
                            </div>
                            <div class="row">
                                <div class="col-5 text-muted">Limite retrait :</div>
                                <div class="col-7 fw-semibold" style="color: #b8860b;">{{ $colis->datelimite?->format('d/m/Y') ?? $colis->datelimite }}</div>
                            </div>
                        </div>
                    </div>

                    <hr>

                    {{-- Bloc paiement --}}
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-uppercase mb-3" style="color: #b8860b;">
                                <i class="fas fa-money-bill-wave me-2"></i>Paiement
                            </h6>
                            <div class="row mb-2">
                                <div class="col-5 text-muted">Montant :</div>
                                <div class="col-7 fw-semibold" style="color: #b8860b;">{{ number_format($colis->montant, 0, ',', ' ') }} F CFA</div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-5 text-muted">Mode :</div>
                                <div class="col-7 fw-semibold">{{ $colis->modePaiementLabel ?? $colis->modePaiement }}</div>
                            </div>
                            <div class="row">
                                <div class="col-5 text-muted">Statut :</div>
                                <div class="col-7">
                                    <span class="badge {{ $colis->statuPaiement === 'PAYE' ? 'bg-success' : 'bg-warning' }}">
                                        {{ $colis->statuPaiementLabel ?? $colis->statuPaiement }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr>

                    {{-- Formulaire de confirmation --}}
                    <div class="mt-3">
                        <h6 class="text-uppercase mb-3" style="color: #b8860b;">
                            <i class="fas fa-fingerprint me-2"></i>Vérification finale d'identité
                        </h6>
                        <div class="alert alert-light border-0 rounded-3 mb-4" style="background: rgba(255, 208, 120, 0.1);">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-shield-alt fa-2x me-3" style="color: #ffd078;"></i>
                                <div class="small">
                                    <strong class="d-block mb-1">Confirmation requise</strong>
                                    Saisissez à nouveau le numéro de pièce d'identité présenté par le destinataire
                                    pour confirmer la remise du colis.
                                </div>
                            </div>
                        </div>

                        <form action="{{ route('agent.colis.retirer', $colis) }}" method="POST" id="retraitConfirmForm">
                            @csrf

                            <div class="mb-4">
                                <label for="destinataire_num_piece" class="form-label fw-semibold">
                                    <i class="fas fa-id-card me-1" style="color: #ffd078;"></i>
                                    Numéro de pièce d'identité présenté <span class="text-danger">*</span>
                                </label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-address-card" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="text"
                                           name="destinataire_num_piece"
                                           id="destinataire_num_piece"
                                           class="form-control @error('destinataire_num_piece') is-invalid @enderror"
                                           placeholder="Saisir le numéro figurant sur la pièce"
                                           value="{{ old('destinataire_num_piece') }}"
                                           required>
                                </div>
                                @error('destinataire_num_piece')
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1" style="color: #ffd078;"></i>
                                    Le numéro doit correspondre à celui enregistré lors de la création du colis
                                </small>
                            </div>

                            <div class="d-flex justify-content-between gap-3 mt-4">
                                <a href="{{ route('agent.colis.retrait.form') }}" class="btn btn-outline-secondary px-4">
                                    <i class="fas fa-arrow-left me-2"></i>Retour à la recherche
                                </a>
                                <button type="submit" class="btn px-4" id="submitBtn" style="background: #28a745; color: white;">
                                    <i class="fas fa-check-circle me-2"></i>Confirmer la remise
                                    <div class="spinner-border spinner-border-sm ms-2 d-none" role="status" id="spinner">
                                        <span class="visually-hidden">Chargement...</span>
                                    </div>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card-footer bg-white border-0 pb-4">
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <i class="fas fa-gavel me-1" style="color: #ffd078;"></i>
                            En cas de doute sur l'authenticité de la pièce ou l'identité du client,
                            appliquez les procédures internes de contrôle renforcé.
                        </small>
                        <i class="fas fa-fingerprint fa-2x opacity-25" style="color: #ffd078;"></i>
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

    .form-control:focus {
        border-color: #ffd078;
        box-shadow: 0 0 0 0.2rem rgba(255, 208, 120, 0.25);
    }

    .btn-outline-secondary:hover {
        background-color: #ffd078;
        border-color: #ffd078;
        color: #2c1a0a;
    }

    #submitBtn {
        transition: all 0.3s ease;
        background: linear-gradient(135deg, #28a745 0%, #34ce57 100%);
        border: none;
    }

    #submitBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
    }

    @keyframes pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.4);
        }
        70% {
            box-shadow: 0 0 0 10px rgba(40, 167, 69, 0);
        }
        100% {
            box-shadow: 0 0 0 0 rgba(40, 167, 69, 0);
        }
    }

    #submitBtn {
        animation: pulse 2s infinite;
    }

    #submitBtn:hover {
        animation: none;
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem !important;
        }

        .input-group-lg .form-control,
        .input-group-lg .input-group-text {
            font-size: 14px;
        }

        .d-flex.justify-content-between {
            flex-direction: column;
            gap: 10px;
        }

        .d-flex.justify-content-between .btn {
            width: 100%;
        }
    }
</style>

@push('scripts')
<script>
    document.getElementById('retraitConfirmForm').addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        const spinner = document.getElementById('spinner');
        btn.disabled = true;
        spinner.classList.remove('d-none');
    });
</script>
@endpush
@endsection
