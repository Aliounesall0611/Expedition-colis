@extends('layouts.agent')

@section('title', 'Calculer un tarif')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Calculer un tarif</h1>

    @if(session('error'))
        <div class="alert alert-danger mt-3">{{ session('error') }}</div>
    @endif

    @if(! $hasBureau)
        <div class="alert alert-warning mt-3">
            Aucun bureau n'est associé à votre compte agent.
        </div>
    @else
        <div class="card mt-3">
            <div class="card-body">
                <form action="{{ route('agent.tarif.calcul') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Bureau d'origine</label>
                        <input type="text" class="form-control" value="{{ $bureauOrigine->nom }}" disabled>
                    </div>

                    <div class="mb-3">
                        <label for="bureau_destinataire_id" class="form-label">Bureau destinataire</label>
                        <select name="bureau_destinataire_id" id="bureau_destinataire_id"
                                class="form-control @error('bureau_destinataire_id') is-invalid @enderror" required>
                            <option value="">-- Sélectionner --</option>
                            @foreach($bureaux as $b)
                                <option value="{{ $b->id }}"
                                    {{ (old('bureau_destinataire_id', $inputs['bureau_destinataire_id'] ?? null) == $b->id) ? 'selected' : '' }}>
                                    {{ $b->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('bureau_destinataire_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="poids" class="form-label">Poids (kg)</label>
                        <input type="number" step="0.01" min="0.01" name="poids" id="poids"
                               class="form-control @error('poids') is-invalid @enderror"
                               value="{{ old('poids', $inputs['poids'] ?? null) }}" required>
                        @error('poids')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="natureColis" class="form-label">Nature du colis</label>
                        <select name="natureColis" id="natureColis"
                                class="form-control @error('natureColis') is-invalid @enderror" required>
                            <option value="COLIS" {{ old('natureColis', $inputs['natureColis'] ?? '') === 'COLIS' ? 'selected' : '' }}>Colis</option>
                            <option value="COURIER" {{ old('natureColis', $inputs['natureColis'] ?? '') === 'COURIER' ? 'selected' : '' }}>Courrier</option>
                        </select>
                        @error('natureColis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Calculer
                    </button>
                </form>

                @if(! is_null($montant))
                    <hr>
                    <h5>Résultat</h5>
                    <p>
                        Montant à payer :
                        <strong>{{ number_format($montant, 0, ',', ' ') }} F CFA</strong>
                    </p>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection
