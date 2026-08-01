{{-- resources/views/directeur/sacs/show.blade.php --}}
@extends('layouts.directeur')

@section('title', 'Détails du sac - ' . $sac->reference)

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
                                <i class="fas fa-sack fa-2x text-white"></i>
                            </div>
                            <div class="text-white">
                                <h1 class="h3 mb-1 fw-bold">{{ $sac->reference }}</h1>
                                <p class="mb-0 opacity-75">
                                    <i class="fas fa-boxes me-1"></i>
                                    {{ $sac->colis->count() }} colis dans ce sac
                                </p>
                            </div>
                        </div>
                        <div>
                            @php
                                $etatColors = [
                                    'PANIFIER' => 'warning',
                                    'EN_COURS' => 'info',
                                    'TERMINER' => 'success',
                                ];
                                $etatLabels = [
                                    'PANIFIER' => 'Planifié',
                                    'EN_COURS' => 'En cours',
                                    'TERMINER' => 'Terminé',
                                ];
                            @endphp
                            <span class="badge bg-{{ $etatColors[$sac->etat] ?? 'secondary' }} px-3 py-2 fs-6">
                                {{ $etatLabels[$sac->etat] ?? $sac->etat }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Informations --}}
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-uppercase text-muted small mb-3">Trajet</h6>
                    <p class="mb-1">
                        <i class="fas fa-flag-checkered me-2" style="color: #ffd078;"></i>
                        <strong>Départ:</strong> {{ $sac->bureauDepart->nom ?? 'N/A' }}
                    </p>
                    <p class="mb-0">
                        <i class="fas fa-flag me-2" style="color: #ffd078;"></i>
                        <strong>Arrivée:</strong> {{ $sac->bureauArrivee->nom ?? 'N/A' }}
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-uppercase text-muted small mb-3">Convoyeur</h6>
                    @if($sac->convoyeur)
                        <p class="mb-1">
                            <i class="fas fa-user me-2" style="color: #ffd078;"></i>
                            <strong>{{ $sac->convoyeur->user->prenom ?? '' }} {{ $sac->convoyeur->user->nom ?? '' }}</strong>
                        </p>
                        <p class="mb-0">
                            <i class="fas fa-phone me-2" style="color: #ffd078;"></i>
                            {{ $sac->convoyeur->user->telephone ?? 'N/A' }}
                        </p>
                    @else
                        <p class="text-muted">Aucun convoyeur affecté</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-uppercase text-muted small mb-3">Informations</h6>
                    <p class="mb-1">
                        <i class="fas fa-calendar me-2" style="color: #ffd078;"></i>
                        <strong>Créé le:</strong> {{ $sac->created_at->format('d/m/Y H:i') }}
                    </p>
                    <p class="mb-0">
                        <i class="fas fa-box me-2" style="color: #ffd078;"></i>
                        <strong>Colis:</strong> {{ $sac->colis->count() }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Liste des colis dans le sac --}}
    <div class="card">
        <div class="card-header bg-white border-0 pt-4">
            <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                <i class="fas fa-boxes me-2" style="color: #ffd078;"></i>
                Colis dans ce sac
            </h6>
        </div>
        <div class="card-body">
            @if($sac->colis->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Référence</th>
                                <th>Destinataire</th>
                                <th>Contenu</th>
                                <th>Statut</th>
                                <th>Montant</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sac->colis as $colis)
                                <tr>
                                    <td>
                                        <span class="fw-bold" style="color: #b8860b;">{{ $colis->reference }}</span>
                                    </td>
                                    <td>{{ $colis->destinataire_prenom }} {{ $colis->destinataire_nom }}</td>
                                    <td>{{ $colis->contenu }}</td>
                                    <td>
                                        <span class="badge bg-{{ $colis->statuCourant === 'EN_EXPEDITION' ? 'info' : 'secondary' }}">
                                            {{ $colis->statuCourant }}
                                        </span>
                                    </td>
                                    <td>{{ number_format($colis->montant, 0, ',', ' ') }} FCFA</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-box-open fa-3x mb-3" style="color: #ffd078;"></i>
                    <p class="text-muted">Aucun colis dans ce sac.</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Actions --}}
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('directeur.sacs.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>
                            Retour à la liste
                        </a>
                        @if(!$sac->convoyeur && $sac->etat === 'PANIFIER')
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#affecterConvoyeurModal" style="background: #ffd078; border: none; color: #2c1a0a;">
                                <i class="fas fa-user-plus me-2"></i>
                                Affecter un convoyeur
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Affecter Convoyeur --}}
<div class="modal fade" id="affecterConvoyeurModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Affecter un convoyeur</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('directeur.sacs.affecter-convoyeur', $sac) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Convoyeur</label>
                        <select name="convoyeur_id" class="form-select" required>
                            <option value="">Sélectionner un convoyeur</option>
                            @foreach(\App\Models\convoyeur::with('user')->get() as $convoyeur)
                                <option value="{{ $convoyeur->id }}">
                                    {{ $convoyeur->user->prenom ?? '' }} {{ $convoyeur->user->nom ?? '' }}
                                    ({{ $convoyeur->matricule ?? 'N/A' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary" style="background: #ffd078; border: none; color: #2c1a0a;">
                        <i class="fas fa-check me-2"></i>
                        Affecter
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
