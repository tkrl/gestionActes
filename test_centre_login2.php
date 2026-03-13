<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== ANALYSE DÉTAILLÉE DES DONNÉES CENTRES ===\n\n";

$centres = \App\Models\Centre::limit(3)->get();

foreach ($centres as $c) {
    echo "Centre Code: {$c->center_code}\n";
    echo "  center_name: {$c->center_name}\n";
    echo "  nom: {$c->nom}\n";
    echo "  name: {$c->name}\n";
    echo "  office_name: {$c->office_name}\n";
    echo "  townhall_name: {$c->townhall_name}\n";
    echo "  municipality: {$c->municipality}\n";
    echo "  commune: {$c->commune}\n";
    echo "  status: {$c->status}\n";
    echo "---\n";
}

echo "\nVÉRIFICATION DU LOGIQUE DE CONNEXION:\n\n";

// Simuler une tentative de connexion
$code_centre = "YD3001";
$nom_centre = "CENTRE DE YAOUNDÉ"; // ce qui serait entré dans le formulaire
$commune = "YAOUNDÉ"; // ce qui serait entré dans le formulaire

$centre = \App\Models\Centre::where('center_code', strtoupper($code_centre))->first();

if ($centre) {
    $normalize = function ($s) {
        if ($s === null) return '';
        $s = trim((string)$s);
        $s = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s) ?: $s;
        $s = mb_strtolower($s);
        $s = preg_replace('/[^a-z0-9]+/u', '', $s);
        return $s;
    };

    $inputName = $normalize($nom_centre);
    $inputComm = $normalize($commune);

    echo "Entrées normalisées:\n";
    echo "  Nom: '$nom_centre' => '$inputName'\n";
    echo "  Commune: '$commune' => '$inputComm'\n\n";

    echo "Candidates dans la BD:\n";
    $candidates = [$centre->center_name, $centre->townhall_name, $centre->nom, $centre->office_name];
    $i = 0;
    foreach ($candidates as $cand) {
        $norm = $normalize($cand);
        $match = ($norm === $inputName) ? "✓ MATCH" : "✗";
        echo "  $i. '$cand' => '$norm' $match\n";
        $i++;
    }

    echo "\nCommunes candidates:\n";
    $commCandidates = [$centre->commune, $centre->municipality];
    $i = 0;
    foreach ($commCandidates as $cc) {
        $norm = $normalize($cc);
        $match = ($norm === $inputComm) ? "✓ MATCH" : "✗";
        echo "  $i. '$cc' => '$norm' $match\n";
        $i++;
    }
}
