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
        .small { font-size: 10px; }
    </style>
</head>
<body>
<div class="header">
    <div>
        <div class="title">Demande de duplicata</div>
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
    <strong>Informations acte original</strong>
    <table>
        <tr><td class="label">Numéro</td><td>{{ $payload['original_act_number'] ?? '—' }}</td></tr>
        <tr><td class="label">Date de délivrance</td><td>{{ $payload['original_issue_date'] ?? '—' }}</td></tr>
        <tr><td class="label">Motif</td><td>{{ $payload['reason'] ?? '—' }} {{ isset($payload['reason_other']) ? '— '.$payload['reason_other'] : '' }}</td></tr>
        <tr><td class="label">Mode de retrait</td><td>{{ $payload['delivery_mode'] ?? '—' }}</td></tr>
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
