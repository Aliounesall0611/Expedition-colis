@extends('layouts.agent')

@section('title', 'Gestion des retours de colis')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête avec dégradé orange --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                            <i class="fas fa-undo-alt fa-2x text-white"></i>
                        </div>
                        <div class="text-white">
                            <h1 class="h3 mb-1 fw-bold">Gestion des retours</h1>
                            <p class="mb-0 opacity-75">
                                <i class="fas fa-boxes me-1"></i>
                                Colis à retourner et retours en cours vers le bureau d'origine
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Messages flash --}}
    @if(session('success'))
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle fa-2x me-3"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                        <div>{{ session('error') }}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
    @endif

    {{-- Cartes statistiques --}}
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #dc3545;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(220, 53, 69, 0.15);">
                            <i class="fas fa-clock fa-2x text-danger"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">À retourner</h6>
                    <h3 class="fw-bold mb-0 text-danger">{{ $colisARetourner->count() }}</h3>
                    <small class="text-muted">Colis avec date limite dépassée</small>
                </div>
            </div>
        </div>

        {{-- Retours arrivés --}}
<div class="col-md-4">
    <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #17a2b8;">
        <div class="card-body">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="rounded p-3" style="background: rgba(23, 162, 184, 0.15);">
                    <i class="fas fa-flag-checkered fa-2x text-info"></i>
                </div>
            </div>
            <h6 class="text-muted text-uppercase small mb-2">Retours arrivés</h6>
            <h3 class="fw-bold mb-0 text-info">{{ $retoursArrives->count() }}</h3>
            <small class="text-muted">À réceptionner au bureau d'origine</small>
        </div>
    </div>
</div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #28a745;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(40, 167, 69, 0.15);">
                            <i class="fas fa-check-circle fa-2x text-success"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Retournés</h6>
                    <h3 class="fw-bold mb-0 text-success">
                        {{ \App\Models\coli::where('statuCourant', 'RETOURNE_ORIGINE')->count() }}
                    </h3>
                    <small class="text-muted">Colis réceptionnés à l'origine</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Colis à retourner --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-clock me-2" style="color: #ffd078;"></i>Colis à retourner (date limite dépassée)
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="small text-uppercase">Référence</th>
                                    <th class="small text-uppercase">Destinataire</th>
                                    <th class="small text-uppercase">Date limite</th>
                                    <th class="small text-uppercase">Jours dépassés</th>
                                    <th class="text-end small text-uppercase">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($colisARetourner as $c)
                                    @php
                                        $joursDepasses = Carbon\Carbon::parse($c->datelimite)->diffInDays(now());
                                    @endphp
                                    <tr>
                                        <td class="fw-semibold">
                                            <i class="fas fa-box me-2" style="color: #ffd078;"></i>
                                            {{ $c->reference }}
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <span>{{ $c->destinataire_prenom }} {{ $c->destinataire_nom }}</span>
                                                <small class="text-muted">
                                                    <i class="fas fa-phone-alt me-1"></i>{{ $c->destinataire_telephone }}
                                                </small>
                                            </div>
                                        </td>
                                        <td>
                                            <i class="far fa-calendar-alt me-1"></i>
                                            {{ $c->datelimite?->format('d/m/Y') ?? '-' }}
                                        </td>
                                        <td class="text-danger fw-semibold">
                                            <i class="fas fa-hourglass-end me-1"></i>
                                            {{ $joursDepasses }} jour(s)
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('agent.retours.initier.form', $c) }}"
                                               class="btn btn-sm" style="background: #dc3545; color: white;">
                                                <i class="fas fa-undo-alt me-1"></i>Initier retour
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <i class="fas fa-check-circle fa-3x mb-2" style="color: #28a745;"></i>
                                            <p class="text-muted mb-0">Aucun colis à retourner</p>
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

    {{-- Retours en cours --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-truck me-2" style="color: #ffd078;"></i>Retours en cours vers l'origine
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="small text-uppercase">Référence</th>
                                    <th class="small text-uppercase">Destinataire</th>
                                    <th class="small text-uppercase">Date initiation</th>
                                    <th class="small text-uppercase">Bureau origine</th>
                                    <th class="text-end small text-uppercase">Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($retoursEnCours as $c)
                                    <tr>
                                        <td class="fw-semibold">
                                            <i class="fas fa-box me-2" style="color: #ffd078;"></i>
                                            {{ $c->reference }}
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <span>{{ $c->destinataire_prenom }} {{ $c->destinataire_nom }}</span>
                                                <small class="text-muted">
                                                    <i class="fas fa-phone-alt me-1"></i>{{ $c->destinataire_telephone }}
                                                </small>
                                            </div>
                                        </td>
                                        <td>
                                            <i class="far fa-calendar-alt me-1"></i>
                                            {{ $c->dateRetourInitie?->format('d/m/Y') ?? '-' }}
                                        </td>
                                        <td>
                                            <i class="fas fa-building me-1"></i>
                                            {{ optional($c->bureauOrigine)->nom ?? '-' }}
                                        </td>
                                        <td class="text-end">
                                            <span class="badge bg-info">
                                                <i class="fas fa-spinner fa-spin me-1"></i>En transit
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <i class="fas fa-truck fa-3x mb-2" style="color: #ffd078;"></i>
                                            <p class="text-muted mb-0">Aucun retour en cours</p>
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

    {{-- Retours arrivés au bureau d'origine --}}
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4">
                <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                    <i class="fas fa-flag-checkered me-2" style="color: #17a2b8;"></i>
                    Retours arrivés au bureau d'origine
                </h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="small text-uppercase">Référence</th>
                                <th class="small text-uppercase">Destinataire original</th>
                                <th class="small text-uppercase">Bureau de retour</th>
                                <th class="small text-uppercase">Date initiation</th>
                                <th class="small text-uppercase">Date arrivée</th>
                                <th class="text-end small text-uppercase">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($retoursArrives as $c)
                                <tr>
                                    <td class="fw-semibold">
                                        <i class="fas fa-box me-2" style="color: #ffd078;"></i>
                                        {{ $c->reference }}
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span>{{ $c->destinataire_prenom }} {{ $c->destinataire_nom }}</span>
                                            <small class="text-muted">
                                                <i class="fas fa-phone-alt me-1"></i>{{ $c->destinataire_telephone }}
                                            </small>
                                        </div>
                                    </td>
                                    <td>
                                        <i class="fas fa-building me-1"></i>
                                        {{ optional($c->bureauDestinataire)->nom ?? '-' }}
                                    </td>
                                    <td>
                                        <i class="far fa-calendar-alt me-1"></i>
                                        {{ $c->dateRetourInitie?->format('d/m/Y') ?? '-' }}
                                    </td>
                                    <td>
                                        <i class="far fa-calendar-alt me-1"></i>
                                        {{ $c->updated_at?->format('d/m/Y') ?? '-' }}
                                    </td>
                                    <td class="text-end">
                                        <form action="{{ route('agent.colis.confirmer-reception-retour', $c) }}"
                                              method="POST"
                                              class="d-inline">
                                            @csrf
                                            <button type="submit"
                                                    class="btn btn-sm btn-success"
                                                    onclick="return confirm('Confirmer la réception définitive de ce colis retourné ?');">
                                                <i class="fas fa-check-double me-1"></i>Réceptionner
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="fas fa-check-circle fa-3x mb-2" style="color: #17a2b8;"></i>
                                        <p class="text-muted mb-0">Aucun retour arrivé à réceptionner</p>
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

    {{-- Bouton d'action supplémentaire --}}
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-3">
                    <i class="fas fa-info-circle me-2" style="color: #ffd078;"></i>
                    <span class="text-muted">Les colis marqués comme "En retour vers l'origine" seront réceptionnés par le bureau d'origine.</span>
                </div>
            </div>
        </div>
    </div>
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
    .table tbody tr {
        transition: background-color 0.2s;
    }
    .table tbody tr:hover {
        background-color: rgba(255, 208, 120, 0.05);
    }
</style>
@endsection
