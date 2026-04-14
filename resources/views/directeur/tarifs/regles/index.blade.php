@extends('layouts.directeur')

@section('title', 'Liste des règles de tarif')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Règles de tarif</h1>

    @if (session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif

    <div class="card mt-3 mb-4">
        <div class="card-header">
            <span>Liste de toutes les règles</span>
        </div>

        <div class="card-body">
            @if ($regles->isEmpty())
                <p>Aucune règle de tarif enregistrée.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Zone</th>
                                <th>Poids min (kg)</th>
                                <th>Poids max (kg)</th>
                                <th>Prix (F CFA)</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($regles as $regle)
                                <tr>
                                    <td>{{ $loop->iteration + ($regles->currentPage() - 1) * $regles->perPage() }}</td>
                                    <td>{{ $regle->tarifZone->nomZone ?? '-' }}</td>
                                    <td>{{ $regle->poidsMin }}</td>
                                    <td>{{ $regle->poidsMax }}</td>
                                    <td>{{ number_format($regle->prix, 0, ',', ' ') }}</td>
                                    <td>
                                        <a href="{{ route('directeur.regles.edit', $regle->id) }}"
                                           class="btn btn-sm btn-primary">
                                            Modifier
                                        </a>

                                        <form action="{{ route('directeur.regles.destroy', $regle->id) }}"
                                              method="POST"
                                              style="display:inline-block"
                                              onsubmit="return confirm('Supprimer cette règle ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Supprimer
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-3">
                    {{ $regles->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
