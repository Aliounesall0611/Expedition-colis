{{-- resources/views/directeur/abonnements/create.blade.php --}}
@extends('layouts.directeur')

@section('title', 'Créer un abonnement')

@section('content')
<div class="container-fluid px-4 py-4">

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
                            <h1 class="h3 mb-1 fw-bold">Créer un abonnement</h1>
                            <p class="mb-0 opacity-75">
                                <i class="fas fa-info-circle me-1"></i>
                                Attribuez un abonnement Premium à un commerçant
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
            <form method="POST" action="{{ route('directeur.abonnements.store') }}">
                @csrf

                <div class="row g-4">
                    {{-- Sélection du commerçant --}}
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select class="form-select @error('entreprise_id') is-invalid @enderror"
                                    id="entreprise_id" name="entreprise_id" required>
                                <option value="">-- Sélectionnez un commerçant --</option>
                                @foreach($entreprises as $entreprise)
                                    <option value="{{ $entreprise->id }}"
                                            data-statut="{{ $entreprise->statut_compte }}"
                                            {{ old('entreprise_id') == $entreprise->id ? 'selected' : '' }}>
                                        {{ $entreprise->nom_commercial }}
                                        ({{ $entreprise->gerant->prenom }} {{ $entreprise->gerant->nom }})
                                        @if($entreprise->statut_compte === 'premium_actif')
                                            - ⭐ Premium
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            <label for="entreprise_id">Commerçant</label>
                            @error('entreprise_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div id="entrepriseInfo" class="mt-2" style="display: none;">
                            <div class="alert alert-info" style="background: #fff8f0; border-left: 4px solid #ffd078;">
                                <i class="fas fa-info-circle me-2" style="color: #ffd078;"></i>
                                <span id="infoMessage"></span>
                            </div>
                        </div>
                    </div>

                    {{-- Forfait --}}
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select class="form-select @error('forfait') is-invalid @enderror"
                                    id="forfait" name="forfait" required>
                                <option value="standard" {{ old('forfait') == 'standard' ? 'selected' : '' }}>
                                    Standard - 15 000 FCFA/mois
                                </option>
                                <option value="business" {{ old('forfait') == 'business' ? 'selected' : '' }}>
                                    Business - 35 000 FCFA/mois
                                </option>
                                <option value="enterprise" {{ old('forfait') == 'enterprise' ? 'selected' : '' }}>
                                    Enterprise - 75 000 FCFA/mois
                                </option>
                            </select>
                            <label for="forfait">Forfait</label>
                            @error('forfait')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Période --}}
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select class="form-select @error('type') is-invalid @enderror"
                                    id="type" name="type" required>
                                <option value="mensuel" {{ old('type') == 'mensuel' ? 'selected' : '' }}>
                                    Mensuel - 1 mois
                                </option>
                                <option value="trimestriel" {{ old('type') == 'trimestriel' ? 'selected' : '' }}>
                                    Trimestriel - 3 mois (Économie 10%)
                                </option>
                                <option value="semestriel" {{ old('type') == 'semestriel' ? 'selected' : '' }}>
                                    Semestriel - 6 mois (Économie 15%)
                                </option>
                                <option value="annuel" {{ old('type') == 'annuel' ? 'selected' : '' }}>
                                    Annuel - 12 mois (Économie 20%)
                                </option>
                            </select>
                            <label for="type">Période</label>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Date de début --}}
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="date" class="form-control @error('date_debut') is-invalid @enderror"
                                   id="date_debut" name="date_debut"
                                   value="{{ old('date_debut', now()->format('Y-m-d')) }}" required>
                            <label for="date_debut">Date de début</label>
                            @error('date_debut')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Résumé du prix --}}
                    <div class="col-12">
                        <div class="card" style="background: #fff8f0; border: 1px solid #ffd078;">
                            <div class="card-body">
                                <h6 class="text-uppercase mb-3" style="color: #b8860b;">
                                    <i class="fas fa-receipt me-2" style="color: #ffd078;"></i>
                                    Résumé du prix
                                </h6>
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <small class="text-muted">Prix HT</small>
                                        <p class="fw-bold mb-0" id="prixHT">0 FCFA</p>
                                    </div>
                                    <div class="col-md-3">
                                        <small class="text-muted">TVA (18%)</small>
                                        <p class="fw-bold mb-0" id="prixTVA">0 FCFA</p>
                                    </div>
                                    <div class="col-md-3">
                                        <small class="text-muted">Prix TTC</small>
                                        <p class="fw-bold mb-0" style="color: #b8860b;" id="prixTTC">0 FCFA</p>
                                    </div>
                                    <div class="col-md-3">
                                        <small class="text-muted">Économie réalisée</small>
                                        <p class="fw-bold mb-0 text-success" id="economie">0 FCFA</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Mode de paiement --}}
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select class="form-select @error('moyen_paiement') is-invalid @enderror"
                                    id="moyen_paiement" name="moyen_paiement" required>
                                <option value="wallet" {{ old('moyen_paiement') == 'wallet' ? 'selected' : '' }}>
                                    Wallet du commerçant
                                </option>
                                <option value="orange_money" {{ old('moyen_paiement') == 'orange_money' ? 'selected' : '' }}>
                                    Orange Money
                                </option>
                                <option value="wave" {{ old('moyen_paiement') == 'wave' ? 'selected' : '' }}>
                                    Wave
                                </option>
                                <option value="virement" {{ old('moyen_paiement') == 'virement' ? 'selected' : '' }}>
                                    Virement bancaire
                                </option>
                            </select>
                            <label for="moyen_paiement">Moyen de paiement</label>
                            @error('moyen_paiement')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Statut --}}
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select class="form-select @error('statut_paiement') is-invalid @enderror"
                                    id="statut_paiement" name="statut_paiement" required>
                                <option value="paye" {{ old('statut_paiement') == 'paye' ? 'selected' : '' }}>
                                    Payé
                                </option>
                                <option value="en_attente" {{ old('statut_paiement') == 'en_attente' ? 'selected' : '' }}>
                                    En attente
                                </option>
                            </select>
                            <label for="statut_paiement">Statut du paiement</label>
                            @error('statut_paiement')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Boutons --}}
                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary px-4" style="background: #ffd078; border: none; color: #2c1a0a;">
                            <i class="fas fa-save me-2"></i>
                            Créer l'abonnement
                        </button>
                        <a href="{{ route('directeur.abonnements.index') }}" class="btn btn-outline-secondary ms-2">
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
    // Tarifs par forfait
    const tarifs = {
        'standard': { mensuel: 15000, trimestriel: 42000, semestriel: 78000, annuel: 150000 },
        'business': { mensuel: 35000, trimestriel: 95000, semestriel: 175000, annuel: 350000 },
        'enterprise': { mensuel: 75000, trimestriel: 195000, semestriel: 360000, annuel: 750000 }
    };

    // Économies par période
    const economies = {
        'mensuel': 0,
        'trimestriel': 10,
        'semestriel': 15,
        'annuel': 20
    };

    function updatePrix() {
        const forfait = $('#forfait').val();
        const type = $('#type').val();

        if (!forfait || !type) return;

        const prixBase = tarifs[forfait]['mensuel'];
        const prixTotal = tarifs[forfait][type];
        const tva = Math.round(prixTotal * 0.18);
        const prixTTC = prixTotal + tva;
        const economie = Math.round((prixBase * getDureeEnMois(type)) - prixTotal);

        $('#prixHT').text(prixTotal.toLocaleString() + ' FCFA');
        $('#prixTVA').text(tva.toLocaleString() + ' FCFA');
        $('#prixTTC').text(prixTTC.toLocaleString() + ' FCFA');
        $('#economie').text(economie.toLocaleString() + ' FCFA');
    }

    function getDureeEnMois(type) {
        const durees = {
            'mensuel': 1,
            'trimestriel': 3,
            'semestriel': 6,
            'annuel': 12
        };
        return durees[type] || 1;
    }

    // Mettre à jour le prix lors du changement
    $('#forfait, #type').on('change', updatePrix);

    // Prix initial
    updatePrix();

    // Informations sur l'entreprise sélectionnée
    $('#entreprise_id').on('change', function() {
        const selected = $(this).find('option:selected');
        const statut = selected.data('statut');
        const infoDiv = $('#entrepriseInfo');
        const infoMessage = $('#infoMessage');

        if (statut === 'premium_actif') {
            infoDiv.show();
            infoMessage.html(
                '<strong>⚠️ Attention :</strong> Cette entreprise a déjà un abonnement Premium actif. ' +
                'La création d\'un nouvel abonnement remplacera l\'ancien.'
            );
            infoDiv.find('.alert').removeClass('alert-info').addClass('alert-warning');
        } else {
            infoDiv.hide();
        }
    });
});
</script>
@endpush
