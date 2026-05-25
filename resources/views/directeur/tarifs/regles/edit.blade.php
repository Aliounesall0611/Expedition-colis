@extends('layouts.directeur')

@section('title', 'Modifier une règle de tarif')

@section('content')
<div class="px-4 container-fluid">

    {{-- En-tête --}}
    <div class="mt-4 mb-3 d-flex justify-content-between align-items-center">
        <div>
            <h1 class="mb-1 h3">
                Modifier la règle de tarif
            </h1>
            <p class="mb-0 text-muted small">
                Zone actuelle :
                <span class="fw-semibold">
                    {{ $regle_tarif->tarifZone->nomZone ?? '-' }}
                </span>
            </p>
        </div>
        <a href="{{ route('directeur.regles.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i>
            Retour à la liste des règles
        </a>
    </div>

    {{-- Messages d'erreur --}}
    @if ($errors->any())
        <div class="mt-2 alert alert-danger">
            <div class="d-flex">
                <div class="me-2">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div>
                    <strong>Des erreurs sont survenues :</strong>
                    <ul class="mt-1 mb-0">
                        @foreach ($errors->all() as $error)
                            <li class="small">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    {{-- Message de succès --}}
    @if (session('success'))
        <div class="mt-3 alert alert-success">
            <i class="fas fa-check-circle me-1"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- Carte formulaire --}}
    <div class="mt-4 mb-4 border-0 shadow card">
        <div class="pb-0 bg-white border-0 card-header">
            <div class="d-flex align-items-center">
                <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                     style="width: 40px; height: 40px; background: rgba(52, 152, 219, 0.08);">
                    <i class="fas fa-balance-scale text-primary"></i>
                </div>
                <div>
                    <h2 class="mb-0 h6">Paramètres de la règle</h2>
                    <small class="text-muted">
                        Modifie la zone, la plage de poids et le prix associé.
                    </small>
                </div>
            </div>
        </div>

        <div class="mt-3 card-body">
            <form method="POST" action="{{ route('directeur.regles.update', $regle_tarif->id) }}">
                @csrf
                @method('PUT')

                {{-- Zone tarifaire --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Zone tarifaire <span class="text-danger">*</span></label>
                    <select name="tarif_zone_id"
                            class="form-select @error('tarif_zone_id') is-invalid @enderror"
                            required>
                        @foreach ($zones as $zone)
                            <option value="{{ $zone->id }}"
                                {{ $zone->id == old('tarif_zone_id', $regle_tarif->tarif_zone_id) ? 'selected' : '' }}>
                                {{ $zone->nomZone }}
                                @if($zone->description)
                                    – {{ $zone->description }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                    @error('tarif_zone_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @else
                        <small class="text-muted">
                            Sélectionne la zone géographique à laquelle cette règle s’applique.
                        </small>
                    @enderror
                </div>

                <div class="row g-3">
                    {{-- Poids minimum --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Poids minimum (kg) <span class="text-danger">*</span></label>
                        <input type="number"
                               step="0.01"
                               name="poidsMin"
                               class="form-control @error('poidsMin') is-invalid @enderror"
                               value="{{ old('poidsMin', $regle_tarif->poidsMin ?? $regle_tarif->poids_min) }}"
                               required>
                        @error('poidsMin')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @else
                            <small class="text-muted">
                                Poids à partir duquel cette règle commence à s’appliquer.
                            </small>
                        @enderror
                    </div>

                    {{-- Poids maximum --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Poids maximum (kg) <span class="text-danger">*</span></label>
                        <input type="number"
                               step="0.01"
                               name="poidsMax"
                               class="form-control @error('poidsMax') is-invalid @enderror"
                               value="{{ old('poidsMax', $regle_tarif->poidsMax ?? $regle_tarif->poids_max) }}"
                               required>
                        @error('poidsMax')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @else
                            <small class="text-muted">
                                Poids maximum couvert par cette règle.
                            </small>
                        @enderror
                    </div>

                    {{-- Prix --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Prix (F CFA) <span class="text-danger">*</span></label>
                        <input type="number"
                               step="1"
                               name="prix"
                               class="form-control @error('prix') is-invalid @enderror"
                               value="{{ old('prix', $regle_tarif->prix) }}"
                               required>
                        @error('prix')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @else
                            <small class="text-muted">
                                Montant facturé pour cette tranche de poids.
                            </small>
                        @enderror
                    </div>
                </div>

                <div class="gap-2 mt-4 d-flex justify-content-end">
                    <a href="{{ route('directeur.regles.index') }}" class="btn btn-outline-secondary">
                        Annuler
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>
                        Mettre à jour la règle
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
