<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Acte de naissance</title>
  <style>
    @page { size: A4; margin: 12mm; }
    body { font-family: DejaVu Sans, Arial, Helvetica, sans-serif; font-size: 12px; color: #000; }
    h1 { font-size: 18px; margin: 0 0 8px; text-align: center; }
    .row { display: flex; justify-content: space-between; gap: 10px; margin: 4px 0; }
    .box { border: 1px solid #000; padding: 8px; }
    .muted { font-size: 10px; }
    .footer { margin-top: 20mm; display:flex; justify-content: space-between; }
  </style>
</head>
<body>
  <h1>ACTE DE NAISSANCE</h1>

  <div class="box">
    <div class="row"><strong>Centre d'état civil :</strong> <span>{{ $act->center->name }}</span></div>
    <div class="row"><strong>Référence :</strong> <span>{{ $act->act_number }}</span></div>
    <div class="row"><strong>Date d'établissement :</strong> <span>{{ $act->established_at->format('d/m/Y') }}</span></div>
  </div>

  <br>

  <div class="box">
    <div class="row"><strong>Enfant :</strong> <span>{{ $act->child_full_name }}</span></div>
    <div class="row"><strong>Sexe :</strong> <span>{{ $act->child_gender }}</span></div>
    <div class="row"><strong>Né(e) le :</strong> <span>{{ $act->child_birth_date->format('d/m/Y') }}</span></div>
    <div class="row"><strong>À :</strong> <span>{{ $act->child_birth_place }}</span></div>
    <div class="row"><strong>Mère :</strong> <span>{{ $act->mother_full_name }}</span></div>
    <div class="row"><strong>Père :</strong> <span>{{ $act->father_full_name ?? '—' }}</span></div>
  </div>

  <!-- Aucun champ de signature ou de sceau numérique sur ce document -->
  <div style="margin-top: 12mm; font-size:10px; color:#333; text-align:center;">
    Document généré électroniquement — sans signature ni sceau numérique.
  </div>
</body>
</html>
