{{-- resources/views/commercant/colis/index.blade.php --}}
@extends('commercant.layouts.app')

@section('title', 'Mes colis - YONEMAKO')

@section('content')
<div class="container-fluid px-0">

    {{-- En-tête avec dégradé orange --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                                <i class="fas fa-boxes fa-2x text-white"></i>
                            </div>
                            <div class="text-white">
                                <h1 class="h3 mb-1 fw-bold">Mes colis</h1>
                                <p class="mb-0 opacity-75">
                                    <i class="fas fa-box me-1"></i>
                                    {{ $colis->total() }} colis au total
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('commercant.colis.create') }}" class="btn btn-light fw-bold" style="border-radius: 50px; padding: 0.5rem 1.5rem;">
                            <i class="fas fa-plus-circle me-2"></i>
                            Nouveau colis
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filtres --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('commercant.colis.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small text-muted">Statut</label>
                    <select name="statut" class="form-select">
                        <option value="">Tous les statuts</option>
                        @foreach($statuts as $key => $label)
                            <option value="{{ $key }}" {{ request('statut') == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label small text-muted">Date début</label>
                    <input type="date" name="date_debut" class="form-control" value="{{ request('date_debut') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label small text-muted">Date fin</label>
                    <input type="date" name="date_fin" class="form-control" value="{{ request('date_fin') }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label small text-muted">Référence</label>
                    <input type="text" name="recherche" class="form-control" placeholder="Rechercher..." value="{{ request('recherche') }}">
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100" style="background: #ffd078; border: none; color: #2c1a0a;">
                        <i class="fas fa-search me-2"></i> Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Liste des colis --}}
    <div class="card">
        <div class="card-body p-0">
            @if($colis->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Référence</th>
                                <th>Destinataire</th>
                                <th>Contenu</th>
                                <th>Poids</th>
                                <th>Statut</th>
                                <th>Montant</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($colis as $colisItem)
                                <tr>
                                    <td>
                                        <span class="fw-bold" style="color: #2c1a0a;">{{ $colisItem->reference }}</span>
                                    </td>
                                    <td>
                                        {{ $colisItem->destinataire_prenom }} {{ $colisItem->destinataire_nom }}
                                        <br>
                                        <small class="text-muted">{{ $colisItem->destinataire_telephone }}</small>
                                    </td>
                                    <td>{{ Str::limit($colisItem->contenu, 30) }}</td>
                                    <td>{{ $colisItem->poids }} kg</td>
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
                                        <span class="badge bg-{{ $statutColors[$colisItem->statuCourant] ?? 'secondary' }}">
                                            {{ $statutLibelle[$colisItem->statuCourant] ?? $colisItem->statuCourant }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="fw-bold">{{ number_format($colisItem->montant, 0, ',', ' ') }} FCFA</span>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ \Carbon\Carbon::parse($colisItem->dateCreation)->format('d/m/Y') }}
                                        </small>
                                    </td>
                                    <td>
                                       <a href="{{ route('commercant.colis.show', ['coli' => $colisItem->id]) }}"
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
                    {{ $colis->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-box-open fa-4x mb-4" style="color: #ffd078;"></i>
                    <h5 class="text-muted">Aucun colis trouvé</h5>
                    <p class="text-muted">Commencez à expédier vos colis dès maintenant.</p>
                    <a href="{{ route('commercant.colis.create') }}" class="btn btn-primary" style="background: #ffd078; border: none; color: #2c1a0a;">
                        <i class="fas fa-plus-circle me-2"></i> Créer un colis
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
