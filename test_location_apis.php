<?php
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Centre;

echo "=== Test des APIs de localisation ===\n\n";

// Test des régions
echo "1. Régions disponibles :\n";
$regions = Centre::whereNotNull('region')
    ->where('region', '!=', '')
    ->distinct()
    ->orderBy('region')
    ->pluck('region')
    ->toArray();

foreach ($regions as $region) {
    echo "   - $region\n";
}
echo "\n";

// Test des départements pour chaque région
echo "2. Départements par région :\n";
foreach ($regions as $region) {
    $departments = Centre::where('region', $region)
        ->whereNotNull('department')
        ->where('department', '!=', '')
        ->distinct()
        ->orderBy('department')
        ->pluck('department')
        ->toArray();

    echo "   Région '$region' :\n";
    foreach ($departments as $dept) {
        echo "     - $dept\n";
    }
}
echo "\n";

// Test des communes pour chaque département
echo "3. Communes par département :\n";
foreach ($regions as $region) {
    $departments = Centre::where('region', $region)
        ->distinct()
        ->pluck('department')
        ->filter()
        ->toArray();

    foreach ($departments as $dept) {
        $communes = Centre::where('region', $region)
            ->where('department', $dept)
            ->whereNotNull('commune')
            ->where('commune', '!=', '')
            ->distinct()
            ->orderBy('commune')
            ->pluck('commune')
            ->toArray();

        echo "   Région '$region' > Département '$dept' :\n";
        foreach ($communes as $commune) {
            echo "     - $commune\n";
        }
    }
}
echo "\n";

// Test des localités pour chaque commune
echo "4. Localités par commune :\n";
$allCentres = Centre::all();
foreach ($allCentres as $centre) {
    if ($centre->region && $centre->department && $centre->commune && $centre->locality) {
        echo "   {$centre->region} > {$centre->department} > {$centre->commune} :\n";
        echo "     - {$centre->locality} (Centre: {$centre->center_name})\n";
    }
}
echo "\n";

// Test des centres par région/département/commune/localité
echo "5. Centres disponibles :\n";
foreach ($regions as $region) {
    $departments = Centre::where('region', $region)->distinct()->pluck('department')->filter()->toArray();

    foreach ($departments as $dept) {
        $communes = Centre::where('region', $region)->where('department', $dept)->distinct()->pluck('commune')->filter()->toArray();

        foreach ($communes as $commune) {
            $localities = Centre::where('region', $region)->where('department', $dept)->where('commune', $commune)->distinct()->pluck('locality')->filter()->toArray();

            foreach ($localities as $locality) {
                $centres = Centre::where('region', $region)
                    ->where('department', $dept)
                    ->where('commune', $commune)
                    ->where('locality', $locality)
                    ->orderBy('center_name')
                    ->get();

                echo "   {$region} > {$dept} > {$commune} > {$locality} :\n";
                foreach ($centres as $centre) {
                    echo "     - {$centre->center_name} (ID: {$centre->id})\n";
                }
            }
        }
    }
}

echo "\n=== Test terminé ===\n";