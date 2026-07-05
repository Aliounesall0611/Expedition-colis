<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reçu Yonemako - {{ $coli->reference }}</title>
    <style>
        @page {
            margin: 10px 10px; /* marges plus petites pour tenir sur 1 page */
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        html, body {
            height: 100%;
        }
        body {
            font-family: 'DejaVu Sans', 'Arial', sans-serif;
            background: #f5f0eb;
            padding: 5px;
            color: #2d2d2d;
        }

        .invoice {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            padding: 18px 22px 14px;
            position: relative;
            overflow: hidden;
            page-break-inside: avoid; /* évite de couper le bloc en 2 pages */
        }

        .invoice::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #b8860b, #ffd078, #b8860b);
        }

        /* 1. ENTÊTE */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 12px;
            border-bottom: 1px solid #f0ebe5;
            margin-bottom: 10px;
        }
        .header-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .logo-box {
            width: 46px;
            height: 46px;
            background: linear-gradient(135deg, #b8860b, #ffd078);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: 900;
            color: #fff;
            letter-spacing: 1px;
            overflow: hidden;
        }
        .logo-box img {
            width: 46px;
            height: 46px;
            object-fit: contain;
        }
        .brand h1 {
            font-size: 18px;
            font-weight: 800;
            color: #b8860b;
            letter-spacing: 1.2px;
            margin: 0;
            line-height: 1.1;
        }
        .brand span {
            font-size: 9px;
            color: #999;
            letter-spacing: .4px;
        }
        .header-right {
            text-align: right;
        }
        .header-right .doc-type {
            font-size: 16px;
            font-weight: 800;
            color: #b8860b;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .header-right .doc-sub {
            font-size: 9px;
            color: #aaa;
        }

        /* 2. Référence centrée */
        .ref-center {
            text-align: center;
            margin: 10px 0 12px;
        }
        .ref-center .label {
            font-size: 9px;
            text-transform: uppercase;
            color: #888;
            letter-spacing: 1px;
        }
        .ref-center .value {
            display: inline-block;
            margin-top: 2px;
            padding: 3px 20px;
            border-radius: 999px;
            background: #f8f5f2;
            border: 1px solid #f0ebe5;
            font-size: 14px;
            font-weight: 800;
            color: #2d2d2d;
        }
        .ref-center .date {
            font-size: 9px;
            color: #888;
            margin-top: 3px;
        }

        /* 3. Dépôt / Livraison sur la même ligne */
        .sender-recipient-row {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
        }
        .info-card {
            flex: 1;
            background: #faf8f6;
            border-radius: 8px;
            padding: 10px 12px;
            border: 1px solid #f0ebe5;
        }
        .info-card .tag {
            font-size: 8px;
            text-transform: uppercase;
            color: #b8860b;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 2px;
        }
        .info-card .main {
            font-size: 12px;
            font-weight: 700;
            color: #1a1a1a;
        }
        .info-card .detail {
            font-size: 9px;
            color: #666;
            margin-top: 3px;
            line-height: 1.4;
        }
        .info-card .phone {
            color: #b8860b;
            font-weight: 600;
        }

        /* 4. Paiement */
        .payment-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f8f5f2;
            border-radius: 8px;
            padding: 6px 12px;
            margin-bottom: 10px;
            border-left: 3px solid #b8860b;
        }
        .payment-row .label {
            font-size: 9px;
            text-transform: uppercase;
            color: #888;
            font-weight: 700;
            letter-spacing: .8px;
        }
        .payment-row .value {
            font-size: 11px;
            font-weight: 700;
            color: #2d2d2d;
        }
        .payment-row .paid { color: #28a745; }
        .payment-row .due { color: #dc3545; }

        /* 5. Poids / Montant */
        .amount-grid {
            display: grid;
            grid-template-columns: 1fr 1.1fr;
            gap: 10px;
            margin-bottom: 10px;
        }
        .amount-box {
            background: #faf8f6;
            border-radius: 8px;
            padding: 8px 12px;
            text-align: center;
            border: 1px solid #f0ebe5;
        }
        .amount-box .tag {
            font-size: 8px;
            text-transform: uppercase;
            color: #888;
            font-weight: 700;
            letter-spacing: 1px;
        }
        .amount-box .number {
            font-size: 18px;
            font-weight: 800;
            color: #2d2d2d;
            margin-top: 2px;
        }
        .amount-box .number small {
            font-size: 11px;
            color: #888;
        }
        .amount-box.highlight {
            background: linear-gradient(135deg, #ffd078, #f5c54a);
            border-color: #b8860b;
        }

        /* 6. Contenu */
        .content-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #faf8f6;
            border-radius: 8px;
            padding: 8px 12px;
            margin-bottom: 10px;
            border: 1px solid #f0ebe5;
        }
        .content-row .left {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .content-row .left .tag {
            font-size: 8px;
            text-transform: uppercase;
            color: #888;
            font-weight: 700;
            letter-spacing: 1px;
        }
        .content-row .left .value {
            font-size: 11px;
            font-weight: 700;
            color: #2d2d2d;
        }
        .content-row .right {
            font-size: 9px;
            color: #888;
        }

        /* 7. Conditions */
        .terms {
            background: #faf8f6;
            border-radius: 8px;
            padding: 8px 12px;
            margin-bottom: 10px;
            border: 1px solid #f0ebe5;
            font-size: 7px;
            color: #777;
            line-height: 1.4;
        }
        .terms .title {
            font-size: 8px;
            font-weight: 700;
            color: #b8860b;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 3px;
        }
        .terms .list {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 10px;
            padding-left: 12px;
            margin: 2px 0 4px;
        }
        .terms .list li {
            list-style: none;
            position: relative;
            padding-left: 8px;
            font-size: 7px;
            color: #888;
        }
        .terms .list li::before {
            content: "◆";
            position: absolute;
            left: 0;
            color: #b8860b;
            font-size: 5px;
        }
        .terms .contact {
            text-align: center;
            font-size: 7.5px;
            color: #2d2d2d;
            font-weight: 600;
            margin-top: 4px;
            padding-top: 4px;
            border-top: 1px solid #eee;
        }
        .terms .contact span {
            color: #b8860b;
        }

        /* 8. Pied de page sur une seule ligne, bien aligné */
        .footer-grid {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
            border-top: 1px solid #f0ebe5;
            padding-top: 8px;
            margin-top: 4px;
        }
        .footer-left,
        .footer-right {
            flex: 1 1 0;
        }
        .footer-left .label,
        .footer-right .label {
            font-size: 7px;
            text-transform: uppercase;
            color: #aaa;
            font-weight: 700;
            letter-spacing: .8px;
        }
        .footer-left .value,
        .footer-right .value {
            font-size: 11px;
            font-weight: 700;
            color: #1a1a1a;
        }
        .footer-left .sub,
        .footer-right .sub {
            font-size: 8px;
            color: #888;
        }
        .footer-center {
            flex: 0 0 auto;
            text-align: center;
        }
        .footer-center .qr-label {
            font-size: 7px;
            text-transform: uppercase;
            color: #aaa;
            letter-spacing: .8px;
            display: block;
        }
        .footer-center img,
        .footer-center .qr-placeholder {
            width: 58px;
            height: 58px;
            border-radius: 6px;
            margin: 1px 0;
        }
        .footer-center .qr-placeholder {
            background: #f5f0eb;
            border: 1px dashed #ddd;
            line-height: 58px;
            font-size: 8px;
            color: #bbb;
            text-align: center;
        }
        .footer-center .qr-ref {
            font-size: 7px;
            color: #bbb;
            display: block;
            margin-top: 1px;
        }
        .footer-right {
            text-align: right;
        }

        /* 9. Bandeau final */
        .footer-bottom {
            text-align: center;
            font-size: 7px;
            color: #ccc;
            margin-top: 6px;
            padding-top: 6px;
            border-top: 1px solid #f0ebe5;
        }
        .footer-bottom .brand {
            color: #b8860b;
            font-weight: 700;
        }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .invoice {
                box-shadow: none;
                border-radius: 0;
            }
        }
    </style>
</head>
<body>

<div class="invoice">

    {{-- 1. Entête --}}
    <div class="header">
        <div class="header-left">
            <div class="logo-box">
                @if(file_exists(public_path('logo-transport.png')))
                    <img src="{{ public_path('logo-transport.png') }}" alt="Yonemako">
                @else
                    Y
                @endif
            </div>
            <div class="brand">
                <h1>YONEMAKO</h1>
                <span>Votre partenaire confiance</span>
            </div>
        </div>
    </div>

    {{-- 2. Référence centrée --}}
    <div class="ref-center">
        <div class="label">Numéro de référence</div>
        <div class="value">{{ $coli->reference }}</div>
        <div class="date">{{ now()->format('d/m/Y à H:i') }}</div>
    </div>

    {{-- 3. Dépôt / Livraison --}}
    <div class="sender-recipient-row">
        <div class="info-card">
            <span class="tag">Lieu de dépôt & expéditeur</span>
            <div class="main">
                {{ optional($coli->bureauOrigine)->ville ?? optional($coli->bureauOrigine)->nom ?? '-' }}
            </div>
            <div class="detail">
                <strong>Expéditeur :</strong> {{ $coli->expediteur_prenom }} {{ $coli->expediteur_nom }}
                <br><span class="phone">{{ $coli->expediteur_telephone }}</span>
            </div>
        </div>
        <div class="info-card">
            <span class="tag">Lieu de livraison & destinataire</span>
            <div class="main">
                {{ optional($coli->bureauDestinataire)->ville ?? optional($coli->bureauDestinataire)->nom ?? '-' }}
            </div>
            <div class="detail">
                <strong>Destinataire :</strong> {{ $coli->destinataire_prenom }} {{ $coli->destinataire_nom }}
                <br><span class="phone">{{ $coli->destinataire_telephone }}</span>
                @if($coli->destinataire_type_piece && $coli->destinataire_num_piece)
                    <br><span style="font-size: 8px; color: #aaa;">
                        Pièce : {{ $coli->destinataire_type_piece }} - {{ $coli->destinataire_num_piece }}
                    </span>
                @endif
            </div>
        </div>
    </div>

    {{-- 4. Paiement --}}
    <div class="payment-row">
        <span class="label">Mode de paiement</span>
        <div class="value">
            @if($coli->modePaiement === 'A_LENVOI')
                <span class="paid">Paiement effectué à l'envoi</span>
            @else
                <span class="due">Paiement à la livraison</span>
            @endif
        </div>
    </div>

    {{-- 5. Poids / Montant --}}
    <div class="amount-grid">
        <div class="amount-box">
            <span class="tag">Poids</span>
            <div class="number">{{ $coli->poids }} <small>kg</small></div>
        </div>
        <div class="amount-box highlight">
            <span class="tag">Montant à payer</span>
            <div class="number">{{ number_format($coli->montant, 0, ',', ' ') }} <small>F CFA</small></div>
        </div>
    </div>

    {{-- 6. Contenu --}}
    <div class="content-row">
        <div class="left">
            <span class="tag">Contenu</span>
            <span class="value">{{ $coli->contenu }}</span>
        </div>
        <div class="right">
            <span>{{ $coli->natureColis }}</span>
            <span>•</span>
            <span>Retrait : {{ $coli->modeRetrait }}</span>
        </div>
    </div>

    {{-- 7. Conditions --}}
    <div class="terms">
        <div class="title">Conditions d'expédition</div>
        <ul class="list">
            <li>Stupéfiants et drogues illicites</li>
            <li>Correspondances insérées</li>
            <li>Pièces, billets, valeurs au porteur</li>
            <li>Objets dangereux pour les agents</li>
            <li>Objets obscènes ou immoraux</li>
            <li>Matières explosives, inflammables</li>
        </ul>
        <div class="contact">
            <span>+221 33 XXX XX XX</span> &nbsp;│&nbsp;
            <span>contact@yonemako.sn</span> &nbsp;│&nbsp;
            <span style="font-weight: 400; color: #999;">Questions ? Contactez-nous</span>
        </div>
    </div>

</div>

</body>
</html>
