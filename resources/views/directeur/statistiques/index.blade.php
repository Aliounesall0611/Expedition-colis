@extends('layouts.directeur')

@section('title', 'Statistiques globales')

@section('content')
<div class="px-4 container-fluid">
    <h1 class="mt-4">Statistiques globales</h1>

    <div class="row">
        <div class="mb-3 col-md-3">
            <div class="text-white card bg-primary">
                <div class="card-body">Total colis</div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <span class="fs-4">{{ $totalColis }}</span>
                </div>
            </div>
        </div>

        <div class="mb-3 col-md-3">
            <div class="text-white card bg-success">
                <div class="card-body">Colis créés aujourd'hui</div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <span class="fs-4">{{ $colisAujourdHui }}</span>
                </div>
            </div>
        </div>

        <div class="mb-3 col-md-3">
            <div class="text-white card bg-info">
                <div class="card-body">Colis créés ce mois-ci</div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <span class="fs-4">{{ $colisMois }}</span>
                </div>
            </div>
        </div>

        <div class="mb-3 col-md-3">
            <div class="text-white card bg-danger">
                <div class="card-body">Colis retournés</div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <div>
                    <span class="fs-4">{{ $colisRetournes }}</span>
                    <small>Taux:{{ $tauxRetour }} %</small>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Par statut courant --}}
    <div class="mb-4 card">
        <div class="card-header">Colis par statut courant</div>
        <div class="card-body table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Statut</th>
                        <th>Nombre de colis</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($parStatut as $ligne)
                        <tr>
                            <td>{{ $ligne->statuCourant }}</td>
                            <td>{{ $ligne->total }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2">Aucun colis pour le moment.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Par mode de retrait --}}
    <div class="mb-4 card">
        <div class="card-header">Colis par mode de retrait</div>
        <div class="card-body table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Mode de retrait</th>
                        <th>Nombre de colis</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($parModeRetrait as $ligne)
                        <tr>
                            <td>{{ $ligne->modeRetrait }}</td>
                            <td>{{ $ligne->total }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2">Aucun colis pour le moment.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Par mode de paiement --}}
    <div class="mb-4 card">
        <div class="card-header">Colis par mode de paiement</div>
        <div class="card-body table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Mode de paiement</th>
                        <th>Nombre de colis</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($parModePaiement as $ligne)
                        <tr>
                            <td>{{ $ligne->modePaiement }}</td>
                            <td>{{ $ligne->total }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2">Aucun colis pour le moment.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Par statut de paiement --}}
    <div class="mb-4 card">
        <div class="card-header">Colis par statut de paiement</div>
        <div class="card-body table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Statut de paiement</th>
                        <th>Nombre de colis</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($parStatutPaiement as $ligne)
                        <tr>
                            <td>{{ $ligne->statuPaiement }}</td>
                            <td>{{ $ligne->total }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2">Aucun colis pour le moment.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Colis par date de création --}}
    <div class="mb-4 card">
        <div class="card-header">Colis par date de création (10 derniers jours)</div>
        <div class="card-body table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Nombre de colis</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($colisParDate as $ligne)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($ligne->dateCreation)->format('d/m/Y') }}</td>
                            <td>{{ $ligne->total }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2">Aucun colis pour le moment.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
