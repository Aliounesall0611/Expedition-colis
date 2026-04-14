@extends('layouts.directeur')

@section('title', 'Liste des convoyeurs')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Liste des convoyeurs</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="mb-3">
        <a href="{{ route('directeur.convoyeurs.create') }}" class="btn btn-primary">
            Ajouter un convoyeur
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Matricule</th>
                        <th>Numéro permis</th>
                        <th>Expiration permis</th>
                        <th>Type véhicule</th>
                        <th>Immatriculation</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($convoyeurs as $convoyeur)
                        <tr>
                            <td>{{ $convoyeur->user->nom }}</td>
                            <td>{{ $convoyeur->user->prenom }}</td>
                            <td>{{ $convoyeur->user->email }}</td>
                            <td>{{ $convoyeur->matricule }}</td>
                            <td>{{ $convoyeur->num_permis }}</td>
                            <td>{{ $convoyeur->exp_permis }}</td>
                            <td>{{ $convoyeur->typeVehicule }}</td>
                            <td>{{ $convoyeur->immatriculation }}</td>
                            <td>
                                <a href="{{ route('directeur.convoyeurs.edit', $convoyeur->id) }}"
                                   class="btn btn-sm btn-warning mb-1">
                                    Modifier
                                </a>
                                <form action="{{ route('directeur.convoyeurs.destroy', $convoyeur->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Supprimer ce convoyeur ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">Aucun convoyeur pour le moment.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $convoyeurs->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
