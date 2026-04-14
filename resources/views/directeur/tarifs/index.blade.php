@extends('layouts.directeur')

@section('title', 'Zones tarifaires')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Zones tarifaires</h1>

    @if (session('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif

    <div class="mb-3">
        <a href="{{ route('directeur.tarifs.create') }}" class="btn btn-primary">
            Ajouter une zone tarifaire
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                    <tr>
                        <th>Zone</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($zones as $zone)
                        <tr>
                            <td>{{ $zone->nomZone }}</td>
                            <td>{{ $zone->description }}</td>
                            <td >
                                <div class="d-flex align-items gap-2">
                                <a href="{{ route('directeur.tarifs.edit', $zone->id) }}"
                                   class="btn btn-sm btn-warning ">
                                    Modifier
                                </a>

                                <a href="{{ route('directeur.tarifs.regles.create', $zone->id) }}"
                                   class="btn btn-sm btn-primary ">
                                    Ajouter une règle
                                </a>

                                <form action="{{ route('directeur.tarifs.destroy', $zone->id) }}"
                                      method="POST"
                                      class="m-0 p-0"
                                      onsubmit="return confirm('Supprimer cette zone et ses règles ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger " type="submit">
                                        Supprimer
                                    </button>
                                </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">Aucune zone tarifaire pour le moment.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>

                @if(method_exists($zones, 'links'))
                    {{ $zones->links() }}
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
