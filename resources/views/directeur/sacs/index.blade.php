{{-- resources/views/directeur/sacs/index.blade.php --}}
@extends('layouts.directeur')

@section('title', 'Gestion des sacs')

@section('content')
<div class="container-fluid px-4 py-4">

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
                                <h1 class="h3 mb-1 fw-bold">Gestion des sacs</h1>
                                <p class="mb-0 opacity-75">
                                    <i class="fas fa-boxes me-1"></i>
                                    {{ $sacs->total() }} sacs au total
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('directeur.sacs.create') }}" class="btn btn-light fw-bold" style="border-radius: 50px; padding: 0.5rem 1.5rem;">
                            <i class="fas fa-plus-circle me-2"></i>
                            Nouveau sac
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filtres --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small text-muted">Statut</label>
                    <select name="statut" class="form-select">
                        <option value="">Tous</option>
                        <option value="PANIFIER" {{ request('statut') == 'PANIFIER' ? 'selected' : '' }}>Planifié</option>
                        <option value="EN_COURS" {{ request('statut') == 'EN_COURS' ? 'selected' : '' }}>En cours</option>
                        <option value="TERMINER" {{ request('statut') == 'TERMINER' ? 'selected' : '' }}>Terminé</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label small text-muted">Bureau départ</label>
                    <select name="bureau_depart" class="form-select">
                        <option value="">Tous</option>
                        @foreach($bureaux as $bureau)
                            <option value="{{ $bureau->id }}" {{ request('bureau_depart') == $bureau->id ? 'selected' : '' }}>
                                {{ $bureau->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label small text-muted">Bureau arrivée</label>
                    <select name="bureau_arrivee" class="form-select">
                        <option value="">Tous</option>
                        @foreach($bureaux as $bureau)
                            <option value="{{ $bureau->id }}" {{ request('bureau_arrivee') == $bureau->id ? 'selected' : '' }}>
                                {{ $bureau->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100" style="background: #ffd078; border: none; color: #2c1a0a;">
                        <i class="fas fa-search me-2"></i> Filtrer
                    </button>
                </div>
            </form>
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
                                                'PANIFIER' => 'Planifié',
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
                                        <a href="{{ route('directeur.sacs.show', $sac) }}"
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
                    <p class="text-muted">Créez votre premier sac en cliquant sur "Nouveau sac".</p>
                    <a href="{{ route('directeur.sacs.create') }}" class="btn btn-primary" style="background: #ffd078; border: none; color: #2c1a0a;">
                        <i class="fas fa-plus-circle me-2"></i> Créer un sac
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
