@extends('layouts.directeur')

@section('title', 'Feuilles de route à affecter')

@section('content')
<div class="px-4 container-fluid">

    {{-- En-tête --}}
    <div class="mt-4 mb-3 d-flex align-items-center justify-content-between">
        <div>
            <h1 class="mb-1 h3">Feuilles de route à affecter</h1>
            <p class="mb-0 text-muted small">
                Sélectionnez une feuille de route pour l’assigner à un convoyeur.
            </p>
        </div>
    </div>

    {{-- Message succès --}}
    @if(session('success'))
        <div class="mt-2 alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    <div class="mt-3 border-0 shadow-sm card">
        <div class="pb-0 bg-white border-0 card-header">
            <div class="d-flex align-items-center">
                <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                     style="width: 40px; height: 40px; background: rgba(52, 152, 219, 0.08);">
                    <i class="fas fa-route" style="color: #3498db;"></i>
                </div>
                <div>
                    <h2 class="mb-0 h6">Sacs en attente d’affectation</h2>
                    <small class="text-muted">
                        Liste des sacs prêts à être confiés à un convoyeur pour le transport.
                    </small>
                </div>
            </div>
        </div>

        <div class="p-0 mt-3 card-body">
            <div class="table-responsive">
                <table class="table mb-0 align-middle table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Référence sac</th>
                            <th>Date</th>
                            <th>Bureau départ</th>
                            <th>Bureau arrivée</th>
                            <th>État</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($feuilles as $f)
                            <tr>
                                <td class="fw-semibold">{{ $f->reference }}</td>
                                <td>
                                    {{ $f->date ? \Carbon\Carbon::parse($f->date)->format('d/m/Y') : '-' }}
                                </td>
                                <td>{{ optional($f->bureauDepart)->nom ?? '-' }}</td>
                                <td>{{ optional($f->bureauArrivee)->nom ?? '-' }}</td>
                                <td>
                                    @php
                                        $etat = $f->etat;
                                        $badgeClass = match($etat) {
                                            'EN_PREPARATION' => 'bg-warning text-dark',
                                            'EN_ATTENTE_CONVOYEUR' => 'bg-info text-dark',
                                            'EN_COURS' => 'bg-primary',
                                            'TERMINEE' => 'bg-success',
                                            default => 'bg-secondary'
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">
                                        {{ $etat }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('directeur.feuilles.affectation.edit', $f) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-user-check me-1"></i>
                                        Affecter un convoyeur
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-4 text-center text-muted">
                                    Aucun sac en attente d'affectation pour le moment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Si tu pages les feuilles de route --}}
            @if(method_exists($feuilles, 'links'))
                <div class="p-3">
                    {{ $feuilles->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
