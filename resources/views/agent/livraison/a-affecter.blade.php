@extends('layouts.agent')

@section('title', 'Livraisons à affecter')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête avec dégradé orange --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                            <i class="fas fa-truck-fast fa-2x text-white"></i>
                        </div>
                        <div class="text-white">
                            <h1 class="h3 mb-1 fw-bold">Livraisons à affecter</h1>
                            <p class="mb-0 opacity-75">
                                <i class="fas fa-list-alt me-1"></i>
                                Liste des livraisons domicile en attente d'assignation à un livreur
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

    <div class="row g-4">
        <div class="col-lg-9">

            @if($livraisons->isEmpty())
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-check-circle fa-4x mb-3" style="color: #ffd078;"></i>
                        <h5 class="text-muted">Aucune livraison en attente</h5>
                        <p class="text-muted mb-0">Aucune livraison en attente d'affectation pour le moment.</p>
                    </div>
                </div>
            @else
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pt-4 pb-0">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <i class="fas fa-list-ul me-2" style="color: #ffd078;"></i>
                                <span class="fw-semibold">Livraisons en attente</span>
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <div class="input-group input-group-sm" style="width: 250px;">
                                    <span class="input-group-text bg-white border-end-0">
                                        <i class="fas fa-search text-muted"></i>
                                    </span>
                                    <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Rechercher...">
                                </div>
                                <span class="badge" style="background: #ffd078; color: #2c1a0a;">
                                    Total : {{ $livraisons->count() }} livraisons
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="livraisonsTable">
                                <thead class="table-light">
                                    <tr>
                                        <th class="small text-uppercase" style="width: 50px;">#</th>
                                        <th class="small text-uppercase">Réf colis</th>
                                        <th class="small text-uppercase">Client</th>
                                        <th class="small text-uppercase">Adresse</th>
                                        <th class="small text-uppercase">Date</th>
                                        <th class="small text-uppercase">Affectation</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($livraisons as $livraison)
                                        @php $colis = $livraison->colis; @endphp
                                        <tr class="livraison-row"
                                            data-search="{{ strtolower($livraison->id . ' ' . ($colis->reference ?? '') . ' ' . ($livraison->telephoneClient ?? '') . ' ' . ($colis->destinataire_nom ?? '') . ' ' . ($livraison->adresse ?? '')) }}">
                                            <td class="text-muted small fw-semibold">
                                                #{{ $livraison->id }}
                                            </td>
                                            <td class="fw-semibold">
                                                <a href="{{ route('agent.colis.show', $colis) }}" class="text-decoration-none" style="color: #b8860b;">
                                                    <i class="fas fa-box me-1" style="color: #ffd078;"></i>
                                                    {{ $colis->reference ?? '-' }}
                                                </a>
                                            </td>
                                            <td>
                                                <div class="d-flex flex-column">
                                                    <span class="fw-semibold">
                                                        {{ $colis->destinataire_prenom ?? '' }} {{ $colis->destinataire_nom ?? '' }}
                                                    </span>
                                                    <small class="text-muted">
                                                        <i class="fas fa-phone-alt me-1" style="color: #ffd078;"></i>
                                                        {{ $livraison->telephoneClient ?? '-' }}
                                                    </small>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex flex-column">
                                                    <span>
                                                        <i class="fas fa-map-marker-alt me-1" style="color: #ffd078;"></i>
                                                        {{ $livraison->adresse ?? '-' }}
                                                    </span>
                                                    @if($livraison->repere)
                                                        <small class="text-muted">
                                                            <i class="fas fa-location-dot me-1"></i>Repère : {{ $livraison->repere }}
                                                        </small>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="small">
                                                <i class="far fa-calendar-alt me-1" style="color: #ffd078;"></i>
                                                {{ $livraison->date?->format('d/m/Y') ?? $livraison->date }}
                                            </td>
                                            <td>
                                                <form action="{{ route('agent.livraisons.affecter', $livraison) }}"
                                                      method="POST"
                                                      class="assign-form">
                                                    @csrf
                                                    <div class="d-flex gap-2">
                                                        <div class="flex-grow-1">
                                                            <select name="livreur_id"
                                                                    class="form-select form-select-sm @error('livreur_id') is-invalid @enderror"
                                                                    required>
                                                                <option value="">-- Choisir un livreur --</option>
                                                                @foreach($livreurs as $livreur)
                                                                    <option value="{{ $livreur->id }}">
                                                                        👤 {{ $livreur->user->prenom }} {{ $livreur->user->nom }}
                                                                        ({{ $livreur->zone_couvert }})
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <button type="submit" class="btn btn-sm" style="background: #28a745; color: white;">
                                                            <i class="fas fa-user-check me-1"></i>Assigner
                                                        </button>
                                                    </div>
                                                    @error('livreur_id')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </form>
                                            </td>
                                        <tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Pagination --}}
                    @if(method_exists($livraisons, 'links') && $livraisons->hasPages())
                        <div class="card-footer bg-white border-0 pt-0 pb-4">
                            <div class="d-flex justify-content-end">
                                {{ $livraisons->links() }}
                            </div>
                        </div>
                    @endif
                </div>
            @endif

        </div>

        {{-- Sidebar d'informations --}}
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm sticky-top" style="top: 20px;">
                <div class="card-header bg-white border-0 pt-4">
                    <i class="fas fa-info-circle me-2" style="color: #ffd078;"></i>
                    <span class="fw-semibold">Procédure d'affectation</span>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex align-items-center mb-2">
                            <div class="rounded-circle me-2 d-flex align-items-center justify-content-center"
                                 style="width: 24px; height: 24px; background: #ffd078; color: #2c1a0a;">
                                1
                            </div>
                            <strong>Sélectionner un livreur</strong>
                        </div>
                        <p class="small text-muted">Choisissez un livreur disponible dans la zone concernée</p>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex align-items-center mb-2">
                            <div class="rounded-circle me-2 d-flex align-items-center justify-content-center"
                                 style="width: 24px; height: 24px; background: #ffd078; color: #2c1a0a;">
                                2
                            </div>
                            <strong>Vérifier la zone</strong>
                        </div>
                        <p class="small text-muted">Assurez-vous que le livreur couvre la zone de livraison</p>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex align-items-center mb-2">
                            <div class="rounded-circle me-2 d-flex align-items-center justify-content-center"
                                 style="width: 24px; height: 24px; background: #ffd078; color: #2c1a0a;">
                                3
                            </div>
                            <strong>Assigner la livraison</strong>
                        </div>
                        <p class="small text-muted">Cliquez sur "Assigner" pour confirmer l'affectation</p>
                    </div>
                    <hr>
                    <div class="mt-3">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-chart-line me-2" style="color: #ffd078;"></i>
                            <strong>Statistiques</strong>
                        </div>
                        <div class="small">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">En attente :</span>
                                <span class="fw-semibold">{{ $livraisons->count() }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Livreurs disponibles :</span>
                                <span class="fw-semibold">{{ $livreurs->count() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 pb-4">
                    <hr>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-headset me-2" style="color: #ffd078;"></i>
                        <small class="text-muted">Besoin d'aide ? Contactez le support</small>
                    </div>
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

    .form-control:focus, .form-select:focus {
        border-color: #ffd078;
        box-shadow: 0 0 0 0.2rem rgba(255, 208, 120, 0.25);
    }

    .btn-sm {
        transition: all 0.2s ease;
    }

    .btn-sm[style*="background: #28a745"]:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(40, 167, 69, 0.3);
    }

    .sticky-top {
        position: sticky;
        top: 20px;
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem !important;
        }

        .sticky-top {
            position: relative;
            top: 0;
            margin-top: 20px;
        }

        .d-flex.gap-2 {
            flex-direction: column;
        }

        .d-flex.gap-2 button {
            width: 100%;
        }
    }
</style>

<script>
    // Recherche dynamique
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const tableRows = document.querySelectorAll('.livraison-row');

        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                const searchTerm = this.value.toLowerCase();

                tableRows.forEach(row => {
                    const searchData = row.getAttribute('data-search');
                    if (searchData && searchData.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });

                // Afficher un message si aucun résultat
                const visibleRows = Array.from(tableRows).filter(row => row.style.display !== 'none');
                const tbody = document.querySelector('#livraisonsTable tbody');
                const existingMsg = document.querySelector('.no-result-message');

                if (visibleRows.length === 0 && tableRows.length > 0) {
                    if (!existingMsg) {
                        const noResult = document.createElement('tr');
                        noResult.className = 'no-result-message';
                        noResult.innerHTML = `
                            <td colspan="6" class="text-center py-4">
                                <i class="fas fa-search fa-2x mb-2 d-block" style="color: #ffd078;"></i>
                                <span class="text-muted">Aucune livraison trouvée</span>
                            </td>
                        `;
                        tbody.appendChild(noResult);
                    }
                } else if (existingMsg) {
                    existingMsg.remove();
                }
            });
        }

        // Confirmation avant affectation
        const assignForms = document.querySelectorAll('.assign-form');
        assignForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                const select = this.querySelector('select');
                if (select && !select.value) {
                    e.preventDefault();
                    alert('Veuillez sélectionner un livreur');
                }
            });
        });
    });
</script>
@endsection
