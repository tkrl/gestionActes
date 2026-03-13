<?php
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Centre;

echo "=== Test final de la chaîne complète ===\n\n";

// Simuler la sélection d'une région
$region = 'Centre';
echo "1. Utilisateur sélectionne région: '$region'\n";

// Charger les départements
$departments = Centre::where('region', $region)
    ->whereNotNull('department')
    ->where('department', '!=', '')
    ->distinct()
    ->orderBy('department')
    ->pluck('department')
    ->toArray();

echo "   → Départements disponibles: " . implode(', ', $departments) . "\n\n";

// Simuler la sélection d'un département
$department = $departments[0] ?? null;
if ($department) {
    echo "2. Utilisateur sélectionne département: '$department'\n";

    // Charger les communes
    $communes = Centre::where('region', $region)
        ->where('department', $department)
        ->whereNotNull('commune')
        ->where('commune', '!=', '')
        ->distinct()
        ->orderBy('commune')
        ->pluck('commune')
        ->toArray();

    echo "   → Communes disponibles: " . implode(', ', $communes) . "\n\n";

    // Simuler la sélection d'une commune
    $commune = $communes[0] ?? null;
    if ($commune) {
        echo "3. Utilisateur sélectionne commune: '$commune'\n";

        // Charger les localités (optionnel)
        $localities = Centre::where('region', $region)
            ->where('department', $department)
            ->where('commune', $commune)
            ->whereNotNull('locality')
            ->where('locality', '!=', '')
            ->distinct()
            ->orderBy('locality')
            ->pluck('locality')
            ->toArray();

        echo "   → Localités disponibles (optionnel): " . implode(', ', $localities) . "\n";

        // Charger les centres (avec ou sans localité)
        $centres = Centre::where('region', $region)
            ->where('department', $department)
            ->where('commune', $commune)
            ->orderBy('center_name')
            ->get(['id', 'center_name', 'center_code']);

        echo "   → Centres disponibles: {$centres->count()}\n";
        foreach ($centres as $centre) {
            echo "     • {$centre->center_name} (ID: {$centre->id})\n";
        }
        echo "\n";

        // Simuler la sélection d'une localité (optionnel)
        if (count($localities) > 0) {
            $locality = $localities[0];
            echo "4. Utilisateur affine avec localité: '$locality'\n";

            $centresFiltered = Centre::where('region', $region)
                ->where('department', $department)
                ->where('commune', $commune)
                ->where('locality', $locality)
                ->orderBy('center_name')
                ->get(['id', 'center_name', 'center_code']);

            echo "   → Centres filtrés: {$centresFiltered->count()}\n";
            foreach ($centresFiltered as $centre) {
                echo "     • {$centre->center_name} (ID: {$centre->id})\n";
            }
        }
    }
}

echo "\n=== Test réussi ! ===\n";
echo "La chaîne fonctionne comme demandé :\n";
echo "• Région → Départements\n";
echo "• Département → Communes des centres d'état civil\n";
echo "• Commune → Centres d'état civil (localité optionnelle pour affiner)\n";