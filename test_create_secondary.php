<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Centre;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

echo "=== TEST CRÉATION CENTRE SECONDAIRE ===\n\n";

// 1. Récupérer un centre primaire
$primary = Centre::where('center_type', 'primary')->first();
if (!$primary) {
    echo "❌ Aucun centre primaire disponible!\n";
    exit;
}

echo "✅ Centre primaire trouvé: {$primary->nom} (ID: {$primary->id})\n\n";

// 2. Créer un utilisateur pour le centre secondaire
try {
    $user = User::create([
        'prenom' => 'Centre',
        'nom' => 'Antenne Test',
        'email' => 'centre.test.secondary@monacte.cm',
        'phone' => '600000000',
        'password' => Hash::make('SEC2001'),
        'role' => 'sante',
        'is_blocked' => false,
        'email_verified_at' => now(),
    ]);
    echo "✅ Utilisateur créé: ID {$user->id}\n";
} catch (\Exception $e) {
    echo "❌ Erreur création utilisateur: {$e->getMessage()}\n";
    exit;
}

// 3. Créer le centre secondaire
try {
    $secondary = Centre::create([
        'center_code' => 'SEC2001',
        'center_type' => 'secondary',
        'username' => 'SEC2001',
        'password' => Hash::make('SEC2001'),
        'agent_role' => 'director',
        'office_name' => 'Antenne État Civil Test',
        'neighborhood' => 'Zone Test',
        'primary_center_id' => $primary->id,
        'region' => $primary->region,
        'status' => 'actif',
        'user_id' => $user->id,
    ]);
    echo "✅ Centre secondaire créé: CODE {$secondary->center_code} (ID: {$secondary->id})\n";
    echo "   - Type: {$secondary->center_type}\n";
    echo "   - Primary Center ID: {$secondary->primary_center_id}\n";
    echo "   - User ID: {$secondary->user_id}\n";
} catch (\Exception $e) {
    echo "❌ Erreur création centre: {$e->getMessage()}\n";
    exit;
}

// 4. Vérifier que le centre secondaire est sauvegardé
$check = Centre::find($secondary->id);
if ($check && $check->primary_center_id == $primary->id) {
    echo "\n✅ Centre secondaire vérifié avec succès!\n";
    echo "   Total centres secondaires: " . Centre::where('center_type', 'secondary')->count() . "\n";
} else {
    echo "\n❌ Problème: Centre secondaire non trouvé ou lien primaire invalide\n";
}
