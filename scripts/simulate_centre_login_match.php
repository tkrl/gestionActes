<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Centre;

$code = $argv[1] ?? 'YD3001';
$nom = $argv[2] ?? 'Mairie de Yaoundé 3';
$commune = $argv[3] ?? 'Yaoundé 3';

$code = strtoupper(trim($code));
$nomCentre = trim($nom);
$commune = trim($commune);

$centre = Centre::where('center_code', $code)->first();

$normalize = function ($s) {
    if ($s === null) return '';
    $s = trim((string)$s);
    $s = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s) ?: $s;
    $s = mb_strtolower($s);
    $s = preg_replace('/[^a-z0-9]+/u', '', $s);
    return $s;
};

$inputName = $normalize($nomCentre);
$inputComm = $normalize($commune);

$matched = false;
if ($centre) {
    $candidates = [];
    $candidates[] = $centre->center_name;
    $candidates[] = $centre->townhall_name;
    $candidates[] = $centre->nom;
    $candidates[] = $centre->office_name;

    foreach ($candidates as $cand) {
        if ($inputName !== '' && $normalize($cand) === $inputName) {
            $matched = true;
            break;
        }
    }

    if ($matched) {
        $commCandidates = [];
        $commCandidates[] = $centre->commune;
        $commCandidates[] = $centre->municipality;

        $commMatch = false;
        foreach ($commCandidates as $cc) {
            if ($inputComm !== '' && $normalize($cc) === $inputComm) {
                $commMatch = true;
                break;
            }
        }

        if (!$commMatch) {
            $matched = false;
        }
    }
}

if ($matched) {
    echo "MATCHED\n";
    echo json_encode([ 'id'=>$centre->id, 'center_code'=>$centre->center_code, 'townhall_name'=>$centre->townhall_name, 'nom'=>$centre->nom, 'municipality'=>$centre->municipality, 'commune'=>$centre->commune, 'city'=>$centre->city ], JSON_PRETTY_PRINT);
    echo "\n";
} else {
    echo "NOT MATCHED\n";
}
