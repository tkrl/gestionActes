<?php

// Bootstrap Laravel
require 'bootstrap/app.php';
$app = app();
$db = $app->make('db');

// Check centres table structure
echo "=== CENTRES TABLE SCHEMA ===\n";
$columns = $db->select("PRAGMA table_info(centres)");
foreach($columns as $col) {
    echo $col->name . " (" . $col->type . ")\n";
}

echo "\n=== EXISTING CENTRES ===\n";
$centres = $db->table('centres')->get();
foreach($centres as $centre) {
    echo "Centre: " . $centre->center_code . " | ID: " . $centre->id . " | Type: " . $centre->center_type . "\n";
    echo "  - Commune: " . ($centre->commune ?? 'NULL') . "\n";
    echo "  - Primary Center ID: " . ($centre->primary_center_id ?? 'NULL') . "\n";
}

echo "\nSchema verification complete.\n";
