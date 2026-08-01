{{-- resources/views/commercant/colis/create.blade.php --}}
@extends('commercant.layouts.app')

@section('title', 'Nouveau colis - YONEMAKO')

@section('content')
<div class="container-fluid px-0">

    {{-- En-tête --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                            <i class="fas fa-plus-circle fa-2x text-white"></i>
                        </div>
                        <div class="text-white">
                            <h1 class="h3 mb-1 fw-bold">Nouveau colis</h1>
                            <p class="mb-0 opacity-75">
                                <i class="fas fa-info-circle me-1"></i>
                                Remplissez les informations pour expédier un colis
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Formulaire --}}
    <div class="card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('commercant.colis.store') }}">
                @csrf

                <div class="row g-4">
                    {{-- Destinataire --}}
                    <div class="col-12">
                        <h6 class="text-uppercase text-muted small mb-3">
                            <i class="fas fa-user me-2" style="color: #ffd078;"></i>
                            Informations du destinataire
                        </h6>
                    </div>

                    <div class="col-md-4">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('destinataire_nom') is-invalid @enderror"
                                   id="destinataire_nom" name="destinataire_nom"
                                   placeholder="Nom" value="{{ old('destinataire_nom') }}" required>
                            <label for="destinataire_nom">Nom</label>
                            @error('destinataire_nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('destinataire_prenom') is-invalid @enderror"
                                   id="destinataire_prenom" name="destinataire_prenom"
                                   placeholder="Prénom" value="{{ old('destinataire_prenom') }}" required>
                            <label for="destinataire_prenom">Prénom</label>
                            @error('destinataire_prenom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-floating">
                            <input type="tel" class="form-control @error('destinataire_telephone') is-invalid @enderror"
                                   id="destinataire_telephone" name="destinataire_telephone"
                                   placeholder="Téléphone" value="{{ old('destinataire_telephone') }}" required>
                            <label for="destinataire_telephone">Téléphone</label>
                            @error('destinataire_telephone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Détails du colis --}}
                    <div class="col-12 mt-3">
                        <h6 class="text-uppercase text-muted small mb-3">
                            <i class="fas fa-box me-2" style="color: #ffd078;"></i>
                            Détails du colis
                        </h6>
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating">
                            <textarea class="form-control @error('contenu') is-invalid @enderror"
                                      id="contenu" name="contenu" placeholder="Contenu"
                                      style="height: 80px;" required>{{ old('contenu') }}</textarea>
                            <label for="contenu">Contenu</label>
                            @error('contenu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-floating">
                            <input type="number" step="0.1" class="form-control @error('poids') is-invalid @enderror"
                                   id="poids" name="poids" placeholder="Poids"
                                   value="{{ old('poids') }}" required>
                            <label for="poids">Poids (kg)</label>
                            @error('poids')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-floating">
                            <select class="form-select @error('bureau_destinataire_id') is-invalid @enderror"
                                    id="bureau_destinataire_id" name="bureau_destinataire_id" required>
                                <option value="">Choisir...</option>
                                @foreach($bureaux as $bureau)
                                    <option value="{{ $bureau->id }}" {{ old('bureau_destinataire_id') == $bureau->id ? 'selected' : '' }}>
                                        {{ $bureau->nom }}
                                    </option>
                                @endforeach
                            </select>
                            <label for="bureau_destinataire_id">Bureau destinataire</label>
                            @error('bureau_destinataire_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Options de livraison --}}
                    <div class="col-12 mt-3">
                        <h6 class="text-uppercase text-muted small mb-3">
                            <i class="fas fa-truck me-2" style="color: #ffd078;"></i>
                            Options de livraison
                        </h6>
                    </div>

                    <div class="col-md-4">
                        <div class="form-floating">
                            <select class="form-select @error('modeRetrait') is-invalid @enderror"
                                    id="modeRetrait" name="modeRetrait" required>
                                <option value="BUREAU" {{ old('modeRetrait') == 'BUREAU' ? 'selected' : '' }}>
                                    Retrait au bureau
                                </option>
                                <option value="DOMICILE" {{ old('modeRetrait') == 'DOMICILE' ? 'selected' : '' }}>
                                    Livraison à domicile
                                </option>
                            </select>
                            <label for="modeRetrait">Mode de retrait</label>
                            @error('modeRetrait')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4" id="adresse_div">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('adresse_livraison') is-invalid @enderror"
                                   id="adresse_livraison" name="adresse_livraison"
                                   placeholder="Adresse de livraison" value="{{ old('adresse_livraison') }}">
                            <label for="adresse_livraison">Adresse de livraison</label>
                            @error('adresse_livraison')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4" id="repere_div">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('repere_livraison') is-invalid @enderror"
                                   id="repere_livraison" name="repere_livraison"
                                   placeholder="Point de repère" value="{{ old('repere_livraison') }}">
                            <label for="repere_livraison">Point de repère (optionnel)</label>
                            @error('repere_livraison')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-floating">
                            <select class="form-select @error('modePaiement') is-invalid @enderror"
                                    id="modePaiement" name="modePaiement" required>
                                <option value="A_LENVOI" {{ old('modePaiement') == 'A_LENVOI' ? 'selected' : '' }}>
                                    Paiement à l'envoi
                                </option>
                                <option value="RECEPTION" {{ old('modePaiement') == 'RECEPTION' ? 'selected' : '' }}>
                                    Paiement à la réception
                                </option>
                            </select>
                            <label for="modePaiement">Mode de paiement</label>
                            @error('modePaiement')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Boutons --}}
                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary px-4" style="background: #ffd078; border: none; color: #2c1a0a;">
                            <i class="fas fa-paper-plane me-2"></i>
                            Expédier le colis
                        </button>
                        <a href="{{ route('commercant.colis.index') }}" class="btn btn-outline-secondary ms-2">
                            <i class="fas fa-times me-2"></i>
                            Annuler
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Afficher/masquer les champs de livraison à domicile
        $('#modeRetrait').on('change', function() {
            if ($(this).val() === 'DOMICILE') {
                $('#adresse_div, #repere_div').show();
                $('#adresse_livraison, #repere_livraison').prop('required', true);
            } else {
                $('#adresse_div, #repere_div').hide();
                $('#adresse_livraison, #repere_livraison').prop('required', false);
            }
        });

        // Déclencher au chargement
        $('#modeRetrait').trigger('change');
    });
</script>
@endpush
