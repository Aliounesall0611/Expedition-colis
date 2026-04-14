@extends('layouts.agent')

@section('title', 'Mes colis')

@section('content')
<div class="px-4 container-fluid">
    <h1 class="mt-4">Colis enregistrés</h1>

    @if(! $hasBureau)
        <div class="mt-3 alert alert-warning">
            Aucun bureau n'est associé à votre compte agent.
        </div>
    @elseif($colis->isEmpty())
        <div class="mt-3 alert alert-info">
            Vous n'avez encore enregistré aucun colis.
        </div>
    @else
        <table class="table mt-3 table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Référence</th>
                    <th>Contenu</th>
                    <th>Poids</th>
                    <th>Montant</th>
                    <th>Date création</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($colis as $c)
                    <tr>
                        <td>{{ $c->id }}</td>
                        <td>{{ $c->reference }}</td>
                        <td>{{ $c->contenu }}</td>
                        <td>{{ $c->poids }} kg</td>
                        <td>{{ number_format($c->montant, 0, ',', ' ') }} F CFA</td>
                        <td>{{ $c->dateCreation }}</td>
                        <td>
                            <a href="{{ route('agent.colis.show', $c) }}" class="btn btn-sm btn-primary">
                                Détails
                            </a>

                            @if($c->statuCourant === 'ENREGISTRE')
                             <a href="{{ route('agent.colis.edit', $c) }}" class="btn btn-sm btn-outline-secondary">Modifier</a>

                             <form action="{{ route('agent.colis.destroy', $c) }}" method="POST" class="d-inline"
                               onsubmit="return confirm('Supprimer ce colis ?');">
                                  @csrf
                                   @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $colis->links() }}
    @endif
</div>
@endsection
