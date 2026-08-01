{{-- resources/views/directeur/abonnements/show.blade.php --}}
@extends('layouts.directeur')

@section('title', 'Détail abonnement - ' . $abonnement->entreprise->nom_commercial)

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                                <i class="fas fa-crown fa-2x text-white"></i>
                            </div>
                            <div class="text-white">
                                <h1 class="h3 mb-1 fw-bold">
                                    Abonnement {{ ucfirst($abonnement->forfait) }}
                                </h1>
                                <p class="mb-0 opacity-75">
                                    <i class="fas fa-building me-1"></i>
                                    {{ $abonnement->entreprise->nom_commercial }}
                                </p>
                            </div>
                        </div>
                        <div>
                            @if($abonnement->statut_paiement === 'paye' && $abonnement->date_fin->isFuture())
                                <span class="badge bg-success px-3 py-2 fs-6">
                                    <i class="fas fa-check-circle me-1"></i> Actif
                                </span>
                            @else
                                <span class="badge bg-danger px-3 py-2 fs-6">
                                    <i class="fas fa-times-circle me-1"></i> Inactif
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Informations --}}
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-info-circle me-2" style="color: #ffd078;"></i>
                        Informations
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <small class="text-muted">Forfait</small>
                            <p class="fw-semibold">{{ ucfirst($abonnement->forfait) }}</p>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Période</small>
                            <p class="fw-semibold text-capitalize">{{ $abonnement->type }}</p>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Montant HT</small>
                            <p class="fw-semibold">{{ number_format($abonnement->montant_ht, 0, ',', ' ') }} FCFA</p>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">TVA ({{ $abonnement->tva }}%)</small>
                            <p class="fw-semibold">{{ number_format($abonnement->montant_ttc - $abonnement->montant_ht, 0, ',', ' ') }} FCFA</p>
                        </div>
                        <div class="col-12">
                            <small class="text-muted">Montant TTC</small>
                            <p class="fw-bold fs-5" style="color: #b8860b;">
                                {{ number_format($abonnement->montant_ttc, 0, ',', ' ') }} FCFA
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Dates --}}
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-calendar-alt me-2" style="color: #ffd078;"></i>
                        Dates
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted">Date de souscription</small>
                        <p class="fw-semibold">{{ $abonnement->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted">Date de début</small>
                        <p class="fw-semibold">{{ $abonnement->date_debut->format('d/m/Y') }}</p>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted">Date de fin</small>
                        <p class="fw-semibold">
                            {{ $abonnement->date_fin->format('d/m/Y') }}
                            @if($abonnement->date_fin->isFuture())
                                <span class="text-success">
                                    ({{ now()->diffInDays($abonnement->date_fin) }} jours restants)
                                </span>
                            @else
                                <span class="text-danger">(Expiré)</span>
                            @endif
                        </p>
                    </div>
                    <div>
                        <small class="text-muted">Durée</small>
                        <p class="fw-semibold">{{ now()->diffInDays($abonnement->date_fin) }} jours</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Paiement --}}
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-credit-card me-2" style="color: #ffd078;"></i>
                        Paiement
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted">Référence de paiement</small>
                        <p class="fw-semibold">{{ $abonnement->reference_paiement ?? 'Non renseignée' }}</p>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted">Moyen de paiement</small>
                        <p class="fw-semibold">
                            @if($abonnement->moyen_paiement === 'wallet')
                                <i class="fas fa-wallet me-1" style="color: #ffd078;"></i> Wallet
                            @elseif($abonnement->moyen_paiement === 'orange_money')
                                <i class="fas fa-mobile-alt me-1" style="color: #ff9f00;"></i> Orange Money
                            @elseif($abonnement->moyen_paiement === 'wave')
                                <i class="fas fa-mobile-alt me-1" style="color: #17a2b8;"></i> Wave
                            @else
                                <i class="fas fa-university me-1"></i> Virement bancaire
                            @endif
                        </p>
                    </div>
                    <div>
                        <small class="text-muted">Statut du paiement</small>
                        <div class="mt-1">
                            @if($abonnement->statut_paiement === 'paye')
                                <span class="badge bg-success">Payé</span>
                            @elseif($abonnement->statut_paiement === 'en_attente')
                                <span class="badge bg-warning">En attente</span>
                            @else
                                <span class="badge bg-danger">Échoué</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-tools me-2" style="color: #ffd078;"></i>
                        Actions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('directeur.abonnements.edit', $abonnement) }}" class="btn btn-primary" style="background: #ffd078; border: none; color: #2c1a0a;">
                            <i class="fas fa-edit me-2"></i>
                            Modifier l'abonnement
                        </a>
                        <a href="{{ route('directeur.commercants.show', $abonnement->entreprise) }}" class="btn btn-outline-primary" style="border-color: #ffd078; color: #b8860b;">
                            <i class="fas fa-store me-2"></i>
                            Voir le commerçant
                        </a>
                        <button class="btn btn-outline-danger" onclick="confirmerSuppression()">
                            <i class="fas fa-trash me-2"></i>
                            Supprimer l'abonnement
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal de confirmation --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: #dc3545;">
                <h5 class="modal-title fw-bold text-white">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Confirmation de suppression
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir supprimer cet abonnement ?</p>
                <p class="text-danger small">
                    <i class="fas fa-info-circle me-1"></i>
                    Cette action est irréversible.
                </p>
            </div>
            <div class="modal-footer">
                <form id="deleteForm" method="POST" action="{{ route('directeur.abonnements.destroy', $abonnement) }}">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-2"></i>
                        Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function confirmerSuppression() {
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>
@endpush
