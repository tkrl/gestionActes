<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guide de la procédure judiciaire - MonActe.cm</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 10px;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 10px;
        }
        .subtitle {
            font-size: 14px;
            color: #6b7280;
        }
        .info-section {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .info-title {
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 8px;
        }
        .section {
            margin-bottom: 25px;
            page-break-inside: avoid;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #1f2937;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }
        .step-list {
            padding-left: 20px;
        }
        .step-item {
            margin-bottom: 5px;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            font-size: 10px;
            color: #6b7280;
            text-align: center;
        }
        .warning {
            background: #fef3c7;
            border: 1px solid #f59e0b;
            color: #92400e;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">🇨🇲 MonActe.cm</div>
        <div class="title">Guide d'accompagnement</div>
        <div class="subtitle">Procédure judiciaire de reconstitution d'actes d'état civil</div>
    </div>

    <div class="info-section">
        <div class="info-title">Informations générales</div>
        <p><strong>Généré le :</strong> {{ $generated_at->format('d/m/Y à H:i') }}</p>
        <p><strong>Pour :</strong> {{ $citoyen->name }} ({{ $citoyen->email }})</p>
        <p><strong>Numéro de téléphone :</strong> {{ $citoyen->phone ?? 'Non spécifié' }}</p>
    </div>

    <div class="warning">
        <strong>⚠️ Important :</strong> Ce guide vous accompagne dans la procédure judiciaire de reconstitution d'actes d'état civil. Assurez-vous de suivre toutes les étapes dans l'ordre et de constituer un dossier complet.
    </div>

    @foreach($sections as $section)
    <div class="section">
        <div class="section-title">{{ $section['title'] }}</div>
        <ul class="step-list">
            @foreach($section['items'] as $item)
            <li class="step-item">{{ $item }}</li>
            @endforeach
        </ul>
    </div>
    @endforeach

    <div class="section">
        <div class="section-title">📋 Checklist finale</div>
        <ul class="step-list">
            <li class="step-item">✅ Dossier complet et pièces justificatives réunies</li>
            <li class="step-item">✅ Requête déposée auprès du tribunal compétent</li>
            <li class="step-item">✅ Participation à l'audience (si nécessaire)</li>
            <li class="step-item">✅ Décision de justice obtenue</li>
            <li class="step-item">✅ Transcription effectuée au centre d'état civil</li>
            <li class="step-item">✅ Nouvel acte retiré</li>
        </ul>
    </div>

    <div class="section">
        <div class="section-title">📞 Contacts utiles</div>
        <ul class="step-list">
            <li class="step-item"><strong>Ministère de la Justice :</strong> Contactez votre tribunal compétent</li>
            <li class="step-item"><strong>Centres d'état civil :</strong> Liste disponible sur MonActe.cm</li>
            <li class="step-item"><strong>Support MonActe.cm :</strong> support@monacte.cm</li>
        </ul>
    </div>

    <div class="footer">
        <p>Document généré automatiquement par MonActe.cm - Système d'état civil numérique du Cameroun</p>
        <p>Ce guide est fourni à titre informatif et ne constitue pas un conseil juridique.</p>
        <p>Pour tout renseignement complémentaire, contactez les autorités compétentes.</p>
    </div>
</body>
</html>