<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Centre;

$c = Centre::whereNotNull('center_code')->first();
if (!$c) {
    echo "NO_CENTRE\n";
    exit(0);
}

echo json_encode([
    'id' => $c->id,
    'center_code' => $c->center_code,
    'center_name' => $c->center_name,
    'townhall_name' => $c->townhall_name,
    'office_name' => $c->office_name,
    'nom' => $c->nom,
    'commune' => $c->commune,
    'municipality' => $c->municipality,
    'city' => $c->city,
    'primary_center_id' => $c->primary_center_id,
    'user_id' => $c->user_id,
    'status' => $c->status,
], JSON_PRETTY_PRINT);

echo "\n";
