<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== DIAGNOSTIC: CENTRES SANS COMMUNE ===\n\n";

$centres = \App\Models\Centre::whereIn('center_code', ['SEC2001', 'YD3004'])->get();

foreach ($centres as $c) {
    echo "Centre: {$c->center_code}\n";
    echo "  commune: '" . ($c->commune ?? 'NULL') . "'\n";
    echo "  municipality: '" . ($c->municipality ?? 'NULL') . "'\n";
    echo "  city: '" . ($c->city ?? 'NULL') . "'\n";
    echo "  locality: '" . ($c->locality ?? 'NULL') . "'\n";
    echo "  region: '" . ($c->region ?? 'NULL') . "'\n";
    echo "---\n";
}
