@extends('layouts.directeur')

@section('title', 'Ajouter une règle de tarif')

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
                                    <i class="fas fa-plus-circle fa-2x"></i>
                                </div>
                                <div>
                                    <h1 class="h3 mb-1 fw-bold">Nouvelle règle de tarif</h1>
                                    <p class="mb-0 opacity-75">
                                        <i class="fas fa-map-marker-alt me-1"></i>
                                        Zone concernée : <strong>{{ $tarif_zone->nomZone }}</strong>
                                        @if($tarif_zone->description)
                                            – {{ $tarif_zone->description }}
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('directeur.tarifs.show', $tarif_zone) }}" class="btn btn-light">
                                <i class="fas fa-arrow-left me-2"></i>Retour à la zone
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Messages d'erreur --}}
    @if ($errors->any())
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                        <div>
                            <strong>Des erreurs sont survenues :</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li><i class="fas fa-times-circle me-1"></i>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
    @endif

    {{-- Message de succès --}}
    @if (session('success'))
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

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 48px; height: 48px; background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-calculator fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #b8860b;">Paramètres de la nouvelle règle</h5>
                            <small class="text-muted">Défini la plage de poids et le prix appliqué pour cette zone</small>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    <form method="POST" action="{{ route('directeur.tarifs.regles.store', $tarif_zone->id) }}" id="regleForm">
                        @csrf

                        <div class="row g-4">
                            {{-- Poids minimum --}}
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-weight-hanging me-1" style="color: #ffd078;"></i>
                                    Poids minimum (kg) <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-arrow-down" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="number"
                                           step="0.01"
                                           name="poidsMin"
                                           class="form-control @error('poidsMin') is-invalid @enderror"
                                           value="{{ old('poidsMin') }}"
                                           id="poidsMin"
                                           required>
                                </div>
                                @error('poidsMin')
                                    <small class="text-danger">{{ $message }}</small>
                                @else
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1" style="color: #ffd078;"></i>
                                        Poids à partir duquel cette règle commence à s'appliquer
                                    </div>
                                @enderror
                            </div>

                            {{-- Poids maximum --}}
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-weight-hanging me-1" style="color: #ffd078;"></i>
                                    Poids maximum (kg) <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-arrow-up" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="number"
                                           step="0.01"
                                           name="poidsMax"
                                           class="form-control @error('poidsMax') is-invalid @enderror"
                                           value="{{ old('poidsMax') }}"
                                           id="poidsMax"
                                           required>
                                </div>
                                @error('poidsMax')
                                    <small class="text-danger">{{ $message }}</small>
                                @else
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1" style="color: #ffd078;"></i>
                                        Poids maximum couvert par cette règle
                                    </div>
                                @enderror
                            </div>

                            {{-- Prix --}}
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-money-bill-wave me-1" style="color: #ffd078;"></i>
                                    Prix (F CFA) <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-tag" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="number"
                                           step="1"
                                           name="prix"
                                           class="form-control @error('prix') is-invalid @enderror"
                                           value="{{ old('prix') }}"
                                           id="prix"
                                           required>
                                </div>
                                @error('prix')
                                    <small class="text-danger">{{ $message }}</small>
                                @else
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1" style="color: #ffd078;"></i>
                                        Montant facturé pour cette tranche de poids
                                    </div>
                                @enderror
                            </div>
                        </div>

                        {{-- Aperçu de la règle --}}
                        <div class="alert mt-4" style="background: rgba(255, 208, 120, 0.1); border: none; border-radius: 10px;">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-chart-line fa-2x me-3" style="color: #ffd078;"></i>
                                <div class="small">
                                    <strong class="d-block mb-1">Aperçu de la règle</strong>
                                    <span id="apercuRegle">Remplissez les champs ci-dessus pour voir l'aperçu</span>
                                </div>
                            </div>
                        </div>

                        {{-- Séparateur --}}
                        <hr class="my-4">

                        {{-- Boutons --}}
                        <div class="d-flex justify-content-end gap-3">
                            <a href="{{ route('directeur.tarifs.show', $tarif_zone) }}" class="btn btn-outline-secondary px-4">
                                <i class="fas fa-times me-2"></i>Annuler
                            </a>
                            <button type="submit" class="btn px-4" id="submitBtn" style="background: #28a745; color: white;">
                                <i class="fas fa-save me-2"></i>Enregistrer la règle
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
    }

    #submitBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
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
    // Loader lors de la soumission
    document.getElementById('regleForm')?.addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        const spinner = document.getElementById('spinner');
        btn.disabled = true;
        spinner.classList.remove('d-none');
    });

    // Validation des champs
    const poidsMin = document.getElementById('poidsMin');
    const poidsMax = document.getElementById('poidsMax');
    const prix = document.getElementById('prix');
    const apercuSpan = document.getElementById('apercuRegle');

    function updateApercu() {
        const min = poidsMin?.value || '?';
        const max = poidsMax?.value || '?';
        const prixValue = prix?.value || '?';

        if (min !== '?' && max !== '?' && prixValue !== '?') {
            apercuSpan.innerHTML = `Pour un colis de <strong>${min} kg à ${max} kg</strong>, le tarif sera de <strong>${parseInt(prixValue).toLocaleString('fr-FR')} F CFA</strong>`;
            apercuSpan.style.color = '#b8860b';
        } else {
            apercuSpan.innerHTML = 'Remplissez les champs ci-dessus pour voir l\'aperçu';
            apercuSpan.style.color = '';
        }
    }

    if (poidsMin) poidsMin.addEventListener('input', updateApercu);
    if (poidsMax) poidsMax.addEventListener('input', updateApercu);
    if (prix) prix.addEventListener('input', updateApercu);

    // Validation que poidsMin < poidsMax
    document.getElementById('regleForm')?.addEventListener('submit', function(e) {
        const min = parseFloat(poidsMin?.value);
        const max = parseFloat(poidsMax?.value);

        if (min && max && min >= max) {
            e.preventDefault();
            alert('Le poids minimum doit être inférieur au poids maximum');
            return false;
        }

        if (min && min < 0) {
            e.preventDefault();
            alert('Le poids minimum ne peut pas être négatif');
            return false;
        }
    });
</script>
@endpush
@endsection
