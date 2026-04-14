@extends('layouts.directeur')

@section('title', 'Modifier un bureau')

@section('content')
<div class="px-4 container-fluid">
    <h1 class="mt-4">Modifier un bureau</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mb-4 card">
        <div class="card-body">
            <form action="{{ route('directeur.bureaux.update', $bureau) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Région --}}
                <div class="mb-3">
                    <label class="form-label">Région</label>
                    <select name="region_id" class="form-select" required>
                        <option value="">-- Choisir une région --</option>
                        @foreach ($regions as $region)
                            <option value="{{ $region->id }}"
                                {{ old('region_id', optional($bureau->departement->region ?? null)->id) == $region->id ? 'selected' : '' }}>
                                {{ $region->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('region_id')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Nom --}}
                <div class="mb-3">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control"
                           value="{{ old('nom', $bureau->nom) }}" required>
                </div>

                {{-- Département --}}
                <div class="mb-3">
                    <label class="form-label">Département</label>
                    <select name="departement_id" class="form-select" required>
                        <option value="">-- Choisir un département --</option>
                        @foreach ($departements as $dep)
                            <option value="{{ $dep->id }}"
                                {{ old('departement_id', $bureau->departement_id) == $dep->id ? 'selected' : '' }}>
                                {{ $dep->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('departement_id')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Adresse --}}
                <div class="mb-3">
                    <label class="form-label">Adresse</label>
                    <input type="text" name="adresse" class="form-control"
                           value="{{ old('adresse', $bureau->adresse) }}" required>
                </div>

                {{-- Code interne --}}
                <div class="mb-3">
                    <label class="form-label">Code interne</label>
                    <input type="text" name="codeInterne" class="form-control"
                           value="{{ old('codeInterne', $bureau->codeInterne) }}" required>
                </div>

                {{-- Zone tarifaire optionnelle --}}
                <div class="mb-3">
                    <label class="form-label">Tarif zone (optionnel)</label>
                    <select name="tarif_zone_id" class="form-select">
                        <option value="">-- Aucun --</option>
                        @foreach($tarifZones as $zone)
                            <option value="{{ $zone->id }}"
                                {{ old('tarif_zone_id', $bureau->tarif_zone_id) == $zone->id ? 'selected' : '' }}>
                                {{ $zone->nomZone }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Actif --}}
                <div class="mb-3 form-check">
                    <input type="checkbox" name="actif" id="actif" class="form-check-input"
                           value="1" {{ old('actif', $bureau->actif) ? 'checked' : '' }}>
                    <label class="form-check-label" for="actif">Bureau actif</label>
                </div>

                <button type="submit" class="btn btn-primary">
                    Mettre à jour
                </button>
                <a href="{{ route('directeur.bureaux.index') }}" class="btn btn-secondary">
                    Annuler
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
