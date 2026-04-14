@extends('layouts.agent')

@section('title', 'Préparer un sac')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Préparer un sac (feuille de route)</h1>

    @if(session('error'))
        <div class="alert alert-danger mt-2">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif

    <p class="text-muted mt-2">
        Bureau d'origine : {{ $bureauOrigine->nom }} ({{ $bureauOrigine->codeInterne }})
    </p>

    {{-- 1. Choix du bureau destinataire --}}
    <form method="GET" action="{{ route('agent.feuilles.create') }}" class="mb-4">
        <div class="row g-2 align-items-end">
            <div class="col-md-6">
                <label class="form-label">Bureau destinataire</label>
                <select name="bureau_destinataire_id" class="form-select" required>
                    <option value="">-- Sélectionner --</option>
                    @foreach($bureauxDest as $b)
                        <option value="{{ $b->id }}"
                            {{ (int)$bureauDestSelection === $b->id ? 'selected' : '' }}>
                            {{ $b->nom }} ({{ $b->codeInterne }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">
                    Afficher les colis
                </button>
            </div>
        </div>
    </form>

    @if($bureauDestSelection && $colis->isNotEmpty())
        {{-- 2. Liste des colis ENREGISTRE vers ce bureau, avec cases à cocher --}}
        <form method="POST" action="{{ route('agent.feuilles.store') }}">
            @csrf
            <input type="hidden" name="bureau_arrivee_id" value="{{ $bureauDestSelection }}">

            <div class="card">
                <div class="card-header">
                    Colis ENREGISTRE vers ce bureau
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>
                                        <input type="checkbox" id="checkAll">
                                    </th>
                                    <th>Référence</th>
                                    <th>Contenu</th>
                                    <th>Poids</th>
                                    <th>Destinataire</th>
                                    <th>Date création</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($colis as $c)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="colis_ids[]" value="{{ $c->id }}">
                                        </td>
                                        <td>{{ $c->reference }}</td>
                                        <td>{{ $c->contenu }}</td>
                                        <td>{{ $c->poids }} kg</td>
                                        <td>{{ $c->destinataire_prenom }} {{ $c->destinataire_nom }}</td>
                                        <td>{{ $c->dateCreation }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-success mt-3">
                Créer le sac et envoyer ces colis
            </button>
        </form>

        <script>
            document.getElementById('checkAll').addEventListener('change', function (e) {
                document.querySelectorAll('input[name="colis_ids[]"]').forEach(cb => {
                    cb.checked = e.target.checked;
                });
            });
        </script>
    @elseif($bureauDestSelection)
        <div class="alert alert-info">
            Aucun colis ENREGISTRE vers ce bureau.
        </div>
    @endif
</div>
@endsection
