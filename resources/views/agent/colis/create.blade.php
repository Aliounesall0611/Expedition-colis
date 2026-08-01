@php
    use Illuminate\Support\Str;
    use App\Models\coli;
@endphp
@extends('layouts.agent')

@section('title', 'Enregistrer une expédition')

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

    @if(session('error') || session('info') || $errors->any())
        <div class="row mb-4">
            <div class="col-12">
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm">
                        <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('info'))
                    <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm">
                        <i class="fas fa-info-circle me-2"></i> {{ session('info') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        Merci de corriger les erreurs ci-dessous avant de continuer.
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li><i class="fas fa-times-circle me-1"></i>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    @endif

    @if (! $hasBureau)
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-building fa-4x mb-3" style="color: #ffd078;"></i>
                        <h5 class="text-muted">Aucun bureau associé</h5>
                        <p class="text-muted">Vous ne pouvez pas enregistrer de colis pour le moment.</p>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                {{-- Indicateur d'étapes modernisé --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body py-4">
                        <div class="steps-wrapper">
                            <div class="step-item active" data-step="1">
                                <div class="step-circle">
                                    <i class="fas fa-calculator"></i>
                                </div>
                                <div class="step-label">Tarification</div>
                                <div class="step-desc">Poids & destination</div>
                            </div>
                            <div class="step-line"></div>
                            <div class="step-item" data-step="2">
                                <div class="step-circle">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div class="step-label">Expéditeur</div>
                                <div class="step-desc">Coordonnées</div>
                            </div>
                            <div class="step-line"></div>
                            <div class="step-item" data-step="3">
                                <div class="step-circle">
                                    <i class="fas fa-user-check"></i>
                                </div>
                                <div class="step-label">Destinataire</div>
                                <div class="step-desc">Identité & pièce</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Formulaire principal --}}
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <form action="{{ route('agent.colis.store') }}" method="POST" id="form-colis">
                            @csrf

                            {{-- ÉTAPE 1 : Tarification --}}
                            <div id="step-1" class="wizard-step">
                                <div class="d-flex align-items-center mb-4">
                                    <div class="rounded p-2 me-3" style="background: rgba(255, 208, 120, 0.15);">
                                        <i class="fas fa-tag fa-2x" style="color: #ffd078;"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0" style="color: #b8860b;">Informations de l'envoi</h5>
                                        <small class="text-muted">Configurez les détails de votre expédition</small>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-12">
                                        <div class="rounded p-3 mb-3" style="background: rgba(255, 208, 120, 0.08); border-left: 4px solid #ffd078;">
                                            <i class="fas fa-building me-2" style="color: #ffd078;"></i>
                                            <strong>Bureau d'origine :</strong> {{ $bureauOrigine->nom }}
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">
                                            <i class="fas fa-map-marker-alt me-1" style="color: #ffd078;"></i>
                                            Bureau destinataire *
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text" style="background: #ffd078; border: none;">
                                                <i class="fas fa-building" style="color: #2c1a0a;"></i>
                                            </span>
                                            <select name="bureau_destinataire_id"
                                                    id="bureau_destinataire_id"
                                                    class="form-select @error('bureau_destinataire_id') is-invalid @enderror"
                                                    required>
                                                <option value="">-- Sélectionner --</option>
                                                @foreach ($bureaux as $bureau)
                                                    <option value="{{ $bureau->id }}"
                                                        {{ old('bureau_destinataire_id') == $bureau->id ? 'selected' : '' }}>
                                                        {{ $bureau->nom }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('bureau_destinataire_id')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">
                                            <i class="fas fa-box-open me-1" style="color: #ffd078;"></i>
                                            Contenu du colis *
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text" style="background: #ffd078; border: none;">
                                                <i class="fas fa-tag" style="color: #2c1a0a;"></i>
                                            </span>
                                            <input type="text"
                                                   name="contenu"
                                                   class="form-control @error('contenu') is-invalid @enderror"
                                                   value="{{ old('contenu') }}"
                                                   placeholder="Ex: Vêtements, Documents, Électronique..."
                                                   required>
                                        </div>
                                        @error('contenu')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">
                                            <i class="fas fa-weight-hanging me-1" style="color: #ffd078;"></i>
                                            Poids (kg) *
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text" style="background: #ffd078; border: none;">
                                                <i class="fas fa-balance-scale" style="color: #2c1a0a;"></i>
                                            </span>
                                            <input type="number"
                                                   step="0.01"
                                                   name="poids"
                                                   id="poids"
                                                   class="form-control @error('poids') is-invalid @enderror"
                                                   value="{{ old('poids') }}"
                                                   placeholder="0.00"
                                                   required>
                                        </div>
                                        @error('poids')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">
                                            <i class="fas fa-cube me-1" style="color: #ffd078;"></i>
                                            Nature du colis *
                                        </label>
                                        <select name="natureColis"
                                                id="natureColis"
                                                class="form-select @error('natureColis') is-invalid @enderror"
                                                required>
                                            <option value="">-- Sélectionner --</option>
                                            <option value="COLIS" {{ old('natureColis') == 'COLIS' ? 'selected' : '' }}>📦 Colis</option>
                                            <option value="COURIER" {{ old('natureColis') == 'COURIER' ? 'selected' : '' }}>✉️ Courrier</option>
                                        </select>
                                        @error('natureColis')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">
                                            <i class="fas fa-truck me-1" style="color: #ffd078;"></i>
                                            Mode de livraison *
                                        </label>
                                        <select name="modeRetrait"
                                                class="form-select @error('modeRetrait') is-invalid @enderror"
                                                required>
                                            <option value="">-- Sélectionner --</option>
                                            <option value="BUREAU" {{ old('modeRetrait') == 'BUREAU' ? 'selected' : '' }}>
                                                🏢 Retrait au bureau
                                            </option>
                                            <option value="DOMICILE" {{ old('modeRetrait') == 'DOMICILE' ? 'selected' : '' }}>
                                                🏠 Livraison à domicile
                                            </option>
                                        </select>
                                        @error('modeRetrait')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">
                                            <i class="fas fa-credit-card me-1" style="color: #ffd078;"></i>
                                            Moment du paiement *
                                        </label>
                                        <select name="modePaiement"
                                                class="form-select @error('modePaiement') is-invalid @enderror"
                                                required>
                                            <option value="">-- Sélectionner --</option>
                                            <option value="A_LENVOI" {{ old('modePaiement') == 'A_LENVOI' ? 'selected' : '' }}>
                                                💳 À l'envoi
                                            </option>
                                            <option value="RECEPTION" {{ old('modePaiement') == 'RECEPTION' ? 'selected' : '' }}>
                                                💰 À la réception
                                            </option>
                                        </select>
                                        @error('modePaiement')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">
                                            <i class="fas fa-money-bill-wave me-1" style="color: #ffd078;"></i>
                                            Montant à payer (F CFA)
                                        </label>
                                        <input type="hidden" name="montant" id="montant" value="{{ old('montant') }}">
                                        <div class="input-group">
                                            <span class="input-group-text" style="background: #ffd078; border: none;">
                                                <i class="fas fa-calculator" style="color: #2c1a0a;"></i>
                                            </span>
                                            <input type="text"
                                                   id="montant_affiche"
                                                   class="form-control bg-light"
                                                   value="{{ old('montant') ? number_format(old('montant'), 0, ',', ' ') : '' }}"
                                                   placeholder="Cliquez sur Calculer"
                                                   readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between mt-4 pt-3">
                                    <button type="submit"
                                            name="action"
                                            value="calculer"
                                            class="btn btn-outline-primary px-4"
                                            id="btn-calculer">
                                        <i class="fas fa-calculator me-2"></i>Calculer le montant
                                    </button>
                                    <button type="button"
                                            class="btn px-5" id="btn-go-step-2"
                                            style="background: #ffd078; color: #2c1a0a;">
                                        Suivant <i class="fas fa-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- ÉTAPE 2 : Expéditeur --}}
                            <div id="step-2" class="wizard-step d-none">
                                <div class="d-flex align-items-center mb-4">
                                    <div class="rounded p-2 me-3" style="background: rgba(255, 208, 120, 0.15);">
                                        <i class="fas fa-user fa-2x" style="color: #ffd078;"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0" style="color: #b8860b;">Informations de l'expéditeur</h5>
                                        <small class="text-muted">Qui envoie le colis ?</small>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Nom</label>
                                        <input type="text"
                                               name="expediteur_nom"
                                               class="form-control @error('expediteur_nom') is-invalid @enderror"
                                               value="{{ old('expediteur_nom') }}"
                                               placeholder="Dupont">
                                        @error('expediteur_nom')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Prénom</label>
                                        <input type="text"
                                               name="expediteur_prenom"
                                               class="form-control @error('expediteur_prenom') is-invalid @enderror"
                                               value="{{ old('expediteur_prenom') }}"
                                               placeholder="Jean">
                                        @error('expediteur_prenom')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-md-12">
                                        <label class="form-label fw-semibold">
                                            <i class="fas fa-phone-alt me-1" style="color: #ffd078;"></i>Téléphone
                                        </label>
                                        <input type="tel"
                                               name="expediteur_telephone"
                                               class="form-control @error('expediteur_telephone') is-invalid @enderror"
                                               value="{{ old('expediteur_telephone') }}"
                                               placeholder="77 123 45 67">
                                        @error('expediteur_telephone')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between mt-4 pt-3">
                                    <button type="button" class="btn btn-outline-secondary px-4" id="btn-back-step-1">
                                        <i class="fas fa-arrow-left me-2"></i>Retour
                                    </button>
                                    <button type="button" class="btn px-5" id="btn-go-step-3" style="background: #ffd078; color: #2c1a0a;">
                                        Suivant <i class="fas fa-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- ÉTAPE 3 : Destinataire --}}
                            <div id="step-3" class="wizard-step d-none">
                                <div class="d-flex align-items-center mb-4">
                                    <div class="rounded p-2 me-3" style="background: rgba(255, 208, 120, 0.15);">
                                        <i class="fas fa-user-check fa-2x" style="color: #ffd078;"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0" style="color: #b8860b;">Informations du destinataire</h5>
                                        <small class="text-muted">Qui reçoit le colis ?</small>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Prénom *</label>
                                        <input type="text"
                                               name="destinataire_prenom"
                                               class="form-control @error('destinataire_prenom') is-invalid @enderror"
                                               value="{{ old('destinataire_prenom') }}"
                                               required>
                                        @error('destinataire_prenom')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Nom *</label>
                                        <input type="text"
                                               name="destinataire_nom"
                                               class="form-control @error('destinataire_nom') is-invalid @enderror"
                                               value="{{ old('destinataire_nom') }}"
                                               required>
                                        @error('destinataire_nom')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-md-12">
                                        <label class="form-label fw-semibold">
                                            <i class="fas fa-phone-alt me-1" style="color: #ffd078;"></i>Téléphone *
                                        </label>
                                        <input type="tel"
                                               name="destinataire_telephone"
                                               class="form-control @error('destinataire_telephone') is-invalid @enderror"
                                               value="{{ old('destinataire_telephone') }}"
                                               required>
                                        @error('destinataire_telephone')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Type de pièce d'identité</label>
                                        <select name="destinataire_type_piece"
                                                class="form-select @error('destinataire_type_piece') is-invalid @enderror">
                                            <option value="">-- Sélectionner --</option>
                                            <option value="CNI" {{ old('destinataire_type_piece') == 'CNI' ? 'selected' : '' }}>🆔 CNI</option>
                                            <option value="PASSEPORT" {{ old('destinataire_type_piece') == 'PASSEPORT' ? 'selected' : '' }}>📘 Passeport</option>
                                            <option value="PERMIS" {{ old('destinataire_type_piece') == 'PERMIS' ? 'selected' : '' }}>🚗 Permis de conduire</option>
                                        </select>
                                        @error('destinataire_type_piece')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Numéro de pièce</label>
                                        <input type="text"
                                               name="destinataire_num_piece"
                                               class="form-control @error('destinataire_num_piece') is-invalid @enderror"
                                               value="{{ old('destinataire_num_piece') }}"
                                               placeholder="Ex: 123456789">
                                        @error('destinataire_num_piece')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <div class="alert mt-3" style="background: rgba(255, 208, 120, 0.1); border: none; color: #b8860b;">
                                    <i class="fas fa-shield-alt me-2"></i>
                                    La pièce d'identité sera exigée au moment du retrait du colis.
                                </div>

                                <div class="d-flex justify-content-between mt-4 pt-3">
                                    <button type="button" class="btn btn-outline-secondary px-4" id="btn-back-step-2">
                                        <i class="fas fa-arrow-left me-2"></i>Retour
                                    </button>
                                    <button type="button" class="btn px-5" id="btn-open-review" style="background: #28a745; color: white;">
                                        <i class="fas fa-clipboard-list me-2"></i>Récapitulatif
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Sidebar avec informations utiles --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm sticky-top" style="top: 20px;">
                    <div class="card-header bg-white border-0 pt-4">
                        <i class="fas fa-info-circle me-2" style="color: #ffd078;"></i>
                        <span class="fw-semibold">Informations utiles</span>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-tachometer-alt me-2" style="color: #ffd078;"></i>
                                <strong>Tarifs en vigueur</strong>
                            </div>
                            <ul class="small text-muted">
                                <li>Colis standard: 1000 FCFA/kg</li>
                                <li>Courrier: 500 FCFA/100g</li>
                                <li>Frais de dossier: 500 FCFA</li>
                                <li>Livraison à domicile: +1000 FCFA</li>
                            </ul>
                        </div>
                        <hr>
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-clock me-2" style="color: #ffd078;"></i>
                                <strong>Délais indicatifs</strong>
                            </div>
                            <ul class="small text-muted">
                                <li>Même ville: 24-48h</li>
                                <li>Région: 48-72h</li>
                                <li>Hors région: 3-5 jours</li>
                            </ul>
                        </div>
                        <hr>
                        <div class="mb-0">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-headset me-2" style="color: #ffd078;"></i>
                                <strong>Assistance</strong>
                            </div>
                            <p class="small text-muted mb-0">
                                <i class="fas fa-phone-alt me-1"></i> +221 33 123 45 67<br>
                                <i class="fas fa-envelope me-1"></i> support@expresso.sn
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

{{-- Modal récapitulatif amélioré --}}
<div class="modal fade" id="modalReview" tabindex="-1" aria-labelledby="modalReviewLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 100%);">
                <h5 class="modal-title text-white" id="modalReviewLabel">
                    <i class="fas fa-clipboard-list me-2"></i>Récapitulatif de l'expédition
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card h-100 border-0" style="background: rgba(255, 208, 120, 0.08);">
                            <div class="card-body">
                                <h6 class="mb-3" style="color: #b8860b;">
                                    <i class="fas fa-box me-2"></i>Colis & acheminement
                                </h6>
                                <table class="table table-sm table-borderless">
                                    <tr><td class="ps-0 text-muted">Bureau origine :</td><td class="fw-semibold">{{ $bureauOrigine->nom }}</td></tr>
                                    <tr><td class="ps-0 text-muted">Bureau destination :</td><td class="fw-semibold" id="rv_bureau_dest">-</td></tr>
                                    <tr><td class="ps-0 text-muted">Contenu :</td><td class="fw-semibold" id="rv_contenu">-</td></tr>
                                    <tr><td class="ps-0 text-muted">Poids :</td><td class="fw-semibold" id="rv_poids">-</td></tr>
                                    <tr><td class="ps-0 text-muted">Nature :</td><td class="fw-semibold" id="rv_nature">-</td></tr>
                                    <tr><td class="ps-0 text-muted">Mode livraison :</td><td class="fw-semibold" id="rv_mode_retrait">-</td></tr>
                                    <tr><td class="ps-0 text-muted">Paiement :</td><td class="fw-semibold" id="rv_mode_paiement">-</td></tr>
                                    <tr><td class="ps-0 text-muted fw-bold">Montant :</td><td class="fw-bold fs-5" style="color: #b8860b;" id="rv_montant">-</td></tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card h-100 border-0" style="background: rgba(255, 208, 120, 0.08);">
                            <div class="card-body">
                                <h6 class="mb-3" style="color: #b8860b;">
                                    <i class="fas fa-user me-2"></i>Expéditeur
                                </h6>
                                <table class="table table-sm table-borderless">
                                    <tr><td class="ps-0 text-muted">Nom complet :</td><td class="fw-semibold" id="rv_expediteur_nom">-</td></tr>
                                    <tr><td class="ps-0 text-muted">Téléphone :</td><td class="fw-semibold" id="rv_expediteur_tel">-</td></tr>
                                </table>
                                <hr>
                                <h6 class="mb-3" style="color: #b8860b;">
                                    <i class="fas fa-user-check me-2"></i>Destinataire
                                </h6>
                                <table class="table table-sm table-borderless">
                                    <tr><td class="ps-0 text-muted">Nom complet :</td><td class="fw-semibold" id="rv_dest_nom">-</td></tr>
                                    <tr><td class="ps-0 text-muted">Téléphone :</td><td class="fw-semibold" id="rv_dest_tel">-</td></tr>
                                    <tr><td class="ps-0 text-muted">Pièce d'identité :</td><td class="fw-semibold" id="rv_dest_type_piece">-</td></tr>
                                    <tr><td class="ps-0 text-muted">N° pièce :</td><td class="fw-semibold" id="rv_dest_num_piece">-</td></tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">
                    <i class="fas fa-edit me-2"></i>Modifier
                </button>
                <button type="button" class="btn px-4" id="btn-confirm-submit" style="background: #28a745; color: white;">
                    <i class="fas fa-check-circle me-2"></i>Confirmer l'envoi
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    .steps-wrapper {
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: relative;
    }

    .step-item {
        text-align: center;
        flex: 1;
        position: relative;
        z-index: 2;
    }

    .step-circle {
        width: 60px;
        height: 60px;
        background: white;
        border: 2px solid #dee2e6;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 10px;
        transition: all 0.3s ease;
        font-size: 24px;
        color: #adb5bd;
    }

    .step-item.active .step-circle {
        background: linear-gradient(135deg, #ffd078 0%, #ffc844 100%);
        border-color: transparent;
        color: #2c1a0a;
        transform: scale(1.1);
        box-shadow: 0 5px 15px rgba(255, 208, 120, 0.3);
    }

    .step-item.completed .step-circle {
        background: #28a745;
        border-color: transparent;
        color: white;
    }

    .step-label {
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 4px;
    }

    .step-desc {
        font-size: 11px;
        color: #6c757d;
    }

    .step-item.active .step-label {
        color: #b8860b;
    }

    .step-line {
        flex: 1;
        height: 2px;
        background: #dee2e6;
        margin: 0 10px;
        position: relative;
        top: -20px;
    }

    .wizard-step {
        animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateX(20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .card {
        transition: transform 0.2s, box-shadow 0.2s;
        border-radius: 12px !important;
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1) !important;
    }

    .sticky-top {
        position: sticky;
        top: 20px;
    }

    .form-control:focus, .form-select:focus {
        border-color: #ffd078;
        box-shadow: 0 0 0 0.2rem rgba(255, 208, 120, 0.25);
    }

    .btn-outline-primary {
        border-color: #ffd078;
        color: #b8860b;
    }

    .btn-outline-primary:hover {
        background-color: #ffd078;
        border-color: #ffd078;
        color: #2c1a0a;
    }

    @media (max-width: 768px) {
        .steps-wrapper {
            flex-direction: column;
        }

        .step-line {
            display: none;
        }

        .step-item {
            margin-bottom: 15px;
        }

        .step-circle {
            width: 45px;
            height: 45px;
            font-size: 18px;
        }

        .step-label {
            font-size: 12px;
        }

        .step-desc {
            font-size: 9px;
        }
    }
</style>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const step1 = document.getElementById('step-1');
    const step2 = document.getElementById('step-2');
    const step3 = document.getElementById('step-3');
    const steps = document.querySelectorAll('.step-item');
    const form = document.getElementById('form-colis');

    function updateStepIndicator(stepNumber) {
        steps.forEach((step, index) => {
            const stepNum = parseInt(step.dataset.step);
            if (stepNum < stepNumber) {
                step.classList.add('completed');
                step.classList.remove('active');
            } else if (stepNum === stepNumber) {
                step.classList.add('active');
                step.classList.remove('completed');
            } else {
                step.classList.remove('active', 'completed');
            }
        });

        [step1, step2, step3].forEach((el, index) => {
            if (index + 1 === stepNumber) {
                el.classList.remove('d-none');
            } else {
                el.classList.add('d-none');
            }
        });
    }

    document.getElementById('btn-go-step-2')?.addEventListener('click', () => {
        const bureauDest = document.getElementById('bureau_destinataire_id').value;
        const contenu = document.querySelector('[name="contenu"]').value;
        const poids = document.getElementById('poids').value;
        const nature = document.getElementById('natureColis').value;
        const modeRetrait = document.querySelector('[name="modeRetrait"]').value;
        const modePaiement = document.querySelector('[name="modePaiement"]').value;

        if (!bureauDest || !contenu || !poids || !nature || !modeRetrait || !modePaiement) {
            alert('Veuillez remplir tous les champs obligatoires de l\'étape 1');
            return;
        }

        updateStepIndicator(2);
    });

    document.getElementById('btn-back-step-1')?.addEventListener('click', () => updateStepIndicator(1));
    document.getElementById('btn-go-step-3')?.addEventListener('click', () => updateStepIndicator(3));
    document.getElementById('btn-back-step-2')?.addEventListener('click', () => updateStepIndicator(2));

    // Calcul du montant via AJAX
    document.getElementById('btn-calculer')?.addEventListener('click', function(e) {
        e.preventDefault();
        const formData = new FormData(form);

        fetch("{{ route('agent.colis.calcule-montant') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
            body: formData,
        })
        .then(async response => {
            const data = await response.json();
            if (!response.ok || !data.success) {
                alert(data.message || 'Erreur lors du calcul');
                return;
            }

            const montant = data.montant || 0;
            document.getElementById('montant').value = montant;
            document.getElementById('montant_affiche').value = new Intl.NumberFormat('fr-FR').format(montant);
        })
        .catch(err => {
            console.error(err);
            alert('Erreur réseau lors du calcul');
        });
    });

    // Récapitulatif
    document.getElementById('btn-open-review')?.addEventListener('click', function() {
        document.getElementById('rv_bureau_dest').textContent =
            document.getElementById('bureau_destinataire_id').options[document.getElementById('bureau_destinataire_id').selectedIndex]?.text || '-';
        document.getElementById('rv_contenu').textContent = document.querySelector('[name="contenu"]').value || '-';
        document.getElementById('rv_poids').textContent = (document.getElementById('poids').value || '0') + ' kg';
        document.getElementById('rv_nature').textContent = document.getElementById('natureColis').options[document.getElementById('natureColis').selectedIndex]?.text || '-';
        document.getElementById('rv_mode_retrait').textContent = document.querySelector('[name="modeRetrait"]').options[document.querySelector('[name="modeRetrait"]').selectedIndex]?.text || '-';
        document.getElementById('rv_mode_paiement').textContent = document.querySelector('[name="modePaiement"]').options[document.querySelector('[name="modePaiement"]').selectedIndex]?.text || '-';

        const montant = document.getElementById('montant').value || 0;
        document.getElementById('rv_montant').textContent = new Intl.NumberFormat('fr-FR').format(montant) + ' F CFA';

        const expNom = document.querySelector('[name="expediteur_nom"]').value || '';
        const expPrenom = document.querySelector('[name="expediteur_prenom"]').value || '';
        document.getElementById('rv_expediteur_nom').textContent = (expPrenom + ' ' + expNom).trim() || '-';
        document.getElementById('rv_expediteur_tel').textContent = document.querySelector('[name="expediteur_telephone"]').value || '-';

        const destNom = document.querySelector('[name="destinataire_nom"]').value || '';
        const destPrenom = document.querySelector('[name="destinataire_prenom"]').value || '';
        document.getElementById('rv_dest_nom').textContent = (destPrenom + ' ' + destNom).trim() || '-';
        document.getElementById('rv_dest_tel').textContent = document.querySelector('[name="destinataire_telephone"]').value || '-';
        document.getElementById('rv_dest_type_piece').textContent = document.querySelector('[name="destinataire_type_piece"]').options[document.querySelector('[name="destinataire_type_piece"]').selectedIndex]?.text || '-';
        document.getElementById('rv_dest_num_piece').textContent = document.querySelector('[name="destinataire_num_piece"]').value || '-';

        new bootstrap.Modal(document.getElementById('modalReview')).show();
    });

    document.getElementById('btn-confirm-submit')?.addEventListener('click', function() {
        const hiddenAction = document.createElement('input');
        hiddenAction.type = 'hidden';
        hiddenAction.name = 'action';
        hiddenAction.value = 'valider';
        form.appendChild(hiddenAction);
        form.submit();
    });
});
</script>
@endpush
@endsection
