{{-- resources/views/commercant/sacs/index.blade.php --}}
@extends('commercant.layouts.app')

@section('title', 'Mes sacs de colis')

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
                                <i class="fas fa-sack fa-2x text-white"></i>
                            </div>
                            <div class="text-white">
                                <h1 class="h3 mb-1 fw-bold">Mes sacs de colis</h1>
                                <p class="mb-0 opacity-75">
                                    <i class="fas fa-boxes me-1"></i>
                                    {{ $stats['total'] }} sacs au total
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('commercant.sacs.create') }}" class="btn btn-light fw-bold" style="border-radius: 50px; padding: 0.5rem 1.5rem;">
                            <i class="fas fa-plus-circle me-2"></i>
                            Créer un sac
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Statistiques --}}
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="stat-label">Total sacs</span>
                        <h3 class="stat-number mb-0">{{ number_format($stats['total']) }}</h3>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-sack"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card" style="border-left-color: #ffc107;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="stat-label">En attente</span>
                        <h3 class="stat-number mb-0" style="color: #ffc107;">{{ number_format($stats['en_attente']) }}</h3>
                    </div>
                    <div class="stat-icon" style="background: rgba(255, 193, 7, 0.15); color: #ffc107;">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card" style="border-left-color: #17a2b8;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="stat-label">En cours</span>
                        <h3 class="stat-number mb-0" style="color: #17a2b8;">{{ number_format($stats['en_cours']) }}</h3>
                    </div>
                    <div class="stat-icon" style="background: rgba(23, 162, 184, 0.15); color: #17a2b8;">
                        <i class="fas fa-spinner"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card" style="border-left-color: #28a745;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="stat-label">Terminés</span>
                        <h3 class="stat-number mb-0" style="color: #28a745;">{{ number_format($stats['termines']) }}</h3>
                    </div>
                    <div class="stat-icon" style="background: rgba(40, 167, 69, 0.15); color: #28a745;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Liste des sacs --}}
    <div class="card">
        <div class="card-body p-0">
            @if($sacs->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Référence</th>
                                <th>Départ</th>
                                <th>Arrivée</th>
                                <th>Colis</th>
                                <th>Convoyeur</th>
                                <th>Statut</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sacs as $sac)
                                <tr>
                                    <td>
                                        <span class="fw-bold" style="color: #b8860b;">{{ $sac->reference }}</span>
                                    </td>
                                    <td>{{ $sac->bureauDepart->nom ?? 'N/A' }}</td>
                                    <td>{{ $sac->bureauArrivee->nom ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $sac->colis->count() }}</span>
                                    </td>
                                    <td>
                                        @if($sac->convoyeur)
                                            {{ $sac->convoyeur->user->prenom ?? '' }} {{ $sac->convoyeur->user->nom ?? '' }}
                                        @else
                                            <span class="text-muted">Non affecté</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $etatColors = [
                                                'PANIFIER' => 'warning',
                                                'EN_COURS' => 'info',
                                                'TERMINER' => 'success',
                                            ];
                                            $etatLabels = [
                                                'PANIFIER' => 'En attente',
                                                'EN_COURS' => 'En cours',
                                                'TERMINER' => 'Terminé',
                                            ];
                                        @endphp
                                        <span class="badge bg-{{ $etatColors[$sac->etat] ?? 'secondary' }}">
                                            {{ $etatLabels[$sac->etat] ?? $sac->etat }}
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $sac->created_at->format('d/m/Y') }}</small>
                                    </td>
                                    <td>
                                        <a href="{{ route('commercant.sacs.show', $sac) }}"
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
                    {{ $sacs->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-sack fa-4x mb-4" style="color: #ffd078;"></i>
                    <h5 class="text-muted">Aucun sac trouvé</h5>
                    <p class="text-muted">Regroupez vos colis dans un sac pour faciliter leur expédition.</p>
                    <a href="{{ route('commercant.sacs.create') }}" class="btn btn-primary" style="background: #ffd078; border: none; color: #2c1a0a;">
                        <i class="fas fa-plus-circle me-2"></i> Créer un sac
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
