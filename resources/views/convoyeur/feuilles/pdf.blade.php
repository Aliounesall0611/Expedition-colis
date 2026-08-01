@php
    use Illuminate\Support\Str;
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Feuille de route - {{ $feuille->reference }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', 'Helvetica', 'Arial', sans-serif;
            font-size: 11px;
            color: #2c1a0a;
            padding: 15px;
            line-height: 1.4;
        }

        /* En-tête avec logo */
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 10px;
            border-bottom: 2px solid #b8860b;
            margin-bottom: 15px;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header-logo {
            width: 50px;
            height: 50px;
            object-fit: contain;
        }

        .header-title {
            display: flex;
            flex-direction: column;
        }

        .header-title h1 {
            font-size: 18px;
            color: #b8860b;
            letter-spacing: 2px;
            margin: 0;
        }

        .header-title .subtitle {
            font-size: 10px;
            color: #6c757d;
            margin-top: 1px;
        }

        .header-right {
            text-align: right;
            font-size: 9px;
            color: #6c757d;
            line-height: 1.3;
        }

        .header-right .ref {
            font-weight: bold;
            color: #2c1a0a;
            font-size: 10px;
        }

        .company-info {
            display: flex;
            justify-content: space-between;
            background: #f8f9fa;
            padding: 6px 12px;
            border-radius: 4px;
            margin-bottom: 15px;
            font-size: 10px;
        }

        .company-info .logo-text {
            font-weight: bold;
            color: #b8860b;
        }

        .company-info .date {
            color: #6c757d;
        }

        /* Grille d'informations */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-bottom: 15px;
        }

        .info-item {
            background: #f8f9fa;
            padding: 5px 10px;
            border-radius: 4px;
        }

        .info-item .label {
            font-size: 8px;
            text-transform: uppercase;
            color: #6c757d;
            letter-spacing: 0.5px;
            display: block;
        }

        .info-item .value {
            font-size: 12px;
            font-weight: 600;
            color: #2c1a0a;
            margin-top: 1px;
        }

        /* Badge d'état - SANS BACKGROUND-COLOR */
        .badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
            border: 1px solid #2c1a0a;
            background: transparent;
            color: #2c1a0a;
        }

        /* Tableau des colis */
        .table-container {
            margin: 10px 0 12px 0;
        }

        .table-container .title {
            font-size: 12px;
            font-weight: bold;
            color: #b8860b;
            margin-bottom: 6px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
        }

        table thead {
            background: #f8f9fa;
        }

        table th {
            padding: 5px 6px;
            text-align: left;
            text-transform: uppercase;
            font-size: 8px;
            letter-spacing: 0.5px;
            color: #6c757d;
            border-bottom: 2px solid #b8860b;
            font-weight: bold;
        }

        table td {
            padding: 4px 6px;
            border-bottom: 1px solid #e9ecef;
        }

        table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Badges de statut dans le tableau - SANS BACKGROUND-COLOR */
        .statut-badge {
            padding: 1px 8px;
            border-radius: 10px;
            font-size: 8px;
            font-weight: 600;
            display: inline-block;
            border: 1px solid #2c1a0a;
            background: transparent;
            color: #2c1a0a;
        }

        /* Résumé */
        .summary {
            background: #f8f9fa;
            padding: 8px 12px;
            border-radius: 4px;
            border-left: 3px solid #b8860b;
            margin-top: 10px;
        }

        .summary .stats {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            font-size: 10px;
        }

        .summary .stat-item .number {
            font-weight: bold;
            color: #b8860b;
            font-size: 14px;
        }

        .summary .stat-item .label {
            color: #6c757d;
            margin-left: 3px;
        }

        /* Contenu supplémentaire */
        .contenu-box {
            background: #f8f9fa;
            padding: 6px 10px;
            border-radius: 4px;
            margin-bottom: 10px;
            font-size: 10px;
        }

        .contenu-box .label {
            font-size: 8px;
            text-transform: uppercase;
            color: #6c757d;
            display: block;
        }

        .contenu-box .value {
            margin-top: 2px;
        }

        /* Signatures */
        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 18px;
            padding-top: 10px;
            border-top: 1px solid #dee2e6;
        }

        .signature-box {
            flex: 1;
            text-align: center;
        }

        .signature-box .line {
            width: 70%;
            margin: 8px auto 3px;
            border-bottom: 1px solid #2c1a0a;
        }

        .signature-box .label {
            font-size: 8px;
            color: #6c757d;
        }

        /* Pied de page */
        .footer {
            margin-top: 12px;
            padding-top: 8px;
            border-top: 1px solid #dee2e6;
            text-align: center;
            font-size: 8px;
            color: #6c757d;
        }

        @media print {
            body { padding: 10px; }
            .badge, .statut-badge { print-color-adjust: exact; }
            .header-logo { print-color-adjust: exact; }
        }
    </style>
</head>
<body>

    <!-- EN-TÊTE AVEC LOGO -->
    <div class="header">
        <div class="header-left">
            <!-- Logo : Remplacez 'logo.png' par le chemin de votre logo -->
            <img src="{{ public_path('logo-transport.png') }}" alt="Logo YNM" class="header-logo">
            <div class="header-title">
                <h1>FEUILLE DE ROUTE</h1>
                <div class="subtitle">Document de transport - Suivi des colis</div>
            </div>
        </div>
        <div class="header-right">
            <span class="ref">Réf : {{ $feuille->reference }}</span><br>
            {{ now()->format('d/m/Y H:i') }}
        </div>
    </div>

    <!-- INFORMATIONS SOCIÉTÉ -->
    <div class="company-info">
        <span class="logo-text">YONEMAKO</span>
        <span class="date">Généré le : {{ now()->format('d/m/Y à H:i') }}</span>
    </div>

    <!-- INFORMATIONS PRINCIPALES -->
    <div class="info-grid">
        <div class="info-item">
            <span class="label">État</span>
            <span class="value">
                <span class="badge">
                    {{ match($feuille->etat) {
                        'PANIFIER' => 'Planifiée',
                        'EN_COURS' => 'En cours',
                        'TERMINER' => 'Terminée',
                        'INCIDENT' => 'Incident',
                        default => $feuille->etat
                    } }}
                </span>
            </span>
        </div>
        <div class="info-item">
            <span class="label">Date du trajet</span>
            <span class="value">{{ \Carbon\Carbon::parse($feuille->date)->format('d/m/Y') }}</span>
        </div>
        <div class="info-item">
            <span class="label">Convoyeur</span>
            <span class="value">{{ $convoyeur->user->nom ?? 'N/A' }} {{ $convoyeur->user->prenom ?? '' }}</span>
        </div>
        <div class="info-item">
            <span class="label">Bureau de départ</span>
            <span class="value">{{ optional($feuille->bureauDepart)->nom ?? '-' }}</span>
        </div>
        <div class="info-item">
            <span class="label">Bureau d'arrivée</span>
            <span class="value">{{ optional($feuille->bureauArrivee)->nom ?? '-' }}</span>
        </div>
        <div class="info-item">
            <span class="label">Colis</span>
            <span class="value">{{ $totalColis }} colis - {{ number_format($poidsTotal, 2) }} kg</span>
        </div>
    </div>

    <!-- CONTENU / REMARQUES -->
    @if($feuille->contenu)
    <div class="contenu-box">
        <span class="label">Contenu / remarques</span>
        <div class="value">{{ $feuille->contenu }}</div>
    </div>
    @endif

    <!-- TABLEAU DES COLIS -->
    <div class="table-container">
        <div class="title">Liste des colis ({{ $totalColis }})</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 18%;">Référence</th>
                    <th style="width: 22%;">Contenu</th>
                    <th style="width: 10%;">Poids</th>
                    <th style="width: 25%;">Destinataire</th>
                    <th style="width: 25%;">Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse($feuille->colis as $colis)
                    @php
                        $statut = $colis->statuCourant;
                        $statutLabel = match($statut) {
                            'LIVRE_BUREAU' => 'Livré au bureau',
                            'LIVRE_DOMICILE' => 'Livré à domicile',
                            'EN_EXPEDITION' => 'En transit',
                            'ENREGISTRE' => 'Enregistré',
                            'ARRIVE_AU_BUREAU_DEST' => 'Arrivé au bureau',
                            'PRET_RETRAIT_BUREAU' => 'Prêt retrait',
                            'EN_ATTENTE_LIVRAISON_DOM' => 'Attente livraison',
                            'EN_LIVRAISON_DOM' => 'En livraison',
                            'ECHEC_LIVRAISON_DOM' => 'Échec livraison',
                            'RETOUR_EN_COURS' => 'Retour en cours',
                            'RETOURNE_ORIGINE' => 'Retourné origine',
                            default => $statut ?? 'En attente'
                        };
                    @endphp
                    <tr>
                        <td><strong>{{ $colis->reference }}</strong></td>
                        <td>{{ Str::limit($colis->contenu, 30) }}</td>
                        <td>{{ number_format($colis->poids, 2) }} kg</td>
                        <td>{{ $colis->destinataire_prenom }} {{ $colis->destinataire_nom }}</td>
                        <td>
                            <span class="statut-badge">
                                {{ $statutLabel }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 15px; color: #6c757d;">
                            Aucun colis associé à cette feuille de route
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>


    <!-- PIED DE PAGE -->
    <div class="footer">
        <p>Document généré automatiquement - Feuille de route #{{ $feuille->reference }} - YNM Transport & Logistique</p>
        <p style="font-size: 7px; color: #adb5bd; margin-top: 2px;">
            Ce document est une preuve de transport. Il doit être conservé par le convoyeur jusqu'à la fin de la tournée.
        </p>
    </div>

</body>
</html>
