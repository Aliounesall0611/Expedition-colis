{{-- resources/views/commercant/abonnement/offres.blade.php --}}

@php
    use Illuminate\Support\Facades\Auth;
@endphp

@extends('commercant.layouts.app')

@section('title', 'Abonnement Premium - YONEMAKO')

@section('content')
<div class="container-fluid px-0">

    {{-- En-tête --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                            <i class="fas fa-crown fa-2x text-white"></i>
                        </div>
                        <div class="text-white">
                            <h1 class="h3 mb-1 fw-bold">Offres Premium</h1>
                            <p class="mb-0 opacity-75">
                                <i class="fas fa-star me-1"></i>
                                {{ Auth::user()->entreprise->statut_compte === 'premium_actif' ? 'Vous êtes déjà Premium !' : 'Passez à la vitesse supérieure' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Statut actuel --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div>
                            <span class="text-muted small">Votre statut actuel</span>
                            <h5 class="mb-0">
                                @if(Auth::user()->entreprise->statut_compte === 'premium_actif')
                                    <span class="badge bg-success" style="font-size: 1rem;">
                                        <i class="fas fa-crown me-1"></i> Premium Actif
                                    </span>
                                    <small class="text-muted ms-2">
                                        Expire le {{ Auth::user()->entreprise->premium_expire_at->format('d/m/Y') }}
                                    </small>
                                @elseif(Auth::user()->entreprise->statut_compte === 'premium_essai')
                                    <span class="badge bg-warning" style="font-size: 1rem;">
                                        <i class="fas fa-clock me-1"></i> Période d'essai
                                    </span>
                                @else
                                    <span class="badge bg-secondary" style="font-size: 1rem;">
                                        <i class="fas fa-user me-1"></i> Compte gratuit
                                    </span>
                                @endif
                            </h5>
                        </div>
                        <div>
                            <span class="text-muted small">Solde wallet</span>
                            <h5 class="mb-0" style="color: #b8860b;">
                                {{ number_format(Auth::user()->entreprise->wallet_balance, 0, ',', ' ') }} FCFA
                            </h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Offres --}}
    <div class="row g-4">
        @foreach($offres as $offre)
            <div class="col-md-4">
                <div class="card h-100 {{ $offre['nom'] === 'Business' ? 'border-2' : '' }}" style="{{ $offre['nom'] === 'Business' ? 'border-color: #ffd078;' : '' }}">
                    @if($offre['nom'] === 'Business')
                        <div class="card-header text-center py-2" style="background: #ffd078; color: #2c1a0a;">
                            <i class="fas fa-star me-1"></i> Le plus populaire
                        </div>
                    @endif
                    <div class="card-body p-4 text-center">
                        <h5 class="fw-bold">{{ $offre['nom'] }}</h5>
                        <div class="my-3">
                            <span class="display-5 fw-bold" style="color: #b8860b;">
                                {{ number_format($offre['prix'], 0, ',', ' ') }}
                            </span>
                            <span class="text-muted">FCFA/mois</span>
                        </div>
                        <ul class="list-unstyled text-start">
                            @foreach($offre['features'] as $feature)
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    {{ $feature }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="card-footer bg-white border-0 pb-4">
                        @if(Auth::user()->entreprise->statut_compte === 'premium_actif')
                            <button class="btn btn-secondary w-100" disabled>
                                <i class="fas fa-check me-2"></i> Déjà actif
                            </button>
                        @else
                            <button class="btn btn-primary w-100 souscrire-btn"
                                    data-forfait="{{ strtolower($offre['nom']) }}"
                                    style="background: #ffd078; border: none; color: #2c1a0a;">
                                <i class="fas fa-crown me-2"></i> Souscrire
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Modal de souscription --}}
    <div class="modal fade" id="souscriptionModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header" style="background: #ffd078;">
                    <h5 class="modal-title fw-bold" style="color: #2c1a0a;">
                        <i class="fas fa-crown me-2"></i> Souscription Premium
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="souscriptionForm" method="POST" action="{{ route('commercant.abonnement.souscrire') }}">
                        @csrf
                        <input type="hidden" name="forfait" id="forfait">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Forfait sélectionné</label>
                            <p class="fw-bold" id="forfaitLabel" style="color: #b8860b;"></p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Période d'abonnement</label>
                            <select name="periode" id="periode" class="form-select" required>
                                <option value="mensuel">Mensuel</option>
                                <option value="trimestriel">Trimestriel (économie 10%)</option>
                                <option value="annuel">Annuel (économie 20%)</option>
                            </select>
                        </div>

                        <div class="alert alert-info" style="background: #fff8f0; border-left: 4px solid #ffd078;">
                            <i class="fas fa-info-circle me-2" style="color: #ffd078;"></i>
                            Le paiement sera débité de votre wallet.
                            <br>
                            <span class="fw-bold">Solde actuel : {{ number_format(Auth::user()->entreprise->wallet_balance, 0, ',', ' ') }} FCFA</span>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary" id="confirmSouscription" style="background: #ffd078; border: none; color: #2c1a0a;">
                        <i class="fas fa-check me-2"></i> Confirmer la souscription
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Ouvrir le modal de souscription
        $('.souscrire-btn').on('click', function() {
            const forfait = $(this).data('forfait');
            const forfaitLabel = forfait.charAt(0).toUpperCase() + forfait.slice(1);

            $('#forfait').val(forfait);
            $('#forfaitLabel').text(forfaitLabel);

            $('#souscriptionModal').modal('show');
        });

        // Confirmer la souscription
        $('#confirmSouscription').on('click', function() {
            $('#souscriptionForm').submit();
        });
    });
</script>
@endpush
