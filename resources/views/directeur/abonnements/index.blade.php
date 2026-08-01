{{-- resources/views/directeur/abonnements/index.blade.php --}}
@extends('layouts.directeur')

@section('title', 'Gestion des abonnements')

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
                                <h1 class="h3 mb-1 fw-bold">Gestion des abonnements</h1>
                                <p class="mb-0 opacity-75">
                                    <i class="fas fa-users me-1"></i>
                                    {{ $abonnements->total() }} abonnements au total
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('directeur.abonnements.create') }}" class="btn btn-light fw-bold" style="border-radius: 50px; padding: 0.5rem 1.5rem;">
                            <i class="fas fa-plus-circle me-2"></i>
                            Nouvel abonnement
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Statistiques rapides --}}
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 card-stats" style="border-top: 4px solid #28a745;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted text-uppercase small mb-2">Abonnements actifs</h6>
                            <h3 class="fw-bold mb-0" style="color: #28a745;">{{ $stats['actifs'] }}</h3>
                        </div>
                        <div class="rounded p-3" style="background: rgba(40, 167, 69, 0.15);">
                            <i class="fas fa-check-circle fa-2x" style="color: #28a745;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 card-stats" style="border-top: 4px solid #ffc107;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted text-uppercase small mb-2">En attente</h6>
                            <h3 class="fw-bold mb-0" style="color: #ffc107;">{{ $stats['en_attente'] }}</h3>
                        </div>
                        <div class="rounded p-3" style="background: rgba(255, 193, 7, 0.15);">
                            <i class="fas fa-clock fa-2x" style="color: #ffc107;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 card-stats" style="border-top: 4px solid #dc3545;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted text-uppercase small mb-2">Expirés</h6>
                            <h3 class="fw-bold mb-0" style="color: #dc3545;">{{ $stats['expires'] }}</h3>
                        </div>
                        <div class="rounded p-3" style="background: rgba(220, 53, 69, 0.15);">
                            <i class="fas fa-hourglass-end fa-2x" style="color: #dc3545;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 card-stats" style="border-top: 4px solid #17a2b8;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted text-uppercase small mb-2">CA mensuel</h6>
                            <h3 class="fw-bold mb-0" style="color: #17a2b8;">
                                {{ number_format($stats['ca_mensuel'], 0, ',', ' ') }} FCFA
                            </h3>
                        </div>
                        <div class="rounded p-3" style="background: rgba(23, 162, 184, 0.15);">
                            <i class="fas fa-money-bill-wave fa-2x" style="color: #17a2b8;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filtres --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('directeur.abonnements.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small text-muted">Statut</label>
                    <select name="statut" class="form-select">
                        <option value="">Tous</option>
                        <option value="actif" {{ request('statut') == 'actif' ? 'selected' : '' }}>Actif</option>
                        <option value="en_attente" {{ request('statut') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                        <option value="expire" {{ request('statut') == 'expire' ? 'selected' : '' }}>Expiré</option>
                        <option value="annule" {{ request('statut') == 'annule' ? 'selected' : '' }}>Annulé</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label small text-muted">Forfait</label>
                    <select name="forfait" class="form-select">
                        <option value="">Tous</option>
                        <option value="standard" {{ request('forfait') == 'standard' ? 'selected' : '' }}>Standard</option>
                        <option value="business" {{ request('forfait') == 'business' ? 'selected' : '' }}>Business</option>
                        <option value="enterprise" {{ request('forfait') == 'enterprise' ? 'selected' : '' }}>Enterprise</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label small text-muted">Recherche</label>
                    <input type="text" name="recherche" class="form-control" placeholder="Entreprise, email..." value="{{ request('recherche') }}">
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100" style="background: #ffd078; border: none; color: #2c1a0a;">
                        <i class="fas fa-search me-2"></i> Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Liste des abonnements --}}
    <div class="card">
        <div class="card-body p-0">
            @if($abonnements->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="small text-uppercase">Entreprise</th>
                                <th class="small text-uppercase">Forfait</th>
                                <th class="small text-uppercase">Période</th>
                                <th class="small text-uppercase">Montant</th>
                                <th class="small text-uppercase">Date début</th>
                                <th class="small text-uppercase">Date fin</th>
                                <th class="small text-uppercase">Statut</th>
                                <th class="small text-uppercase">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($abonnements as $abonnement)
                                <tr>
                                    <td>
                                        <span class="fw-semibold">{{ $abonnement->entreprise->nom_commercial }}</span>
                                        <br>
                                        <small class="text-muted">{{ $abonnement->entreprise->email_pro }}</small>
                                    </td>
                                    <td>
                                        <span class="badge" style="background: #ffd078; color: #2c1a0a;">
                                            {{ ucfirst($abonnement->forfait) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-capitalize">{{ $abonnement->type }}</span>
                                    </td>
                                    <td>
                                        <span class="fw-bold">
                                            {{ number_format($abonnement->montant_ttc, 0, ',', ' ') }} FCFA
                                        </span>
                                        <br>
                                        <small class="text-muted">HT: {{ number_format($abonnement->montant_ht, 0, ',', ' ') }} FCFA</small>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $abonnement->date_debut->format('d/m/Y') }}
                                        </small>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $abonnement->date_fin->format('d/m/Y') }}
                                        </small>
                                    </td>
                                    <td>
                                        @if($abonnement->statut_paiement === 'paye' && $abonnement->date_fin->isFuture())
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle me-1"></i> Actif
                                            </span>
                                        @elseif($abonnement->statut_paiement === 'paye' && $abonnement->date_fin->isPast())
                                            <span class="badge bg-danger">
                                                <i class="fas fa-hourglass-end me-1"></i> Expiré
                                            </span>
                                        @elseif($abonnement->statut_paiement === 'en_attente')
                                            <span class="badge bg-warning">
                                                <i class="fas fa-clock me-1"></i> En attente
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-times-circle me-1"></i> Annulé
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('directeur.abonnements.show', $abonnement) }}"
                                               class="btn btn-sm btn-outline-primary" style="border-color: #ffd078; color: #b8860b;">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('directeur.abonnements.edit', $abonnement) }}"
                                               class="btn btn-sm btn-outline-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-outline-danger"
                                                    onclick="confirmerSuppression('{{ $abonnement->id }}', '{{ $abonnement->entreprise->nom_commercial }}')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-3">
                    {{ $abonnements->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-crown fa-4x mb-4" style="color: #ffd078;"></i>
                    <h5 class="text-muted">Aucun abonnement trouvé</h5>
                    <p class="text-muted">Commencez par créer un nouvel abonnement.</p>
                    <a href="{{ route('directeur.abonnements.create') }}" class="btn btn-primary" style="background: #ffd078; border: none; color: #2c1a0a;">
                        <i class="fas fa-plus-circle me-2"></i>
                        Créer un abonnement
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Modal de confirmation de suppression --}}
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
                <p>Êtes-vous sûr de vouloir supprimer l'abonnement de <strong id="entrepriseName"></strong> ?</p>
                <p class="text-danger small">
                    <i class="fas fa-info-circle me-1"></i>
                    Cette action est irréversible.
                </p>
            </div>
            <div class="modal-footer">
                <form id="deleteForm" method="POST">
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

@push('styles')
<style>
    .card-stats {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
        cursor: default;
    }

    .card-stats:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 30px rgba(255, 208, 120, 0.3) !important;
    }
</style>
@endpush

@push('scripts')
<script>
function confirmerSuppression(id, nom) {
    document.getElementById('entrepriseName').textContent = nom;
    document.getElementById('deleteForm').action = "{{ route('directeur.abonnements.index') }}/" + id;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>
@endpush
