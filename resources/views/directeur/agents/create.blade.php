@extends('layouts.directeur')

@section('title', 'Ajouter un agent')

@section('content')
<div class="px-4 container-fluid">
    <h1 class="mt-4">Ajouter un Agent</h1>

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
            <form action="{{ route('directeur.agents.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control" value="{{ old('nom') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Prenom</label>
                    <input type="text" name="prenom" class="form-control" value="{{ old('ville') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password(provisoire)</label>
                    <input type="password" name="password" class="form-control" value="{{ old('password') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Matricule</label>
                    <input type="text" name="matricule" class="form-control" value="{{ old('matricule') }}" required>
                </div>
                   <div class="mb-3">
                    <label class="form-label">Bureau affecté</label>
                    <select name="bureau_id" class="form-select" required>
                        <option value="">-- Sélectionner un bureau --</option>
                        @foreach ($bureaux as $bureau)
                            <option value="{{ $bureau->id }}"
                                {{ old('bureau_id') == $bureau->id ? 'selected' : '' }}>
                                {{ $bureau->nom }} ({{ $bureau->codeInterne }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="{{ route('directeur.agents.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
</div>
@endsection
