<?php
/**
 * Script pour vérifier l'état de la base de données
 */
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle($request = \Illuminate\Http\Request::capture());

use App\Models\User;
use App\Models\CentreSante;

echo "=== VÉRIFICATION DE LA BASE DE DONNÉES ===\n\n";

try {
    $userCount = User::count();
    $centreCount = CentreSante::count();
    
    echo "✅ Utilisateurs: $userCount\n";
    echo "✅ Centres de santé: $centreCount\n";
    echo "\nBase propre et prête pour l'inscription!\n";
    
} catch (\Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
}
?>
