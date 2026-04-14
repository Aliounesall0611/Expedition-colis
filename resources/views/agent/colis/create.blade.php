@extends('layouts.agent')

@section('title', 'Enregistrer une expédition')

@section('content')
<div class="px-4 container-fluid">
    <h1 class="mt-4">Enregistrer une expédition (création d'un colis)</h1>

    @if (session('success'))
        <div class="mt-3 alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="mt-3 alert alert-danger">{{ session('error') }}</div>
    @endif

    @if (session('info'))
        <div class="mt-3 alert alert-info">{{ session('info') }}</div>
    @endif

    @if ($errors->any())
        <div class="mt-3 alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (! $hasBureau)
        <div class="mt-3 alert alert-warning">
            Aucun bureau n'est associé à votre compte agent. Vous ne pouvez pas enregistrer de colis.
        </div>
    @else
        <div class="mt-3 mb-4 card">
            <div class="card-body">
                <form action="{{ route('agent.colis.store') }}" method="POST" id="form-colis">
                    @csrf

                    {{-- Bureau d'origine (agent) --}}
                    <div class="mb-3">
                        <label class="form-label">Bureau d'origine</label>
                        <input type="text" class="form-control"
                               value="{{ $bureauOrigine->nom }}"
                               disabled>
                    </div>

                    {{-- Bureau destinataire --}}
                    <div class="mb-3">
                        <label class="form-label">Bureau destinataire</label>
                        <select name="bureau_destinataire_id" id="bureau_destinataire_id"
                                class="form-select" required>
                            <option value="">-- Sélectionner un bureau destinataire --</option>
                            @foreach ($bureaux as $bureau)
                                <option value="{{ $bureau->id }}"
                                    {{ old('bureau_destinataire_id') == $bureau->id ? 'selected' : '' }}>
                                    {{ $bureau->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Contenu --}}
                    <div class="mb-3">
                        <label class="form-label">Contenu</label>
                        <input type="text" name="contenu" class="form-control"
                               value="{{ old('contenu') }}" required>
                    </div>

                    {{-- Destinataire : prénom --}}
                    <div class="mb-3">
                        <label class="form-label">Prénom du destinataire</label>
                        <input type="text" name="destinataire_prenom" class="form-control"
                               value="{{ old('destinataire_prenom') }}" required>
                    </div>

                    {{-- Destinataire : nom --}}
                    <div class="mb-3">
                        <label class="form-label">Nom du destinataire</label>
                        <input type="text" name="destinataire_nom" class="form-control"
                               value="{{ old('destinataire_nom') }}" required>
                    </div>

                    {{-- Destinataire : téléphone --}}
                    <div class="mb-3">
                        <label class="form-label">Numéro de téléphone du destinataire</label>
                        <input type="text" name="destinataire_telephone" class="form-control"
                               value="{{ old('destinataire_telephone') }}" required>
                    </div>

                    {{-- Poids --}}
                    <div class="mb-3">
                        <label class="form-label">Poids (kg)</label>
                        <input type="number" step="0.01" name="poids" id="poids"
                               class="form-control"
                               value="{{ old('poids') }}" required>
                    </div>

                    {{-- Nature du colis --}}
                    <div class="mb-3">
                        <label class="form-label">Nature du colis</label>
                        <select name="natureColis" id="natureColis" class="form-select" required>
                            <option value="">-- Sélectionner --</option>
                            <option value="COLIS" {{ old('natureColis') == 'COLIS' ? 'selected' : '' }}>Colis</option>
                            <option value="COURIER" {{ old('natureColis') == 'COURIER' ? 'selected' : '' }}>Courrier</option>
                        </select>
                    </div>

                    {{-- Montant à payer (calculé côté Laravel) --}}
                    <div class="mb-3">
                        <label class="form-label">Montant à payer (F CFA)</label>

                        {{-- Champ caché envoyé au contrôleur --}}
                        <input type="hidden" name="montant" value="{{ old('montant') }}">

                        {{-- Champ affiché en lecture seule --}}
                        <input type="text" id="montant_affiche" class="form-control"
                               value="{{ old('montant') }}"
                               readonly>
                    </div>

                    {{-- Mode de retrait --}}
                    <div class="mb-3">
                        <label class="form-label">Mode de retrait</label>
                        <select name="modeRetrait" class="form-select" required>
                            <option value="">-- Sélectionner --</option>
                            <option value="BUREAU" {{ old('modeRetrait') == 'BUREAU' ? 'selected' : '' }}>
                                Retrait au bureau
                            </option>
                            <option value="DOMICILE" {{ old('modeRetrait') == 'DOMICILE' ? 'selected' : '' }}>
                                Livraison à domicile
                            </option>
                        </select>
                    </div>

                    {{-- Mode de paiement --}}
                    <div class="mb-3">
                        <label class="form-label">Mode de paiement</label>
                        <select name="modePaiement" class="form-select" required>
                            <option value="">-- Sélectionner --</option>
                            <option value="A_LENVOI" {{ old('modePaiement') == 'A_LENVOI' ? 'selected' : '' }}>
                                À l'envoi
                            </option>
                            <option value="RECEPTION" {{ old('modePaiement') == 'RECEPTION' ? 'selected' : '' }}>
                                À la réception
                            </option>
                        </select>
                    </div>

                    <div class="gap-2 d-flex">
                        <button type="submit" name="action" value="calculer" class="btn btn-secondary">
                            Calculer le montant
                        </button>

                        <button type="submit" name="action" value="valider" class="btn btn-primary">
                            Enregistrer le colis
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
