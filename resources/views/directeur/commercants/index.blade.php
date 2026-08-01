{{-- resources/views/directeur/commercants/index.blade.php --}}
@extends('layouts.directeur')

@section('title', 'Liste des commerçants')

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
                                <i class="fas fa-users fa-2x text-white"></i>
                            </div>
                            <div class="text-white">
                                <h1 class="h3 mb-1 fw-bold">Liste des commerçants</h1>
                                <p class="mb-0 opacity-75">
                                    <i class="fas fa-store me-1"></i>
                                    {{ $entreprises->total() }} commerçants inscrits
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('directeur.commercants.dashboard') }}" class="btn btn-light fw-bold" style="border-radius: 50px; padding: 0.5rem 1.5rem;">
                            <i class="fas fa-chart-line me-2"></i>
                            Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filtres --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('directeur.commercants.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small text-muted">Statut</label>
                    <select name="statut" class="form-select">
                        <option value="">Tous les statuts</option>
                        <option value="premium_actif" {{ request('statut') == 'premium_actif' ? 'selected' : '' }}>Premium Actif</option>
                        <option value="premium_essai" {{ request('statut') == 'premium_essai' ? 'selected' : '' }}>Période d'essai</option>
                        <option value="gratuit" {{ request('statut') == 'gratuit' ? 'selected' : '' }}>Gratuit</option>
                        <option value="suspendu" {{ request('statut') == 'suspendu' ? 'selected' : '' }}>Suspendu</option>
                        <option value="expire" {{ request('statut') == 'expire' ? 'selected' : '' }}>Expiré</option>
                    </select>
                </div>

                <div class="col-md-5">
                    <label class="form-label small text-muted">Recherche</label>
                    <input type="text" name="recherche" class="form-control" placeholder="Nom, email, entreprise, NINEA..." value="{{ request('recherche') }}">
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100" style="background: #ffd078; border: none; color: #2c1a0a;">
                        <i class="fas fa-search me-2"></i> Filtrer
                    </button>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <a href="{{ route('directeur.commercants.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-undo me-2"></i> Réinitialiser
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Liste --}}
    <div class="card">
        <div class="card-body p-0">
            @if($entreprises->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="small text-uppercase">Entreprise</th>
                                <th class="small text-uppercase">Gérant</th>
                                <th class="small text-uppercase">NINEA</th>
                                <th class="small text-uppercase">Statut</th>
                                <th class="small text-uppercase">Wallet</th>
                                <th class="small text-uppercase">Colis</th>
                                <th class="small text-uppercase">Inscription</th>
                                <th class="small text-uppercase">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($entreprises as $entreprise)
                                @php
                                    $totalColis = App\Models\Coli::where('expediteur_id', $entreprise->gerant_id)->count();
                                @endphp
                                <tr>
                                    <td>
                                        <span class="fw-semibold">{{ $entreprise->nom_commercial }}</span>
                                        <br>
                                        <small class="text-muted">{{ $entreprise->email_pro }}</small>
                                    </td>
                                    <td>
                                        {{ $entreprise->gerant->prenom }} {{ $entreprise->gerant->nom }}
                                        <br>
                                        <small class="text-muted">{{ $entreprise->gerant->telephone }}</small>
                                    </td>
                                    <td>
                                        <span class="text-muted">{{ $entreprise->ninea ?? 'Non renseigné' }}</span>
                                    </td>
                                    <td>
                                        @if($entreprise->statut_compte === 'premium_actif')
                                            <span class="badge bg-success">
                                                <i class="fas fa-crown me-1"></i> Premium
                                            </span>
                                        @elseif($entreprise->statut_compte === 'premium_essai')
                                            <span class="badge bg-warning">
                                                <i class="fas fa-clock me-1"></i> Essai
                                            </span>
                                        @elseif($entreprise->statut_compte === 'suspendu')
                                            <span class="badge bg-danger">
                                                <i class="fas fa-ban me-1"></i> Suspendu
                                            </span>
                                        @elseif($entreprise->statut_compte === 'expire')
                                            <span class="badge bg-danger">
                                                <i class="fas fa-hourglass-end me-1"></i> Expiré
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-user me-1"></i> Gratuit
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="fw-bold" style="color: #b8860b;">
                                            {{ number_format($entreprise->wallet_balance, 0, ',', ' ') }} FCFA
                                        </span>
                                    </td>
                                    <td>
                                        <span class="fw-semibold">{{ number_format($totalColis) }}</span>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $entreprise->created_at->format('d/m/Y') }}
                                        </small>
                                    </td>
                                    <td>
                                        <a href="{{ route('directeur.commercants.show', $entreprise) }}"
                                           class="btn btn-sm btn-outline-primary" style="border-color: #ffd078; color: #b8860b;">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-3">
                    {{ $entreprises->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-store fa-4x mb-4" style="color: #ffd078;"></i>
                    <h5 class="text-muted">Aucun commerçant trouvé</h5>
                    <p class="text-muted">Ajustez vos filtres pour voir plus de résultats.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
