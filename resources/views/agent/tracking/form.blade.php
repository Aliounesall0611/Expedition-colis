@extends('layouts.agent')

@section('title', 'Tracking colis')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête avec la couleur #ffd078 --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #e6a800 0%, #ffd078 50%, #ffc844 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                            <i class="fas fa-map-marked-alt fa-2x text-white"></i>
                        </div>
                        <div class="text-white">
                            <h1 class="h2 mb-1 fw-bold">Traquer un colis</h1>
                            <p class="mb-0 opacity-90">
                                <i class="fas fa-box me-1"></i>
                                Suivez en temps réel l'acheminement de votre colis
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Message d’erreur stylisé --}}
    @if(session('error'))
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                        <div>
                            <strong>Colis non trouvé</strong><br>
                            {{ session('error') }}
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
    @endif

    {{-- Carte de recherche principale --}}
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-lg overflow-hidden">
                {{-- Bannière d'illustration --}}
                <div class="p-4 text-center" style="background: linear-gradient(135deg, #fff8f0 0%, #fff0e0 100%);">
                    <i class="fas fa-search fa-3x mb-2" style="color: #ffd078;"></i>
                    <h3 class="mb-1" style="color: #b8860b;">Recherche de colis</h3>
                    <p class="mb-0 text-secondary">Entrez la référence unique de votre colis</p>
                </div>

                <div class="card-body p-4 p-lg-5">
                    <form action="{{ route('agent.tracking.rechercher') }}" method="POST" id="trackingForm">
                        @csrf

                        <div class="mb-4">
                            <label for="reference" class="form-label fw-semibold" style="color: #b8860b;">
                                <i class="fas fa-hashtag me-2" style="color: #ffd078;"></i>
                                Référence du colis
                            </label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text border-end-0" style="background: linear-gradient(135deg, #e6a800 0%, #ffd078 100%); border: none;">
                                    <i class="fas fa-box text-white"></i>
                                </span>
                                <input type="text"
                                       name="reference"
                                       id="reference"
                                       class="form-control border-start-0 @error('reference') is-invalid @enderror"
                                       style="border-color: #ffd078;"
                                       placeholder="Ex: YNM-DK-0001"
                                       value="{{ old('reference') }}"
                                       autocomplete="off"
                                       required>
                                @error('reference')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-text mt-2">
                                <i class="fas fa-info-circle me-1" style="color: #ffd078;"></i>
                                La référence se trouve sur le reçu d'expédition ou le bordereau de suivi
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-4 " style="margin-left:100px ;">
                                <div class="info-card text-center p-3 rounded border" style="background-color: #fffef8; border-color: #ffefd0; transition: all 0.3s;">
                                    <i class="fas fa-qrcode fa-2x mb-2" style="color: #ffd078;"></i>
                                    <p class="mb-0 small text-secondary">Scannez le QR code</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-card text-center p-3 rounded border" style="background-color: #fffef8; border-color: #ffefd0; transition: all 0.3s;">
                                    <i class="fas fa-phone-alt fa-2x mb-2" style="color: #ffd078;"></i>
                                    <p class="mb-0 small text-secondary">SMS de notification</p>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-lg text-white fw-semibold" id="searchBtn" style="background: linear-gradient(135deg, #e6a800 0%, #ffd078 50%, #ffc844 100%); border: none;">
                                <i class="fas fa-search me-2"></i>
                                Rechercher le colis
                                <div class="spinner-border spinner-border-sm ms-2 d-none" role="status" id="spinner">
                                    <span class="visually-hidden">Chargement...</span>
                                </div>
                            </button>
                        </div>
                    </form>
                </div>

                <div class="p-4" style="background: linear-gradient(135deg, #fff8f0 0%, #fff0e0 100%);">
                    <div class="row text-center">
                        <div class="col-md-4 mb-3 mb-md-0">
                            <i class="fas fa-clock me-2" style="color: #ffd078;"></i>
                            <small class="text-secondary">Mise à jour en temps réel</small>
                        </div>
                        <div class="col-md-4 mb-3 mb-md-0">
                            <i class="fas fa-shield-alt me-2" style="color: #ffd078;"></i>
                            <small class="text-secondary">Sécurité garantie</small>
                        </div>
                        <div class="col-md-4">
                            <i class="fas fa-headset me-2" style="color: #ffd078;"></i>
                            <small class="text-secondary">Support 24/7</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Section d'aide --}}
    <div class="row mt-5">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #fff8f0 0%, #fff0e0 100%);">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h5 class="mb-2" style="color: #b8860b;">
                                <i class="fas fa-question-circle me-2" style="color: #ffd078;"></i>
                                Vous n'avez pas votre référence ?
                            </h5>
                            <p class="mb-md-0 text-secondary">
                                Contactez notre service client avec vos informations personnelles
                                pour retrouver votre numéro de suivi.
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <a href="#" class="btn text-white" style="background: linear-gradient(135deg, #e6a800 0%, #ffd078 100%); border: none;">
                                <i class="fas fa-phone-alt me-2"></i>
                                Contacter le support
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .info-card {
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .info-card:hover {
        background: linear-gradient(135deg, #fff0e0 0%, #ffe5cc 100%) !important;
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(255, 208, 120, 0.3);
        border-color: #ffd078 !important;
    }

    .info-card:hover i,
    .info-card:hover p {
        color: #b8860b !important;
    }

    .input-group-text {
        border-top-left-radius: 8px;
        border-bottom-left-radius: 8px;
    }

    .form-control {
        border-top-right-radius: 8px;
        border-bottom-right-radius: 8px;
    }

    .form-control:focus {
        border-color: #ffd078;
        box-shadow: 0 0 0 0.2rem rgba(255, 208, 120, 0.25);
    }

    .btn {
        transition: transform 0.2s, box-shadow 0.2s;
        border-radius: 8px;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(230, 168, 0, 0.3);
    }

    .btn:active {
        transform: translateY(0);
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

    #searchBtn {
        animation: pulse 2s infinite;
    }

    #searchBtn:hover {
        animation: none;
    }

    .card {
        border-radius: 12px !important;
    }

    .rounded-circle {
        border-radius: 12px !important;
    }
</style>

@push('scripts')
<script>
    document.getElementById('trackingForm').addEventListener('submit', function() {
        const btn = document.getElementById('searchBtn');
        const spinner = document.getElementById('spinner');
        btn.disabled = true;
        spinner.classList.remove('d-none');
    });

    // Animation des cartes info
    document.querySelectorAll('.info-card').forEach(card => {
        card.addEventListener('click', function() {
            const text = this.querySelector('p').innerText;
            if (text.includes('QR code')) {
                alert('Scannez le QR code présent sur votre reçu d\'expédition');
            } else if (text.includes('email')) {
                alert('Vérifiez votre boîte email, le lien de suivi y a été envoyé');
            } else if (text.includes('SMS')) {
                alert('Un SMS avec le lien de suivi a été envoyé à votre numéro');
            }
        });
    });
</script>
@endpush
@endsection
