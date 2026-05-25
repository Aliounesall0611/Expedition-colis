@extends('layouts.directeur')

@section('title', 'Modifier un bureau')

@section('content')
<div class="px-4 container-fluid">

    {{-- En-tête --}}
    <div class="mt-4 mb-3 d-flex align-items-center justify-content-between">
        <div>
            <h1 class="mb-1 h3">Modifier un bureau</h1>
            <p class="mb-0 text-muted small">
                Mettez à jour les informations administratives et de rattachement du bureau.
            </p>
        </div>

        <a href="{{ route('directeur.bureaux.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i>
            Retour à la liste
        </a>
    </div>

    {{-- Erreurs --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Veuillez corriger les erreurs suivantes :</strong>
            <ul class="mt-1 mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    <div class="mb-4 border-0 shadow-sm card">
        <div class="pb-0 bg-white border-0 card-header">
            <div class="d-flex align-items-center">
                <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                     style="width: 42px; height: 42px; background: rgba(230, 126, 34, 0.1);">
                    <i class="fas fa-building text-warning"></i>
                </div>
                <div>
                    <h2 class="mb-0 h6">Informations du bureau</h2>
                    <small class="text-muted">
                        Bureau : {{ $bureau->nom }} ({{ $bureau->codeInterne }})
                    </small>
                </div>
            </div>
        </div>

        <div class="mt-3 card-body">
            <form action="{{ route('directeur.bureaux.update', $bureau) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Ligne 1 : Région / Département --}}
                <div class="row g-3">
                    {{-- Région --}}
                    <div class="col-md-6">
                        <label class="form-label">Région <span class="text-danger">*</span></label>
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
                        @error('region_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Département --}}
                    <div class="col-md-6">
                        <label class="form-label">Département <span class="text-danger">*</span></label>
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
                        @error('departement_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Ligne 2 : Nom / Code interne --}}
                <div class="mt-1 row g-3">
                    {{-- Nom --}}
                    <div class="col-md-6">
                        <label class="form-label">Nom du bureau <span class="text-danger">*</span></label>
                        <input type="text" name="nom"
                               class="form-control @error('nom') is-invalid @enderror"
                               value="{{ old('nom', $bureau->nom) }}" required>
                        @error('nom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Code interne --}}
                    <div class="col-md-6">
                        <label class="form-label">Code interne <span class="text-danger">*</span></label>
                        <input type="text" name="codeInterne"
                               class="form-control @error('codeInterne') is-invalid @enderror"
                               value="{{ old('codeInterne', $bureau->codeInterne) }}" required>
                        <div class="form-text">
                            Identifiant court utilisé en interne (ex : DK-001).
                        </div>
                        @error('codeInterne')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Adresse --}}
                <div class="mt-3">
                    <label class="form-label">Adresse complète <span class="text-danger">*</span></label>
                    <input type="text" name="adresse"
                           class="form-control @error('adresse') is-invalid @enderror"
                           value="{{ old('adresse', $bureau->adresse) }}" required>
                    @error('adresse')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Ligne 3 : Zone tarifaire + Actif --}}
                <div class="mt-3 row g-3">
                    {{-- Zone tarifaire optionnelle --}}
                    <div class="col-md-8">
                        <label class="form-label">Zone tarifaire (optionnel)</label>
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
                        @error('tarif_zone_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            Permet de lier automatiquement les tarifs d’expédition à ce bureau.
                        </div>
                    </div>

                    {{-- Actif --}}
                    <div class="col-md-4 d-flex align-items-center">
                        <div class="mt-3 form-check mt-md-4">
                            <input type="checkbox" name="actif" id="actif" class="form-check-input"
                                   value="1" {{ old('actif', $bureau->actif) ? 'checked' : '' }}>
                            <label class="form-check-label" for="actif">
                                Bureau actif
                            </label>
                            <div class="form-text">
                                Décochez pour désactiver temporairement ce bureau.
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Boutons --}}
                <div class="gap-2 mt-4 d-flex justify-content-end">
                    <a href="{{ route('directeur.bureaux.index') }}" class="border btn btn-light">
                        <i class="fas fa-times me-1"></i>
                        Annuler
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>
                        Mettre à jour le bureau
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
