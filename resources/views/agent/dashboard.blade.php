@extends('layouts.agent')

@section('title', 'Tableau de bord')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Tableau de bord – Agent de poste</h1>

    @if(! $hasBureau)
        <div class="alert alert-warning mt-3">
            Vous n'êtes affecté à aucun bureau. Veuillez contacter l'administrateur.
        </div>
        @return
    @endif

    <p class="mt-2 text-muted">
        Bureau : {{ $bureau->nom }} ({{ $bureau->codeInterne }})
    </p>

    {{-- Cartes de statistiques --}}
    <div class="row mt-4">
    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white h-100">
            <div class="card-body">
                <h5 class="card-title">Colis enregistrés aujourd'hui</h5>
                <p class="card-text display-6">{{ $colisAujourdHui }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white h-100">
            <div class="card-body">
                <h5 class="card-title">Colis enregistrés ce mois-ci</h5>
                <p class="card-text display-6">{{ $colisMois }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card bg-warning text-white h-100">
            <div class="card-body">
                <h5 class="card-title">En attente d'expédition</h5>
                <p class="card-text display-6">{{ $colisEnAttenteExp }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card bg-info text-white h-100">
            <div class="card-body">
                <h5 class="card-title">Arrivés dans ce bureau</h5>
                <p class="card-text display-6">{{ $colisArrives }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card bg-secondary text-white h-100">
            <div class="card-body">
                <h5 class="card-title">Retirés au bureau</h5>
                <p class="card-text display-6">{{ $colisLivreBureau }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white h-100">
            <div class="card-body">
                <h5 class="card-title">Montant encaissé aujourd'hui</h5>
                <p class="card-text display-6">
                    {{ number_format($montantPayeAujourdHui ?? 0, 0, ',', ' ') }} F CFA
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white h-100">
            <div class="card-body">
                <h5 class="card-title">Montant encaissé ce mois-ci</h5>
                <p class="card-text display-6">
                    {{ number_format($montantPayeMois ?? 0, 0, ',', ' ') }} F CFA
                </p>
            </div>
        </div>
    </div>
</div>

    {{-- Raccourcis actions --}}
    <div class="mt-4">
        <a href="{{ route('agent.colis.create') }}" class="btn btn-primary me-2">Enregistrer un colis</a>
        <a href="{{ route('agent.feuilles.reception.form') }}" class="btn btn-outline-primary me-2">Enregistrer un sac reçu</a>
        <a href="{{ route('agent.colis.retrait.form') }}" class="btn btn-outline-secondary me-2">Rechercher un colis à retirer</a>
        <a href="{{ route('agent.colis.livraison.index') }}" class="btn btn-outline-warning">Préparer une livraison à domicile</a>
    </div>

    {{-- Derniers colis --}}
    <div class="card mt-4">
        <div class="card-header">
            Derniers colis liés à ce bureau
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>Contenu</th>
                            <th>Poids</th>
                            <th>Statut</th>
                            <th>Bureau origine</th>
                            <th>Bureau destinataire</th>
                            <th>Date création</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($derniersColis as $c)
                            <tr>
                                <td>{{ $c->reference }}</td>
                                <td>{{ $c->contenu }}</td>
                                <td>{{ $c->poids }} kg</td>
                                <td>{{ $c->statuCourant }}</td>
                                <td>{{ optional($c->bureauOrigine)->nom ?? '-' }}</td>
                                <td>{{ optional($c->bureauDestinataire)->nom ?? '-' }}</td>
                                <td>{{ $c->dateCreation }}</td>
                                <td>
                                    <a href="{{ route('agent.colis.show', $c) }}" class="btn btn-sm btn-outline-primary">
                                        Détails
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center p-3">
                                    Aucun colis pour le moment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Derniers paiements --}}
<div class="card mt-4">
    <div class="card-header">
        Derniers paiements encaissés
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Référence colis</th>
                        <th>Montant</th>
                        <th>Moyen</th>
                        <th>Type</th>
                        <th>Date paiement</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($derniersPaiements ?? [] as $p)
                        <tr>
                            <td>{{ optional($p->colis)->reference }}</td>
                            <td>{{ number_format($p->montant, 0, ',', ' ') }} F CFA</td>
                            <td>{{ $p->moyenPaiement }}</td>
                            <td>{{ $p->typePaiement }}</td>
                            <td>{{ $p->datePaiement }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center p-3">
                                Aucun paiement enregistré récemment.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
