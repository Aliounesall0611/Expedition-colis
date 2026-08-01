{{-- resources/views/directeur/commercants/show.blade.php --}}

{{-- resources/views/directeur/commercants/show.blade.php --}}
@php
    use Illuminate\Support\Str;
@endphp

@extends('layouts.directeur')

@section('title', 'Détail commerçant - ' . $entreprise->nom_commercial)

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête avec dégradé orange --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                                <i class="fas fa-store fa-2x text-white"></i>
                            </div>
                            <div class="text-white">
                                <h1 class="h3 mb-1 fw-bold">{{ $entreprise->nom_commercial }}</h1>
                                <p class="mb-0 opacity-75">
                                    <i class="fas fa-user me-1"></i>
                                    {{ $entreprise->gerant->prenom }} {{ $entreprise->gerant->nom }}
                                    <span class="mx-2">|</span>
                                    <i class="fas fa-envelope me-1"></i>
                                    {{ $entreprise->gerant->email }}
                                </p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            @if($entreprise->statut_compte === 'suspendu')
                                <button class="btn btn-success fw-bold" onclick="toggleStatut('actif')" style="border-radius: 50px; padding: 0.5rem 1.5rem;">
                                    <i class="fas fa-check-circle me-2"></i>
                                    Activer
                                </button>
                            @else
                                <button class="btn btn-danger fw-bold" onclick="toggleStatut('suspendu')" style="border-radius: 50px; padding: 0.5rem 1.5rem;">
                                    <i class="fas fa-ban me-2"></i>
                                    Suspendre
                                </button>
                            @endif
                            <a href="{{ route('directeur.commercants.index') }}" class="btn btn-light fw-bold" style="border-radius: 50px; padding: 0.5rem 1.5rem;">
                                <i class="fas fa-arrow-left me-2"></i>
                                Retour
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Informations générales et statut --}}
    <div class="row g-4 mb-4">
        {{-- Carte d'identité --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-id-card me-2" style="color: #ffd078;"></i>
                        Informations générales
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted">Statut du compte</small>
                        <div class="mt-1">
                            @if($entreprise->statut_compte === 'premium_actif')
                                <span class="badge bg-success px-3 py-2">
                                    <i class="fas fa-crown me-1"></i> Premium Actif
                                </span>
                            @elseif($entreprise->statut_compte === 'premium_essai')
                                <span class="badge bg-warning px-3 py-2">
                                    <i class="fas fa-clock me-1"></i> Période d'essai
                                </span>
                            @elseif($entreprise->statut_compte === 'suspendu')
                                <span class="badge bg-danger px-3 py-2">
                                    <i class="fas fa-ban me-1"></i> Suspendu
                                </span>
                            @elseif($entreprise->statut_compte === 'expire')
                                <span class="badge bg-danger px-3 py-2">
                                    <i class="fas fa-hourglass-end me-1"></i> Expiré
                                </span>
                            @else
                                <span class="badge bg-secondary px-3 py-2">
                                    <i class="fas fa-user me-1"></i> Gratuit
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Raison sociale</small>
                        <p class="fw-semibold mb-0">{{ $entreprise->raison_sociale ?? 'Non renseignée' }}</p>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">NINEA</small>
                        <p class="fw-semibold mb-0">{{ $entreprise->ninea ?? 'Non renseigné' }}</p>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Adresse du siège</small>
                        <p class="fw-semibold mb-0">{{ $entreprise->adresse_siege }}</p>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Téléphone professionnel</small>
                        <p class="fw-semibold mb-0">{{ $entreprise->telephone_pro }}</p>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Email professionnel</small>
                        <p class="fw-semibold mb-0">{{ $entreprise->email_pro }}</p>
                    </div>

                    <div>
                        <small class="text-muted">Date d'inscription</small>
                        <p class="fw-semibold mb-0">{{ $entreprise->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Abonnement Premium --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-crown me-2" style="color: #ffd078;"></i>
                        Abonnement Premium
                    </h6>
                </div>
                <div class="card-body">
                    @if($entreprise->statut_compte === 'premium_actif' || $entreprise->statut_compte === 'premium_essai')
                        <div class="mb-3">
                            <small class="text-muted">Date de début</small>
                            <p class="fw-semibold mb-0">{{ $entreprise->premium_debut_at?->format('d/m/Y') ?? 'N/A' }}</p>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted">Date d'expiration</small>
                            <p class="fw-semibold mb-0">
                                {{ $entreprise->premium_expire_at?->format('d/m/Y') ?? 'N/A' }}
                                @if($entreprise->premium_expire_at && $entreprise->premium_expire_at->isFuture())
                                    <span class="text-success">
                                        ({{ now()->diffInDays($entreprise->premium_expire_at) }} jours restants)
                                    </span>
                                @elseif($entreprise->premium_expire_at && $entreprise->premium_expire_at->isPast())
                                    <span class="text-danger">(Expiré)</span>
                                @endif
                            </p>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted">Dernier abonnement</small>
                            @php
                                $dernierAbonnement = $entreprise->abonnements()->latest()->first();
                            @endphp
                            @if($dernierAbonnement)
                                <p class="fw-semibold mb-0">
                                    {{ ucfirst($dernierAbonnement->forfait) }} -
                                    {{ number_format($dernierAbonnement->montant_ttc, 0, ',', ' ') }} FCFA
                                    <br>
                                    <small class="text-muted">
                                        {{ $dernierAbonnement->type }} -
                                        {{ $dernierAbonnement->created_at->format('d/m/Y') }}
                                    </small>
                                </p>
                            @else
                                <p class="text-muted">Aucun abonnement</p>
                            @endif
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-crown fa-3x mb-3" style="color: #ffd078;"></i>
                            <p class="text-muted">Ce commerçant n'a pas d'abonnement Premium actif.</p>
                            <a href="#" class="btn btn-primary" style="background: #ffd078; border: none; color: #2c1a0a;">
                                <i class="fas fa-plus-circle me-2"></i>
                                Offrir un abonnement
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Wallet --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-wallet me-2" style="color: #ffd078;"></i>
                        Wallet
                    </h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4 p-4" style="background: linear-gradient(135deg, #ffd078, #f0a500); border-radius: 12px;">
                        <span class="text-white-50 small">Solde disponible</span>
                        <h2 class="text-white fw-bold mb-0">{{ number_format($entreprise->wallet_balance, 0, ',', ' ') }} FCFA</h2>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <div class="p-3 rounded text-center" style="background: rgba(40, 167, 69, 0.08);">
                                <small class="text-muted d-block">Total crédits</small>
                                <span class="fw-bold text-success">
                                    +{{ number_format($stats['total_credits'], 0, ',', ' ') }} FCFA
                                </span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded text-center" style="background: rgba(220, 53, 69, 0.08);">
                                <small class="text-muted d-block">Total débits</small>
                                <span class="fw-bold text-danger">
                                    -{{ number_format($stats['total_debits'], 0, ',', ' ') }} FCFA
                                </span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- Statistiques d'activité --}}
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-chart-bar me-2" style="color: #ffd078;"></i>
                        Statistiques d'activité
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-3">
                            <div class="text-center p-3" style="background: rgba(255, 208, 120, 0.05); border-radius: 12px;">
                                <h5 class="fw-bold" style="color: #b8860b;">{{ number_format($stats['total_colis']) }}</h5>
                                <small class="text-muted">Total colis</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3" style="background: rgba(23, 162, 184, 0.05); border-radius: 12px;">
                                <h5 class="fw-bold" style="color: #17a2b8;">{{ number_format($stats['colis_mois']) }}</h5>
                                <small class="text-muted">Colis ce mois</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3" style="background: rgba(40, 167, 69, 0.05); border-radius: 12px;">
                                <h5 class="fw-bold" style="color: #28a745;">{{ number_format($stats['colis_livres']) }}</h5>
                                <small class="text-muted">Colis livrés</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3" style="background: rgba(255, 193, 7, 0.05); border-radius: 12px;">
                                <h5 class="fw-bold" style="color: #ffc107;">
                                    @php
                                        $taux = $stats['total_colis'] > 0 ? round(($stats['colis_livres'] / $stats['total_colis']) * 100) : 0;
                                    @endphp
                                    {{ $taux }}%
                                </h5>
                                <small class="text-muted">Taux de livraison</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Derniers colis du commerçant --}}
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 d-flex justify-content-between align-items-center">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-boxes me-2" style="color: #ffd078;"></i>
                        Derniers colis
                    </h6>
                    <a href="#" class="text-decoration-none" style="color: #ffd078;">
                        Voir tout <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body">
                    @php
                        $derniersColis = App\Models\Coli::where('expediteur_id', $entreprise->gerant_id)
                            ->orderBy('created_at', 'desc')
                            ->limit(10)
                            ->get();
                    @endphp

                    @if($derniersColis->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th class="small text-uppercase">Référence</th>
                                        <th class="small text-uppercase">Destinataire</th>
                                        <th class="small text-uppercase">Contenu</th>
                                        <th class="small text-uppercase">Statut</th>
                                        <th class="small text-uppercase">Montant</th>
                                        <th class="small text-uppercase">Date</th>
                                        <th class="small text-uppercase">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($derniersColis as $colis)
                                        <tr>
                                            <td>
                                                <span class="fw-semibold">{{ $colis->reference }}</span>
                                            </td>
                                            <td>
                                                {{ $colis->destinataire_prenom }} {{ $colis->destinataire_nom }}
                                                <br>
                                                <small class="text-muted">{{ $colis->destinataire_telephone }}</small>
                                            </td>
                                            <td>{{ Str::limit($colis->contenu, 30) }}</td>
                                            <td>
                                                @php
                                                    $statutColors = [
                                                        'ENREGISTRE' => 'secondary',
                                                        'EN_EXPEDITION' => 'info',
                                                        'ARRIVE_AU_BUREAU_DEST' => 'primary',
                                                        'PRET_RETRAIT_BUREAU' => 'warning',
                                                        'EN_ATTENTE_LIVRAISON_DOM' => 'info',
                                                        'EN_LIVRAISON_DOM' => 'primary',
                                                        'LIVRE_BUREAU' => 'success',
                                                        'LIVRE_DOMICILE' => 'success',
                                                        'ECHEC_LIVRAISON_DOM' => 'danger',
                                                        'EN_RETOUR_ORIGINE' => 'danger',
                                                        'RETOURNE_ORIGINE' => 'secondary',
                                                    ];
                                                    $statutLibelle = [
                                                        'ENREGISTRE' => 'Enregistré',
                                                        'EN_EXPEDITION' => 'En expédition',
                                                        'ARRIVE_AU_BUREAU_DEST' => 'Arrivé au bureau',
                                                        'PRET_RETRAIT_BUREAU' => 'Prêt pour retrait',
                                                        'EN_ATTENTE_LIVRAISON_DOM' => 'Attente livraison',
                                                        'EN_LIVRAISON_DOM' => 'En cours de livraison',
                                                        'LIVRE_BUREAU' => 'Livré au bureau',
                                                        'LIVRE_DOMICILE' => 'Livré à domicile',
                                                        'ECHEC_LIVRAISON_DOM' => 'Échec de livraison',
                                                        'EN_RETOUR_ORIGINE' => 'En retour',
                                                        'RETOURNE_ORIGINE' => 'Retourné',
                                                    ];
                                                @endphp
                                                <span class="badge bg-{{ $statutColors[$colis->statuCourant] ?? 'secondary' }}">
                                                    {{ $statutLibelle[$colis->statuCourant] ?? $colis->statuCourant }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="fw-bold">{{ number_format($colis->montant, 0, ',', ' ') }} FCFA</span>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    {{ \Carbon\Carbon::parse($colis->dateCreation)->format('d/m/Y') }}
                                                </small>
                                            </td>
                                            <td>
                                                <a href="#" class="btn btn-sm btn-outline-primary" style="border-color: #ffd078; color: #b8860b;">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-box-open fa-3x mb-3" style="color: #ffd078;"></i>
                            <p class="text-muted">Ce commerçant n'a pas encore de colis.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal de confirmation pour suspendre/activer --}}
<div class="modal fade" id="toggleStatutModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: #ffd078;">
                <h5 class="modal-title fw-bold" style="color: #2c1a0a;">
                    <i class="fas fa-shield-alt me-2"></i>
                    Confirmation
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p id="modalMessage">Êtes-vous sûr de vouloir modifier le statut de ce commerçant ?</p>
                <form id="toggleForm" method="POST">
                    @csrf
                    <input type="hidden" name="statut" id="nouveauStatut">
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" id="confirmToggle" style="background: #ffd078; border: none; color: #2c1a0a;">
                    <i class="fas fa-check me-2"></i>
                    Confirmer
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleStatut(action) {
    const modal = document.getElementById('toggleStatutModal');
    const message = document.getElementById('modalMessage');
    const form = document.getElementById('toggleForm');
    const statutInput = document.getElementById('nouveauStatut');

    if (action === 'suspendu') {
        message.textContent = 'Êtes-vous sûr de vouloir SUSPENDRE ce commerçant ? Il ne pourra plus expédier de colis.';
        statutInput.value = 'suspendu';
    } else {
        message.textContent = 'Êtes-vous sûr de vouloir RÉACTIVER ce commerçant ?';
        statutInput.value = 'actif';
    }

    form.action = "{{ route('directeur.commercants.toggle-status', $entreprise) }}";
    modal.style.display = 'block';
    const modalInstance = new bootstrap.Modal(modal);
    modalInstance.show();
}

document.getElementById('confirmToggle').addEventListener('click', function() {
    document.getElementById('toggleForm').submit();
});
</script>
@endpush
