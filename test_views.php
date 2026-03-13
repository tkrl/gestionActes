<?php
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== Test de chargement des vues ===\n\n";

$views = [
    'citoyen.acte-create',
    'citoyen.dashboard-citoyen'
];

foreach ($views as $index => $view) {
    echo ($index + 1) . ". Test de la vue '{$view}':\n";
    try {
        $rendered = view($view)->render();
        echo "   ✅ Vue chargée avec succès\n";
    } catch (Exception $e) {
        echo "   ❌ Erreur: " . $e->getMessage() . "\n";
    }
    echo "\n";
}
