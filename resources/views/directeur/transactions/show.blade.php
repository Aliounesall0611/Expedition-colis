{{-- resources/views/directeur/transactions/show.blade.php --}}
@extends('layouts.directeur')

@section('title', 'Détail transaction - ' . $transaction->id)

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
                                <i class="fas fa-receipt fa-2x text-white"></i>
                            </div>
                            <div class="text-white">
                                <h1 class="h3 mb-1 fw-bold">
                                    Transaction #{{ $transaction->id }}
                                </h1>
                                <p class="mb-0 opacity-75">
                                    <i class="fas fa-building me-1"></i>
                                    {{ $transaction->entreprise->nom_commercial }}
                                </p>
                            </div>
                        </div>
                        <div>
                            @if($transaction->statut === 'complete')
                                <span class="badge bg-success px-3 py-2 fs-6">
                                    <i class="fas fa-check-circle me-1"></i> Complété
                                </span>
                            @elseif($transaction->statut === 'en_attente')
                                <span class="badge bg-warning px-3 py-2 fs-6">
                                    <i class="fas fa-clock me-1"></i> En attente
                                </span>
                            @else
                                <span class="badge bg-danger px-3 py-2 fs-6">
                                    <i class="fas fa-times-circle me-1"></i> Échoué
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
                            <small class="text-muted">ID Transaction</small>
                            <p class="fw-semibold">#{{ $transaction->id }}</p>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Date</small>
                            <p class="fw-semibold">{{ $transaction->created_at->format('d/m/Y H:i:s') }}</p>
                        </div>
                        <div class="col-12">
                            <small class="text-muted">Libellé</small>
                            <p class="fw-semibold">{{ $transaction->libelle }}</p>
                        </div>
                        <div class="col-12">
                            <small class="text-muted">Description</small>
                            <p class="fw-semibold">{{ $transaction->description ?? 'Aucune description' }}</p>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Type</small>
                            <div class="mt-1">
                                @if($transaction->type === 'credit')
                                    <span class="badge bg-success">
                                        <i class="fas fa-arrow-down me-1"></i> Crédit
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        <i class="fas fa-arrow-up me-1"></i> Débit
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Statut</small>
                            <div class="mt-1">
                                @if($transaction->statut === 'complete')
                                    <span class="badge bg-success">
                                        <i class="fas fa-check-circle me-1"></i> Complété
                                    </span>
                                @elseif($transaction->statut === 'en_attente')
                                    <span class="badge bg-warning">
                                        <i class="fas fa-clock me-1"></i> En attente
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times-circle me-1"></i> Échoué
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Montants --}}
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-money-bill-wave me-2" style="color: #ffd078;"></i>
                        Montants
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="p-4 text-center" style="background: {{ $transaction->type === 'credit' ? 'rgba(40, 167, 69, 0.08)' : 'rgba(220, 53, 69, 0.08)' }}; border-radius: 12px;">
                                <small class="text-muted">Montant</small>
                                <h2 class="fw-bold {{ $transaction->type === 'credit' ? 'text-success' : 'text-danger' }}">
                                    {{ $transaction->type === 'credit' ? '+' : '-' }}
                                    {{ number_format(abs($transaction->montant), 0, ',', ' ') }} FCFA
                                </h2>
                            </div>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Solde avant</small>
                            <p class="fw-bold" style="color: #b8860b;">
                                {{ number_format($transaction->solde_avant, 0, ',', ' ') }} FCFA
                            </p>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Solde après</small>
                            <p class="fw-bold" style="color: #b8860b;">
                                {{ number_format($transaction->solde_apres, 0, ',', ' ') }} FCFA
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Références --}}
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-hashtag me-2" style="color: #ffd078;"></i>
                        Références
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted">Référence interne</small>
                        <p class="fw-semibold">{{ $transaction->reference_interne ?? 'Non renseignée' }}</p>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted">Référence externe</small>
                        <p class="fw-semibold">{{ $transaction->reference_externe ?? 'Non renseignée' }}</p>
                    </div>
                    @if($transaction->coli_id)
                        <div>
                            <small class="text-muted">Colis associé</small>
                            <p class="fw-semibold">
                                <a href="#" class="text-decoration-none" style="color: #b8860b;">
                                    {{ $transaction->colis->reference ?? 'N/A' }}
                                </a>
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Entreprise --}}
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-building me-2" style="color: #ffd078;"></i>
                        Entreprise
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted">Nom commercial</small>
                        <p class="fw-semibold">{{ $transaction->entreprise->nom_commercial }}</p>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted">Email</small>
                        <p class="fw-semibold">{{ $transaction->entreprise->email_pro }}</p>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted">Gérant</small>
                        <p class="fw-semibold">
                            {{ $transaction->entreprise->gerant->prenom }} {{ $transaction->entreprise->gerant->nom }}
                            <br>
                            <small class="text-muted">{{ $transaction->entreprise->gerant->email }}</small>
                        </p>
                    </div>
                    <div>
                        <small class="text-muted">Statut du compte</small>
                        <div class="mt-1">
                            @if($transaction->entreprise->statut_compte === 'premium_actif')
                                <span class="badge bg-success">
                                    <i class="fas fa-crown me-1"></i> Premium
                                </span>
                            @elseif($transaction->entreprise->statut_compte === 'premium_essai')
                                <span class="badge bg-warning">
                                    <i class="fas fa-clock me-1"></i> Essai
                                </span>
                            @elseif($transaction->entreprise->statut_compte === 'suspendu')
                                <span class="badge bg-danger">
                                    <i class="fas fa-ban me-1"></i> Suspendu
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    <i class="fas fa-user me-1"></i> Gratuit
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-tools me-2" style="color: #ffd078;"></i>
                        Actions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('directeur.transactions.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>
                            Retour à la liste
                        </a>
                        <a href="{{ route('directeur.commercants.show', $transaction->entreprise) }}" class="btn btn-outline-primary" style="border-color: #ffd078; color: #b8860b;">
                            <i class="fas fa-store me-2"></i>
                            Voir le commerçant
                        </a>
                        @if($transaction->statut === 'en_attente')
                            <form method="POST" action="{{ route('directeur.transactions.update-status', $transaction) }}" class="d-inline">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="statut" value="complete">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-check me-2"></i>
                                    Valider
                                </button>
                            </form>
                            <form method="POST" action="{{ route('directeur.transactions.update-status', $transaction) }}" class="d-inline">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="statut" value="echoue">
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-times me-2"></i>
                                    Rejeter
                                </button>
                            </form>
                        @endif
                        <button class="btn btn-outline-danger" onclick="confirmerSuppression()">
                            <i class="fas fa-trash me-2"></i>
                            Supprimer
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
                <p>Êtes-vous sûr de vouloir supprimer cette transaction ?</p>
                <p class="text-danger small">
                    <i class="fas fa-info-circle me-1"></i>
                    Cette action est irréversible.
                </p>
            </div>
            <div class="modal-footer">
                <form id="deleteForm" method="POST" action="{{ route('directeur.transactions.destroy', $transaction) }}">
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
