@extends('layouts.agent')

@section('title', 'Tableau de bord')

@section('content')
<div class="px-4 py-4 container-fluid">

    {{-- En-tête avec dégradé --}}
    <div class="mb-4 row">
        <div class="col-12">
            <div class="border-0 shadow-sm card" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="p-4 card-body">
                    <div class="flex-wrap gap-3 d-flex justify-content-between align-items-center">
                        <div class="text-white">
                            <div class="gap-3 mb-2 d-flex align-items-center">
                                <div class="p-2 bg-white bg-opacity-25 rounded-circle">
                                    <i class="fas fa-chart-line fa-2x"></i>
                                </div>
                                <div>
                                    <h1 class="mb-1 h3 fw-bold">Tableau de bord</h1>
                                    <p class="mb-0 opacity-75">
                                        <i class="fas fa-building me-1"></i>
                                        Bureau : <strong>{{ $bureau->nom ?? 'Non affecté' }}</strong>
                                        @if(isset($bureau->codeInterne))
                                        ({{ $bureau->codeInterne }})
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <span class="px-3 py-2 bg-white badge text-dark">
                                <i class="fas fa-calendar-alt me-1" style="color: #ffd078;"></i>
                                {{ \Carbon\Carbon::now()->locale('fr')->translatedFormat('l d F Y') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(! $hasBureau)
        <div class="row">
            <div class="col-12">
                <div class="border-0 shadow-sm alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Vous n'êtes affecté à aucun bureau. Veuillez contacter l'administrateur.
                </div>
            </div>
        </div>
    @else

    {{-- ALERTES DE SÉCURITÉ ET RAPPELS --}}
    @php
        // Statistiques pour les alertes
        $colisUrgents = \App\Models\Coli::where('bureau_destinataire_id', $bureau->id)
            ->where('statuCourant', 'PRET_RETRAIT_BUREAU')
            ->where('datelimite', '<', now())
            ->count();

        $colisDemain = \App\Models\Coli::where('bureau_destinataire_id', $bureau->id)
            ->where('statuCourant', 'PRET_RETRAIT_BUREAU')
            ->whereDate('datelimite', \Carbon\Carbon::tomorrow())
            ->count();

        $colisProches = \App\Models\Coli::where('bureau_destinataire_id', $bureau->id)
            ->where('statuCourant', 'PRET_RETRAIT_BUREAU')
            ->whereBetween('datelimite', [now(), now()->addDays(2)])
            ->whereDate('datelimite', '!=', \Carbon\Carbon::tomorrow())
            ->count();

        $colisRetourEnCours = \App\Models\Coli::where('bureau_destinataire_id', $bureau->id)
            ->where('statuCourant', 'EN_RETOUR_ORIGINE')
            ->count();

        // ALERTE : Retours arrivés au bureau d'origine
        $retoursArrives = \App\Models\Coli::where('bureau_destinataire_id', $bureau->id)
            ->where('statuCourant', 'ARRIVE_AU_BUREAU_DEST')
            ->whereNotNull('dateRetourInitie')
            ->count();
    @endphp

    {{-- Bannière d'alerte urgente (colis à retourner) --}}
    @if($colisUrgents > 0)
        <div class="mb-4 border-0 shadow-lg alert alert-danger alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center">
                <div class="p-2 bg-opacity-25 bg-danger rounded-circle me-3">
                    <i class="text-white fas fa-exclamation-triangle fa-2x"></i>
                </div>
                <div>
                    <strong class="d-block fs-5">{{ $colisUrgents }} colis urgent(s) à retourner !</strong>
                    <small>Ces colis ont dépassé leur date limite de retrait. Un retour doit être initié immédiatement.</small>
                </div>
                <div class="ms-auto">
                    <a href="{{ route('agent.retours.liste') }}" class="btn btn-danger">
                        <i class="fas fa-undo-alt me-1"></i>Gérer les retours
                    </a>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @elseif($colisDemain > 0)
        <div class="mb-4 border-0 shadow-lg alert alert-warning alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center">
                <div class="p-2 bg-opacity-25 bg-warning rounded-circle me-3">
                    <i class="text-white fas fa-clock fa-2x"></i>
                </div>
                <div>
                    <strong class="d-block fs-5">{{ $colisDemain }} colis expirent demain !</strong>
                    <small>Dernier délai pour le retrait de ces colis. Contactez les destinataires.</small>
                </div>
                <div class="ms-auto">
                    <a href="{{ route('agent.colis.index', ['filter' => 'delai_proche']) }}" class="btn btn-warning">
                        <i class="fas fa-eye me-1"></i>Voir les colis
                    </a>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @elseif($colisProches > 0)
        <div class="mb-4 border-0 shadow-lg alert alert-info alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center">
                <div class="p-2 bg-opacity-25 bg-info rounded-circle me-3">
                    <i class="text-white fas fa-calendar-alt fa-2x"></i>
                </div>
                <div>
                    <strong class="d-block fs-5">{{ $colisProches }} colis expirent dans les 2 jours</strong>
                    <small>Pensez à contacter les destinataires pour les informer du retrait.</small>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ALERTE : Retours arrivés au bureau d'origine --}}
    @if($retoursArrives > 0)
        <div class="mb-4 border-0 shadow-lg alert alert-info alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-undo-alt fa-2x me-3" style="color: #ffd078;"></i>
                <div>
                    <strong class="d-block fs-5">{{ $retoursArrives }} colis de retour arrivés</strong>
                    <small>Ces colis sont de retour au bureau d'origine et doivent être mis en guichet.</small>
                </div>
                <div class="ms-auto">
                    <a href="{{ route('agent.colis.index', ['filter' => 'retours']) }}" class="btn btn-sm" style="background: #ffd078; color: #2c1a0a;">
                        <i class="fas fa-eye me-1"></i>Voir les retours
                    </a>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Notification de retour en cours --}}
    @if($colisRetourEnCours > 0)
        <div class="mb-4 border-0 shadow-sm alert alert-secondary alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-truck fa-2x me-3" style="color: #ffd078;"></i>
                <div>
                    <strong class="d-block">{{ $colisRetourEnCours }} colis en cours de retour</strong>
                    <small>Ces colis sont actuellement en transit vers leur bureau d'origine.</small>
                </div>
                <div class="ms-auto">
                    <a href="{{ route('agent.retours.liste') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-eye me-1"></i>Suivre les retours
                    </a>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Cartes statistiques --}}
    <div class="mb-4 row g-4">
        <div class="col-md-6 col-xl-3">
            <div class="border-0 shadow-sm card h-100" style="border-top: 4px solid #ffd078;">
                <div class="card-body">
                    <div class="mb-3 d-flex align-items-center justify-content-between">
                        <div class="p-3 rounded" style="background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-plus-square fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <div class="dropdown">
                            <button class="p-0 btn btn-link text-muted" data-bs-toggle="dropdown">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{ route('agent.colis.create') }}">
                                    <i class="fas fa-plus me-2"></i>Nouveau colis
                                </a>
                            </div>
                        </div>
                    </div>
                    <h6 class="mb-2 text-muted text-uppercase small">Colis enregistrés</h6>
                    <h3 class="mb-0 fw-bold">{{ $colisAujourdHui ?? 0 }}</h3>
                    <small class="text-muted">Aujourd'hui</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="border-0 shadow-sm card h-100" style="border-top: 4px solid #ffd078;">
                <div class="card-body">
                    <div class="mb-3 d-flex align-items-center justify-content-between">
                        <div class="p-3 rounded" style="background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-truck fa-2x" style="color: #ffd078;"></i>
                        </div>
                    </div>
                    <h6 class="mb-2 text-muted text-uppercase small">En attente d'expédition</h6>
                    <h3 class="mb-0 fw-bold">{{ $colisEnAttenteExp ?? 0 }}</h3>
                    <small class="text-muted">Colis à expédier</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="border-0 shadow-sm card h-100" style="border-top: 4px solid #ffd078;">
                <div class="card-body">
                    <div class="mb-3 d-flex align-items-center justify-content-between">
                        <div class="p-3 rounded" style="background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-archive fa-2x" style="color: #ffd078;"></i>
                        </div>
                    </div>
                    <h6 class="mb-2 text-muted text-uppercase small">Colis arrivés</h6>
                    <h3 class="mb-0 fw-bold">{{ $colisArrives ?? 0 }}</h3>
                    <small class="text-muted">Dans ce bureau</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="border-0 shadow-sm card h-100" style="border-top: 4px solid #28a745;">
                <div class="card-body">
                    <div class="mb-3 d-flex align-items-center justify-content-between">
                        <div class="p-3 rounded" style="background: rgba(40, 167, 69, 0.15);">
                            <i class="fas fa-money-bill-wave fa-2x text-success"></i>
                        </div>
                    </div>
                    <h6 class="mb-2 text-muted text-uppercase small">Montant encaissé</h6>
                    <h4 class="mb-0 fw-bold text-success">{{ number_format($montantPayeAujourdHui ?? 0, 0, ',', ' ') }}</h4>
                    <small class="text-muted">F CFA aujourd'hui</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Cartes supplémentaires pour les retours --}}
    <div class="mb-4 row g-4">
        <div class="col-md-4">
            <div class="border-0 shadow-sm card h-100" style="border-top: 4px solid #dc3545;">
                <div class="card-body">
                    <div class="mb-3 d-flex align-items-center justify-content-between">
                        <div class="p-3 rounded" style="background: rgba(220, 53, 69, 0.15);">
                            <i class="fas fa-clock fa-2x text-danger"></i>
                        </div>
                    </div>
                    <h6 class="mb-2 text-muted text-uppercase small">À retourner</h6>
                    <h3 class="mb-0 fw-bold text-danger">{{ $colisUrgents }}</h3>
                    <small class="text-muted">Date limite dépassée</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="border-0 shadow-sm card h-100" style="border-top: 4px solid #ffc107;">
                <div class="card-body">
                    <div class="mb-3 d-flex align-items-center justify-content-between">
                        <div class="p-3 rounded" style="background: rgba(255, 193, 7, 0.15);">
                            <i class="fas fa-hourglass-half fa-2x text-warning"></i>
                        </div>
                    </div>
                    <h6 class="mb-2 text-muted text-uppercase small">Expire bientôt</h6>
                    <h3 class="mb-0 fw-bold text-warning">{{ $colisDemain + $colisProches }}</h3>
                    <small class="text-muted">Dans les 2 jours</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="border-0 shadow-sm card h-100" style="border-top: 4px solid #17a2b8;">
                <div class="card-body">
                    <div class="mb-3 d-flex align-items-center justify-content-between">
                        <div class="p-3 rounded" style="background: rgba(23, 162, 184, 0.15);">
                            <i class="fas fa-undo-alt fa-2x text-info"></i>
                        </div>
                    </div>
                    <h6 class="mb-2 text-muted text-uppercase small">Retours en cours</h6>
                    <h3 class="mb-0 fw-bold text-info">{{ $colisRetourEnCours }}</h3>
                    <small class="text-muted">Vers bureau d'origine</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Actions rapides --}}
    <div class="mb-4 row">
        <div class="col-12">
            <div class="border-0 shadow-sm card">
                <div class="p-4 card-body">
                    <h6 class="mb-3 text-uppercase" style="color: #b8860b;">
                        <i class="fas fa-bolt me-2"></i>Actions rapides
                    </h6>
                    <div class="flex-wrap gap-2 d-flex">
                        <a href="{{ route('agent.colis.create') }}" class="btn" style="background: #ffd078; color: #2c1a0a;">
                            <i class="fas fa-paper-plane me-2"></i>Enregistrer un colis
                        </a>
                        <a href="{{ route('agent.feuilles.reception.form') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-box-open me-2"></i>Enregistrer un sac reçu
                        </a>
                        <a href="{{ route('agent.colis.retrait.form') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-hand-holding-heart me-2"></i>Remettre un colis
                        </a>
                        <a href="{{ route('agent.colis.livraison.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-truck me-2"></i>Préparer livraison
                        </a>
                        <a href="{{ route('agent.tracking.form') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-search me-2"></i>Traquer un colis
                        </a>
                        <a href="{{ route('agent.retours.liste') }}" class="btn btn-outline-danger">
                            <i class="fas fa-undo-alt me-2"></i>Gérer les retours
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Derniers colis --}}
        <div class="col-lg-7">
            <div class="border-0 shadow-sm card">
                <div class="pt-4 bg-white border-0 card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 text-uppercase" style="color: #b8860b;">
                            <i class="fas fa-clock me-2"></i>Derniers colis
                        </h6>
                        <span class="badge" style="background: #ffd078; color: #2c1a0a;">
                            Total : {{ $derniersColis->count() }}
                        </span>
                    </div>
                </div>
                <div class="p-0 card-body">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th class="small text-uppercase">Référence</th>
                                    <th class="small text-uppercase">Contenu</th>
                                    <th class="small text-uppercase">Poids</th>
                                    <th class="small text-uppercase">Statut</th>
                                    <th class="small text-uppercase">Date limite</th>
                                    <th class="text-end small text-uppercase">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($derniersColis as $c)
                                    @php
                                        $status = $c->statuCourant;
                                        $badgeClass = match ($status) {
                                            'ENREGISTRE'               => 'bg-secondary',
                                            'EN_EXPEDITION'            => 'bg-info',
                                            'ARRIVE_AU_BUREAU_DEST',
                                            'PRET_RETRAIT_BUREAU'      => 'bg-primary',
                                            'LIVRE_BUREAU',
                                            'LIVRE_DOMICILE'           => 'bg-success',
                                            'ECHEC_LIVRAISON_DOM',
                                            'EN_RETOUR_ORIGINE',
                                            'RETOURNE_ORIGINE'         => 'bg-danger',
                                            default                    => 'bg-light text-dark',
                                        };
                                        $estDepasse = $c->datelimite && \Carbon\Carbon::parse($c->datelimite)->isPast() && $c->statuCourant === 'PRET_RETRAIT_BUREAU';
                                    @endphp
                                    <tr>
                                        <td class="fw-semibold small">{{ $c->reference }}</td>
                                        <td class="small">{{ Str::limit($c->contenu, 30) }}</td>
                                        <td class="small">{{ $c->poids }} kg</td>
                                        <td>
                                            <span class="badge {{ $badgeClass }}">
                                                <i class="fas fa-circle me-1" style="font-size: 6px;"></i>
                                                {{ $c->statuCourantLabel ?? $c->statuCourant }}
                                            </span>
                                            @if($estDepasse)
                                                <span class="badge bg-danger ms-1">
                                                    <i class="fas fa-exclamation-triangle"></i> Retour
                                                </span>
                                            @endif
                                        </td>
                                        <td class="small">
                                            {{ $c->datelimite?->format('d/m/Y') ?? '-' }}
                                            @if($estDepasse)
                                                <span class="text-danger">(Dépassé)</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('agent.colis.show', $c) }}"
                                               class="btn btn-sm"
                                               style="background: #ffd078; color: #2c1a0a;">
                                                <i class="fas fa-eye me-1"></i>Voir
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-4 text-center text-muted">
                                            <i class="mb-2 fas fa-inbox fa-2x d-block"></i>
                                            Aucun colis pour le moment
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($derniersColis->count() > 0)
                <div class="pt-0 pb-4 bg-white border-0 card-footer">
                    <a href="{{ route('agent.colis.index') }}" class="btn btn-link text-decoration-none" style="color: #b8860b;">
                        Voir tous les colis <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
                @endif
            </div>
        </div>

        {{-- Derniers paiements --}}
        <div class="col-lg-5">
            <div class="border-0 shadow-sm card">
                <div class="pt-4 bg-white border-0 card-header">
                    <h6 class="mb-0 text-uppercase" style="color: #b8860b;">
                        <i class="fas fa-credit-card me-2"></i>Derniers paiements
                    </h6>
                </div>
                <div class="p-0 card-body">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th class="small text-uppercase">Colis</th>
                                    <th class="small text-uppercase">Montant</th>
                                    <th class="small text-uppercase">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($derniersPaiements ?? [] as $p)
                                    <td>
                                        <td class="small fw-semibold">{{ optional($p->colis)->reference ?? '-' }}</td>
                                        <td class="small text-success fw-semibold">{{ number_format($p->montant, 0, ',', ' ') }} F CFA</td>
                                        <td class="small">
                                            @php
                                                $date = $p->datePaiement ?? $p->created_at;
                                            @endphp
                                            @if($date instanceof \Carbon\Carbon)
                                                {{ $date->format('d/m/Y H:i') }}
                                            @else
                                                {{ $date }}
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="py-4 text-center text-muted">
                                            <i class="mb-2 fas fa-receipt fa-2x d-block"></i>
                                            Aucun paiement enregistré
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<style>
    .card {
        transition: transform 0.2s, box-shadow 0.2s;
        border-radius: 12px !important;
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1) !important;
    }

    .btn-outline-secondary:hover {
        background-color: #ffd078;
        border-color: #ffd078;
        color: #2c1a0a;
    }

    .table tbody tr {
        transition: background-color 0.2s;
    }

    .table tbody tr:hover {
        background-color: rgba(255, 208, 120, 0.05);
    }

    .alert {
        border-left: 4px solid;
        border-radius: 12px;
    }

    .alert-danger {
        border-left-color: #dc3545;
    }

    .alert-warning {
        border-left-color: #ffc107;
    }

    .alert-info {
        border-left-color: #17a2b8;
    }

    .alert-secondary {
        border-left-color: #ffd078;
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem !important;
        }

        .alert .d-flex {
            flex-direction: column;
            text-align: center;
        }

        .alert .ms-auto {
            margin-top: 10px;
        }
    }
</style>
@endsection
