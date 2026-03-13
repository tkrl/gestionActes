<?php
/**
 * Script pour tester l'inscription POST directement
 */
require 'vendor/autoload.php';
require 'bootstrap/app.php';

use App\Models\User;
use App\Models\CentreSante;
use Illuminate\Support\Facades\Hash;

// Données de test
$testData = [
    'nom' => 'Test Centre 2025',
    'type' => 'hopital_general',
    'code_agrement' => 'TEST-' . time(),
    'directeur' => 'Dr. Test',
    'region' => 'Centre',
    'departement' => 'Yaoundé',
    'ville' => 'Yaoundé',
    'commune' => 'Test',
    'quartier' => 'Test',
    'email' => 'test-' . time() . '@test.cm',
    'telephone' => '237' . rand(600000000, 699999999),
];

echo "=== TEST D'INSCRIPTION ===\n";
echo "Email: " . $testData['email'] . "\n";
echo "Téléphone: " . $testData['telephone'] . "\n\n";

// Vérifier que les données ne existent pas
$existingUser = User::where('email', $testData['email'])->first();
$existingCentre = CentreSante::where('code_agrement', $testData['code_agrement'])->first();

if ($existingUser) {
    echo "❌ Utilisateur existe déjà!\n";
} else {
    echo "✅ Utilisateur n'existe pas\n";
}

if ($existingCentre) {
    echo "❌ Centre existe déjà!\n";
} else {
    echo "✅ Centre n'existe pas\n";
}

echo "\n--- Tentative de création ---\n";

try {
    // Créer l'utilisateur
    $user = User::create([
        'prenom' => 'Centre',
        'nom' => $testData['nom'],
        'email' => $testData['email'],
        'phone' => $testData['telephone'],
        'password' => Hash::make('password123'),
        'role' => 'sante',
    ]);
    
    echo "✅ Utilisateur créé: ID {$user->id}\n";

    // Créer le centre de santé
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
    
    echo "✅ Centre de santé créé: ID {$centreSante->id}\n";

    echo "\n--- Vérification en base ---\n";
    $verify_user = User::find($user->id);
    $verify_centre = CentreSante::find($centreSante->id);
    
    if ($verify_user) {
        echo "✅ Utilisateur trouvé en base: {$verify_user->email}\n";
    } else {
        echo "❌ Utilisateur NOT trouvé!\n";
    }
    
    if ($verify_centre) {
        echo "✅ Centre trouvé en base: {$verify_centre->nom}\n";
    } else {
        echo "❌ Centre NOT trouvé!\n";
    }

} catch (\Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
