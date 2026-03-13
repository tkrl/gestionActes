<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== VÉRIFICATION DES CENTRES SECONDAIRES ===\n\n";

$centres = \App\Models\Centre::all();

foreach ($centres as $c) {
    echo "Centre: {$c->center_code}\n";
    echo "  Nom: {$c->nom}\n";
    echo "  Primary ID: " . ($c->primary_center_id ?? 'NULL') . "\n";

    if ($c->primary_center_id) {
        $primary = \App\Models\Centre::find($c->primary_center_id);
        if ($primary) {
            echo "  → Lié au centre primaire: {$primary->center_code}\n";
            echo "    └─ Nom primaire: {$primary->nom}\n";
            echo "    └─ Municipality primaire: {$primary->municipality}\n";
            echo "    └─ Commune primaire: {$primary->commune}\n";
        }
    }

    echo "  Commune propre: " . ($c->commune ?? 'NULL') . "\n";
    echo "  Municipality propre: " . ($c->municipality ?? 'NULL') . "\n";
    echo "---\n";
}
