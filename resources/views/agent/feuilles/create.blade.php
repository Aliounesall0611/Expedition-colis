@extends('layouts.agent')

@section('title', 'Préparer un sac')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête avec dégradé --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="text-white">
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <div class="bg-white bg-opacity-25 rounded-circle p-2">
                                    <i class="fas fa-boxes fa-2x"></i>
                                </div>
                                <div>
                                    <h1 class="h3 mb-1 fw-bold">Préparer un sac de colis</h1>
                                    <p class="mb-0 opacity-75">
                                        <i class="fas fa-building me-1"></i>
                                        Bureau d'origine : <strong>{{ $bureauOrigine->nom }}</strong>
                                        ({{ $bureauOrigine->codeInterne }})
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <span class="badge bg-white text-dark px-3 py-2">
                                <i class="fas fa-calendar-alt me-1" style="color: #ffd078;"></i>
                                {{ \Carbon\Carbon::now()->locale('fr')->translatedFormat('d F Y') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Flash messages --}}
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

    {{-- Indicateur d'étapes modernisé --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body py-4">
                    <div class="steps-wrapper">
                        <div class="step-item {{ $bureauDestSelection ? 'completed' : 'active' }}">
                            <div class="step-circle">
                                @if($bureauDestSelection)
                                    <i class="fas fa-check"></i>
                                @else
                                    <i class="fas fa-map-marker-alt"></i>
                                @endif
                            </div>
                            <div class="step-label">Bureau destinataire</div>
                            <div class="step-desc">Sélectionner la destination</div>
                        </div>
                        <div class="step-line {{ $bureauDestSelection ? 'active' : '' }}"></div>
                        <div class="step-item {{ $bureauDestSelection && ($colis->isNotEmpty() || $colisRetour->isNotEmpty()) ? 'active' : '' }}">
                            <div class="step-circle">
                                <i class="fas fa-box-open"></i>
                            </div>
                            <div class="step-label">Sélection des colis</div>
                            <div class="step-desc">Ajouter les colis au sac</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Étape 1 : choix du bureau destinataire --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-map-marker-alt me-2"></i>Étape 1 – Bureau destinataire
                    </h6>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('agent.feuilles.create') }}">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-8">
                                <label class="form-label fw-semibold">Bureau destinataire</label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-building" style="color: #2c1a0a;"></i>
                                    </span>
                                    <select name="bureau_destinataire_id"
                                            class="form-select form-select-lg"
                                            required>
                                        <option value="">-- Sélectionner un bureau --</option>
                                        @foreach($bureauxDest as $b)
                                            <option value="{{ $b->id }}"
                                                {{ (int)$bureauDestSelection === $b->id ? 'selected' : '' }}>
                                                {{ $b->nom }} ({{ $b->codeInterne }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary btn-lg w-100" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 100%); border: none;">
                                    <i class="fas fa-search me-2"></i>Afficher les colis
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Étape 2 : liste des colis pour ce bureau --}}
    @if($bureauDestSelection)
        <div class="row">
            <div class="col-12">
                @if($colis->isNotEmpty() || $colisRetour->isNotEmpty())
                    <form method="POST" action="{{ route('agent.feuilles.store') }}">
                        @csrf
                        <input type="hidden" name="bureau_arrivee_id" value="{{ $bureauDestSelection }}">

                        {{-- SECTION 1 : COLIS NORMAUX (ENREGISTRE) --}}
                        @if($colis->isNotEmpty())
                            <div class="card border-0 shadow-sm mb-4">
                                <div class="card-header bg-white border-0 pt-4">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                        <div>
                                            <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                                                <i class="fas fa-box me-2"></i>Colis à expédier
                                            </h6>
                                            <p class="small text-muted mb-0 mt-1">
                                                Colis au statut <span class="badge bg-secondary">ENREGISTRE</span> vers ce bureau
                                            </p>
                                        </div>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="selected-count" style="color: #b8860b;">
                                                <i class="fas fa-check-circle me-1"></i>
                                                <span id="selectedCountNormal">0</span> colis sélectionné(s)
                                            </div>
                                            <div class="border-start ps-3">
                                                <span class="text-muted">Total disponible :</span>
                                                <strong class="ms-1">{{ $colis->count() }}</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th style="width: 50px;">
                                                        <div class="form-check">
                                                            <input type="checkbox" class="form-check-input" id="checkAllNormal">
                                                        </div>
                                                    </th>
                                                    <th>Référence</th>
                                                    <th>Destinataire</th>
                                                    <th>Contenu</th>
                                                    <th>Poids</th>
                                                    <th>Date création</th>
                                                    <th>Statut</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($colis as $c)
                                                    <tr class="colis-row-normal">
                                                        <td>
                                                            <div class="form-check">
                                                                <input type="checkbox"
                                                                       name="colis_ids[]"
                                                                       value="{{ $c->id }}"
                                                                       class="form-check-input colis-checkbox-normal">
                                                            </div>
                                                        </td>
                                                        <td class="fw-semibold">
                                                            <i class="fas fa-box me-1" style="color: #ffd078;"></i>
                                                            {{ $c->reference }}
                                                        </td>
                                                        <td>
                                                            <div class="d-flex flex-column">
                                                                <span>{{ $c->destinataire_prenom }} {{ $c->destinataire_nom }}</span>
                                                                <small class="text-muted">
                                                                    <i class="fas fa-phone-alt me-1"></i>{{ $c->destinataire_telephone }}
                                                                </small>
                                                            </div>
                                                        </td>
                                                        <td class="small">{{ Str::limit($c->contenu, 30) }}</td>
                                                        <td>
                                                            <span class="badge" style="background: #f8f9fa; color: #b8860b;">
                                                                <i class="fas fa-weight-hanging me-1"></i>{{ $c->poids }} kg
                                                            </span>
                                                        </td>
                                                        <td class="small">
                                                            <i class="far fa-calendar-alt me-1"></i>
                                                            {{ $c->dateCreation?->format('d/m/Y') ?? $c->dateCreation }}
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-secondary">ENREGISTRE</span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- SECTION 2 : COLIS DE RETOUR (EN_RETOUR_ORIGINE) --}}
                        @if($colisRetour->isNotEmpty())
                            <div class="card border-0 shadow-sm mb-4" style="border-top: 4px solid #dc3545;">
                                <div class="card-header bg-white border-0 pt-4">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                        <div>
                                            <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                                                <i class="fas fa-undo-alt me-2" style="color: #dc3545;"></i>
                                                Colis à retourner
                                            </h6>
                                            <p class="small text-muted mb-0 mt-1">
                                                Colis au statut <span class="badge bg-danger">EN_RETOUR_ORIGINE</span> vers le bureau d'origine
                                            </p>
                                        </div>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="selected-count" style="color: #b8860b;">
                                                <i class="fas fa-check-circle me-1"></i>
                                                <span id="selectedCountRetour">0</span> colis sélectionné(s)
                                            </div>
                                            <div class="border-start ps-3">
                                                <span class="text-muted">Total disponible :</span>
                                                <strong class="ms-1">{{ $colisRetour->count() }}</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th style="width: 50px;">
                                                        <div class="form-check">
                                                            <input type="checkbox" class="form-check-input" id="checkAllRetour">
                                                        </div>
                                                    </th>
                                                    <th>Référence</th>
                                                    <th>Destinataire</th>
                                                    <th>Contenu</th>
                                                    <th>Poids</th>
                                                    <th>Date retour initié</th>
                                                    <th>Statut</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($colisRetour as $c)
                                                    <tr class="colis-row-retour">
                                                        <td>
                                                            <div class="form-check">
                                                                <input type="checkbox"
                                                                       name="colis_ids[]"
                                                                       value="{{ $c->id }}"
                                                                       class="form-check-input colis-checkbox-retour">
                                                            </div>
                                                        </td>
                                                        <td class="fw-semibold">
                                                            <i class="fas fa-box me-1" style="color: #ffd078;"></i>
                                                            {{ $c->reference }}
                                                        </td>
                                                        <td>
                                                            <div class="d-flex flex-column">
                                                                <span>{{ $c->destinataire_prenom }} {{ $c->destinataire_nom }}</span>
                                                                <small class="text-muted">
                                                                    <i class="fas fa-phone-alt me-1"></i>{{ $c->destinataire_telephone }}
                                                                </small>
                                                            </div>
                                                        </td>
                                                        <td class="small">{{ Str::limit($c->contenu, 30) }}</td>
                                                        <td>
                                                            <span class="badge" style="background: #f8f9fa; color: #b8860b;">
                                                                <i class="fas fa-weight-hanging me-1"></i>{{ $c->poids }} kg
                                                            </span>
                                                        </td>
                                                        <td class="small">
                                                            <i class="far fa-calendar-alt me-1"></i>
                                                            {{ $c->dateRetourInitie?->format('d/m/Y') ?? '-' }}
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-danger">EN_RETOUR_ORIGINE</span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="card border-0 shadow-sm">
                            <div class="card-footer bg-light border-0 py-3">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                                    <div>
                                        <i class="fas fa-info-circle me-1" style="color: #ffd078;"></i>
                                        <small class="text-muted">
                                            Cochez les colis à inclure dans le sac pour ce trajet
                                        </small>
                                    </div>
                                    <button type="submit" class="btn btn-success px-4" id="submitBtn" disabled>
                                        <i class="fas fa-box-open me-2"></i>
                                        Créer le sac (<span id="submitCount">0</span> colis)
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>

                    @push('scripts')
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            // Pour les colis normaux
                            const checkAllNormal = document.getElementById('checkAllNormal');
                            const checkboxesNormal = document.querySelectorAll('.colis-checkbox-normal');

                            // Pour les colis de retour
                            const checkAllRetour = document.getElementById('checkAllRetour');
                            const checkboxesRetour = document.querySelectorAll('.colis-checkbox-retour');

                            // Tous les checkboxes
                            const allCheckboxes = document.querySelectorAll('.colis-checkbox-normal, .colis-checkbox-retour');
                            const selectedCountSpanNormal = document.getElementById('selectedCountNormal');
                            const selectedCountSpanRetour = document.getElementById('selectedCountRetour');
                            const submitCountSpan = document.getElementById('submitCount');
                            const submitBtn = document.getElementById('submitBtn');

                            function updateCount() {
                                const checkedNormal = document.querySelectorAll('.colis-checkbox-normal:checked').length;
                                const checkedRetour = document.querySelectorAll('.colis-checkbox-retour:checked').length;
                                const totalChecked = checkedNormal + checkedRetour;

                                if (selectedCountSpanNormal) selectedCountSpanNormal.textContent = checkedNormal;
                                if (selectedCountSpanRetour) selectedCountSpanRetour.textContent = checkedRetour;
                                if (submitCountSpan) submitCountSpan.textContent = totalChecked;
                                if (submitBtn) submitBtn.disabled = totalChecked === 0;
                            }

                            // Sélectionner tous les colis normaux
                            if (checkAllNormal) {
                                checkAllNormal.addEventListener('change', function(e) {
                                    checkboxesNormal.forEach(cb => cb.checked = e.target.checked);
                                    updateCount();
                                });
                            }

                            // Sélectionner tous les colis de retour
                            if (checkAllRetour) {
                                checkAllRetour.addEventListener('change', function(e) {
                                    checkboxesRetour.forEach(cb => cb.checked = e.target.checked);
                                    updateCount();
                                });
                            }

                            // Écouter les changements individuels
                            checkboxesNormal.forEach(cb => {
                                cb.addEventListener('change', updateCount);
                            });

                            checkboxesRetour.forEach(cb => {
                                cb.addEventListener('change', updateCount);
                            });

                            updateCount();
                        });
                    </script>
                    @endpush

                @else
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-inbox fa-4x mb-3" style="color: #ffd078;"></i>
                            <h5 class="text-muted">Aucun colis disponible</h5>
                            <p class="text-muted mb-0">
                                Aucun colis au statut <strong>ENREGISTRE</strong> ou <strong>EN_RETOUR_ORIGINE</strong> pour ce bureau.
                            </p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif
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

    .step-line.active {
        background: linear-gradient(90deg, #ffd078 0%, #ffc844 100%);
    }

    .form-check-input:checked {
        background-color: #ffd078;
        border-color: #ffd078;
    }

    .table tbody tr {
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .table tbody tr:hover {
        background-color: rgba(255, 208, 120, 0.05);
    }

    .card {
        transition: transform 0.2s, box-shadow 0.2s;
        border-radius: 12px !important;
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1) !important;
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem !important;
        }

        .step-label {
            font-size: 11px;
        }

        .step-desc {
            font-size: 9px;
        }

        .step-circle {
            width: 45px;
            height: 45px;
            font-size: 18px;
        }
    }
</style>
@endsection
