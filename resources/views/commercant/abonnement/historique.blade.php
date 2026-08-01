{{-- resources/views/commercant/abonnement/historique.blade.php --}}
@extends('commercant.layouts.app')

@section('title', 'Historique des abonnements - YONEMAKO')

@section('content')
<div class="container-fluid px-0">

    {{-- En-tête --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                                <i class="fas fa-history fa-2x text-white"></i>
                            </div>
                            <div class="text-white">
                                <h1 class="h3 mb-1 fw-bold">Historique des abonnements</h1>
                                <p class="mb-0 opacity-75">
                                    <i class="fas fa-crown me-1"></i>
                                    Consultez l'historique de vos souscriptions Premium
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('commercant.abonnement.offres') }}" class="btn btn-light fw-bold" style="border-radius: 50px; padding: 0.5rem 1.5rem;">
                            <i class="fas fa-crown me-2"></i>
                            Voir les offres
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            @if($abonnements->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Date de souscription</th>
                                <th>Forfait</th>
                                <th>Période</th>
                                <th>Montant</th>
                                <th>Date de début</th>
                                <th>Date de fin</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($abonnements as $abonnement)
                                <tr>
                                    <td>
                                        <small class="text-muted">
                                            {{ $abonnement->created_at->format('d/m/Y H:i') }}
                                        </small>
                                    </td>
                                    <td>
                                        <span class="fw-bold" style="color: #b8860b;">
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
                                        <small class="text-muted">TTC (TVA {{ $abonnement->tva }}%)</small>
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
                                        @if($abonnement->estValide())
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle me-1"></i> Actif
                                            </span>
                                        @elseif($abonnement->estExpire())
                                            <span class="badge bg-danger">
                                                <i class="fas fa-times-circle me-1"></i> Expiré
                                            </span>
                                        @else
                                            <span class="badge bg-warning">
                                                <i class="fas fa-clock me-1"></i> En attente
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-3">
                    {{ $abonnements->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-crown fa-4x mb-4" style="color: #ffd078;"></i>
                    <h5 class="text-muted">Aucun abonnement</h5>
                    <p class="text-muted">Vous n'avez pas encore souscrit à un abonnement Premium.</p>
                    <a href="{{ route('commercant.abonnement.offres') }}" class="btn btn-primary" style="background: #ffd078; border: none; color: #2c1a0a;">
                        <i class="fas fa-crown me-2"></i>
                        Découvrir les offres Premium
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
