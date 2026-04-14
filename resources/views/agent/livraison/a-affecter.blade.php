@extends('layouts.agent')

@section('content')
<div class="container">
    <h1>Livraisons à affecter</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($livraisons->isEmpty())
        <p>Aucune livraison en attente d’affectation.</p>
    @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Réf colis</th>
                    <th>Tél. client</th>
                    <th>Adresse</th>
                    <th>Date</th>
                    <th>Livreur</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($livraisons as $livraison)
                    @php $colis = $livraison->colis; @endphp
                    <tr>
                        <td>{{ $livraison->id }}</td>
                        <td>{{ $colis->reference ?? '-' }}</td>
                        <td>{{ $livraison->telephoneClient ?? '-' }}</td>
                        <td>{{ $livraison->adresse ?? '-' }}</td>
                        <td>{{ $livraison->date }}</td>

                        <td>
                            <form action="{{ route('agent.livraisons.affecter', $livraison) }}" method="POST" class="d-flex">
                                @csrf
                                <select name="livreur_id" class="form-select me-2" required>
                                    <option value="">-- Choisir un livreur --</option>
                                    @foreach($livreurs as $livreur)
                                        <option value="{{ $livreur->id }}">
                                            {{ $livreur->user->prenom }} {{ $livreur->user->nom }} ({{ $livreur->zone_couvert }})
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm">
                                    Assigner
                                </button>
                            </form>
                            @error('livreur_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </td>

                        <td>
                            {{-- autre action éventuelle (voir détails, annuler, etc.) --}}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
