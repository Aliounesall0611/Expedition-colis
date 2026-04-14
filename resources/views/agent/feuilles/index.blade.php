@extends('layouts.agent')

@section('title', 'Mes sacs / feuilles de route')

@section('content')
<div class="px-4 container-fluid">
    <h1 class="mt-4">Mes sacs / feuilles de route</h1>

    <p class="mt-2 text-muted">
        Bureau d'origine : {{ $bureau->nom }}
    </p>

    <div class="mt-3 card">
        <div class="p-0 card-body">
            <div class="table-responsive">
                <table class="table mb-0 table-striped">
                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>Date</th>
                            <th>Bureau destination</th>
                            <th>Convoyeur</th>
                            <th>État</th>
                            <th>Nb colis</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($feuilles as $f)
                            <tr>
                                <td>{{ $f->reference }}</td>
                                <td>{{ $f->date }}</td>
                                <td>{{ optional($f->bureauArrivee)->nom }}</td>
                                <td>
                                    @if($f->convoyeur)
                                        {{ $f->convoyeur->nom }} {{ $f->convoyeur->prenom ?? '' }}
                                    @else
                                        <span class="text-muted">Non affecté</span>
                                    @endif
                                </td>
                                <td>{{ $f->etat }}</td>
                                <td>{{ $f->colis()->count() }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-3 text-center">
                                    Aucun sac créé depuis votre bureau.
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
