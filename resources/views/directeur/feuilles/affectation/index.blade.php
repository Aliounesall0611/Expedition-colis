@extends('layouts.directeur')

@section('title', 'Feuilles de route à affecter')

@section('content')
<div class="px-4 container-fluid">
    <h1 class="mt-4">Feuilles de route à affecter à un convoyeur</h1>

    @if(session('success'))
        <div class="mt-2 alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="mt-3 card">
        <div class="p-0 card-body">
            <div class="table-responsive">
                <table class="table mb-0 table-striped">
                    <thead>
                        <tr>
                            <th>Référence sac</th>
                            <th>Date</th>
                            <th>Bureau départ</th>
                            <th>Bureau arrivée</th>
                            <th>État</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($feuilles as $f)
                            <tr>
                                <td>{{ $f->reference }}</td>
                                <td>{{ $f->date }}</td>
                                <td>{{ optional($f->bureauDepart)->nom }}</td>
                                <td>{{ optional($f->bureauArrivee)->nom }}</td>
                                <td>{{ $f->etat }}</td>
                                <td>
                                    <a href="{{ route('directeur.feuilles.affectation.edit', $f) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Affecter un convoyeur
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-3 text-center">
                                    Aucun sac en attente d'affectation.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
