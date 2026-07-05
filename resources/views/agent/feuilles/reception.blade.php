@extends('layouts.agent')

@section('title', 'Réception d\'une feuille de route')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête avec dégradé orange --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                            <i class="fas fa-box-open fa-2x text-white"></i>
                        </div>
                        <div class="text-white">
                            <h1 class="h3 mb-1 fw-bold">Réception d'un sac de colis</h1>
                            @if($hasBureau ?? false)
                                <p class="mb-0 opacity-75">
                                    <i class="fas fa-building me-1"></i>
                                    Bureau de réception : <strong>{{ $bureau?->nom }}</strong>
                                </p>
                            @endif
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

    @if($errors->any())
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-danger border-0 shadow-sm" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-circle fa-2x me-3"></i>
                        <div>
                            <strong>Merci de corriger les erreurs suivantes :</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li><i class="fas fa-times-circle me-1"></i>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Pas de bureau --}}
    @if (! $hasBureau)
        <div class="row">
            <div class="col-12">
                <div class="alert alert-warning border-0 shadow-sm" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Aucun bureau n'est associé à votre compte. Veuillez contacter l'administrateur.
                </div>
            </div>
        </div>
    @else
        {{-- Aucune feuille --}}
        @if ($feuilles->isEmpty())
            <div class="row">
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-inbox fa-4x mb-3" style="color: #ffd078;"></i>
                            <h5 class="text-muted">Aucun sac en attente</h5>
                            <p class="text-muted mb-0">Aucune feuille de route en cours à livrer pour votre bureau.</p>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="row g-4">
                <div class="col-lg-8">

                    {{-- Bloc 1 : sac à enregistrer en priorité --}}
                    @if(!empty($feuillePrincipale))
                        @php
                            $estRetour = str_contains($feuillePrincipale->contenu ?? '', 'RETOUR');
                            $borderColor = $estRetour ? '#dc3545' : '#ffd078';
                            $badgeColor = $estRetour ? 'bg-danger' : 'bg-warning';
                            $badgeText = $estRetour ? 'Sac de retour' : 'Sac d\'expédition';
                            $icon = $estRetour ? 'fa-undo-alt' : 'fa-star';
                        @endphp
                        <div class="card border-0 shadow-sm mb-4" style="border-top: 4px solid {{ $borderColor }};">
                            <div class="card-header bg-white border-0 pt-4">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <div>
                                        <i class="fas {{ $icon }} me-2" style="color: {{ $borderColor }};"></i>
                                        <span class="fw-semibold">
                                            @if($estRetour)
                                                Sac de retour prioritaire
                                            @else
                                                Sac prioritaire
                                            @endif
                                        </span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge {{ $badgeColor }}" style="color: {{ $estRetour ? 'white' : '#2c1a0a' }};">
                                            <i class="fas {{ $icon }} me-1"></i>
                                            {{ $badgeText }}
                                        </span>
                                        <span class="badge" style="background: {{ $borderColor }}; color: white;">
                                            <i class="fas fa-hashtag me-1"></i>
                                            Réf : {{ $feuillePrincipale->reference ?? $feuillePrincipale->id }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-4">
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <div class="info-item">
                                            <div class="d-flex align-items-center mb-2">
                                                <i class="fas fa-route me-2" style="color: {{ $borderColor }};"></i>
                                                <span class="text-muted small">Trajet</span>
                                            </div>
                                            <p class="fw-semibold mb-0">
                                                {{ $feuillePrincipale->bureau_exp }}
                                                <i class="fas fa-arrow-right mx-2" style="color: {{ $borderColor }};"></i>
                                                {{ $feuillePrincipale->bureau_dest }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-item">
                                            <div class="d-flex align-items-center mb-2">
                                                <i class="fas fa-calendar me-2" style="color: {{ $borderColor }};"></i>
                                                <span class="text-muted small">Date d'envoi</span>
                                            </div>
                                            <p class="fw-semibold mb-0">
                                                {{ \Carbon\Carbon::parse($feuillePrincipale->date)->format('d/m/Y') }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-item">
                                            <div class="d-flex align-items-center mb-2">
                                                <i class="fas fa-user me-2" style="color: {{ $borderColor }};"></i>
                                                <span class="text-muted small">Convoyeur</span>
                                            </div>
                                            <p class="fw-semibold mb-0">
                                                <i class="fas fa-truck me-1"></i>
                                                {{ $feuillePrincipale->convoyeur->user->prenom ?? '' }}
                                                {{ $feuillePrincipale->convoyeur->user->nom ?? 'Non affecté' }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-item">
                                            <div class="d-flex align-items-center mb-2">
                                                <i class="fas fa-boxes me-2" style="color: {{ $borderColor }};"></i>
                                                <span class="text-muted small">Nombre de colis</span>
                                            </div>
                                            <p class="fw-semibold mb-0">
                                                {{ $feuillePrincipale->colis_count ?? $feuillePrincipale->colis()->count() }} colis
                                            </p>
                                        </div>
                                    </div>

                                    {{-- Information supplémentaire pour les retours --}}
                                    @if($estRetour)
                                        <div class="col-12">
                                            <div class="alert alert-danger border-0">
                                                <div class="d-flex align-items-start">
                                                    <i class="fas fa-exclamation-triangle fa-2x me-3" style="color: #dc3545;"></i>
                                                    <div>
                                                        <strong>Sac de retour vers l'origine</strong>
                                                        <p class="mb-0 small">
                                                            Ce sac contient des colis qui ont été initiés en retour depuis le bureau
                                                            <strong>{{ $feuillePrincipale->bureau_exp }}</strong> vers
                                                            <strong>{{ $feuillePrincipale->bureau_dest }}</strong>.
                                                            La réception de ce sac marquera les colis comme définitivement retournés à l'origine.
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                <form action="{{ route('agent.feuilles.reception.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="feuille_route_id" value="{{ $feuillePrincipale->id }}">
                                    <input type="hidden" name="est_retour" value="{{ $estRetour ? '1' : '0' }}">
                                    <button type="submit" class="btn px-4" id="submitBtn" style="background: {{ $estRetour ? '#dc3545' : '#28a745' }}; color: white;">
                                        <i class="fas {{ $estRetour ? 'fa-undo-alt' : 'fa-check-circle' }} me-2"></i>
                                        @if($estRetour)
                                            Confirmer la réception du retour
                                        @else
                                            Confirmer la réception
                                        @endif
                                        <div class="spinner-border spinner-border-sm ms-2 d-none" role="status" id="spinner">
                                            <span class="visually-hidden">Chargement...</span>
                                        </div>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif

                    {{-- Bloc 2 : sélectionner un autre sac à réceptionner --}}
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 pt-4">
                            <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                                <i class="fas fa-boxes me-2"></i>Réceptionner un autre sac
                            </h6>
                        </div>
                        <div class="card-body p-4">
                            <form action="{{ route('agent.feuilles.reception.store') }}" method="POST" id="receptionForm">
                                @csrf

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">
                                        <i class="fas fa-list-alt me-1" style="color: #ffd078;"></i>
                                        Feuille de route à enregistrer
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text" style="background: #ffd078; border: none;">
                                            <i class="fas fa-box-open" style="color: #2c1a0a;"></i>
                                        </span>
                                        <select name="feuille_route_id"
                                                class="form-select"
                                                required>
                                            <option value="">-- Sélectionner une feuille de route --</option>
                                            @foreach ($feuilles as $feuille)
                                                @php
                                                    $estRetour = str_contains($feuille->contenu ?? '', 'RETOUR');
                                                    $badge = $estRetour ? '🔄 RETOUR' : '📦 EXPÉDITION';
                                                @endphp
                                                <option value="{{ $feuille->id }}"
                                                    @if(!empty($feuillePrincipale) && $feuille->id === $feuillePrincipale->id)
                                                        selected
                                                    @endif
                                                >
                                                    {{ $feuille->reference ?? $feuille->id }} –
                                                    {{ $feuille->bureau_exp }} → {{ $feuille->bureau_dest }}
                                                    ({{ \Carbon\Carbon::parse($feuille->date)->format('d/m/Y') }})
                                                    - {{ $badge }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle me-1" style="color: #ffd078;"></i>
                                        Seules les feuilles de route en cours d'acheminement vers votre bureau apparaissent ici.
                                        <span class="badge bg-danger ms-2">🔄 RETOUR</span> = Sac de retour vers l'origine
                                    </small>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn px-4" style="background: #ffd078; color: #2c1a0a;">
                                        <i class="fas fa-check-circle me-2"></i>Confirmer la réception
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
                            <span class="fw-semibold">Procédure de réception</span>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="rounded-circle me-2 d-flex align-items-center justify-content-center"
                                         style="width: 24px; height: 24px; background: #ffd078; color: #2c1a0a;">
                                        1
                                    </div>
                                    <strong>Vérifier l'intégrité</strong>
                                </div>
                                <p class="small text-muted">Assurez-vous que le sac est scellé et en bon état</p>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="rounded-circle me-2 d-flex align-items-center justify-content-center"
                                         style="width: 24px; height: 24px; background: #ffd078; color: #2c1a0a;">
                                        2
                                    </div>
                                    <strong>Vérifier la référence</strong>
                                </div>
                                <p class="small text-muted">Comparez la référence avec le bordereau d'envoi</p>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="rounded-circle me-2 d-flex align-items-center justify-content-center"
                                         style="width: 24px; height: 24px; background: #ffd078; color: #2c1a0a;">
                                        3
                                    </div>
                                    <strong>Compter les colis</strong>
                                </div>
                                <p class="small text-muted">Vérifiez que le nombre de colis correspond au bordereau</p>
                            </div>
                            <div class="mb-0">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="rounded-circle me-2 d-flex align-items-center justify-content-center"
                                         style="width: 24px; height: 24px; background: #ffd078; color: #2c1a0a;">
                                        4
                                    </div>
                                    <strong>Confirmer la réception</strong>
                                </div>
                                <p class="small text-muted">Cliquez sur le bouton de confirmation</p>
                            </div>

                            @if(isset($feuillePrincipale) && str_contains($feuillePrincipale->contenu ?? '', 'RETOUR'))
                                <hr>
                                <div class="alert alert-danger border-0">
                                    <i class="fas fa-undo-alt me-2"></i>
                                    <strong>Réception de retour</strong>
                                    <p class="small mb-0">Les colis de ce sac seront marqués comme définitivement retournés à l'origine.</p>
                                </div>
                            @endif
                        </div>
                        <div class="card-footer bg-white border-0 pb-4">
                            <hr>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-headset me-2" style="color: #ffd078;"></i>
                                <small class="text-muted">En cas de problème, contactez le support</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endif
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
        padding: 10px;
        background: rgba(255, 208, 120, 0.05);
        border-radius: 8px;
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

    .btn[style*="background: #ffd078"]:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 208, 120, 0.4);
    }

    /* Style pour les sacs de retour */
    .card[style*="border-top: 4px solid #dc3545"] .btn {
        box-shadow: 0 2px 10px rgba(220, 53, 69, 0.3);
    }

    .card[style*="border-top: 4px solid #dc3545"] .btn:hover {
        box-shadow: 0 5px 20px rgba(220, 53, 69, 0.4);
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem !important;
        }

        .info-item {
            margin-bottom: 10px;
        }

        .sticky-top {
            position: relative;
            top: 0;
            margin-top: 20px;
        }
    }
</style>

@push('scripts')
<script>
    // Formulaire de réception prioritaire
    const submitBtn = document.getElementById('submitBtn');
    const receptionForm = document.querySelector('.card[style*="border-top"] form');

    if (receptionForm) {
        receptionForm.addEventListener('submit', function() {
            if (submitBtn) {
                const spinner = document.getElementById('spinner');
                submitBtn.disabled = true;
                if (spinner) spinner.classList.remove('d-none');
            }
        });
    }

    // Formulaire de sélection
    const selectForm = document.getElementById('receptionForm');
    if (selectForm) {
        selectForm.addEventListener('submit', function() {
            const btn = selectForm.querySelector('button[type="submit"]');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Traitement en cours...';
            }
        });
    }

    // Détection automatique du type de sac lors de la sélection
    document.addEventListener('DOMContentLoaded', function() {
        const select = document.querySelector('select[name="feuille_route_id"]');
        if (select) {
            select.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                if (selectedOption && selectedOption.text.includes('RETOUR')) {
                    // Ajouter un indicateur visuel
                    const label = document.querySelector('.input-group .form-label');
                    if (label) {
                        label.innerHTML = '<i class="fas fa-undo-alt me-1" style="color: #dc3545;"></i> Sac de retour sélectionné';
                    }
                } else if (selectedOption && selectedOption.value !== '') {
                    const label = document.querySelector('.input-group .form-label');
                    if (label) {
                        label.innerHTML = '<i class="fas fa-box me-1" style="color: #28a745;"></i> Sac d\'expédition sélectionné';
                    }
                }
            });
        }
    });
</script>
@endpush
@endsection
