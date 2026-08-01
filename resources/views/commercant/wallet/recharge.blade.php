{{-- resources/views/commercant/wallet/recharge.blade.php --}}

@php
    use Illuminate\Support\Facades\Auth;
@endphp

@extends('commercant.layouts.app')

@section('title', 'Recharger mon Wallet - YONEMAKO')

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
                            <h1 class="h3 mb-1 fw-bold">Recharger mon Wallet</h1>
                            <p class="mb-0 opacity-75">
                                <i class="fas fa-info-circle me-1"></i>
                                Ajoutez des fonds à votre portefeuille pour expédier vos colis
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <div class="rounded-circle p-4 d-inline-block" style="background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-wallet fa-3x" style="color: #ffd078;"></i>
                        </div>
                        <h5 class="mt-3">Solde actuel</h5>
                        <h2 class="fw-bold" style="color: #b8860b;">
                            {{ number_format(Auth::user()->entreprise->wallet_balance, 0, ',', ' ') }} FCFA
                        </h2>
                    </div>

                    <form method="POST" action="{{ route('commercant.wallet.recharge') }}">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-semibold" style="color: #b8860b;">
                                <i class="fas fa-money-bill-wave me-2" style="color: #ffd078;"></i>
                                Montant à recharger
                            </label>
                            <div class="row g-2">
                                <div class="col-12">
                                    <div class="btn-group w-100" role="group">
                                        <button type="button" class="btn btn-outline-primary montant-preset" data-montant="5000" style="border-color: #ffd078; color: #b8860b;">
                                            5 000 FCFA
                                        </button>
                                        <button type="button" class="btn btn-outline-primary montant-preset" data-montant="10000" style="border-color: #ffd078; color: #b8860b;">
                                            10 000 FCFA
                                        </button>
                                        <button type="button" class="btn btn-outline-primary montant-preset" data-montant="25000" style="border-color: #ffd078; color: #b8860b;">
                                            25 000 FCFA
                                        </button>
                                        <button type="button" class="btn btn-outline-primary montant-preset" data-montant="50000" style="border-color: #ffd078; color: #b8860b;">
                                            50 000 FCFA
                                        </button>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="input-group">
                                        <span class="input-group-text" style="background: #ffd078; color: #2c1a0a;">
                                            <i class="fas fa-coins"></i>
                                        </span>
                                        <input type="number" class="form-control @error('montant') is-invalid @enderror"
                                               id="montant" name="montant" placeholder="Montant personnalisé"
                                               min="1000" max="1000000" step="1000" required>
                                        <span class="input-group-text" style="background: #ffd078; color: #2c1a0a;">
                                            FCFA
                                        </span>
                                    </div>
                                    @error('montant')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1" style="color: #ffd078;"></i>
                                Montant minimum : 1 000 FCFA | Maximum : 1 000 000 FCFA
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold" style="color: #b8860b;">
                                <i class="fas fa-credit-card me-2" style="color: #ffd078;"></i>
                                Moyen de paiement
                            </label>
                            <div class="d-flex gap-3 flex-wrap">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="moyen_paiement" id="orange_money" value="ORANGE_MONEY" checked>
                                    <label class="form-check-label" for="orange_money">
                                        <i class="fas fa-mobile-alt me-1" style="color: #ff9f00;"></i>
                                        Orange Money
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="moyen_paiement" id="wave" value="WAVE">
                                    <label class="form-check-label" for="wave">
                                        <i class="fas fa-mobile-alt me-1" style="color: #17a2b8;"></i>
                                        Wave
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="moyen_paiement" id="virement" value="VIREMENT">
                                    <label class="form-check-label" for="virement">
                                        <i class="fas fa-university me-1" style="color: #6f42c1;"></i>
                                        Virement bancaire
                                    </label>
                                </div>
                            </div>
                            @error('moyen_paiement')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4" id="numero_div">
                            <label class="form-label fw-semibold" style="color: #b8860b;">
                                <i class="fas fa-phone me-2" style="color: #ffd078;"></i>
                                Numéro de téléphone
                            </label>
                            <div class="input-group">
                                <span class="input-group-text" style="background: #ffd078; color: #2c1a0a;">
                                    +221
                                </span>
                                <input type="text" class="form-control @error('numero') is-invalid @enderror"
                                       id="numero" name="numero" placeholder="77 123 45 67">
                            </div>
                            @error('numero')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1" style="color: #ffd078;"></i>
                                Numéro utilisé pour le paiement (Orange Money ou Wave)
                            </div>
                        </div>

                        <div class="alert alert-info border-0" style="background: #fff8f0; border-left: 4px solid #ffd078 !important;">
                            <i class="fas fa-shield-alt me-2" style="color: #ffd078;"></i>
                            <strong>Paiement sécurisé :</strong> Vous recevrez une demande de paiement sur votre téléphone.
                        </div>

                        <button type="submit" class="btn btn-primary w-100" style="background: #ffd078; border: none; color: #2c1a0a;">
                            <i class="fas fa-check-circle me-2"></i>
                            Recharger maintenant
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Présélection des montants
        $('.montant-preset').on('click', function() {
            const montant = $(this).data('montant');
            $('#montant').val(montant);

            // Effet visuel
            $('.montant-preset').removeClass('active');
            $(this).addClass('active');
            $(this).css('background', '#ffd078');
            $(this).css('color', '#2c1a0a');
            $(this).css('border-color', '#ffd078');

            $('.montant-preset').not(this).css('background', 'transparent');
            $('.montant-preset').not(this).css('color', '#b8860b');
            $('.montant-preset').not(this).css('border-color', '#ffd078');
        });

        // Afficher/masquer le numéro selon le moyen de paiement
        $('input[name="moyen_paiement"]').on('change', function() {
            if ($(this).val() === 'VIREMENT') {
                $('#numero_div').hide();
                $('#numero').prop('required', false);
            } else {
                $('#numero_div').show();
                $('#numero').prop('required', true);
            }
        });

        // Déclencher au chargement
        $('input[name="moyen_paiement"]:checked').trigger('change');
    });
</script>
@endpush
