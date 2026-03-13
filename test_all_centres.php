<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== TEST TOUS LES CENTRES ===\n\n";

$centres = \App\Models\Centre::limit(5)->get();

$normalize = function ($s) {
    if ($s === null) return '';
    $s = trim((string)$s);
    $s = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s) ?: $s;
    $s = mb_strtolower($s);
    $s = preg_replace('/[^a-z0-9]+/u', '', $s);
    return $s;
};

foreach ($centres as $centre) {
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "Centre: {$centre->center_code}\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

    // Données à utiliser pour la connexion
    $nomToUse = $centre->nom ?: ($centre->townhall_name ?: 'SANS NOM');
    $communeToUse = $centre->municipality ?: ($centre->commune ?: 'SANS COMMUNE');

    echo "Données de connexion recommandées:\n";
    echo "  Code: {$centre->center_code}\n";
    echo "  Nom: $nomToUse\n";
    echo "  Commune: $communeToUse\n\n";

    // Vérifier l'état du centre
    $issues = [];

    if ($centre->status !== 'actif') {
        $issues[] = "❌ Status: {$centre->status} (pas actif)";
    } else {
        echo "  ✓ Status: actif\n";
    }

    if (!$centre->user_id) {
        $issues[] = "❌ Pas de user associé";
    } else {
        $user = \App\Models\User::find($centre->user_id);
        if (!$user) {
            $issues[] = "❌ User {$centre->user_id} n'existe pas";
        } else {
            echo "  ✓ User: {$user->email}\n";
            if ($user->is_blocked) {
                $issues[] = "❌ User est bloqué";
            } else {
                echo "  ✓ User: NON bloqué\n";
            }
        }
    }

    if (empty($centre->nom) && empty($centre->townhall_name)) {
        $issues[] = "⚠️  Pas de nom stocké (nom et townhall_name vides)";
    }

    if (!empty($issues)) {
        echo "\nProblèmes détectés:\n";
        foreach ($issues as $issue) {
            echo "  $issue\n";
        }
    } else {
        echo "\n✓ CENTRE PEUT ÊTRE UTILISÉ NORMALEMENT\n";
    }

    echo "\n";
}
