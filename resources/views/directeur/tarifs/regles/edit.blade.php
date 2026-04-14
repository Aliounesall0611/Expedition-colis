@extends('layouts.directeur')

@section('title', 'Modifier une règle de tarif')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">
        Modifier la règle (zone : {{ $regle_tarif->tarifZone->nomZone }})
    </h1>

    @if ($errors->any())
        <div class="alert alert-danger mt-3">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif

    <div class="card mt-3 mb-4">
        <div class="card-body">
            <form method="POST" action="{{ route('directeur.regles.update', $regle_tarif->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Zone tarifaire</label>
                    <select name="tarif_zone_id" class="form-select" required>
                        @foreach ($zones as $zone)
                            <option value="{{ $zone->id }}"
                                {{ $zone->id == old('tarif_zone_id', $regle_tarif->tarif_zone_id) ? 'selected' : '' }}>
                                {{ $zone->nomZone }} - {{ $zone->description }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Poids minimum (kg)</label>
                    <input type="number" step="0.01" name="poidsMin" class="form-control"
                           value="{{ old('poidsMin', $regle_tarif->poidsMin) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Poids maximum (kg)</label>
                    <input type="number" step="0.01" name="poidsMax" class="form-control"
                           value="{{ old('poidsMax', $regle_tarif->poidsMax) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Prix (F CFA)</label>
                    <input type="number" step="1" name="prix" class="form-control"
                           value="{{ old('prix', $regle_tarif->prix) }}" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    Mettre à jour
                </button>
                <a href="{{ route('directeur.tarifs.index') }}" class="btn btn-secondary">
                    Retour
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
