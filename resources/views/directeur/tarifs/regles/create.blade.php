@extends('layouts.directeur')

@section('title', 'Ajouter une règle de tarif')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">
        Ajouter une règle pour la zone : {{ $tarif_zone->nomZone }}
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
            <form method="POST" action="{{ route('directeur.tarifs.regles.store', $tarif_zone->id) }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Poids minimum (kg)</label>
                    <input type="number" step="0.01" name="poidsMin" class="form-control"
                           value="{{ old('poidsMin') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Poids maximum (kg)</label>
                    <input type="number" step="0.01" name="poidsMax" class="form-control"
                           value="{{ old('poidsMax') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Prix (F CFA)</label>
                    <input type="number" step="1" name="prix" class="form-control"
                           value="{{ old('prix') }}" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    Enregistrer la règle
                </button>
                <a href="{{ route('directeur.tarifs.index') }}" class="btn btn-secondary">
                    Retour
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
