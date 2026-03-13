<?php
require 'vendor/autoload.php';

use App\Models\User;
use App\Models\CentreSante;
use Illuminate\Support\Facades\Hash;

// Initialiser Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== TEST D'INSCRIPTION CENTRE DE SANTÉ ===\n\n";

try {
    // Données de test
    $data = [
        'nom' => 'Test Centre Santé',
        'type' => 'clinique',
        'code_agrement' => 'AGR-TEST-' . time(),
        'directeur' => 'Dr. Test',
        'region' => 'Centre',
        'departement' => 'Yaoundé',
        'ville' => 'Yaoundé',
        'commune' => 'Yaoundé 1',
        'quartier' => 'Centre',
        'email' => 'test-' . time() . '@centre.cm',
        'telephone' => '+237650000000',
        'password' => 'Test@12345',
    ];

    echo "1. Création de l'utilisateur...\n";
    $user = User::create([
        'prenom' => 'Centre',
        'nom' => $data['nom'],
        'email' => $data['email'],
        'phone' => $data['telephone'],
        'password' => Hash::make($data['password']),
        'role' => 'sante',
    ]);
    echo "   ✓ Utilisateur créé (ID: {$user->id})\n";

    echo "\n2. Création du centre de santé...\n";
    $centreSante = CentreSante::create([
        'nom' => $data['nom'],
        'type' => $data['type'],
        'code_agrement' => $data['code_agrement'],
        'directeur' => $data['directeur'],
        'region' => $data['region'],
        'departement' => $data['departement'],
        'ville' => $data['ville'],
        'commune' => $data['commune'],
        'quartier' => $data['quartier'],
        'email' => $data['email'],
        'telephone' => $data['telephone'],
        'status' => 'actif',
        'user_id' => $user->id,
    ]);
    echo "   ✓ Centre de santé créé (ID: {$centreSante->id})\n";

    echo "\n=== TEST RÉUSSI ===\n";
    echo "\nDonnées enregistrées :\n";
    echo "- Utilisateur: {$user->email} (ID: {$user->id})\n";
    echo "- Centre: {$centreSante->nom} (ID: {$centreSante->id})\n";

} catch (\Exception $e) {
    echo "\n❌ ERREUR :\n";
    echo "Message: " . $e->getMessage() . "\n";
    echo "Fichier: " . $e->getFile() . "\n";
    echo "Ligne: " . $e->getLine() . "\n";
    echo "\nTrace complète:\n";
    echo $e->getTraceAsString();
}
?>
