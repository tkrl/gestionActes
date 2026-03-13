<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Centre;

$code = $argv[1] ?? 'YD3001';
$nom = $argv[2] ?? 'Mairie de Yaoundé 3';
$commune = $argv[3] ?? 'Yaoundé 3';

$code = strtoupper($code);
$nomCentre = trim($nom);
$commune = trim($commune);

$centre = Centre::where('center_code', $code)
    ->where(function ($q) use ($nomCentre) {
        $lower = mb_strtolower($nomCentre);
        $q->whereRaw('LOWER(center_name) = ?', [$lower])
          ->orWhereRaw('LOWER(townhall_name) = ?', [$lower])
          ->orWhereRaw('LOWER(nom) = ?', [$lower])
          ->orWhereRaw('LOWER(office_name) = ?', [$lower]);
    })
    ->where(function ($q) use ($commune) {
        $lowerc = mb_strtolower($commune);
        $q->whereRaw('LOWER(commune) = ?', [$lowerc])
          ->orWhereRaw('LOWER(municipality) = ?', [$lowerc]);
    })
    ->first();

if ($centre) {
    echo "FOUND\n";
    echo json_encode([ 'id'=>$centre->id, 'center_code'=>$centre->center_code, 'center_name'=>$centre->center_name, 'townhall_name'=>$centre->townhall_name, 'nom'=>$centre->nom, 'commune'=>$centre->commune, 'municipality'=>$centre->municipality, 'city'=>$centre->city, 'user_id'=>$centre->user_id ], JSON_PRETTY_PRINT);
    echo "\n";
} else {
    echo "NOT FOUND\n";
}
