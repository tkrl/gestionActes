<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Centre;
use App\Models\User;

// Test avec des valeurs réelles
$code = 'YD4001';
$nom = 'Mairie de yaounde 4';
$commune = 'yaounde 4';

echo "=== TEST DE CONNEXION CENTRE D'ETAT CIVIL ===\n\n";
echo "Valeurs entrées:\n";
echo "- Code: $code\n";
echo "- Nom: $nom\n";
echo "- Commune: $commune\n\n";

// Étape 1: Recherche par code
$code = strtoupper(trim($code));
$nomCentre = trim($nom);
$commune = trim($commune);

echo "ÉTAPE 1: Recherche centre par code ($code)...\n";
$centre = Centre::where('center_code', $code)->first();
if (!$centre) {
    echo "❌ CENTRE NON TROUVÉ\n";
    exit(1);
}
echo "✅ Centre trouvé (ID: {$centre->id})\n\n";

// Étape 2: Normalisation et comparaison
echo "ÉTAPE 2: Comparaison nom et commune...\n";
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

echo "  Entrée normalisée (nom): '$inputName'\n";
echo "  Entrée normalisée (commune): '$inputComm'\n";

$matched = false;
if ($centre) {
    $candidates = [];
    $candidates[] = $centre->center_name;
    $candidates[] = $centre->townhall_name;
    $candidates[] = $centre->nom;
    $candidates[] = $centre->office_name;

    echo "  Candidats (nom): " . implode(', ', array_filter($candidates)) . "\n";

    foreach ($candidates as $cand) {
        $normalized = $normalize($cand);
        if ($inputName !== '' && $normalized === $inputName) {
            echo "  ✅ Correspondance trouvée: '$cand' => '$normalized'\n";
            $matched = true;
            break;
        }
    }

    if (!$matched) {
        echo "  ❌ Aucune correspondance de nom\n";
    } else {
        // vérifier la commune
        $commCandidates = [];
        $commCandidates[] = $centre->commune;
        $commCandidates[] = $centre->municipality;

        echo "  Candidats (commune): " . implode(', ', array_filter($commCandidates)) . "\n";

        $commMatch = false;
        foreach ($commCandidates as $cc) {
            $normalized = $normalize($cc);
            if ($inputComm !== '' && $normalized === $inputComm) {
                echo "  ✅ Correspondance trouvée: '$cc' => '$normalized'\n";
                $commMatch = true;
                break;
            }
        }

        if (!$commMatch) {
            echo "  ❌ Aucune correspondance de commune\n";
            $matched = false;
        }
    }
}

if (!$matched) {
    echo "\n❌ CORRESPONDANCE ÉCHOUÉE\n";
    exit(1);
}
echo "✅ Correspondance nom/commune OK\n\n";

// Étape 3: Vérifier le statut
echo "ÉTAPE 3: Vérification du statut...\n";
echo "  Statut: {$centre->status}\n";
if ($centre->status !== 'actif') {
    echo "❌ Centre non actif\n";
    exit(1);
}
echo "✅ Centre actif\n\n";

// Étape 4: Vérifier user_id
echo "ÉTAPE 4: Vérification du user_id...\n";
echo "  user_id: " . ($centre->user_id ?? 'NULL') . "\n";
if (!$centre->user_id) {
    echo "❌ Pas d'utilisateur associé\n";
    exit(1);
}
echo "✅ Utilisateur associé\n\n";

// Étape 5: Charger l'utilisateur
echo "ÉTAPE 5: Chargement de l'utilisateur...\n";
$user = User::find($centre->user_id);
if (!$user) {
    echo "❌ Utilisateur non trouvé (ID: {$centre->user_id})\n";
    exit(1);
}
echo "✅ Utilisateur trouvé\n";
echo "  Prenom: {$user->prenom}\n";
echo "  Nom: {$user->nom}\n";
echo "  Email: {$user->email}\n";
echo "  Role: {$user->role}\n";
echo "  is_blocked: " . ($user->is_blocked ? 'OUI' : 'NON') . "\n\n";

// Étape 6: Vérifier si compte bloqué
echo "ÉTAPE 6: Vérification du compte...\n";
if ($user->is_blocked) {
    echo "❌ Compte bloqué\n";
    exit(1);
}
echo "✅ Compte actif\n\n";

echo "=== ✅ CONNEXION DEVRAIT RÉUSSIR ===\n";
echo "Utilisateur: {$user->nom} ({$user->email})\n";
echo "Centre: {$centre->center_code} - {$centre->townhall_name}\n";
