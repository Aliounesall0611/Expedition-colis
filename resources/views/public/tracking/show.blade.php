<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suivi colis - {{ $colis->reference }} - EXPRESO-SN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5efe0 0%, #fff8f0 100%);
            min-height: 100vh;
        }

        .tracking-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .status-badge {
            padding: 8px 16px;
            border-radius: 30px;
            font-weight: 600;
        }

        .timeline {
            position: relative;
            padding-left: 30px;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 10px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #e0e0e0;
        }

        .timeline-item {
            position: relative;
            padding-bottom: 25px;
        }

        .timeline-item:last-child {
            padding-bottom: 0;
        }

        .timeline-dot {
            position: absolute;
            left: -20px;
            top: 0;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #ffd078;
            border: 2px solid #2c1a0a;
        }

        .timeline-dot.completed {
            background: #28a745;
        }

        .timeline-dot.current {
            background: #ffd078;
            box-shadow: 0 0 0 3px rgba(255, 208, 120, 0.3);
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(255, 208, 120, 0.4);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(255, 208, 120, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(255, 208, 120, 0);
            }
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="tracking-card">
                    <!-- En-tête -->
                    <div class="p-4 text-center" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 100%);">
                        <i class="fas fa-box-open fa-3x mb-2" style="color: #ffd078;"></i>
                        <h2 class="fw-bold text-white">Suivi de colis</h2>
                        <p class="text-white-50 mb-0">Référence : {{ $colis->reference }}</p>
                    </div>

                    <div class="p-4">
                        <!-- Statut actuel -->
                        <div class="text-center mb-4">
                            @php
                                $status = $colis->statuCourant;
                                $badgeClass = match ($status) {
                                    'ENREGISTRE' => 'bg-secondary',
                                    'EN_EXPEDITION' => 'bg-info',
                                    'ARRIVE_AU_BUREAU_DEST',
                                    'PRET_RETRAIT_BUREAU' => 'bg-primary',
                                    'LIVRE_BUREAU',
                                    'LIVRE_DOMICILE' => 'bg-success',
                                    'ECHEC_LIVRAISON_DOM',
                                    'EN_RETOUR_ORIGINE',
                                    'RETOURNE_ORIGINE' => 'bg-danger',
                                    default => 'bg-light text-dark',
                                };
                                $badgeText = match ($status) {
                                    'ENREGISTRE' => '📝 Enregistré',
                                    'EN_EXPEDITION' => '🚚 En expédition',
                                    'ARRIVE_AU_BUREAU_DEST' => '🏢 Arrivé au bureau',
                                    'PRET_RETRAIT_BUREAU' => '✅ Prêt pour retrait',
                                    'LIVRE_BUREAU' => '📦 Retiré au bureau',
                                    'LIVRE_DOMICILE' => '🏠 Livré à domicile',
                                    'ECHEC_LIVRAISON_DOM' => '❌ Échec de livraison',
                                    'EN_RETOUR_ORIGINE' => '🔄 En retour vers origine',
                                    'RETOURNE_ORIGINE' => '📮 Retourné à l\'origine',
                                    default => $status,
                                };
                            @endphp
                            <span class="status-badge {{ $badgeClass }} text-white">
                                {{ $badgeText }}
                            </span>
                        </div>

                        <!-- Timeline -->
                        <div class="timeline mb-4">
                            <div class="timeline-item">
                                <div class="timeline-dot completed"></div>
                                <small class="text-muted">Enregistrement</small>
                                <p class="mb-0 fw-semibold">{{ $colis->dateCreation?->format('d/m/Y H:i') ?? '-' }}</p>
                                <small>Colis enregistré au bureau {{ optional($colis->bureauOrigine)->nom }}</small>
                            </div>

                            @if($colis->dateArriveDest)
                            <div class="timeline-item">
                                <div class="timeline-dot completed"></div>
                                <small class="text-muted">Arrivée au bureau de destination</small>
                                <p class="mb-0 fw-semibold">{{ \Carbon\Carbon::parse($colis->dateArriveDest)->format('d/m/Y') }}</p>
                                <small>Arrivé au bureau {{ optional($colis->bureauDestinataire)->nom }}</small>
                            </div>
                            @endif

                            @if($colis->statuCourant === 'PRET_RETRAIT_BUREAU')
                            <div class="timeline-item">
                                <div class="timeline-dot current"></div>
                                <small class="text-muted">En attente de retrait</small>
                                <p class="mb-0 fw-semibold">Prêt à être retiré au bureau</p>
                                <small>Veuillez vous présenter au guichet avec votre pièce d'identité</small>
                            </div>
                            @endif

                            @if($colis->statuCourant === 'LIVRE_BUREAU' || $colis->statuCourant === 'LIVRE_DOMICILE')
                            <div class="timeline-item">
                                <div class="timeline-dot completed"></div>
                                <small class="text-muted">Livraison finalisée</small>
                                <p class="mb-0 fw-semibold">Colis remis au destinataire</p>
                                <small>Date de livraison : {{ $colis->dateRetrait?->format('d/m/Y') ?? '-' }}</small>
                            </div>
                            @endif
                        </div>

                        <!-- Informations complémentaires -->
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="p-3 rounded" style="background: #f8f9fa;">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-user me-2" style="color: #ffd078;"></i>
                                        <span class="text-muted small">Destinataire</span>
                                    </div>
                                    <p class="fw-semibold mb-0">{{ $colis->destinataire_prenom }} {{ $colis->destinataire_nom }}</p>
                                    <small class="text-muted">{{ $colis->destinataire_telephone }}</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 rounded" style="background: #f8f9fa;">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-box me-2" style="color: #ffd078;"></i>
                                        <span class="text-muted small">Colis</span>
                                    </div>
                                    <p class="fw-semibold mb-0">{{ $colis->contenu }}</p>
                                    <small class="text-muted">{{ $colis->poids }} kg - {{ $colis->natureColis }}</small>
                                </div>
                            </div>
                        </div>

                        <!-- Bouton retour -->
                        <div class="mt-4 text-center">
                            <a href="{{ route('public.tracking.search') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Nouvelle recherche
                            </a>
                        </div>

                        <!-- Footer -->
                        <div class="mt-4 pt-3 text-center border-top">
                            <small class="text-muted">
                                <i class="fas fa-headset me-1"></i>
                                Besoin d'aide ? Contactez notre service client
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
