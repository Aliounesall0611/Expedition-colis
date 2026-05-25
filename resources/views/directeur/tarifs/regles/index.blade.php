@extends('layouts.directeur')

@section('title', 'Liste des règles de tarif')

@section('content')
<div class="px-4 container-fluid">

    {{-- En-tête --}}
    <div class="mt-4 mb-3 d-flex justify-content-between align-items-center">
        <div>
            <h1 class="mb-1 h3">Règles de tarif</h1>
            <p class="mb-0 text-muted small">
                Gestion de toutes les règles de tarification par zone et tranche de poids.
            </p>
        </div>
        <a href="{{ route('directeur.tarifs.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-map-marked-alt me-1"></i>
            Zones tarifaires
        </a>
    </div>

    {{-- Message de succès --}}
    @if (session('success'))
        <div class="mt-2 alert alert-success">
            <i class="fas fa-check-circle me-1"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- Carte liste des règles --}}
    <div class="mt-3 mb-4 border-0 shadow card">
        <div class="bg-white border-0 card-header">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                         style="width: 40px; height: 40px; background: rgba(52, 152, 219, 0.08);">
                        <i class="fas fa-balance-scale text-primary"></i>
                    </div>
                    <div>
                        <h2 class="mb-0 h6">Liste de toutes les règles</h2>
                        <small class="text-muted">
                            Tranches de poids et prix appliqués pour chaque zone tarifaire.
                        </small>
                    </div>
                </div>

                {{-- Ajout d'une règle pour une zone --}}
                <form method="GET"
                      action=""
                      id="form-add-rule-for-zone"
                      class="gap-2 d-flex align-items-center">
                    <select id="select-zone-pour-regle"
                            class="form-select form-select-sm"
                            style="min-width: 220px;">
                        <option value="">Sélectionner une zone...</option>
                        @foreach($zones as $zone)
                            <option value="{{ route('directeur.tarifs.regles.create', $zone->id) }}">
                                {{ $zone->nomZone }}
                            </option>
                        @endforeach
                    </select>
                    <button type="button"
                            class="btn btn-sm btn-success"
                            onclick="ouvrirFormulaireReglePourZone()">
                        <i class="fas fa-plus-circle me-1"></i>
                        Ajouter une règle
                    </button>
                </form>
            </div>
        </div>

        <div class="pt-0 card-body">
            @if ($regles->isEmpty())
                <p class="mt-3 mb-0 text-muted small">
                    Aucune règle de tarif enregistrée pour le moment.
                </p>
            @else
                <div class="mt-3 table-responsive">
                    <table class="table mb-0 align-middle table-sm table-hover">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 5%;">#</th>
                                <th style="width: 25%;">Zone</th>
                                <th style="width: 15%;">Poids min (kg)</th>
                                <th style="width: 15%;">Poids max (kg)</th>
                                <th style="width: 20%;">Prix (F CFA)</th>
                                <th class="text-center" style="width: 20%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($regles as $regle)
                                <tr>
                                    {{-- Numérotation paginée --}}
                                    <td>
                                        {{ $loop->iteration + ($regles->currentPage() - 1) * $regles->perPage() }}
                                    </td>

                                    {{-- Zone --}}
                                    <td>
                                        <div class="fw-semibold">
                                            {{ $regle->tarifZone->nomZone ?? '-' }}
                                        </div>
                                        @if($regle->tarifZone && $regle->tarifZone->description)
                                            <div class="text-muted small text-truncate" style="max-width: 260px;">
                                                {{ $regle->tarifZone->description }}
                                            </div>
                                        @endif
                                    </td>

                                    {{-- Poids min / max --}}
                                    <td>{{ $regle->poids_min ?? $regle->poidsMin }}</td>
                                    <td>{{ $regle->poids_max ?? $regle->poidsMax }}</td>

                                    {{-- Prix --}}
                                    <td class="fw-semibold">
                                        {{ number_format($regle->prix, 0, ',', ' ') }}
                                    </td>

                                    {{-- Actions --}}
                                    <td class="text-center">
                                        <div class="gap-2 d-flex justify-content-center">

                                            {{-- Modifier --}}
                                            <a href="{{ route('directeur.regles.edit', $regle->id) }}"
                                               class="btn btn-sm btn-outline-primary"
                                               title="Modifier la règle">
                                                <i class="fas fa-pen-to-square"></i>
                                            </a>

                                            {{-- Supprimer --}}
                                            <form action="{{ route('directeur.regles.destroy', $regle->id) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Supprimer cette règle ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger"
                                                        title="Supprimer la règle">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-3">
                    {{ $regles->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Petit script pour rediriger vers le bon formulaire de création --}}
@push('scripts')
<script>
    function ouvrirFormulaireReglePourZone() {
        const select = document.getElementById('select-zone-pour-regle');
        const url = select.value;
        if (!url) {
            alert("Merci de sélectionner une zone avant d'ajouter une règle.");
            return;
        }
        window.location.href = url;
    }
</script>
@endpush

@endsection
