@extends('layouts.directeur')

@section('title', 'Liste des agents')

@section('content')
<div class="px-4 container-fluid">
    <h1 class="mt-4">Liste des agents</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="mb-3">
        <a href="{{ route('directeur.agents.create') }}" class="btn btn-primary">
            Ajouter un agent
        </a>
    </div>

    <div class="mb-4 card">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Matricule</th>
                        <th>Bureau affecté</th>
                        <th>Code interne bureau</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($agents as $agent)
                        <tr>
                            <td>{{ $agent->user->nom }}</td>
                            <td>{{ $agent->user->prenom }}</td>
                            <td>{{ $agent->user->email }}</td>
                            <td>{{ $agent->matricule }}</td>
                            <td>{{ $agent->bureau->nom ?? '-' }}</td>
                            <td>{{ $agent->bureau->codeInterne ?? '-' }}</td>
                            <td>
                                <a href="{{ route('directeur.agents.edit', $agent->id) }}" class="btn btn-sm btn-warning">
                                    Modifier
                                </a>

                                <form action="{{ route('directeur.agents.destroy', $agent->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Supprimer cet agent ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">Aucun agent pour le moment.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $agents->links() }}
        </div>
    </div>
</div>
@endsection
