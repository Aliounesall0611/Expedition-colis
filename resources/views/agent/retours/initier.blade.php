@extends('layouts.agent')

@section('title', 'Initier un retour de colis')

@section('content')
<div class="px-4 py-4 container-fluid">

    {{-- En-tête avec dégradé orange --}}
    <div class="mb-4 row">
        <div class="col-12">
            <div class="border-0 shadow-sm card" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="p-4 card-body">
                    <div class="d-flex align-items-center">
                        <div class="p-3 bg-white bg-opacity-25 rounded-circle me-4">
                            <i class="text-white fas fa-undo-alt fa-2x"></i>
                        </div>
                        <div class="text-white">
                            <h1 class="mb-1 h3 fw-bold">Initier un retour</h1>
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

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="border-0 shadow-sm card">
                <div class="pt-4 bg-white border-0 card-header">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 42px; height: 42px; background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-info-circle fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #b8860b;">Informations du colis</h5>
                            <small class="text-muted">Vérifiez les informations avant d'initier le retour</small>
                        </div>
                    </div>
                </div>
                <div class="p-4 card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 rounded info-item" style="background: rgba(255, 208, 120, 0.05);">
                                <div class="mb-2 d-flex align-items-center">
                                    <i class="fas fa-user me-2" style="color: #ffd078;"></i>
                                    <span class="text-muted small">Destinataire</span>
                                </div>
                                <p class="mb-0 fw-semibold">
                                    {{ $colis->destinataire_prenom }} {{ $colis->destinataire_nom }}
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded info-item" style="background: rgba(255, 208, 120, 0.05);">
                                <div class="mb-2 d-flex align-items-center">
                                    <i class="fas fa-phone me-2" style="color: #ffd078;"></i>
                                    <span class="text-muted small">Téléphone</span>
                                </div>
                                <p class="mb-0 fw-semibold">
                                    <a href="tel:{{ $colis->destinataire_telephone }}">{{ $colis->destinataire_telephone }}</a>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded info-item" style="background: rgba(255, 208, 120, 0.05);">
                                <div class="mb-2 d-flex align-items-center">
                                    <i class="fas fa-calendar-alt me-2" style="color: #ffd078;"></i>
                                    <span class="text-muted small">Date limite retrait</span>
                                </div>
                                <p class="mb-0 fw-semibold text-danger">
                                    {{ $colis->datelimite?->format('d/m/Y') }}
                                    <span class="badge bg-danger ms-2">
                                        {{ Carbon\Carbon::parse($colis->datelimite)->diffInDays(now()) }} jours dépassés
                                    </span>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded info-item" style="background: rgba(255, 208, 120, 0.05);">
                                <div class="mb-2 d-flex align-items-center">
                                    <i class="fas fa-building me-2" style="color: #ffd078;"></i>
                                    <span class="text-muted small">Bureau d'origine</span>
                                </div>
                                <p class="mb-0 fw-semibold">
                                    {{ optional($colis->bureauOrigine)->nom }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    {{-- CORRECTION ICI : Utiliser le bon nom de route --}}
                    <form action="{{ route('agent.retours.initier', $colis) }}" method="POST" id="retourForm">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-tag me-1" style="color: #ffd078;"></i>
                                Motif du retour <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text" style="background: #ffd078; border: none;">
                                    <i class="fas fa-question-circle" style="color: #2c1a0a;"></i>
                                </span>
                                <select name="motif_retour" class="form-select" required>
                                    <option value="">-- Sélectionner un motif --</option>
                                    <option value="NON_RETIRE_BUREAU">🏢 Non retiré au bureau (délai dépassé)</option>
                                    <option value="ECHEC_LIVRAISON_DOMICILE">🏠 Échec de livraison à domicile</option>
                                    <option value="REFUS_CLIENT">❌ Refus du client</option>
                                    <option value="ADRESSE_INEXACTE">📍 Adresse inexacte</option>
                                    <option value="CLIENT_ABSENT">🚪 Client absent après plusieurs tentatives</option>
                                    <option value="AUTRE">📝 Autre motif</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-comment me-1" style="color: #ffd078;"></i>
                                Commentaire (optionnel)
                            </label>
                            <div class="input-group">
                                <span class="input-group-text" style="background: #ffd078; border: none;">
                                    <i class="fas fa-edit" style="color: #2c1a0a;"></i>
                                </span>
                                <textarea name="commentaire" class="form-control" rows="3"
                                          placeholder="Informations complémentaires sur le retour..."></textarea>
                            </div>
                        </div>

                        <div class="mb-4 alert alert-warning">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                                <div class="small">
                                    <strong class="mb-1 d-block">Attention !</strong>
                                    Cette action marquera le colis comme "En retour vers l'origine".
                                    Le colis sera renvoyé au bureau d'origine.
                                </div>
                            </div>
                        </div>

                        <div class="gap-3 d-flex justify-content-end">
                            <a href="{{ route('agent.retours.liste') }}" class="px-4 btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>Annuler
                            </a>
                            <button type="submit" class="px-4 btn" id="submitBtn" style="background: #dc3545; color: white;">
                                <i class="fas fa-undo-alt me-2"></i>Confirmer le retour
                                <div class="spinner-border spinner-border-sm ms-2 d-none" role="status" id="spinner">
                                    <span class="visually-hidden">Chargement...</span>
                                </div>
                            </button>
                        </div>
                    </form>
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
        background: rgba(255, 208, 120, 0.12) !important;
        transform: translateX(5px);
    }
    .form-control:focus, .form-select:focus {
        border-color: #ffd078;
        box-shadow: 0 0 0 0.2rem rgba(255, 208, 120, 0.25);
    }
    #submitBtn {
        transition: all 0.3s ease;
    }
    #submitBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
    }
    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem !important;
        }
        .d-flex.justify-content-end {
            flex-direction: column;
            gap: 10px;
        }
        .d-flex.justify-content-end .btn {
            width: 100%;
        }
    }
</style>

@push('scripts')
<script>
    document.getElementById('retourForm')?.addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        const spinner = document.getElementById('spinner');
        btn.disabled = true;
        spinner.classList.remove('d-none');
    });
</script>
@endpush
@endsection
