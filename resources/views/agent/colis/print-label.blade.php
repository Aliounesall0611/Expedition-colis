<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Étiquette - {{ $coli->reference }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', 'Helvetica', sans-serif;
            background: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .label {
            width: 350px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .label-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            text-align: center;
        }

        .label-header h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }

        .label-header p {
            font-size: 12px;
            opacity: 0.9;
        }

        .label-content {
            padding: 20px;
        }

        .info-row {
            margin-bottom: 15px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }

        .info-label {
            font-size: 11px;
            text-transform: uppercase;
            color: #999;
            margin-bottom: 5px;
        }

        .info-value {
            font-size: 14px;
            font-weight: 600;
            color: #333;
        }

        .reference {
            background: #f8f9fa;
            padding: 10px;
            text-align: center;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .reference .label {
            font-size: 10px;
            color: #999;
            text-transform: uppercase;
        }

        .reference .value {
            font-size: 18px;
            font-weight: bold;
            color: #667eea;
            letter-spacing: 1px;
        }

        .qr-section {
            text-align: center;
            margin: 20px 0;
        }

        .qr-section img {
            width: 130px;
            height: 130px;
            margin: 10px auto;
        }

        .footer {
            background: #f8f9fa;
            padding: 15px;
            text-align: center;
            font-size: 10px;
            color: #999;
            border-top: 1px solid #eee;
        }

        .print-button {
            text-align: center;
            margin-top: 20px;
        }

        .print-button button {
            background: #667eea;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
        }

        @media print {
            body {
                background: white;
                padding: 0;
                margin: 0;
            }
            .print-button {
                display: none;
            }
            .label {
                box-shadow: none;
                margin: 0;
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="label">
        <div class="label-header">
            <h1>EXPRESO-SN</h1>
            <p>Service d'expédition de colis</p>
        </div>

        <div class="label-content">
            <div class="reference">
                <div class="label">N° DE SUIVI</div>
                <div class="value">{{ $coli->reference }}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Destinataire</div>
                <div class="info-value">
                    {{ $coli->destinataire_prenom }} {{ $coli->destinataire_nom }}
                </div>
            </div>

            <div class="info-row">
                <div class="info-label">Téléphone</div>
                <div class="info-value">{{ $coli->destinataire_telephone }}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Bureau de destination</div>
                <div class="info-value">{{ optional($coli->bureauDestinataire)->nom ?? 'Non défini' }}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Contenu</div>
                <div class="info-value">{{ $coli->contenu }}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Poids</div>
                <div class="info-value">{{ $coli->poids }} kg</div>
            </div>

            @if(isset($qrCode) && $qrCode)
                <div class="qr-section">
                    <img src="data:image/png;base64,{{ $qrCode }}" alt="QR Code">
                    <div style="font-size: 10px; color: #999; margin-top: 5px;">
                        Scannez pour suivre votre colis
                    </div>
                </div>
            @endif
        </div>

        <div class="footer">
            <div>{{ route('agent.tracking.rechercher', ['reference' => $coli->reference]) }}</div>
            <div style="margin-top: 5px;">Service client: +221 33 123 45 67</div>
        </div>
    </div>

    <div class="print-button">
        <button onclick="window.print()">
            🖨️ Imprimer l'étiquette
        </button>
    </div>
</body>
</html>
