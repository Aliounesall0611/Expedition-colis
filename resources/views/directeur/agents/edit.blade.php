@extends('layouts.directeur')

@section('title', 'Modifier un agent')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Modifier un Agent</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('directeur.agents.update', $agent->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control"
                           value="{{ old('nom', $agent->user->nom) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Prénom</label>
                    <input type="text" name="prenom" class="form-control"
                           value="{{ old('prenom', $agent->user->prenom) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                           value="{{ old('email', $agent->user->email) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mot de passe (laisser vide pour ne pas changer)</label>
                    <input type="password" name="password" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Matricule</label>
                    <input type="text" name="matricule" class="form-control"
                           value="{{ old('matricule', $agent->matricule) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Bureau affecté</label>
                    <select name="bureau_id" class="form-select" required>
                        @foreach ($bureaux as $bureau)
                            <option value="{{ $bureau->id }}"
                                {{ old('bureau_id', $agent->bureau_id) == $bureau->id ? 'selected' : '' }}>
                                {{ $bureau->nom }} ({{ $bureau->codeInterne }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('directeur.agents.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
</div>
@endsection
