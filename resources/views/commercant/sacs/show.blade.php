{{-- resources/views/commercant/sacs/show.blade.php --}}
@php
    use Illuminate\Support\Str;
@endphp
@extends('commercant.layouts.app')

@section('title', 'Détails du sac - ' . ($sac->reference ?? 'N/A'))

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
                                <i class="fas fa-boxes fa-2x text-white"></i>
                            </div>
                            <div class="text-white">
                                <h1 class="h3 mb-1 fw-bold">{{ $sac->reference ?? 'N/A' }}</h1>
                                <p class="mb-0 opacity-75">
                                    <i class="fas fa-boxes me-1"></i>
                                    {{ $sac->colis->count() }} colis dans ce sac
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('commercant.sacs.index') }}" class="btn btn-light fw-bold" style="border-radius: 50px; padding: 0.5rem 1.5rem;">
                            <i class="fas fa-arrow-left me-2"></i>
                            Retour
                        </a>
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
                        <strong>Départ:</strong> {{ $sac->bureauDepart->nom ?? $sac->bureau_exp ?? 'N/A' }}
                    </p>
                    <p class="mb-0">
                        <i class="fas fa-flag me-2" style="color: #ffd078;"></i>
                        <strong>Arrivée:</strong> {{ $sac->bureauArrivee->nom ?? $sac->bureau_dest ?? 'N/A' }}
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
                        <p class="text-muted">En attente d'affectation</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-uppercase text-muted small mb-3">Statut</h6>
                    @php
                        $etatColors = [
                            'PANIFIER' => 'warning',
                            'EN_COURS' => 'info',
                            'TERMINER' => 'success',
                        ];
                        $etatLabels = [
                            'PANIFIER' => 'En attente d\'affectation',
                            'EN_COURS' => 'En cours de transport',
                            'TERMINER' => 'Terminé',
                        ];
                    @endphp
                    <span class="badge bg-{{ $etatColors[$sac->etat] ?? 'secondary' }} px-3 py-2 fs-6">
                        {{ $etatLabels[$sac->etat] ?? $sac->etat }}
                    </span>
                    <p class="mt-2 mb-0 small text-muted">
                        <i class="fas fa-calendar me-1"></i>
                        Créé le {{ $sac->created_at->format('d/m/Y H:i') }}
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
        <div class="card-body p-0">
            @if($sac->colis->count() > 0)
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
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sac->colis as $colis)
                                <tr>
                                    <td>
                                        <span class="fw-bold" style="color: #b8860b;">{{ $colis->reference }}</span>
                                    </td>
                                    <td>{{ $colis->destinataire_prenom }} {{ $colis->destinataire_nom }}</td>
                                    <td>{{ Str::limit($colis->contenu, 30) }}</td>
                                    <td>{{ $colis->poids }} kg</td>
                                    <td>
                                        @php
                                            $statutColors = [
                                                'ENREGISTRE' => 'secondary',
                                                'EN_EXPEDITION' => 'info',
                                                'ARRIVE_AU_BUREAU_DEST' => 'primary',
                                                'PRET_RETRAIT_BUREAU' => 'warning',
                                                'LIVRE_BUREAU' => 'success',
                                                'LIVRE_DOMICILE' => 'success',
                                                'ECHEC_LIVRAISON_DOM' => 'danger',
                                            ];
                                            $statutLabels = [
                                                'ENREGISTRE' => 'Enregistré',
                                                'EN_EXPEDITION' => 'En expédition',
                                                'ARRIVE_AU_BUREAU_DEST' => 'Arrivé au bureau',
                                                'PRET_RETRAIT_BUREAU' => 'Prêt pour retrait',
                                                'LIVRE_BUREAU' => 'Livré au bureau',
                                                'LIVRE_DOMICILE' => 'Livré à domicile',
                                                'ECHEC_LIVRAISON_DOM' => 'Échec de livraison',
                                            ];
                                        @endphp
                                        <span class="badge bg-{{ $statutColors[$colis->statuCourant] ?? 'secondary' }}">
                                            {{ $statutLabels[$colis->statuCourant] ?? $colis->statuCourant }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="fw-bold">{{ number_format($colis->montant, 0, ',', ' ') }} FCFA</span>
                                    </td>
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
</div>
@endsection
