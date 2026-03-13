<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    // Test route d'accueil
    echo "=== TEST ROUTE D'ACCUEIL ===\n";

    // Vérifier si la vue welcome existe
    if (view()->exists('welcome')) {
        echo "✅ Vue welcome existe\n";
    } else {
        echo "❌ Vue welcome n'existe pas\n";
    }

    // Tester l'initialisation de l'app
    echo "✅ Application Laravel initialisée\n";

    // Tester les contrôleurs
    echo "\n=== TEST CONTRÔLEURS ===\n";
    if (class_exists('App\Http\Controllers\AdminController')) {
        echo "✅ AdminController existe\n";
        $controller = new \App\Http\Controllers\AdminController();
        if (method_exists($controller, 'centresHierarchy')) {
            echo "✅ Méthode centresHierarchy existe\n";
        }
    } else {
        echo "❌ AdminController n'existe pas\n";
    }

    // Tester les modèles
    echo "\n=== TEST MODÈLES ===\n";
    if (class_exists('App\Models\Centre')) {
        echo "✅ Modèle Centre existe\n";
        $centre = new \App\Models\Centre();
        echo "   - Fillable: " . implode(', ', $centre->getFillable()) . "\n";
    } else {
        echo "❌ Modèle Centre n'existe pas\n";
    }

    if (class_exists('App\Models\User')) {
        echo "✅ Modèle User existe\n";
    } else {
        echo "❌ Modèle User n'existe pas\n";
    }

} catch (\Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
    echo "Fichier: " . $e->getFile() . "\n";
    echo "Ligne: " . $e->getLine() . "\n";
}
