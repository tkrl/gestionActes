<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== CENTRES SECONDAIRES ===\n\n";

$secondaires = \App\Models\Centre::whereNotNull('primary_center_id')->get();

echo "Nombre de centres secondaires: " . $secondaires->count() . "\n\n";

foreach ($secondaires as $c) {
    echo "Centre secondaire: {$c->center_code}\n";
    echo "  Primary ID: {$c->primary_center_id}\n";

    $primary = \App\Models\Centre::find($c->primary_center_id);
    if ($primary) {
        echo "  Lié à: {$primary->center_code}\n";
        echo "  Municipality primaire: " . ($primary->municipality ?? 'NULL') . "\n";
    }
    echo "\n";
}
