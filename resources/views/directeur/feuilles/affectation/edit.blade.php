@extends('layouts.directeur')

@section('title', 'Affecter un convoyeur')

@section('content')
<div class="px-4 container-fluid">
    <h1 class="mt-4">Affecter un convoyeur à la feuille {{ $feuille->reference }}</h1>

    <p class="mt-2 text-muted">
        De {{ optional($feuille->bureauDepart)->nom }} vers {{ optional($feuille->bureauArrivee)->nom }} – Date : {{ $feuille->date }}
    </p>

    <form method="POST" action="{{ route('directeur.feuilles.affectation.update', $feuille) }}" class="mt-3">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Convoyeur</label>
            <select name="convoyeur_id" class="form-select @error('convoyeur_id') is-invalid @enderror" required>
                <option value="">-- Sélectionner un convoyeur --</option>
                @foreach($convoyeurs as $c)
                    <option value="{{ $c->id }}" {{ old('convoyeur_id') == $c->id ? 'selected' : '' }}>
                        {{ $c->user->nom }} {{ $c->user->prenom }}
                        {{ $c->matricule }}
                    </option>
                @endforeach
            </select>
            @error('convoyeur_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">
            Valider l'affectation
        </button>
        <a href="{{ route('directeur.feuilles.affectation.index') }}" class="btn btn-secondary ms-2">
            Annuler
        </a>
    </form>
</div>
@endsection
