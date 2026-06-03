@extends('layouts.livreur')

@section('title', 'Recherche un colis')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête avec dégradé orange --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                            <i class="fas fa-search fa-2x text-white"></i>
                        </div>
                        <div class="text-white">
                            <h1 class="h3 mb-1 fw-bold">Recherche de colis</h1>
                            <p class="mb-0 opacity-75">
                                <i class="fas fa-box me-1"></i>
                                Trouvez rapidement un colis par sa référence
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Message d'erreur --}}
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

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 48px; height: 48px; background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-qrcode fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #b8860b;">Informations de recherche</h5>
                            <small class="text-muted">Saisissez la référence du colis</small>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('livreur.colis.rechercher') }}" method="GET" id="searchForm">
                        <div class="mb-4">
                            <label for="reference" class="form-label fw-semibold">
                                <i class="fas fa-hashtag me-1" style="color: #ffd078;"></i>
                                Référence du colis
                            </label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text" style="background: #ffd078; border: none;">
                                    <i class="fas fa-box" style="color: #2c1a0a;"></i>
                                </span>
                                <input type="text"
                                       name="reference"
                                       id="reference"
                                       class="form-control @error('reference') is-invalid @enderror"
                                       value="{{ old('reference') }}"
                                       placeholder="Ex: YNM-DK-0001"
                                       autocomplete="off"
                                       required>
                            </div>
                            <div class="form-text mt-2">
                                <i class="fas fa-info-circle me-1" style="color: #ffd078;"></i>
                                Saisissez la référence exacte du colis (ex: YNM-DK-0001)
                            </div>
                            @error('reference')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-lg" id="searchBtn" style="background: #ffd078; color: #2c1a0a;">
                                <i class="fas fa-search me-2"></i>
                                Rechercher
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
                            <i class="fas fa-question-circle me-1" style="color: #ffd078;"></i>
                            Vous ne trouvez pas votre colis ?
                        </small>
                        <a href="#" class="small text-decoration-none" style="color: #b8860b;" data-bs-toggle="modal" data-bs-target="#aideModal">
                            Contacter le support
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal d'aide --}}
    <div class="modal fade" id="aideModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header" style="background: linear-gradient(135deg, #ffd078 0%, #ffc844 100%);">
                    <h5 class="modal-title" style="color: #2c1a0a;">
                        <i class="fas fa-headset me-2"></i>Support
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="text-center mb-3">
                        <i class="fas fa-life-ring fa-3x" style="color: #ffd078;"></i>
                    </div>
                    <p class="text-muted text-center mb-3">
                        Besoin d'aide pour retrouver votre colis ? Contactez notre service client.
                    </p>
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="info-contact p-2 rounded">
                                <i class="fas fa-phone-alt me-2" style="color: #ffd078;"></i>
                                <span class="fw-semibold">+221 33 123 45 67</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="info-contact p-2 rounded">
                                <i class="fas fa-envelope me-2" style="color: #ffd078;"></i>
                                <span class="fw-semibold">support@expresso.sn</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Fermer</button>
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

    .btn {
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: translateY(-2px);
    }

    #searchBtn:hover {
        box-shadow: 0 5px 15px rgba(255, 208, 120, 0.4);
    }

    .modal-content {
        border-radius: 12px;
        overflow: hidden;
    }

    .info-contact {
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .info-contact:hover {
        background: rgba(255, 208, 120, 0.1);
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem !important;
        }

        .input-group-lg .form-control,
        .input-group-lg .input-group-text {
            font-size: 14px;
        }

        .info-contact {
            margin-bottom: 10px;
        }
    }
</style>

@push('scripts')
<script>
    // Loader lors de la soumission
    document.getElementById('searchForm')?.addEventListener('submit', function() {
        const btn = document.getElementById('searchBtn');
        const spinner = document.getElementById('spinner');
        if (!btn.disabled) {
            btn.disabled = true;
            spinner.classList.remove('d-none');
        }
    });

    // Auto-capitalisation de la référence
    const referenceInput = document.getElementById('reference');
    if (referenceInput) {
        referenceInput.addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
    }
</script>
@endpush
@endsection
