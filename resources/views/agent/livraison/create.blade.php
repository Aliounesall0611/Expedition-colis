@extends('layouts.agent')

@section('title', 'Préparer une livraison à domicile')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête avec dégradé orange --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="text-white">
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <div class="bg-white bg-opacity-25 rounded-circle p-2">
                                    <i class="fas fa-truck-ramp-box fa-2x"></i>
                                </div>
                                <div>
                                    <h1 class="h3 mb-1 fw-bold">Préparer une livraison à domicile</h1>
                                    <p class="mb-0 opacity-75">
                                        <i class="fas fa-hashtag me-1"></i>
                                        Référence colis : <strong>{{ $colis->reference }}</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('agent.colis.show', $colis) }}" class="btn btn-light">
                                <i class="fas fa-arrow-left me-2"></i>Retour au détail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Messages d'erreur --}}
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
                <div class="alert alert-danger border-0 shadow-sm" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-circle fa-2x me-3"></i>
                        <div>
                            <strong>Merci de corriger les erreurs suivantes :</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li><i class="fas fa-times-circle me-1"></i>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-8">

            {{-- Informations colis --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-box me-2"></i>Informations du colis
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="info-item p-3 rounded" style="background: rgba(255, 208, 120, 0.08);">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-tag me-2" style="color: #ffd078;"></i>
                                    <span class="text-muted small">Contenu</span>
                                </div>
                                <p class="fw-semibold mb-0">{{ $colis->contenu }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item p-3 rounded" style="background: rgba(255, 208, 120, 0.08);">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-weight-hanging me-2" style="color: #ffd078;"></i>
                                    <span class="text-muted small">Poids</span>
                                </div>
                                <p class="fw-semibold mb-0">{{ $colis->poids }} kg</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item p-3 rounded" style="background: rgba(255, 208, 120, 0.08);">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-money-bill-wave me-2" style="color: #ffd078;"></i>
                                    <span class="text-muted small">Montant</span>
                                </div>
                                <p class="fw-semibold mb-0" style="color: #b8860b;">{{ number_format($colis->montant, 0, ',', ' ') }} F CFA</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item p-3 rounded" style="background: rgba(255, 208, 120, 0.08);">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-map-marker-alt me-2" style="color: #ffd078;"></i>
                                    <span class="text-muted small">Adresse actuelle</span>
                                </div>
                                <p class="fw-semibold mb-0">
                                    @if($colis->livraisonDomicile)
                                        {{ $colis->livraisonDomicile->adresse }}
                                    @else
                                        <span class="text-muted">Non définie</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Informations client --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-user-check me-2"></i>Informations client
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-user me-2" style="color: #ffd078;"></i>
                                <span class="text-muted small">Nom complet</span>
                            </div>
                            <p class="fw-semibold">{{ $colis->destinataire_prenom }} {{ $colis->destinataire_nom }}</p>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-phone-alt me-2" style="color: #ffd078;"></i>
                                <span class="text-muted small">Téléphone</span>
                            </div>
                            <p class="fw-semibold">{{ $colis->destinataire_telephone }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Formulaire de préparation --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-sliders-h me-2"></i>Paramètres de la livraison
                    </h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('agent.colis.livraison.store', $colis) }}" method="POST" id="livraisonForm">
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-location-dot me-1" style="color: #ffd078;"></i>
                                    Adresse de livraison *
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-home" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="text"
                                           name="adresse"
                                           id="adresse"
                                           class="form-control @error('adresse') is-invalid @enderror"
                                           value="{{ old('adresse') }}"
                                           required>
                                </div>
                                @error('adresse')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-location-crosshairs me-1" style="color: #ffd078;"></i>
                                    Repère
                                </label>
                                <input type="text"
                                       name="repere"
                                       id="repere"
                                       class="form-control @error('repere') is-invalid @enderror"
                                       value="{{ old('repere') }}"
                                       placeholder="Ex: Immeuble rouge">
                                @error('repere')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-phone me-1" style="color: #ffd078;"></i>
                                    Téléphone client *
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-phone" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="text"
                                           name="telephoneClient"
                                           id="telephoneClient"
                                           class="form-control @error('telephoneClient') is-invalid @enderror"
                                           value="{{ old('telephoneClient', $colis->destinataire_telephone) }}"
                                           required>
                                </div>
                                @error('telephoneClient')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-id-card me-1" style="color: #ffd078;"></i>
                                    N° pièce d'identité *
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-address-card" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="text"
                                           name="numId"
                                           id="numId"
                                           class="form-control @error('numId') is-invalid @enderror"
                                           value="{{ old('numId', $colis->destinataire_num_piece) }}"
                                           required>
                                </div>
                                @error('numId')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-calendar me-1" style="color: #ffd078;"></i>
                                    Date de livraison *
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-calendar-alt" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="date"
                                           name="date"
                                           id="date"
                                           class="form-control @error('date') is-invalid @enderror"
                                           value="{{ old('date', now()->toDateString()) }}"
                                           required>
                                </div>
                                @error('date')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-user me-1" style="color: #ffd078;"></i>
                                    Livreur *
                                </label>
                                <select name="livreur_id"
                                        id="livreur_id"
                                        class="form-select @error('livreur_id') is-invalid @enderror"
                                        required>
                                    <option value="">-- Sélectionner un livreur --</option>
                                    @foreach($livreurs as $livreur)
                                        <option value="{{ $livreur->id }}"
                                            {{ old('livreur_id') == $livreur->id ? 'selected' : '' }}>
                                            👤 {{ $livreur->user->prenom ?? '' }} {{ $livreur->user->nom ?? '' }}
                                            ({{ $livreur->zone_couvert }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('livreur_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-truck me-1" style="color: #ffd078;"></i>
                                    Véhicule *
                                </label>
                                <select name="vehicule_id"
                                        id="vehicule_id"
                                        class="form-select @error('vehicule_id') is-invalid @enderror"
                                        required>
                                    <option value="">-- Sélectionner un véhicule --</option>
                                    @foreach($vehicules as $vehicule)
                                        <option value="{{ $vehicule->id }}"
                                            {{ old('vehicule_id') == $vehicule->id ? 'selected' : '' }}>
                                            🚚 {{ $vehicule->immatriculation }} ({{ $vehicule->typeVehicule }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('vehicule_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="alert mt-4" style="background: rgba(255, 208, 120, 0.1); border: none; border-radius: 10px;">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-info-circle fa-2x me-3" style="color: #ffd078;"></i>
                                <div class="small">
                                    <strong class="d-block mb-1">À vérifier avant validation</strong>
                                    Vérifiez attentivement l'adresse, le numéro de téléphone et les informations
                                    du livreur avant de valider la préparation.
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between gap-3 mt-4 pt-2">
                            <a href="{{ route('agent.colis.show', $colis) }}" class="btn btn-outline-secondary px-4">
                                <i class="fas fa-times me-2"></i>Annuler
                            </a>
                            <button type="submit" class="btn px-4" id="submitBtn" style="background: #28a745; color: white;">
                                <i class="fas fa-check-circle me-2"></i>Valider la préparation
                                <div class="spinner-border spinner-border-sm ms-2 d-none" role="status" id="spinner">
                                    <span class="visually-hidden">Chargement...</span>
                                </div>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Sidebar d'informations --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-top" style="top: 20px;">
                <div class="card-header bg-white border-0 pt-4">
                    <i class="fas fa-info-circle me-2" style="color: #ffd078;"></i>
                    <span class="fw-semibold">Informations utiles</span>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-clock me-2" style="color: #ffd078;"></i>
                            <strong>Délai de livraison</strong>
                        </div>
                        <p class="small text-muted">La livraison à domicile s'effectue sous 24-72h après préparation</p>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-shield-alt me-2" style="color: #ffd078;"></i>
                            <strong>Vérification d'identité</strong>
                        </div>
                        <p class="small text-muted">Le livreur doit vérifier la pièce d'identité du destinataire</p>
                    </div>
                    <hr>
                    <div class="mb-0">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-phone-alt me-2" style="color: #ffd078;"></i>
                            <strong>Contact client</strong>
                        </div>
                        <p class="small text-muted mb-0">Prévenez le client de la date de livraison prévue</p>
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
    }

    .info-item:hover {
        background: rgba(255, 208, 120, 0.15) !important;
    }

    .form-control:focus, .form-select:focus {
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
    }

    #submitBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
    }

    .sticky-top {
        position: sticky;
        top: 20px;
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem !important;
        }

        .sticky-top {
            position: relative;
            top: 0;
            margin-top: 20px;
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
    document.getElementById('livraisonForm')?.addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        const spinner = document.getElementById('spinner');
        btn.disabled = true;
        spinner.classList.remove('d-none');
    });
</script>
@endpush
@endsection
