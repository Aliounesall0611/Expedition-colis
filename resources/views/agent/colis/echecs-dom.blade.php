@extends('layouts.agent')

@section('title', 'Colis en échec de livraison domicile')

@section('content')
<div class="px-4 container-fluid">
    <h1 class="mt-4">Colis en échec de livraison à domicile</h1>

    @if(session('success'))
        <div class="mt-3 alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="mt-3 alert alert-danger">{{ session('error') }}</div>
    @endif

    @if(! $hasBureau)
        <div class="mt-3 alert alert-warning">
            Aucun bureau n'est associé à votre compte agent.
        </div>
    @elseif($colis->isEmpty())
        <div class="mt-3 alert alert-info">
            Aucun colis en échec de livraison domicile pour le moment.
        </div>
    @else
        <table class="table mt-3 table-striped">
            <thead>
                <tr>
                    <th>Référence</th>
                    <th>Client</th>
                    <th>Téléphone</th>
                    <th>Motif d'échec</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($colis as $c)
                    @php $livraison = $c->livraisonDomicile; @endphp
                    <tr>
                        <td>{{ $c->reference }}</td>
                        <td>{{ $c->destinataire_prenom }} {{ $c->destinataire_nom }}</td>
                        <td>{{ $c->destinataire_telephone }}</td>
                        <td>{{ $livraison?->motifEchec ?? '-' }}</td>
                        <td class="d-flex">

                            {{-- Reprogrammer livraison (ouvre un modal) --}}
                            <button type="button" class="btn btn-sm btn-success me-1"
                                    data-bs-toggle="modal" data-bs-target="#reprogModal{{ $c->id }}">
                                Reprogrammer livraison
                            </button>

                            {{-- Mettre en retrait bureau --}}
                            <form action="{{ route('agent.colis.marquer_pret_retrait', $c) }}" method="POST" class="me-1">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-primary">
                                    Prêt retrait bureau
                                </button>
                            </form>

                            {{-- Retour origine --}}
                            <form action="{{ route('agent.colis.marquer_retour_origine', $c) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-warning">
                                    Retour origine
                                </button>
                            </form>
                        </td>
                    </tr>

                    {{-- Modal reprogrammation --}}
                    <div class="modal fade" id="reprogModal{{ $c->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <form action="{{ route('agent.colis.reprogrammer_livraison', $c) }}" method="POST">
                                    @csrf
                                    <div class="modal-header">
                                        <h5 class="modal-title">Reprogrammer livraison - {{ $c->reference }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">

                                        <div class="mb-3">
                                            <label class="form-label">Adresse</label>
                                            <input type="text" name="adresse" class="form-control" required
                                                   value="{{ old('adresse', $livraison->adresse ?? '') }}">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Repère</label>
                                            <input type="text" name="repere" class="form-control"
                                                   value="{{ old('repere', $livraison->repere ?? '') }}">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Téléphone client</label>
                                            <input type="text" name="telephoneClient" class="form-control" required
                                                   value="{{ old('telephoneClient', $c->destinataire_telephone) }}">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Numéro d'identification (pièce)</label>
                                            <input type="number" name="numId" class="form-control" required
                                                   value="{{ old('numId', $livraison->numId ?? '') }}">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Date de livraison prévue</label>
                                            <input type="date" name="date" class="form-control" required
                                                   value="{{ old('date', now()->toDateString()) }}">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Livreur</label>
                                            <select name="livreur_id" class="form-select" required>
                                                <option value="">-- Sélectionner --</option>
                                                @foreach($livreurs as $livreur)
                                                    <option value="{{ $livreur->id }}">
                                                        {{ $livreur->user->prenom ?? '' }} {{ $livreur->user->nom ?? '' }}
                                                        ({{ $livreur->zone_couvert }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Véhicule</label>
                                            <select name="vehicule_id" class="form-select" required>
                                                <option value="">-- Sélectionner --</option>
                                                @foreach($vehicules as $vehicule)
                                                    <option value="{{ $vehicule->id }}">
                                                        {{ $vehicule->immatriculation }} ({{ $vehicule->typeVehicule }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                            Annuler
                                        </button>
                                        <button type="submit" class="btn btn-success">
                                            Valider la reprogrammation
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
