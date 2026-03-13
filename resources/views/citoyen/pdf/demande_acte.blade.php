<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Demande {{ $demande->reference }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111827; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
        .title { font-size: 18px; font-weight: 700; }
        .box { border: 1px solid #e5e7eb; padding: 12px; border-radius: 8px; margin-bottom: 10px; }
        .muted { color: #6b7280; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 6px 4px; vertical-align: top; }
        .label { width: 35%; font-weight: 700; }
        .hr { border-top: 1px solid #e5e7eb; margin: 12px 0; }
        .small { font-size: 10px; }
    </style>
</head>
<body>
<div class="header">
    <div>
        <div class="title">Demande d'acte de naissance</div>
        <div class="muted">Référence: <strong>{{ $demande->reference }}</strong> — Suivi: <strong>{{ $demande->tracking_number }}</strong></div>
    </div>
    <div class="muted small">{{ now()->format('d/m/Y H:i') }}</div>
</div>

<div class="box">
    <strong>Citoyen</strong>
    <div class="muted">{{ $citoyen->prenom ?? '' }} {{ $citoyen->nom ?? '' }} — {{ $citoyen->email }}</div>
</div>

<div class="box">
    <strong>Centre d'état civil</strong>
    <div class="muted">{{ $centre?->name ?? '—' }}</div>
</div>

<div class="box">
    <strong>Informations enfant</strong>
    <table>
        <tr><td class="label">Nom</td><td>{{ $payload['child_last_name'] ?? '—' }}</td></tr>
        <tr><td class="label">Prénom</td><td>{{ $payload['child_first_name'] ?? '—' }}</td></tr>
        <tr><td class="label">Sexe</td><td>{{ ($payload['child_gender'] ?? '') === 'F' ? 'Féminin' : 'Masculin' }}</td></tr>
        <tr><td class="label">Date de naissance</td><td>{{ $payload['child_birth_date'] ?? '—' }}</td></tr>
        <tr><td class="label">Lieu de naissance</td><td>{{ $payload['child_birth_place'] ?? '—' }}</td></tr>
        <tr><td class="label">Déclaration tardive</td><td>{{ !empty($payload['is_late_declaration']) ? 'Oui' : 'Non' }}</td></tr>
    </table>
</div>

<div class="box">
    <strong>Parents</strong>
    <div class="hr"></div>
    <table>
        <tr><td class="label">Mère</td><td>{{ $payload['mother_last_name'] ?? '—' }} {{ $payload['mother_first_name'] ?? '' }}</td></tr>
        <tr><td class="label">Père</td><td>{{ $payload['father_last_name'] ?? '—' }} {{ $payload['father_first_name'] ?? '' }}</td></tr>
        <tr><td class="label">Statut matrimonial</td><td>{{ ($payload['marital_status'] ?? '') === 'marie' ? 'Mariés' : 'Non mariés' }}</td></tr>
    </table>
</div>

<div class="box">
    <strong>Localisation</strong>
    <table>
        <tr><td class="label">Région</td><td>{{ $payload['birth_region'] ?? '—' }}</td></tr>
        <tr><td class="label">Département</td><td>{{ $payload['birth_department'] ?? '—' }}</td></tr>
        <tr><td class="label">Commune</td><td>{{ $payload['birth_commune'] ?? '—' }}</td></tr>
        <tr><td class="label">Localité</td><td>{{ $payload['birth_locality'] ?? '—' }}</td></tr>
    </table>
</div>

<div class="box">
    <strong>Pièces attendues</strong>
    <ul>
        @foreach(($demande->required_documents ?? []) as $doc)
            <li>{{ $doc }}</li>
        @endforeach
    </ul>
</div>

@if(!empty($dompdf_missing))
    <div class="box" style="border-color:#fecaca;background:#fef2f2;">
        <strong>⚠ DomPDF non installé</strong>
        <div class="muted small">Installez barryvdh/laravel-dompdf pour activer le téléchargement PDF.</div>
        <div class="muted small">{{ $error ?? '' }}</div>
    </div>
@endif

<div class="muted small">
    Document généré par MonActe.cm — usage administratif.
</div>
</body>
</html>
