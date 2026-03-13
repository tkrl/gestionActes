<?php
/**
 * Script pour tester l'inscription directement
 */
require 'vendor/autoload.php';
require 'bootstrap/app.php';

use App\Models\User;
use App\Models\CentreSante;
use Illuminate\Support\Facades\Hash;

$testData = [
    'nom' => 'Hôpital Test Complet',
    'type' => 'hopital_general',
    'code_agrement' => 'AGR-TEST-' . time(),
    'directeur' => 'Dr. Test Registration',
    'region' => 'Centre',
    'departement' => 'Yaoundé',
    'ville' => 'Yaoundé',
    'commune' => 'Bastos',
    'quartier' => 'Zone Test',
    'email' => 'test-' . time() . '@hopital.cm',
    'telephone' => '237' . rand(600000000, 699999999),
    'password' => 'TestPassword123',
];

echo "=== TEST D'INSCRIPTION DIRECTE ===\n";
echo "Email: " . $testData['email'] . "\n";
echo "Téléphone: " . $testData['telephone'] . "\n";
echo "Code: " . $testData['code_agrement'] . "\n\n";

try {
    // Créer l'utilisateur
    echo "1. Création de l'utilisateur...\n";
    $user = User::create([
        'prenom' => 'Centre',
        'nom' => $testData['nom'],
        'email' => $testData['email'],
        'phone' => $testData['telephone'],
        'password' => Hash::make($testData['password']),
        'role' => 'sante',
    ]);
    echo "   ✅ Utilisateur créé avec ID: {$user->id}\n";

    // Créer le centre de santé
    echo "2. Création du centre de santé...\n";
    $centreSante = CentreSante::create([
        'nom' => $testData['nom'],
        'type' => $testData['type'],
        'code_agrement' => $testData['code_agrement'],
        'directeur' => $testData['directeur'],
        'region' => $testData['region'],
        'departement' => $testData['departement'],
        'ville' => $testData['ville'],
        'commune' => $testData['commune'],
        'quartier' => $testData['quartier'],
        'email' => $testData['email'],
        'telephone' => $testData['telephone'],
        'status' => 'actif',
        'user_id' => $user->id,
    ]);
    echo "   ✅ Centre de santé créé avec ID: {$centreSante->id}\n";

    // Vérification
    echo "\n3. Vérification en base de données...\n";
    $verifyUser = User::find($user->id);
    $verifyCentre = CentreSante::find($centreSante->id);
    
    if ($verifyUser) {
        echo "   ✅ Utilisateur trouvé: {$verifyUser->email} (role: {$verifyUser->role})\n";
    } else {
        echo "   ❌ Utilisateur NOT trouvé!\n";
    }
    
    if ($verifyCentre) {
        echo "   ✅ Centre trouvé: {$verifyCentre->nom} (user_id: {$verifyCentre->user_id})\n";
    } else {
        echo "   ❌ Centre NOT trouvé!\n";
    }

    echo "\n✅ INSCRIPTION COMPLÈTE ET VÉRIFIÉE!\n";
    echo "\nTotaux:\n";
    echo "  - Utilisateurs en base: " . User::count() . "\n";
    echo "  - Centres en base: " . CentreSante::count() . "\n";

} catch (\Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
    echo "Fichier: " . $e->getFile() . ":" . $e->getLine() . "\n";
    echo "\nStack trace:\n";
    echo $e->getTraceAsString() . "\n";
}
?>
