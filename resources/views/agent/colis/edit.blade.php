@extends('layouts.agent')

@section('title', 'Modifier un colis')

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
                                    <i class="fas fa-edit fa-2x"></i>
                                </div>
                                <div>
                                    <h1 class="h3 mb-1 fw-bold">Modifier le colis</h1>
                                    <p class="mb-0 opacity-75">
                                        <i class="fas fa-hashtag me-1"></i>
                                        Référence : <strong>{{ $coli->reference }}</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('agent.colis.show', $coli) }}" class="btn btn-light">
                                <i class="fas fa-times me-2"></i>Annuler les modifications
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Messages d’erreur globaux --}}
    @if($errors->any())
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-danger border-0 shadow-sm" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                        <div>
                            <strong>Merci de corriger les erreurs ci-dessous avant d'enregistrer.</strong>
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

    {{-- Formulaire --}}
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <form action="{{ route('agent.colis.update', $coli) }}" method="POST" class="card border-0 shadow-sm">
                @csrf
                @method('PUT')

                <div class="card-body p-4">

                    {{-- Section EXPÉDITEUR --}}
                    <div class="mb-4">
                        <h6 class="text-uppercase mb-3" style="color: #b8860b;">
                            <i class="fas fa-user me-2"></i>Expéditeur
                        </h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Nom</label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-user" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="text"
                                           name="expediteur_nom"
                                           class="form-control @error('expediteur_nom') is-invalid @enderror"
                                           value="{{ old('expediteur_nom', $coli->expediteur_nom) }}">
                                </div>
                                @error('expediteur_nom')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Prénom</label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-user" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="text"
                                           name="expediteur_prenom"
                                           class="form-control @error('expediteur_prenom') is-invalid @enderror"
                                           value="{{ old('expediteur_prenom', $coli->expediteur_prenom) }}">
                                </div>
                                @error('expediteur_prenom')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Téléphone</label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-phone" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="text"
                                           name="expediteur_telephone"
                                           class="form-control @error('expediteur_telephone') is-invalid @enderror"
                                           value="{{ old('expediteur_telephone', $coli->expediteur_telephone) }}">
                                </div>
                                @error('expediteur_telephone')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <hr>

                    {{-- Section DESTINATAIRE --}}
                    <div class="mb-4">
                        <h6 class="text-uppercase mb-3" style="color: #b8860b;">
                            <i class="fas fa-user-check me-2"></i>Destinataire
                        </h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Nom</label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-user" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="text"
                                           name="destinataire_nom"
                                           class="form-control @error('destinataire_nom') is-invalid @enderror"
                                           value="{{ old('destinataire_nom', $coli->destinataire_nom) }}">
                                </div>
                                @error('destinataire_nom')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Prénom</label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-user" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="text"
                                           name="destinataire_prenom"
                                           class="form-control @error('destinataire_prenom') is-invalid @enderror"
                                           value="{{ old('destinataire_prenom', $coli->destinataire_prenom) }}">
                                </div>
                                @error('destinataire_prenom')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Téléphone</label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-phone" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="text"
                                           name="destinataire_telephone"
                                           class="form-control @error('destinataire_telephone') is-invalid @enderror"
                                           value="{{ old('destinataire_telephone', $coli->destinataire_telephone) }}">
                                </div>
                                @error('destinataire_telephone')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Type de pièce</label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-id-card" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="text"
                                           name="destinataire_type_piece"
                                           class="form-control @error('destinataire_type_piece') is-invalid @enderror"
                                           value="{{ old('destinataire_type_piece', $coli->destinataire_type_piece) }}"
                                           placeholder="Ex : CNI, Passeport">
                                </div>
                                @error('destinataire_type_piece')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-8">
                                <label class="form-label fw-semibold">Numéro de pièce</label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-hashtag" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="text"
                                           name="destinataire_num_piece"
                                           class="form-control @error('destinataire_num_piece') is-invalid @enderror"
                                           value="{{ old('destinataire_num_piece', $coli->destinataire_num_piece) }}">
                                </div>
                                @error('destinataire_num_piece')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1" style="color: #ffd078;"></i>
                                    Utilisé pour vérifier l'identité lors du retrait au guichet.
                                </small>
                            </div>
                        </div>
                    </div>

                    <hr>

                    {{-- Section DÉTAILS COLIS --}}
                    <div class="mb-4">
                        <h6 class="text-uppercase mb-3" style="color: #b8860b;">
                            <i class="fas fa-box me-2"></i>Détails du colis
                        </h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Contenu</label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-tag" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="text"
                                           name="contenu"
                                           class="form-control @error('contenu') is-invalid @enderror"
                                           value="{{ old('contenu', $coli->contenu) }}">
                                </div>
                                @error('contenu')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Poids (kg)</label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-weight-hanging" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="number"
                                           step="0.01"
                                           name="poids"
                                           class="form-control @error('poids') is-invalid @enderror"
                                           value="{{ old('poids', $coli->poids) }}">
                                </div>
                                @error('poids')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Nature</label>
                                <select name="natureColis"
                                        class="form-select @error('natureColis') is-invalid @enderror">
                                    <option value="COLIS"
                                        {{ old('natureColis', $coli->natureColis) == 'COLIS' ? 'selected' : '' }}>
                                        📦 Colis
                                    </option>
                                    <option value="COURIER"
                                        {{ old('natureColis', $coli->natureColis) == 'COURIER' ? 'selected' : '' }}>
                                        ✉️ Courrier
                                    </option>
                                </select>
                                @error('natureColis')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-semibold">Bureau destinataire</label>
                                <select name="bureau_destinataire_id"
                                        class="form-select @error('bureau_destinataire_id') is-invalid @enderror"
                                        required>
                                    <option value="">-- Sélectionner un bureau destinataire --</option>
                                    @foreach ($bureaux as $bureau)
                                        <option value="{{ $bureau->id }}"
                                            {{ old('bureau_destinataire_id', $coli->bureau_destinataire_id) == $bureau->id ? 'selected' : '' }}>
                                            {{ $bureau->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('bureau_destinataire_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <hr>

                    {{-- Section PARAMÈTRES & PAIEMENT --}}
                    <div class="mb-4">
                        <h6 class="text-uppercase mb-3" style="color: #b8860b;">
                            <i class="fas fa-credit-card me-2"></i>Paramètres & paiement
                        </h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Mode de retrait</label>
                                <select name="modeRetrait"
                                        class="form-select @error('modeRetrait') is-invalid @enderror">
                                    <option value="BUREAU"
                                        {{ old('modeRetrait', $coli->modeRetrait) == 'BUREAU' ? 'selected' : '' }}>
                                        🏢 Retrait au bureau
                                    </option>
                                    <option value="DOMICILE"
                                        {{ old('modeRetrait', $coli->modeRetrait) == 'DOMICILE' ? 'selected' : '' }}>
                                        🏠 Livraison à domicile
                                    </option>
                                </select>
                                @error('modeRetrait')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Mode de paiement</label>
                                <select name="modePaiement"
                                        class="form-select @error('modePaiement') is-invalid @enderror">
                                    <option value="A_LENVOI"
                                        {{ old('modePaiement', $coli->modePaiement) == 'A_LENVOI' ? 'selected' : '' }}>
                                        💳 À l'envoi
                                    </option>
                                    <option value="RECEPTION"
                                        {{ old('modePaiement', $coli->modePaiement) == 'RECEPTION' ? 'selected' : '' }}>
                                        💰 À la réception
                                    </option>
                                </select>
                                @error('modePaiement')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Statut paiement</label>
                                <select name="statuPaiement"
                                        class="form-select @error('statuPaiement') is-invalid @enderror">
                                    <option value="NON_PAYE"
                                        {{ old('statuPaiement', $coli->statuPaiement) == 'NON_PAYE' ? 'selected' : '' }}>
                                        ⏳ Non payé
                                    </option>
                                    <option value="PAYE"
                                        {{ old('statuPaiement', $coli->statuPaiement) == 'PAYE' ? 'selected' : '' }}>
                                        ✅ Payé
                                    </option>
                                </select>
                                @error('statuPaiement')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Montant (F CFA)</label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-money-bill-wave" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="number"
                                           step="0.01"
                                           name="montant"
                                           class="form-control @error('montant') is-invalid @enderror"
                                           value="{{ old('montant', $coli->montant) }}">
                                </div>
                                @error('montant')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-white border-0 pb-4">
                    <hr>
                    <div class="d-flex justify-content-between gap-3">
                        <a href="{{ route('agent.colis.show', $coli) }}" class="btn btn-outline-secondary px-4">
                            <i class="fas fa-times me-2"></i>Annuler
                        </a>
                        <button type="submit" class="btn px-4" id="submitBtn" style="background: #ffd078; color: #2c1a0a;">
                            <i class="fas fa-save me-2"></i>Enregistrer les modifications
                            <div class="spinner-border spinner-border-sm ms-2 d-none" role="status" id="spinner">
                                <span class="visually-hidden">Chargement...</span>
                            </div>
                        </button>
                    </div>
                </div>
            </form>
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
        box-shadow: 0 5px 15px rgba(255, 208, 120, 0.4);
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem !important;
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
    document.querySelector('form').addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        const spinner = document.getElementById('spinner');
        btn.disabled = true;
        spinner.classList.remove('d-none');
    });
</script>
@endpush
@endsection
