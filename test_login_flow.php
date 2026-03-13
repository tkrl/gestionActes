<?php
/**
 * Script de test du flux de connexion centre d'état civil
 * Crée un centre de test et vérife le flux de login
 */

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/bootstrap/app.php';

use App\Models\Centre;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

// Initialiser l'application
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== TEST DU FLUX DE CONNEXION CENTRE D'ÉTAT CIVIL ===\n\n";

try {
    // 1. Vérifier la connexion à la base de données
    echo "[1] Vérification de la connexion à la base de données... ";
    DB::connection()->getPdo();
    echo "✅ OK\n\n";

    // 2. Créer un centre de test
    echo "[2] Création d'un centre de test... ";
    $centre = Centre::create([
        'center_code' => 'TB0001',
        'center_name' => 'Centre Test de Base',
        'center_type' => 'primary',
        'status' => 'actif',
        'region' => 'Région Test',
        'departement' => 'Département Test',
        'commune' => 'Commune Test',
        'townhall_name' => 'Centre Test de Base',
    ]);
    echo "✅ OK (ID: {$centre->id})\n\n";

    // 3. Vérifier les centres existants
    echo "[3] Centres actuellement en base...\n";
    $centres = Centre::select('id', 'center_code', 'center_name', 'status', 'user_id')->limit(10)->get();
    foreach ($centres as $c) {
        $userInfo = $c->user_id ? "User ID: {$c->user_id}" : "No User";
        echo "   - {$c->center_code}: {$c->center_name} ({$c->status}) - {$userInfo}\n";
    }
    echo "\n";

    // 4. Vérifier les utilisateurs de type centre
    echo "[4] Utilisateurs avec rôle centre-etat-civil...\n";
    $users = User::whereIn('role', ['centre-etat-civil', 'officier'])->limit(10)->get();
    echo "   Total: " . User::whereIn('role', ['centre-etat-civil', 'officier'])->count() . "\n";
    foreach ($users as $u) {
        echo "   - ID {$u->id}: {$u->username} ({$u->role}) - Centre: {$u->prenom}\n";
    }
    echo "\n";

    // 5. Tester le mécanisme de recherche de centre comme dans le contrôleur
    echo "[5] Test du mécanisme de recherche (comme dans le login)...\n";
    $code = 'TB0001';
    $nomCentre = 'Centre Test de Base';
    
    $foundCentre = Centre::where('center_code', $code)->first();
    
    if ($foundCentre) {
        echo "   ✅ Centre trouvé avec code: {$foundCentre->center_code}\n";
        echo "   - Status: {$foundCentre->status}\n";
        echo "   - User ID: {$foundCentre->user_id}\n";
        echo "   - Names: {$foundCentre->center_name}\n";
    } else {
        echo "   ❌ Centre non trouvé\n";
    }
    echo "\n";

    // 6. Nettoyer le centre de test créé
    echo "[6] Nettoyage du centre de test...\n";
    $centre->delete();
    echo "   ✅ Centre supprimé\n\n";

    echo "=== TEST TERMINÉ ===\n";

} catch (\Exception $e) {
    echo "\n❌ ERREUR: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
}
