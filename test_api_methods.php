<?php
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Centre;

echo "=== Test direct de la logique de localisation ===\n\n";

// Test des régions
echo "1. Régions disponibles :\n";
$regions = Centre::whereNotNull('region')
    ->where('region', '!=', '')
    ->distinct()
    ->orderBy('region')
    ->pluck('region')
    ->toArray();

echo "   ✅ Régions trouvées : " . count($regions) . "\n";
foreach ($regions as $region) {
    echo "     - $region\n";
}
echo "\n";

// Test des départements pour chaque région
if (count($regions) > 0) {
    $firstRegion = $regions[0];
    echo "2. Départements pour '$firstRegion' :\n";

    $departments = Centre::where('region', $firstRegion)
        ->whereNotNull('department')
        ->where('department', '!=', '')
        ->distinct()
        ->orderBy('department')
        ->pluck('department')
        ->toArray();

    echo "   ✅ Départements trouvés : " . count($departments) . "\n";
    foreach ($departments as $dept) {
        echo "     - $dept\n";
    }
    echo "\n";

    // Test des communes pour le premier département
    if (count($departments) > 0) {
        $firstDept = $departments[0];
        echo "3. Communes pour '$firstRegion' > '$firstDept' :\n";

        $communes = Centre::where('region', $firstRegion)
            ->where('department', $firstDept)
            ->whereNotNull('commune')
            ->where('commune', '!=', '')
            ->distinct()
            ->orderBy('commune')
            ->pluck('commune')
            ->toArray();

        echo "   ✅ Communes trouvées : " . count($communes) . "\n";
        foreach ($communes as $commune) {
            echo "     - $commune\n";
        }
        echo "\n";

        // Test des localités pour la première commune
        if (count($communes) > 0) {
            $firstCommune = $communes[0];
            echo "4. Localités pour '$firstRegion' > '$firstDept' > '$firstCommune' :\n";

            $localities = Centre::where('region', $firstRegion)
                ->where('department', $firstDept)
                ->where('commune', $firstCommune)
                ->whereNotNull('locality')
                ->where('locality', '!=', '')
                ->distinct()
                ->orderBy('locality')
                ->pluck('locality')
                ->toArray();

            echo "   ✅ Localités trouvées : " . count($localities) . "\n";
            foreach ($localities as $locality) {
                echo "     - $locality\n";
            }
            echo "\n";

            // Test des centres
            echo "5. Centres pour '$firstRegion' > '$firstDept' > '$firstCommune' :\n";

            $centres = Centre::where('region', $firstRegion)
                ->where('department', $firstDept)
                ->where('commune', $firstCommune)
                ->orderBy('center_name')
                ->get(['id', 'center_name', 'center_code']);

            echo "   ✅ Centres trouvés : " . $centres->count() . "\n";
            foreach ($centres as $centre) {
                echo "     - {$centre->center_name} (ID: {$centre->id}, Code: {$centre->center_code})\n";
            }
        }
    }
}

echo "\n=== Test terminé ===\n";
