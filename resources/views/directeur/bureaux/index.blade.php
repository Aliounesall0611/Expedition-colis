@extends('layouts.directeur')

@section('title', 'Liste des bureaux')

@section('content')
<div class="px-4 container-fluid">
    <h1 class="mt-4">Liste des bureaux</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="mb-3">
        <a href="{{ route('directeur.bureaux.create') }}" class="btn btn-primary">
            Ajouter un bureau
        </a>
    </div>

    <div class="mb-4 card">
        <div class="card-body">
            <table class="table align-middle table-striped">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Région</th>
                        <th>Département</th>
                        <th>Code interne</th>
                        <th>Actif</th>
                        <th>Tarif zone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bureaux as $bureau)
                        <tr>
                            <td>{{ $bureau->nom }}</td>
                            <td>{{ optional(optional($bureau->departement)->region)->nom ?? '-' }}</td>
                            <td>{{ optional($bureau->departement)->nom ?? '-' }}</td>
                            <td>{{ $bureau->codeInterne }}</td>
                            <td>{{ $bureau->actif ? 'Oui' : 'Non' }}</td>
                            <td>{{ optional($bureau->tarifZone)->nomZone ?? '-' }}</td>
                            <td>
                                <div class="gap-2 d-flex">
                                    <a href="{{ route('directeur.bureaux.edit', $bureau) }}"
                                       class="btn btn-sm btn-warning">
                                        Modifier
                                    </a>

                                    <form action="{{ route('directeur.bureaux.destroy', $bureau) }}"
                                          method="POST"
                                          onsubmit="return confirm('Supprimer ce bureau ?');"
                                          class="p-0 m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">Aucun bureau pour le moment.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $bureaux->links() }}
        </div>
    </div>
</div>
@endsection
