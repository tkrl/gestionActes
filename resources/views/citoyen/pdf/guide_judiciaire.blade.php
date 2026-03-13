<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Fiche d'accompagnement — Procédure judiciaire</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111827; line-height: 1.5; }
        h1 { font-size: 18px; margin: 0 0 10px; }
        h2 { font-size: 14px; margin: 16px 0 6px; }
        .muted { color: #6b7280; }
        .box { border: 1px solid #e5e7eb; padding: 12px; border-radius: 8px; margin-bottom: 10px; }
        ul { margin: 6px 0 0 18px; }
        .small { font-size: 10px; }
    </style>
</head>
<body>
    <h1>Fiche d'accompagnement — Procédure judiciaire</h1>
    <div class="muted small">
        Généré le {{ optional($generated_at)->format('d/m/Y H:i') }} — Citoyen: {{ $citoyen->prenom ?? '' }} {{ $citoyen->nom ?? '' }}
    </div>

    <div class="box">
        <p class="muted">
            Cette fiche résume des étapes usuelles. Les exigences exactes peuvent varier selon la juridiction et le centre d'état civil.
        </p>
    </div>

    <h2>1) Constituer le dossier</h2>
    <ul>
        <li>Pièces d'identité du demandeur</li>
        <li>Tout document prouvant l'existence de la naissance (carnet, certificat, attestations, etc.)</li>
        <li>Déclarations / attestations de témoins (si requis)</li>
        <li>Tout document demandé par le centre d'état civil</li>
    </ul>

    <h2>2) Déposer la requête au tribunal compétent</h2>
    <ul>
        <li>Déposer une requête / demande auprès de la juridiction compétente</li>
        <li>Joindre le dossier complet</li>
        <li>Récupérer le récépissé / numéro de dossier</li>
    </ul>

    <h2>3) Audience et décision</h2>
    <ul>
        <li>Se présenter à l'audience (si convoqué)</li>
        <li>Présenter les témoignages et justificatifs</li>
        <li>Obtenir le jugement / ordonnance</li>
    </ul>

    <h2>4) Transcription au centre d'état civil</h2>
    <ul>
        <li>Se rendre au centre d'état civil avec la décision de justice</li>
        <li>Demander la transcription / reconstitution de l'acte</li>
        <li>Suivre l’émission et le retrait du nouvel acte</li>
    </ul>

    @if(!empty($dompdf_missing))
        <div class="box" style="border-color:#fecaca;background:#fef2f2;">
            <strong>⚠ DomPDF non installé</strong>
            <div class="muted small">Installez barryvdh/laravel-dompdf pour activer le téléchargement PDF.</div>
            <div class="muted small">{{ $error ?? '' }}</div>
        </div>
    @endif

    <div class="muted small">
        MonActe.cm — Document informatif.
    </div>
</body>
</html>
