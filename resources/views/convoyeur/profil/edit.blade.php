@extends('layouts.convoyeur')

@section('title', 'Mon profil')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Mon profil</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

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
            <form action="{{ route('convoyeur.profil.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control"
                           value="{{ old('nom', $user->nom) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Prénom</label>
                    <input type="text" name="prenom" class="form-control"
                           value="{{ old('prenom', $user->prenom) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                           value="{{ old('email', $user->email) }}" required>
                </div>

                <hr>

                <div class="mb-3">
    <label class="form-label">Nouveau mot de passe (optionnel)</label>
    <input type="password"
           name="password"
           class="form-control"
           placeholder="Laissez vide pour ne pas changer">
</div>

<div class="mb-3">
    <label class="form-label">Confirmer le mot de passe</label>
    <input type="password"
           name="password_confirmation"
           class="form-control"
           placeholder="Confirmer le nouveau mot de passe">
</div>


                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </form>
        </div>
    </div>
</div>
@endsection
