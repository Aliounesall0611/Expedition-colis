@extends('layouts.agent')

@section('title', 'Retrait de colis')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête avec dégradé orange --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                            <i class="fas fa-hand-holding-heart fa-2x text-white"></i>
                        </div>
                        <div class="text-white">
                            <h1 class="h3 mb-1 fw-bold">Retrait de colis au guichet</h1>
                            <p class="mb-0 opacity-75">
                                <i class="fas fa-shield-alt me-1"></i>
                                Vérification d'identité du destinataire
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

    {{-- Carte du formulaire --}}
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-user-check me-2"></i>Vérification d'identité
                    </h6>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('agent.colis.retrait.rechercher') }}" method="POST" id="retraitForm">
                        @csrf

                        {{-- Référence du colis --}}
                        <div class="mb-4">
                            <label for="reference" class="form-label fw-semibold">
                                <i class="fas fa-hashtag me-1" style="color: #ffd078;"></i>
                                Référence du colis <span class="text-danger">*</span>
                            </label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text" style="background: #ffd078; border: none;">
                                    <i class="fas fa-box" style="color: #2c1a0a;"></i>
                                </span>
                                <input type="text"
                                       name="reference"
                                       id="reference"
                                       class="form-control @error('reference') is-invalid @enderror"
                                       placeholder="Ex : YNM-DK-0001"
                                       value="{{ old('reference') }}"
                                       autofocus
                                       required>
                            </div>
                            @error('reference')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1" style="color: #ffd078;"></i>
                                La référence se trouve sur le reçu d'expédition
                            </small>
                        </div>

                        {{-- Numéro de pièce d'identité --}}
                        <div class="mb-4">
                            <label for="destinataire_num_piece" class="form-label fw-semibold">
                                <i class="fas fa-id-card me-1" style="color: #ffd078;"></i>
                                Numéro de pièce d'identité <span class="text-danger">*</span>
                            </label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text" style="background: #ffd078; border: none;">
                                    <i class="fas fa-address-card" style="color: #2c1a0a;"></i>
                                </span>
                                <input type="text"
                                       name="destinataire_num_piece"
                                       id="destinataire_num_piece"
                                       class="form-control @error('destinataire_num_piece') is-invalid @enderror"
                                       placeholder="Ex : CNI 123456789"
                                       value="{{ old('destinataire_num_piece') }}"
                                       required>
                            </div>
                            @error('destinataire_num_piece')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                            <small class="text-muted">
                                <i class="fas fa-shield-alt me-1" style="color: #ffd078;"></i>
                                Le numéro doit correspondre à celui enregistré lors de la création du colis
                            </small>
                        </div>

                        {{-- Séparateur d'information --}}
                        <div class="alert alert-light border-0 rounded-3 mb-4" style="background: rgba(255, 208, 120, 0.1);">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-info-circle fa-2x me-3" style="color: #ffd078;"></i>
                                <div class="small">
                                    <strong class="d-block mb-1">À propos de la vérification</strong>
                                    La vérification d'identité est obligatoire pour tout retrait de colis.
                                    Assurez-vous que le numéro de pièce correspond exactement à celui
                                    fourni lors de l'envoi.
                                </div>
                            </div>
                        </div>

                        {{-- Boutons d'action --}}
                        <div class="d-flex justify-content-end gap-3 mt-4">
                            <a href="{{ route('agent.colis.index') }}" class="btn btn-outline-secondary px-4">
                                <i class="fas fa-times me-2"></i>Annuler
                            </a>
                            <button type="submit" class="btn px-4" id="submitBtn" style="background: #ffd078; color: #2c1a0a;">
                                <i class="fas fa-check-circle me-2"></i>Vérifier le droit au retrait
                                <div class="spinner-border spinner-border-sm ms-2 d-none" role="status" id="spinner">
                                    <span class="visually-hidden">Chargement...</span>
                                </div>
                            </button>
                        </div>
                    </form>
                </div>

                <div class="card-footer bg-white border-0 pb-4">
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <i class="fas fa-gavel me-1" style="color: #ffd078;"></i>
                            En cas de doute sur l'identité, merci de vous référer aux procédures internes de contrôle.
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

    @keyframes pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(255, 208, 120, 0.4);
        }
        70% {
            box-shadow: 0 0 0 10px rgba(255, 208, 120, 0);
        }
        100% {
            box-shadow: 0 0 0 0 rgba(255, 208, 120, 0);
        }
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

        .input-group-lg .form-control,
        .input-group-lg .input-group-text {
            font-size: 14px;
        }
    }
</style>

@push('scripts')
<script>
    document.getElementById('retraitForm').addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        const spinner = document.getElementById('spinner');
        btn.disabled = true;
        spinner.classList.remove('d-none');
    });

    // Validation en temps réel (optionnel)
    const referenceInput = document.getElementById('reference');
    const idPieceInput = document.getElementById('destinataire_num_piece');

    function validateForm() {
        const submitBtn = document.getElementById('submitBtn');
        if (referenceInput.value.trim() !== '' && idPieceInput.value.trim() !== '') {
            submitBtn.disabled = false;
        } else {
            submitBtn.disabled = true;
        }
    }

    referenceInput.addEventListener('input', validateForm);
    idPieceInput.addEventListener('input', validateForm);
</script>
@endpush
@endsection
