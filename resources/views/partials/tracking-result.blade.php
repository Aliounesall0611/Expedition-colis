@if($colis)
    <div class="result-card mt-4">
        <div class="alert alert-light border-0 shadow-sm rounded-3 p-4" style="background: white;">
            <!-- En-tête -->
            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                <div>
                    <h4 class="mb-0" style="color: #b8860b;">
                        <i class="fas fa-box me-2"></i>{{ $colis->reference }}
                    </h4>
                </div>
                <div>
                    @php
                        $statusLabels = [
                            'ENREGISTRE' => ['text' => '📝 Enregistré', 'class' => 'bg-secondary'],
                            'EN_EXPEDITION' => ['text' => '🚚 En expédition', 'class' => 'bg-info'],
                            'ARRIVE_AU_BUREAU_DEST' => ['text' => '🏢 Arrivé au bureau', 'class' => 'bg-primary'],
                            'PRET_RETRAIT_BUREAU' => ['text' => '✅ Prêt pour retrait', 'class' => 'bg-primary'],
                            'LIVRE_BUREAU' => ['text' => '📥 Retiré au bureau', 'class' => 'bg-success'],
                            'LIVRE_DOMICILE' => ['text' => '🏠 Livré à domicile', 'class' => 'bg-success'],
                            'ECHEC_LIVRAISON_DOM' => ['text' => '❌ Échec de livraison', 'class' => 'bg-danger'],
                            'EN_RETOUR_ORIGINE' => ['text' => '🔄 En retour vers origine', 'class' => 'bg-warning text-dark'],
                            'RETOURNE_ORIGINE' => ['text' => '📮 Retourné à l\'origine', 'class' => 'bg-secondary']
                        ];
                        $statusInfo = $statusLabels[$colis->statuCourant] ?? ['text' => $colis->statuCourantLabel ?? $colis->statuCourant, 'class' => 'bg-secondary'];
                    @endphp
                    <span class="badge {{ $statusInfo['class'] }} px-3 py-2">
                        <i class="fas fa-circle me-1" style="font-size: 6px;"></i>
                        {{ $statusInfo['text'] }}
                    </span>
                </div>
            </div>

            <!-- Expéditeur et Destinataire -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="p-3 rounded" style="background: #f8f9fa;">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-user me-2" style="color: #ffd078;"></i>
                            <span class="text-muted small">Expéditeur</span>
                        </div>
                        <p class="fw-semibold mb-1">{{ $colis->expediteur_prenom }} {{ $colis->expediteur_nom }}</p>
                        <small class="text-muted"><i class="fas fa-phone-alt me-1"></i> {{ $colis->expediteur_telephone }}</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded" style="background: #f8f9fa;">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-user-check me-2" style="color: #ffd078;"></i>
                            <span class="text-muted small">Destinataire</span>
                        </div>
                        <p class="fw-semibold mb-1">{{ $colis->destinataire_prenom }} {{ $colis->destinataire_nom }}</p>
                        <small class="text-muted"><i class="fas fa-phone-alt me-1"></i> {{ $colis->destinataire_telephone }}</small>
                        @if($colis->destinataire_type_piece)
                            <small class="text-muted d-block"><i class="fas fa-id-card me-1"></i> {{ $colis->destinataire_type_piece }}: {{ $colis->destinataire_num_piece }}</small>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Trajet et dates -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="p-3 rounded" style="background: #f8f9fa;">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-route me-2" style="color: #ffd078;"></i>
                            <span class="text-muted small">Trajet</span>
                        </div>
                        <p class="fw-semibold mb-0">
                            {{ $colis->bureauOrigine->nom ?? '-' }}
                            <i class="fas fa-arrow-right mx-1 text-muted"></i>
                            {{ $colis->bureauDestinataire->nom ?? '-' }}
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded" style="background: #f8f9fa;">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-calendar-alt me-2" style="color: #ffd078;"></i>
                            <span class="text-muted small">Dates clés</span>
                        </div>
                        <p class="mb-1"><small>Création: {{ $colis->dateCreation ? $colis->dateCreation->format('d/m/Y') : '-' }}</small></p>
                        @if($colis->dateArriveDest)
                            <p class="mb-1"><small>Arrivée: {{ $colis->dateArriveDest->format('d/m/Y') }}</small></p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Informations colis -->
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="p-3 rounded text-center" style="background: #f8f9fa;">
                        <i class="fas fa-box fa-2x mb-2" style="color: #ffd078;"></i>
                        <p class="mb-0 fw-semibold">{{ $colis->contenu }}</p>
                        <small class="text-muted">Contenu</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded text-center" style="background: #f8f9fa;">
                        <i class="fas fa-weight-hanging fa-2x mb-2" style="color: #ffd078;"></i>
                        <p class="mb-0 fw-semibold">{{ $colis->poids }} kg</p>
                        <small class="text-muted">Poids</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded text-center" style="background: #f8f9fa;">
                        <i class="fas fa-money-bill-wave fa-2x mb-2" style="color: #ffd078;"></i>
                        <p class="mb-0 fw-semibold">{{ number_format($colis->montant, 0, ',', ' ') }} F CFA</p>
                        <small class="text-muted">Montant</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
@else
    <div class="alert alert-danger mt-4">
        <i class="fas fa-exclamation-triangle me-2"></i>
        Aucun colis trouvé avec la référence <strong>{{ $reference }}</strong>
    </div>
@endif
