<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Centre;

$code = $argv[1] ?? null;
if (!$code) {
    echo "Usage: php find_centre.php <CENTER_CODE>\n";
    exit(1);
}
$code = strtoupper(trim($code));

$centre = Centre::where('center_code', $code)->first();
if (!$centre) {
    echo "NOT FOUND\n";
    exit(0);
}

echo json_encode([
    'id' => $centre->id,
    'center_code' => $centre->center_code,
    'center_name' => $centre->center_name,
    'townhall_name' => $centre->townhall_name,
    'office_name' => $centre->office_name,
    'nom' => $centre->nom,
    'commune' => $centre->commune,
    'municipality' => $centre->municipality,
    'city' => $centre->city,
    'primary_center_id' => $centre->primary_center_id,
    'user_id' => $centre->user_id,
    'status' => $centre->status,
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

echo "\n";
