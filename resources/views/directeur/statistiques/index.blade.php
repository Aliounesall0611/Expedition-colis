@extends('layouts.directeur')

@section('title', 'Statistiques globales')

@section('content')
{{-- Tableau de correspondance des status courant --}}
@php
    use App\Models\coli;

    $statutLabels         = coli::statutLabels();
    $modeRetraitLabels    = coli::modeRetraitLabels();
    $modePaiementLabels   = coli::modePaiementLabels();
    $statutPaiementLabels = coli::statutPaiementLabels();

    //Tableau des labels de periodes
    $periodeLabels = [
        'last_10_days' => '10 derniers jours',
        'this_month' => 'Ce mois-ci',
        'last_month' => 'Mois dernier',
        'this_year' => 'Cette année',
        'last_year' => 'Année dernière'
    ];

@endphp

<div class="px-4 container-fluid">
    <h1 class="mt-4 ">Statistiques globales</h1>
    {{-- les cartes  --}}
<div class="row g-3 mb-4 mt-2">
    {{-- Total colis --}}
    <div class="col-md-3">
        <div class="card border border-light order-card bg-c-blue shadow h-100">
            <div class="card-body d-flex align-items-center">
                <div class="me-3 rounded-circle bg-primary bg-opacity-10 text-white d-flex align-items-center justify-content-center"
                     style="width: 48px; height: 48px;background: rgba(255,255,255,0.18);
                        box-shadow: 0 0 0 3px rgba(255,255,255,0.25);
                        border-radius: 50%;">
                    <i class="fas fa-box-open "></i>
                </div>
                <div>
                    <div class="text-white small">Total colis</div>
                    <div class="fs-4 fw-bold">{{ $totalColis }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Colis créés aujourd'hui --}}
    <div class="col-md-3">
        <div class="card border border-light order-card bg-c-green shadow h-100">
            <div class="card-body d-flex align-items-center">
                <div class="me-3 rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center"
                     style="width: 48px; height: 48px;background: rgba(255,255,255,0.18);
                        box-shadow: 0 0 0 3px rgba(255,255,255,0.25);
                        border-radius: 50%;">
                    <i class="fas fa-calendar-day"></i>
                </div>
                <div>
                    <div class="text-white small">Colis créés aujourd'hui</div>
                    <div class="fs-4 fw-bold">{{ $colisAujourdHui }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Colis créés ce mois-ci --}}
    <div class="col-md-3">
        <div class="card border border-light order-card bg-c-yellow shadow h-100">
            <div class="card-body d-flex align-items-center">
                <div class="me-3 rounded-circle bg-info bg-opacity-10 text-white d-flex align-items-center justify-content-center"
                     style="width: 48px; height: 48px;background: rgba(255,255,255,0.18);
                        box-shadow: 0 0 0 3px rgba(255,255,255,0.25);
                        border-radius: 50%;">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div>
                    <div class="text-white small">Colis créés ce mois-ci</div>
                    <div class="fs-4 fw-bold">{{ $colisMois }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Colis retournés + taux --}}
    <div class="col-md-3">
        <div class="card border border-light order-card bg-c-pink shadow h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                    <div class="me-3 rounded-circle bg-danger bg-opacity-10 text-white d-flex align-items-center justify-content-center"
                         style="width: 48px; height: 48px;background: rgba(255,255,255,0.18);
                            box-shadow: 0 0 0 3px rgba(255,255,255,0.25);
                            border-radius: 50%;">
                        <i class="fas fa-undo-alt"></i>
                    </div>
                    <div>
                        <div class="text-white small">Colis retournés</div>
                        <div class="fs-4 fw-bold">{{ $colisRetournes }}</div>
                    </div>
                </div>

                <div class="small text-white mb-1">
                    Taux de retour
                    <span class="badge bg-danger bg-opacity-75 ms-1">{{ $tauxRetour }} %</span>
                </div>

                {{-- barre de progression pour le taux de retour --}}
                <div class="progress" style="height: 6px;">
                    <div class="progress-bar bg-danger" role="progressbar"
                         style="width: {{ min($tauxRetour, 100) }}%;"
                         aria-valuenow="{{ $tauxRetour }}" aria-valuemin="0" aria-valuemax="100">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

 {{-- Bloc stats détaillées : 3 cartes à gauche, 1 grande à droite --}}
<div class="row mt-3 g-3 align-items-stretch">

    {{-- COLONNE GAUCHE : 3 cartes empilées --}}
    <div class="col-lg-6 d-flex flex-column gap-3">

        {{-- 1) Colis par mode de paiement --}}
        <div class="card shadow-sm">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                <span class="fw-semibold">
                    <i class="fas fa-money-bill-wave me-2 text-info"></i>
                    Colis par mode de règlement
                </span>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-sm align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Mode de règlement</th>
                            <th class="text-end">Nombre</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($parModePaiement as $ligne)
                            <tr>
                                <td>{{ $modePaiementLabels[$ligne->modePaiement] ?? $ligne->modePaiement }}</td>
                                <td class="text-end fw-semibold">{{ $ligne->total }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted">Aucun colis pour le moment.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- 2) Colis par statut de paiement --}}
        <div class="card shadow-sm">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                <span class="fw-semibold">
                    <i class="fas fa-receipt me-2 text-warning"></i>
                    Colis par statut de paiement
                </span>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-sm align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Statut de paiement</th>
                            <th class="text-end">Nombre</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($parStatutPaiement as $ligne)
                            <tr>
                                <td>{{ $statutPaiementLabels[$ligne->statuPaiement] ?? $ligne->statuPaiement }}</td>
                                <td class="text-end fw-semibold">{{ $ligne->total }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted">Aucun colis pour le moment.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- 3) Colis par mode de retrait --}}
        <div class="card shadow-sm">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                <span class="fw-semibold">
                    <i class="fas fa-route me-2 text-success"></i>
                    Colis par mode de retrait
                </span>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-sm align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Mode de retrait</th>
                            <th class="text-end">Nombre</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($parModeRetrait as $ligne)
                            <tr>
                                <td>{{ $modeRetraitLabels[$ligne->modeRetrait] ?? $ligne->modeRetrait }}</td>
                                <td class="text-end fw-semibold">{{ $ligne->total }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted">Aucun colis pour le moment.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- COLONNE DROITE : carte graphique occupant toute la hauteur --}}
    <div class="col-lg-6 d-flex">
        <div class="card shadow-sm w-100 h-100">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                <span class="fw-semibold">
                    <i class="fas fa-stream me-2 text-primary"></i>
                    Colis par statut courant
                </span>
            </div>
            <div class="card-body d-flex justify-content-center align-items-center">
                <div style="max-width: 600px; width: 100%;height: 420px;">
                    <canvas id="statutCourantChart"></canvas>
                </div>
            </div>
        </div>
    </div>

</div>

    {{-- Colis par date de création(fltré par periode) --}}
    {{-- Formulaire de sélection de période --}}
    <form method="GET" action="{{ route('directeur.statistiques.index') }}" class="mb-1 mt-3">
        <div class="row g-3 align-items-center">
            <div class="col-auto">
                <label for="periode" class="col-form-label fw-semibold">Période :</label>
            </div>
            <div class="col-auto">
                <select name="periode" id="periode" class="form-select" onchange="this.form.submit()">
                    <option value="last_10_days" {{ $periode === 'last_10_days' ? 'selected' : '' }}>
                        10 derniers jours
                    </option>
                    <option value="this_month" {{ $periode === 'this_month' ? 'selected' : '' }}>
                        Ce mois-ci
                    </option>
                    <option value="last_month" {{ $periode === 'last_month' ? 'selected' : '' }}>
                        Mois dernier
                    </option>
                    <option value="this_year" {{ $periode === 'this_year' ? 'selected' : '' }}>
                        Cette année
                    </option>
                    <option value="last_year" {{ $periode === 'last_year' ? 'selected' : '' }}>
                        Année dernière
                    </option>
                </select>
            </div>
        </div>
    </form>
    <div class="row g-3 mt-1">
        <div class="col-12">
            <div class="card shadow-sm mt-3">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">
                        <i class="fas fa-history me-2 text-secondary"></i>
                        Colis par date de création ({{ $periodeLabels[$periode] ?? '10 derniers jours' }})
                    </span>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-sm align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th class="text-end">Nombre de colis</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($colisParDate as $ligne)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($ligne->dateCreation)->format('d/m/Y') }}</td>
                                    <td class="text-end fw-semibold">{{ $ligne->total }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted">Aucun colis pour le moment.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .order-card {
        color: #fff;
        border: none;
        border-radius: 0.5rem;
        box-shadow: 0 1px 3px rgba(4, 26, 55, 0.2);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .order-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(4, 26, 55, 0.25);
    }

    .bg-c-blue {
        background: linear-gradient(45deg, #4099ff, #73b4ff);
    }

    .bg-c-green {
        background: linear-gradient(45deg, #2ed8b6, #59e0c5);
    }

    .bg-c-yellow {
        background: linear-gradient(45deg, #FFB64D, #ffcb80);
    }

    .bg-c-pink {
        background: linear-gradient(45deg, #FF5370, #ff869a);
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const canvas = document.getElementById('statutCourantChart');

    if (!canvas) {
        console.error('Canvas #statutCourantChart non trouvé');
        return;
    }

    if (typeof Chart === 'undefined') {
        console.error('Chart.js non chargé');
        return;
    }

    const statutLabels = @json($statutLabels);
    const parStatut = @json($parStatut);

    if (!parStatut || parStatut.length === 0) {
        console.warn('Aucune donnée pour le graphique');
        return;
    }

    const labels = parStatut.map(item => statutLabels[item.statuCourant] || item.statuCourant);
    const data = parStatut.map(item => item.total);
    const total = data.reduce((a, b) => a + b, 0);

    const backgroundColors = [
        'rgba(54, 162, 235, 0.7)',
        'rgba(75, 192, 192, 0.7)',
        'rgba(255, 205, 86, 0.7)',
        'rgba(255, 99, 132, 0.7)',
        'rgba(153, 102, 255, 0.7)',
        'rgba(255, 159, 64, 0.7)',
    ];

    new Chart(canvas, {
        type: 'pie',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: backgroundColors.slice(0, data.length),
                borderWidth: 2,
                borderColor:'#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false, //pour remplir le conteneur de 420px de haut
            plugins: {
                legend: {
                    display: true,
                    position: 'bottom',
                    'align': 'center', //alignement au centre
                    labels: { padding: 12, //espace entre les lignes/ elements
                        boxWidth: 14, //taille des carrres de couleur
                        boxHeight: 14,
                        usePointStyle: true, //petites pastilles rondes
                        pointStyle: 'circle',
                        font: { size: 12 }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed || 0;
                            const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                            return `${label}: ${value} colis (${percentage}%)`;
                        }
                    }
                }
            },
            layout: {
                padding: {
                    top: 10,
                    bottom: 10
                }
            }
        }
    });
});
</script>
@endpush

@endsection
