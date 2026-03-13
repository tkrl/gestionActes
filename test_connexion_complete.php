<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== TEST SIMULATION CONNEXION ===\n\n";

// Récupérer le premier centre pour tester
$centre = \App\Models\Centre::where('center_code', 'YD3001')->first();

if (!$centre) {
    echo "❌ Centre YD3001 non trouvé\n";
    exit;
}

echo "Centre trouvé:\n";
echo "  Code: {$centre->center_code}\n";
echo "  Nom stocké: {$centre->nom}\n";
echo "  Municipality: {$centre->municipality}\n";
echo "  User ID: {$centre->user_id}\n\n";

// Simulation des données d'entrée du formulaire
$inputCode = "YD3001";
$inputNom = "Mairie de Yaoundé 3"; // correspond à $centre->nom
$inputCommune = "Yaoundé 3"; // correspond à $centre->municipality

echo "Données d'entrée du formulaire:\n";
echo "  Code: $inputCode\n";
echo "  Nom: $inputNom\n";
echo "  Commune: $inputCommune\n\n";

// Appliquer la même logique que le contrôleur
$normalize = function ($s) {
    if ($s === null) return '';
    $s = trim((string)$s);
    $s = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s) ?: $s;
    $s = mb_strtolower($s);
    $s = preg_replace('/[^a-z0-9]+/u', '', $s);
    return $s;
};

$code = strtoupper($inputCode);
$nomCenter = trim($inputNom);
$commune = trim($inputCommune);

$inputName = $normalize($nomCenter);
$inputComm = $normalize($commune);

echo "Données normalisées:\n";
echo "  Code: $code\n";
echo "  Nom: '$inputName'\n";
echo "  Commune: '$inputComm'\n\n";

// Vérifier le matching du nom
$candidates = [];
$candidates[] = $centre->center_name;
$candidates[] = $centre->townhall_name;
$candidates[] = $centre->nom;
$candidates[] = $centre->office_name;

echo "Test du matching du NOM:\n";
$matched = false;
foreach ($candidates as $i => $cand) {
    $norm = $normalize($cand);
    $ok = ($inputName !== '' && $norm === $inputName) ? "✓" : "✗";
    echo "  [$i] '$cand' => '$norm' $ok\n";
    if ($inputName !== '' && $norm === $inputName) {
        $matched = true;
    }
}

if (!$matched) {
    echo "  ❌ Aucune correspondance du nom\n";
} else {
    echo "  ✓ Correspondance du nom trouvée\n";
}

// Vérifier le matching de la commune
$commCandidates = [];
$commCandidates[] = $centre->commune;
$commCandidates[] = $centre->municipality;

echo "\nTest du matching de la COMMUNE:\n";
$commMatch = false;
foreach ($commCandidates as $i => $cc) {
    $norm = $normalize($cc);
    $ok = ($inputComm !== '' && $norm === $inputComm) ? "✓" : "✗";
    echo "  [$i] '$cc' => '$norm' $ok\n";
    if ($inputComm !== '' && $norm === $inputComm) {
        $commMatch = true;
    }
}

if (!$commMatch) {
    echo "  ❌ Aucune correspondance de la commune\n";
} else {
    echo "  ✓ Correspondance de la commune trouvée\n";
}

// Vérifier les autres conditions
echo "\nVérifications supplémentaires:\n";
echo "  Centre actif: " . ($centre->status === 'actif' ? "✓ OUI" : "❌ NON ({$centre->status})") . "\n";
echo "  User ID associé: " . ($centre->user_id ? "✓ OUI ({$centre->user_id})" : "❌ NON") . "\n";

if ($centre->user_id) {
    $user = \App\Models\User::find($centre->user_id);
    if ($user) {
        echo "  User existe: ✓ OUI\n";
        echo "  User bloqué: " . ($user->is_blocked ? "❌ OUI" : "✓ NON") . "\n";
    } else {
        echo "  User existe: ❌ NON\n";
    }
}

echo "\n=== RÉSULTAT FINAL ===\n";
if ($matched && $commMatch && $centre->status === 'actif' && $centre->user_id) {
    echo "✓ LA CONNEXION DEVRAIT FONCTIONNER !\n";
} else {
    echo "❌ LA CONNEXION ÉCHOUERAIT\n";
    echo "Raisons:\n";
    if (!$matched) echo "  - Nom ne correspond pas\n";
    if (!$commMatch) echo "  - Commune ne correspond pas\n";
    if ($centre->status !== 'actif') echo "  - Centre pas actif\n";
    if (!$centre->user_id) echo "  - Pas de user associé\n";
}
