{{-- resources/views/directeur/transactions/statistiques.blade.php --}}
@extends('layouts.directeur')

@section('title', 'Statistiques des transactions')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                            <i class="fas fa-chart-pie fa-2x text-white"></i>
                        </div>
                        <div class="text-white">
                            <h1 class="h3 mb-1 fw-bold">Statistiques des transactions</h1>
                            <p class="mb-0 opacity-75">
                                <i class="fas fa-calendar-alt me-1"></i>
                                {{ \Carbon\Carbon::now()->locale('fr')->translatedFormat('l d F Y') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Graphiques --}}
    <div class="row g-4">
        {{-- Évolution des transactions --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm card-stats">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-chart-line me-2" style="color: #ffd078;"></i>
                        Évolution des transactions
                    </h6>
                </div>
                <div class="card-body">
                    <div style="width: 100%; height: 350px;">
                        <canvas id="evolutionChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Répartition par type --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm card-stats">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-chart-pie me-2" style="color: #ffd078;"></i>
                        Répartition par type
                    </h6>
                </div>
                <div class="card-body d-flex justify-content-center align-items-center">
                    <div style="width: 100%; height: 300px;">
                        <canvas id="typeChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Top 10 des commerçants --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm card-stats">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-trophy me-2" style="color: #ffd078;"></i>
                        Top 10 des commerçants par volume
                    </h6>
                </div>
                <div class="card-body">
                    <div style="width: 100%; height: 300px;">
                        <canvas id="topCommercantsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Répartition par statut --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm card-stats">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-chart-bar me-2" style="color: #ffd078;"></i>
                        Répartition par statut
                    </h6>
                </div>
                <div class="card-body">
                    <div style="width: 100%; height: 300px;">
                        <canvas id="statutChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const colors = {
        orange: '#ffd078',
        green: '#28a745',
        blue: '#17a2b8',
        red: '#dc3545',
        yellow: '#ffc107',
        purple: '#6f42c1'
    };

    // 1. Évolution des transactions
    const evolutionData = @json($evolution);

    if (document.getElementById('evolutionChart') && evolutionData.length > 0) {
        const labels = evolutionData.map(item => item.date);
        const credits = evolutionData.map(item => item.credits);
        const debits = evolutionData.map(item => item.debits);

        new Chart(document.getElementById('evolutionChart'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Crédits',
                        data: credits,
                        borderColor: colors.green,
                        backgroundColor: 'rgba(40, 167, 69, 0.1)',
                        fill: true,
                        tension: 0.4
                    },
                    {
                        label: 'Débits',
                        data: debits,
                        borderColor: colors.red,
                        backgroundColor: 'rgba(220, 53, 69, 0.1)',
                        fill: true,
                        tension: 0.4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ' +
                                    new Intl.NumberFormat('fr-FR').format(context.parsed.y) + ' FCFA';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return new Intl.NumberFormat('fr-FR').format(value) + ' FCFA';
                            }
                        }
                    }
                }
            }
        });
    }

    // 2. Répartition par type
    const typeData = @json($typeRepartition);

    if (document.getElementById('typeChart') && typeData.length > 0) {
        const labels = typeData.map(item => item.type === 'credit' ? 'Crédits' : 'Débits');
        const data = typeData.map(item => item.total);
        const backgroundColors = typeData.map(item =>
            item.type === 'credit' ? colors.green : colors.red
        );

        new Chart(document.getElementById('typeChart'), {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: backgroundColors,
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = total > 0 ? ((context.parsed / total) * 100).toFixed(1) : 0;
                                return context.label + ': ' +
                                    new Intl.NumberFormat('fr-FR').format(context.parsed) + ' FCFA (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

    // 3. Top 10 commerçants
    const topCommercantsData = @json($topCommercants);

    if (document.getElementById('topCommercantsChart') && topCommercantsData.length > 0) {
        const labels = topCommercantsData.map(item => item.nom_commercial);
        const data = topCommercantsData.map(item => item.total);

        new Chart(document.getElementById('topCommercantsChart'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Volume (FCFA)',
                    data: data,
                    backgroundColor: 'rgba(255, 208, 120, 0.8)',
                    borderColor: '#ffd078',
                    borderWidth: 2,
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return new Intl.NumberFormat('fr-FR').format(context.parsed.y) + ' FCFA';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return new Intl.NumberFormat('fr-FR').format(value) + ' FCFA';
                            }
                        }
                    }
                }
            }
        });
    }

    // 4. Répartition par statut
    const statutData = @json($statutRepartition);

    if (document.getElementById('statutChart') && statutData.length > 0) {
        const labels = statutData.map(item => item.label);
        const data = statutData.map(item => item.total);
        const backgroundColors = statutData.map(item => item.color);

        new Chart(document.getElementById('statutChart'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Nombre de transactions',
                    data: data,
                    backgroundColor: backgroundColors,
                    borderColor: backgroundColors.map(c => c),
                    borderWidth: 2,
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.parsed.y + ' transactions';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    }
});
</script>
@endpush
