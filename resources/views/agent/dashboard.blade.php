@php
    use Illuminate\Support\Str;
    use App\Models\coli;
@endphp
@extends('layouts.agent')

@section('title', 'Tableau de bord')

@section('content')
<div class="px-4 py-4 container-fluid">

    {{-- En-tête --}}
    <div class="mb-4 row">
        <div class="col-12">
            <div class="border-0 shadow-sm card" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="p-4 card-body">
                    <div class="flex-wrap gap-3 d-flex justify-content-between align-items-center">
                        <div class="text-white">
                            <div class="gap-3 mb-2 d-flex align-items-center">
                                <div class="p-2 bg-white bg-opacity-25 rounded-circle">
                                    <i class="fas fa-chart-line fa-2x"></i>
                                </div>
                                <div>
                                    <h1 class="mb-1 h3 fw-bold">Tableau de bord</h1>
                                    <p class="mb-0 opacity-75">
                                        <i class="fas fa-building me-1"></i>
                                        Bureau : <strong>{{ $bureau->nom ?? 'Non affecté' }}</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <span class="px-3 py-2 bg-white badge text-dark">
                                <i class="fas fa-calendar-alt me-1" style="color: #ffd078;"></i>
                                {{ \Carbon\Carbon::now()->locale('fr')->translatedFormat('l d F Y') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(! $hasBureau)
        <div class="row">
            <div class="col-12">
                <div class="border-0 shadow-sm alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Vous n'êtes affecté à aucun bureau. Veuillez contacter l'administrateur.
                </div>
            </div>
        </div>
    @else

    {{-- 4 CARTES STATISTIQUES --}}
    <div class="mb-4 row g-4">
        <div class="col-md-6 col-xl-3">
            <div class="border-0 shadow-sm card h-100 card-stats" style="border-top: 4px solid #ffd078;">
                <div class="card-body">
                    <div class="mb-3 d-flex align-items-center justify-content-between">
                        <div class="p-3 rounded" style="background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-box fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <span class="badge bg-light text-dark">
                            <i class="fas fa-arrow-right me-1"></i>En attente
                        </span>
                    </div>
                    <h6 class="mb-2 text-muted text-uppercase small">À expédier</h6>
                    <h3 class="mb-0 fw-bold">{{ $colisEnAttente ?? 0 }}</h3>
                    <small class="text-muted">Colis enregistrés à expédier</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="border-0 shadow-sm card h-100 card-stats" style="border-top: 4px solid #0dcaf0;">
                <div class="card-body">
                    <div class="mb-3 d-flex align-items-center justify-content-between">
                        <div class="p-3 rounded" style="background: rgba(13, 202, 240, 0.15);">
                            <i class="fas fa-hand-holding-box fa-2x text-info"></i>
                        </div>
                        <span class="badge bg-info text-white">
                            <i class="fas fa-clock me-1"></i>En attente
                        </span>
                    </div>
                    <h6 class="mb-2 text-muted text-uppercase small">À retirer</h6>
                    <h3 class="mb-0 fw-bold text-info">{{ $colisARetirer ?? 0 }}</h3>
                    <small class="text-muted">Colis arrivés au bureau</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="border-0 shadow-sm card h-100 card-stats" style="border-top: 4px solid #28a745;">
                <div class="card-body">
                    <div class="mb-3 d-flex align-items-center justify-content-between">
                        <div class="p-3 rounded" style="background: rgba(40, 167, 69, 0.15);">
                            <i class="fas fa-check-circle fa-2x text-success"></i>
                        </div>
                        <span class="badge bg-success text-white">
                            <i class="fas fa-calendar me-1"></i>{{ now()->format('M') }}
                        </span>
                    </div>
                    <h6 class="mb-2 text-muted text-uppercase small">Livrés ce mois</h6>
                    <h3 class="mb-0 fw-bold text-success">{{ $colisLivresMois ?? 0 }}</h3>
                    <small class="text-muted">Colis remis aux destinataires</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="border-0 shadow-sm card h-100 card-stats" style="border-top: 4px solid #6f42c1;">
                <div class="card-body">
                    <div class="mb-3 d-flex align-items-center justify-content-between">
                        <div class="p-3 rounded" style="background: rgba(111, 66, 193, 0.15);">
                            <i class="fas fa-money-bill-trend-up fa-2x text-purple" style="color: #6f42c1;"></i>
                        </div>
                        <span class="badge" style="background: #6f42c1; color: white;">
                            <i class="fas fa-calendar me-1"></i>{{ now()->format('M') }}
                        </span>
                    </div>
                    <h6 class="mb-2 text-muted text-uppercase small">Encaissé ce mois</h6>
                    <h4 class="mb-0 fw-bold" style="color: #6f42c1;">
                        {{ number_format($montantMois ?? 0, 0, ',', ' ') }}
                    </h4>
                    <small class="text-muted">F CFA</small>
                </div>
            </div>
        </div>
    </div>

    {{-- GRAPHIQUES --}}
    <div class="mb-4 row g-4">
        <div class="col-lg-6">
            <div class="border-0 shadow-sm card card-stats">
                <div class="card-header bg-white border-0 pt-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0 text-uppercase" style="color: #b8860b;">
                            <i class="fas fa-chart-line me-2"></i>Évolution des colis
                        </h6>
                        <small class="text-muted">{{ $moisActuel }} - {{ $totalColisMois ?? 0 }} colis au total</small>
                    </div>
                    <div class="d-flex gap-2">
                        <span class="badge" style="background: #ffd078; color: #2c1a0a;">
                            <i class="fas fa-calendar-day me-1"></i>{{ $jourActuel }}/{{ $joursDansMois }}
                        </span>
                        <span class="badge bg-light text-dark">
                            <i class="fas fa-chart-simple me-1"></i>Moy: {{ $moyenneColisParJour ?? 0 }}/jour
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="chartColisMois" height="200"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="border-0 shadow-sm card card-stats">
                <div class="card-header bg-white border-0 pt-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0 text-uppercase" style="color: #b8860b;">
                            <i class="fas fa-chart-bar me-2"></i>Évolution des paiements
                        </h6>
                        <small class="text-muted">{{ $moisActuel }} - {{ number_format($totalPaiementsMois ?? 0, 0, ',', ' ') }} F CFA</small>
                    </div>
                    <div class="d-flex gap-2">
                        <span class="badge" style="background: #6f42c1; color: white;">
                            <i class="fas fa-calendar-day me-1"></i>{{ $jourActuel }}/{{ $joursDansMois }}
                        </span>
                        <span class="badge bg-light text-dark">
                            <i class="fas fa-chart-simple me-1"></i>Moy: {{ number_format($moyennePaiementsParJour ?? 0, 0, ',', ' ') }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="chartPaiementsMois" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

     {{-- ACTIONS RAPIDES AVEC ANIMATIONS --}}
    <div class="mb-5">
        <div class="d-flex align-items-center mb-3">
            <h5 class="mb-0 text-uppercase" style="color: #b8860b; letter-spacing: 1px;">
                <i class="fas fa-bolt me-2"></i>Actions rapides
            </h5>
            <div class="ms-3 flex-grow-1" style="height: 2px; background: linear-gradient(90deg, #ffd078, transparent);"></div>
            <span class="ms-3 badge" style="background: #ffd078; color: #2c1a0a; animation: pulse-badge 2s infinite;">
                <i class="fas fa-circle me-1" style="font-size: 8px; color: #28a745;"></i>
                {{ \Carbon\Carbon::now()->format('H:i') }}
            </span>
        </div>

        <div class="row g-4">
            <!-- Action 1: Expédier un colis -->
            <div class="col-lg-3 col-md-6">
                <div class="action-card" data-action="expedition" onclick="handleAction('expedition')">
                    <div class="action-icon-wrapper">
                        <div class="action-icon">
                            <i class="fas fa-paper-plane"></i>
                        </div>
                        <div class="action-ripple"></div>
                    </div>
                    <div class="action-content">
                        <h6 class="action-title">Expédier</h6>
                        <p class="action-desc">Enregistrer et expédier un colis</p>
                        <div class="action-footer">
                            <span class="action-shortcut">Ctrl + E</span>
                            <span class="action-arrow">
                                <i class="fas fa-arrow-right"></i>
                            </span>
                        </div>
                    </div>
                    <div class="action-glow"></div>
                </div>
            </div>

            <!-- Action 2: Retirer un colis -->
            <div class="col-lg-3 col-md-6">
                <div class="action-card" data-action="retrait" onclick="handleAction('retrait')">
                    <div class="action-icon-wrapper">
                        <div class="action-icon" style="background: linear-gradient(135deg, #0dcaf0, #0d6efd);">
                            <i class="fas fa-hand-holding-heart"></i>
                        </div>
                        <div class="action-ripple" style="background: rgba(13, 202, 240, 0.3);"></div>
                    </div>
                    <div class="action-content">
                        <h6 class="action-title">Retirer</h6>
                        <p class="action-desc">Remettre un colis au destinataire</p>
                        <div class="action-footer">
                            <span class="action-shortcut">Ctrl + R</span>
                            <span class="action-arrow">
                                <i class="fas fa-arrow-right"></i>
                            </span>
                        </div>
                    </div>
                    <div class="action-glow" style="background: radial-gradient(circle, rgba(13, 202, 240, 0.15), transparent 70%);"></div>
                </div>
            </div>

            <!-- Action 3: Préparer un sac -->
            <div class="col-lg-3 col-md-6">
                <div class="action-card" data-action="sac" onclick="handleAction('sac')">
                    <div class="action-icon-wrapper">
                        <div class="action-icon" style="background: linear-gradient(135deg, #ffc107, #fd7e14);">
                            <i class="fas fa-boxes"></i>
                        </div>
                        <div class="action-ripple" style="background: rgba(255, 193, 7, 0.3);"></div>
                    </div>
                    <div class="action-content">
                        <h6 class="action-title">Préparer un sac</h6>
                        <p class="action-desc">Regrouper les colis pour expédition</p>
                        <div class="action-footer">
                            <span class="action-shortcut">Ctrl + S</span>
                            <span class="action-arrow">
                                <i class="fas fa-arrow-right"></i>
                            </span>
                        </div>
                    </div>
                    <div class="action-glow" style="background: radial-gradient(circle, rgba(255, 193, 7, 0.15), transparent 70%);"></div>
                </div>
            </div>

            <!-- Action 4: Traquer un colis -->
            <div class="col-lg-3 col-md-6">
                <div class="action-card" data-action="tracking" onclick="handleAction('tracking')">
                    <div class="action-icon-wrapper">
                        <div class="action-icon" style="background: linear-gradient(135deg, #6f42c1, #e83e8c);">
                            <i class="fas fa-search-location"></i>
                        </div>
                        <div class="action-ripple" style="background: rgba(111, 66, 193, 0.3);"></div>
                    </div>
                    <div class="action-content">
                        <h6 class="action-title">Traquer</h6>
                        <p class="action-desc">Suivre un colis en temps réel</p>
                        <div class="action-footer">
                            <span class="action-shortcut">Ctrl + T</span>
                            <span class="action-arrow">
                                <i class="fas fa-arrow-right"></i>
                            </span>
                        </div>
                    </div>
                    <div class="action-glow" style="background: radial-gradient(circle, rgba(111, 66, 193, 0.15), transparent 70%);"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL DE CONFIRMATION --}}
    <div class="modal fade" id="actionModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title" id="actionModalTitle">
                        <i class="fas fa-info-circle me-2" style="color: #ffd078;"></i>
                        Confirmation
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <div class="mb-3" id="actionModalIcon">
                        <i class="fas fa-paper-plane fa-3x" style="color: #ffd078;"></i>
                    </div>
                    <h6 id="actionModalMessage">Voulez-vous effectuer cette action ?</h6>
                    <p class="text-muted small" id="actionModalDesc">Cette action est irréversible.</p>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn" id="actionModalConfirm" style="background: #ffd078; color: #2c1a0a;">
                        <i class="fas fa-check me-2"></i>Confirmer
                    </button>
                </div>
            </div>
        </div>
    </div>


    {{-- TABLEAU DES DERNIERS COLIS --}}
    <div class="row">
        <div class="col-12">
            <div class="border-0 shadow-sm card card-stats">
                <div class="card-header bg-white border-0 pt-4 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 text-uppercase" style="color: #b8860b;">
                        <i class="fas fa-clock me-2"></i>Derniers colis
                    </h6>
                    <a href="{{ route('agent.colis.index') }}" class="btn btn-sm" style="background: #ffd078; color: #2c1a0a;">
                        Voir tous <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="small text-uppercase">Référence</th>
                                    <th class="small text-uppercase">Contenu</th>
                                    <th class="small text-uppercase">Statut</th>
                                    <th class="small text-uppercase">Date</th>
                                    <th class="text-end small text-uppercase">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($derniersColis as $c)
                                    @php
                                        $badgeClass = match ($c->statuCourant) {
                                            'ENREGISTRE'               => 'bg-secondary',
                                            'EN_EXPEDITION'            => 'bg-info',
                                            'ARRIVE_AU_BUREAU_DEST',
                                            'PRET_RETRAIT_BUREAU'      => 'bg-primary',
                                            'LIVRE_BUREAU'             => 'bg-success',
                                            default                    => 'bg-light text-dark',
                                        };
                                    @endphp
                                    <tr>
                                        <td class="fw-semibold small">{{ $c->reference }}</td>
                                        <td class="small">{{ Str::limit($c->contenu, 25) }}</td>
                                        <td>
                                            <span class="badge {{ $badgeClass }}">
                                                {{ $c->statuCourantLabel ?? $c->statuCourant }}
                                            </span>
                                        </td>
                                        <td class="small">{{ $c->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                                        <td class="text-end">
                                            <a href="{{ route('agent.colis.show', $c) }}"
                                               class="btn btn-sm btn-outline-secondary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-4 text-center text-muted">
                                            <i class="mb-2 fas fa-inbox fa-2x d-block"></i>
                                            Aucun colis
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
    @endif
</div>

{{-- SCRIPTS POUR LES GRAPHIQUES ET ANIMATIONS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// ============================================
// FONCTION GLOBALE POUR GÉRER LES ACTIONS
// ============================================
function handleAction(action) {
    const routes = {
        expedition: '{{ route("agent.colis.create") }}',
        retrait: '{{ route("agent.colis.retrait.form") }}',
        sac: '{{ route("agent.feuilles.create") }}',  // ← Correction : préparation de sac
        tracking: '{{ route("agent.tracking.form") }}'
    };

    const icons = {
        expedition: 'fa-paper-plane',
        retrait: 'fa-hand-holding-heart',
        sac: 'fa-boxes',
        tracking: 'fa-search-location'
    };

    const colors = {
        expedition: '#ffd078',
        retrait: '#0dcaf0',
        sac: '#ffc107',
        tracking: '#6f42c1'
    };

    const titles = {
        expedition: 'Expédier un colis',
        retrait: 'Retirer un colis',
        sac: 'Préparer un sac de colis',
        tracking: 'Traquer un colis'
    };

    const descriptions = {
        expedition: 'Vous allez être redirigé vers le formulaire d\'expédition.',
        retrait: 'Vous allez être redirigé vers le formulaire de retrait.',
        sac: 'Vous allez être redirigé vers le formulaire de préparation de sac.',
        tracking: 'Vous allez être redirigé vers le formulaire de tracking.'
    };

    // Animation de la carte cliquée
    const card = document.querySelector(`.action-card[data-action="${action}"]`);
    if (card) {
        card.style.transform = 'scale(0.95)';
        card.style.transition = 'transform 0.15s';
        setTimeout(() => {
            card.style.transform = 'scale(1)';
        }, 150);
    }

    // Affichage du modal avec animation
    const modal = new bootstrap.Modal(document.getElementById('actionModal'));
    const modalIcon = document.getElementById('actionModalIcon');
    const modalTitle = document.getElementById('actionModalTitle');
    const modalMessage = document.getElementById('actionModalMessage');
    const modalDesc = document.getElementById('actionModalDesc');
    const modalConfirm = document.getElementById('actionModalConfirm');

    // Mise à jour du contenu
    modalIcon.innerHTML = `<i class="fas ${icons[action]} fa-3x" style="color: ${colors[action]};"></i>`;
    modalTitle.innerHTML = `<i class="fas fa-info-circle me-2" style="color: ${colors[action]};"></i>${titles[action]}`;
    modalMessage.textContent = `Voulez-vous ${titles[action].toLowerCase()} ?`;
    modalDesc.textContent = descriptions[action] || 'Cette action vous redirigera vers le formulaire correspondant.';
    modalConfirm.style.background = colors[action];
    modalConfirm.style.color = '#fff';
    modalConfirm.style.border = 'none';

    // Action de confirmation
    modalConfirm.onclick = function() {
        this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Redirection...';
        this.disabled = true;

        setTimeout(() => {
            window.location.href = routes[action];
        }, 500);
    };

    modal.show();
}

document.addEventListener('DOMContentLoaded', function() {
    // ============================================
    // DONNÉES DU MOIS
    // ============================================
    const colisMois = @json($graphColisMois ?? []);
    const paiementsMois = @json($graphPaiementsMois ?? []);
    const colisParSemaine = @json($graphColisParSemaine ?? []);
    const paiementsParSemaine = @json($graphPaiementsParSemaine ?? []);

    // ============================================
    // GRAPHIQUE 1: Évolution des colis (Ligne)
    // ============================================
    const ctx1 = document.getElementById('chartColisMois');
    if (ctx1) {
        new Chart(ctx1.getContext('2d'), {
            type: 'line',
            data: {
                labels: colisMois.map(item => item.jour),
                datasets: [{
                    label: 'Colis enregistrés',
                    data: colisMois.map(item => item.total),
                    borderColor: '#ffd078',
                    backgroundColor: 'rgba(255, 208, 120, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#ffd078',
                    pointBorderColor: '#2c1a0a',
                    pointRadius: colisMois.map((item) => item.total > 0 ? 4 : 2),
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const jour = colisMois[context.dataIndex];
                                return `${jour.total} colis le ${jour.jour} ${jour.jourSemaine}`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: {
                            maxTicksLimit: 15,
                            font: { size: 10 }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                }
            }
        });
    }

    // ============================================
    // GRAPHIQUE 2: Évolution des paiements (Barres)
    // ============================================
    const ctx2 = document.getElementById('chartPaiementsMois');
    if (ctx2) {
        new Chart(ctx2.getContext('2d'), {
            type: 'bar',
            data: {
                labels: paiementsMois.map(item => item.jour),
                datasets: [{
                    label: 'Montant encaissé (F CFA)',
                    data: paiementsMois.map(item => item.montant),
                    backgroundColor: paiementsMois.map((item) => {
                        return item.montant > 0
                            ? 'rgba(111, 66, 193, 0.7)'
                            : 'rgba(111, 66, 193, 0.1)';
                    }),
                    borderColor: '#6f42c1',
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const jour = paiementsMois[context.dataIndex];
                                return `${jour.montant.toLocaleString()} F CFA le ${jour.jour} ${jour.jourSemaine}`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: {
                            maxTicksLimit: 15,
                            font: { size: 10 }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString() + ' F';
                            }
                        }
                    }
                }
            }
        });
    }

    // ============================================
    // GRAPHIQUE 3: Comparaison hebdomadaire
    // ============================================
    const ctx3 = document.getElementById('chartComparaisonSemaine');
    if (ctx3) {
        new Chart(ctx3.getContext('2d'), {
            type: 'bar',
            data: {
                labels: colisParSemaine.map(item => `${item.semaine} (${item.debut}-${item.fin})`),
                datasets: [
                    {
                        label: 'Colis',
                        data: colisParSemaine.map(item => item.total),
                        backgroundColor: 'rgba(255, 208, 120, 0.7)',
                        borderColor: '#ffd078',
                        borderWidth: 2,
                        borderRadius: 4,
                        order: 1
                    },
                    {
                        label: 'Paiements (×1000 F)',
                        data: paiementsParSemaine.map(item => Math.round(item.montant / 1000)),
                        backgroundColor: 'rgba(111, 66, 193, 0.7)',
                        borderColor: '#6f42c1',
                        borderWidth: 2,
                        borderRadius: 4,
                        order: 2
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            padding: 20
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                if (context.datasetIndex === 0) {
                                    return `${context.raw} colis`;
                                } else {
                                    const montant = context.raw * 1000;
                                    return `${montant.toLocaleString()} F CFA`;
                                }
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                if (value >= 1000) {
                                    return (value / 1000) + 'k';
                                }
                                return value;
                            }
                        }
                    }
                }
            }
        });
    }

    // ============================================
    // ANIMATIONS DES ACTIONS RAPIDES
    // ============================================
    const actionCards = document.querySelectorAll('.action-card');

    actionCards.forEach(card => {
        // Animation au survol - Ripple effect
        card.addEventListener('mouseenter', function(e) {
            const ripple = this.querySelector('.action-ripple');
            if (ripple) {
                const rect = this.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;

                ripple.style.left = x + 'px';
                ripple.style.top = y + 'px';
                ripple.style.transform = 'scale(1)';
                ripple.style.opacity = '1';

                setTimeout(() => {
                    ripple.style.transform = 'scale(4)';
                    ripple.style.opacity = '0';
                }, 100);
            }
        });
    });

    // Raccourcis clavier
    document.addEventListener('keydown', function(e) {
        if (e.ctrlKey) {
            switch(e.key.toLowerCase()) {
                case 'e':
                    e.preventDefault();
                    handleAction('expedition');
                    break;
                case 'r':
                    e.preventDefault();
                    handleAction('retrait');
                    break;
                case 's':
                    e.preventDefault();
                    handleAction('sac');
                    break;
                case 't':
                    e.preventDefault();
                    handleAction('tracking');
                    break;
            }
        }
    });
});
</script>
{{-- STYLES AVANCÉS --}}
<style>
    /* ============================================
       ACTIONS RAPIDES
       ============================================ */
    .action-card {
        position: relative;
        background: white;
        border-radius: 16px;
        padding: 1.5rem 1.25rem;
        cursor: pointer;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        border: 1px solid rgba(0, 0, 0, 0.04);
        height: 100%;
        min-height: 180px;
        display: flex;
        flex-direction: column;
        user-select: none;
    }

    .action-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 12px 40px rgba(255, 208, 120, 0.25), 0 4px 20px rgba(0, 0, 0, 0.08);
        border-color: #ffd078;
    }

    .action-card:active {
        transform: scale(0.96);
        transition-duration: 0.1s;
    }

    .action-icon-wrapper {
        position: relative;
        margin-bottom: 1rem;
        display: inline-block;
    }

    .action-icon {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        background: linear-gradient(135deg, #ffd078, #f0a500);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
        transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        position: relative;
        z-index: 2;
        animation: icon-float 3s ease-in-out infinite;
    }

    .action-card:hover .action-icon {
        transform: scale(1.1) rotate(-5deg);
        box-shadow: 0 8px 24px rgba(255, 208, 120, 0.4);
    }

    .action-ripple {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: rgba(255, 208, 120, 0.3);
        transform: translate(-50%, -50%) scale(0);
        opacity: 0;
        transition: none;
        pointer-events: none;
        z-index: 1;
    }

    .action-content {
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .action-title {
        font-weight: 700;
        color: #2c1a0a;
        margin-bottom: 0.25rem;
        font-size: 1.1rem;
        letter-spacing: 0.3px;
    }

    .action-desc {
        font-size: 0.85rem;
        color: #6c757d;
        margin-bottom: 0.75rem;
        flex: 1;
    }

    .action-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: auto;
        padding-top: 0.75rem;
        border-top: 1px solid rgba(0, 0, 0, 0.05);
    }

    .action-shortcut {
        font-size: 0.7rem;
        background: #f8f9fa;
        padding: 0.2rem 0.6rem;
        border-radius: 6px;
        color: #6c757d;
        font-weight: 600;
        letter-spacing: 0.5px;
        border: 1px solid #e9ecef;
        transition: all 0.3s;
    }

    .action-card:hover .action-shortcut {
        background: #ffd078;
        border-color: #ffd078;
        color: #2c1a0a;
    }

    .action-arrow {
        color: #dee2e6;
        transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        font-size: 0.9rem;
    }

    .action-card:hover .action-arrow {
        color: #ffd078;
        transform: translateX(6px);
    }

    .action-glow {
        position: absolute;
        top: -50%;
        right: -50%;
        width: 100%;
        height: 100%;
        background: radial-gradient(circle, rgba(255, 208, 120, 0.08), transparent 70%);
        border-radius: 50%;
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.6s ease;
        z-index: 0;
    }

    .action-card:hover .action-glow {
        opacity: 1;
    }

    /* Animations */
    @keyframes icon-float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-6px); }
    }

    @keyframes pulse-badge {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.6; }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Cartes stats */
    .card-stats {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
        border-radius: 12px !important;
        overflow: hidden;
    }

    .card-stats:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1) !important;
    }

    .table tbody tr:hover {
        background-color: rgba(255, 208, 120, 0.08);
    }

    .card-stats {
        animation: fadeInUp 0.6s ease forwards;
    }

    .card-stats:nth-child(2) { animation-delay: 0.1s; }
    .card-stats:nth-child(3) { animation-delay: 0.2s; }
    .card-stats:nth-child(4) { animation-delay: 0.3s; }

    .action-card:nth-child(1) { animation: fadeInUp 0.5s ease forwards; }
    .action-card:nth-child(2) { animation: fadeInUp 0.6s ease forwards; }
    .action-card:nth-child(3) { animation: fadeInUp 0.7s ease forwards; }
    .action-card:nth-child(4) { animation: fadeInUp 0.8s ease forwards; }

    /* Modal personnalisé */
    .modal-content {
        border-radius: 16px;
        border: none;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
    }

    .modal-header {
        padding: 1.5rem 1.5rem 0;
    }

    .modal-body {
        padding: 1.5rem;
    }

    .modal-footer {
        padding: 0 1.5rem 1.5rem;
    }

    #actionModalConfirm {
        padding: 0.6rem 1.8rem;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s;
    }

    #actionModalConfirm:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(255, 208, 120, 0.4);
    }

    #actionModalConfirm:disabled {
        opacity: 0.7;
        cursor: not-allowed;
        transform: none !important;
    }

    @media (max-width: 768px) {
        .action-card {
            min-height: 150px;
            padding: 1.25rem 1rem;
        }

        .action-icon {
            width: 48px;
            height: 48px;
            font-size: 1.2rem;
        }

        .action-title {
            font-size: 1rem;
        }

        .action-desc {
            font-size: 0.8rem;
        }
    }
</style>
@endsection
