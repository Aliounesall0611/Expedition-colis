@extends('layouts.directeur')

@section('title', 'Modifier un bureau')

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
                                    <h1 class="h3 mb-1 fw-bold">Modifier un bureau</h1>
                                    <p class="mb-0 opacity-75">
                                        <i class="fas fa-building me-1"></i>
                                        Bureau : <strong>{{ $bureau->nom }}</strong> ({{ $bureau->codeInterne }})
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('directeur.bureaux.index') }}" class="btn btn-light">
                                <i class="fas fa-arrow-left me-2"></i>Retour à la liste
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
                            <strong>Veuillez corriger les erreurs suivantes :</strong>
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

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 48px; height: 48px; background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-building fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #b8860b;">Informations du bureau</h5>
                            <small class="text-muted">Mettez à jour les informations administratives et de rattachement</small>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('directeur.bureaux.update', $bureau) }}" method="POST" id="bureauForm">
                        @csrf
                        @method('PUT')

                        {{-- Ligne 1 : Région / Département --}}
                        <div class="row g-3 mb-3">
                            {{-- Région --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-map-marker-alt me-1" style="color: #ffd078;"></i>
                                    Région <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-globe" style="color: #2c1a0a;"></i>
                                    </span>
                                    <select name="region_id"
                                            class="form-select @error('region_id') is-invalid @enderror"
                                            required>
                                        <option value="">-- Choisir une région --</option>
                                        @foreach ($regions as $region)
                                            <option value="{{ $region->id }}"
                                                {{ old('region_id', optional(optional($bureau->departement)->region)->id) == $region->id ? 'selected' : '' }}>
                                                {{ $region->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('region_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Département --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-city me-1" style="color: #ffd078;"></i>
                                    Département <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-building" style="color: #2c1a0a;"></i>
                                    </span>
                                    <select name="departement_id"
                                            class="form-select @error('departement_id') is-invalid @enderror"
                                            required>
                                        <option value="">-- Choisir un département --</option>
                                        @foreach ($departements as $dep)
                                            <option value="{{ $dep->id }}"
                                                {{ old('departement_id', $bureau->departement_id) == $dep->id ? 'selected' : '' }}>
                                                {{ $dep->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('departement_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        {{-- Ligne 2 : Nom / Code interne --}}
                        <div class="row g-3 mb-3">
                            {{-- Nom --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-tag me-1" style="color: #ffd078;"></i>
                                    Nom du bureau <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-building" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="text" name="nom"
                                           class="form-control @error('nom') is-invalid @enderror"
                                           value="{{ old('nom', $bureau->nom) }}" required>
                                </div>
                                @error('nom')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Code interne --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-qrcode me-1" style="color: #ffd078;"></i>
                                    Code interne <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-hashtag" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="text" name="codeInterne"
                                           class="form-control @error('codeInterne') is-invalid @enderror"
                                           value="{{ old('codeInterne', $bureau->codeInterne) }}" required>
                                </div>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1" style="color: #ffd078;"></i>
                                    Identifiant court utilisé en interne (ex : DK-001)
                                </div>
                                @error('codeInterne')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        {{-- Adresse --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-location-dot me-1" style="color: #ffd078;"></i>
                                Adresse complète <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text" style="background: #ffd078; border: none;">
                                    <i class="fas fa-map-pin" style="color: #2c1a0a;"></i>
                                </span>
                                <input type="text" name="adresse"
                                       class="form-control @error('adresse') is-invalid @enderror"
                                       value="{{ old('adresse', $bureau->adresse) }}" required>
                            </div>
                            @error('adresse')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Ligne 3 : Zone tarifaire + Actif --}}
                        <div class="row g-3 mb-3">
                            {{-- Zone tarifaire --}}
                            <div class="col-md-8">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-tachometer-alt me-1" style="color: #ffd078;"></i>
                                    Zone tarifaire
                                </label>
                                <select name="tarif_zone_id"
                                        class="form-select @error('tarif_zone_id') is-invalid @enderror">
                                    <option value="">-- Aucune zone associée --</option>
                                    @foreach($tarifZones as $zone)
                                        <option value="{{ $zone->id }}"
                                            {{ old('tarif_zone_id', $bureau->tarif_zone_id) == $zone->id ? 'selected' : '' }}>
                                            {{ $zone->nomZone }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1" style="color: #ffd078;"></i>
                                    Permet de lier automatiquement les tarifs d'expédition à ce bureau
                                </div>
                                @error('tarif_zone_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Actif --}}
                            <div class="col-md-4 d-flex align-items-center">
                                <div class="form-check">
                                    <input type="checkbox" name="actif" id="actif" class="form-check-input"
                                           value="1" {{ old('actif', $bureau->actif) ? 'checked' : '' }}
                                           style="border-color: #ffd078;">
                                    <label class="form-check-label fw-semibold" for="actif">
                                        Bureau actif
                                    </label>
                                    <div class="form-text small">
                                        Décochez pour désactiver temporairement ce bureau
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Séparateur --}}
                        <hr class="my-4">

                        {{-- Boutons --}}
                        <div class="d-flex justify-content-end gap-3">
                            <a href="{{ route('directeur.bureaux.index') }}" class="btn btn-outline-secondary px-4">
                                <i class="fas fa-times me-2"></i>Annuler
                            </a>
                            <button type="submit" class="btn px-4" id="submitBtn" style="background: #ffd078; color: #2c1a0a;">
                                <i class="fas fa-save me-2"></i>Mettre à jour le bureau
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

    .form-control:focus, .form-select:focus {
        border-color: #ffd078;
        box-shadow: 0 0 0 0.2rem rgba(255, 208, 120, 0.25);
    }

    .form-check-input:checked {
        background-color: #ffd078;
        border-color: #ffd078;
    }

    .form-check-input:focus {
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
    // Dépendance dynamique entre région et département
    const regionSelect = document.querySelector('select[name="region_id"]');
    const departementSelect = document.querySelector('select[name="departement_id"]');

    // Stocker les départements par région depuis les données existantes
    const departementsByRegion = @json($departements->groupBy('region_id'));
    const currentDepartementId = {{ $bureau->departement_id }};

    if (regionSelect && departementSelect) {
        // Fonction pour mettre à jour les départements
        function updateDepartements() {
            const regionId = regionSelect.value;

            // Sauvegarder la valeur actuelle du département
            const currentValue = departementSelect.value;

            // Vider le select des départements
            departementSelect.innerHTML = '<option value="">-- Choisir un département --</option>';

            if (regionId && departementsByRegion[regionId]) {
                departementsByRegion[regionId].forEach(dep => {
                    const option = document.createElement('option');
                    option.value = dep.id;
                    option.textContent = dep.nom;
                    departementSelect.appendChild(option);
                });
                departementSelect.disabled = false;

                // Restaurer la valeur précédente si elle existe
                if (currentValue && currentValue !== '') {
                    departementSelect.value = currentValue;
                }
            } else {
                departementSelect.disabled = true;
            }
        }

        // Écouter le changement de région
        regionSelect.addEventListener('change', updateDepartements);

        // Déclencher la mise à jour initiale
        updateDepartements();
    }

    // Loader lors de la soumission
    document.getElementById('bureauForm')?.addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        const spinner = document.getElementById('spinner');
        btn.disabled = true;
        spinner.classList.remove('d-none');
    });
</script>
@endpush
@endsection
