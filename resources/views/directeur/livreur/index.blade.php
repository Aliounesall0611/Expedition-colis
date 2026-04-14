@extends('layouts.directeur')

@section('title', 'Liste des livreurs')

@section('content')
<div class="px-4 container-fluid">
    <h1 class="mt-4">Liste des livreurs</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="mb-3">
        <a href="{{ route('directeur.livreur.create') }}" class="btn btn-primary">
            Ajouter un livreur
        </a>
    </div>

    <div class="mb-4 card">
        <div class="card-body">
            <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Zone couverte</th>
                        <th>Type véhicule</th>
                        <th>Capacite Max</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($livreur as $livreurs)
                        <tr>
                            <td>{{ $livreurs->user->nom }}</td>
                            <td>{{ $livreurs->user->prenom }}</td>
                            <td>{{ $livreurs->user->email }}</td>
                            <td>{{ $livreurs->zone_couvert }}</td>
                            <td>{{ $livreurs->typeVehicule }}</td>
                            <td>{{ $livreurs->capaciteMax }}</td>
                            <td>
                                <a href="{{ route('directeur.livreur.edit', $livreurs->id) }}"
                                   class="mb-1 btn btn-sm btn-warning">
                                    Modifier
                                </a>
                                <form action="{{ route('directeur.livreur.destroy', $livreurs->id) }}"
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
                            <td colspan="9">Aucun livreur pour le moment.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-3 d-flex justify-content-center">
                {{ $livreur->links() }}
            </div>
            </div>
        </div>
    </div>
</div>
@endsection
