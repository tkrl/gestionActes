<?php
require 'vendor/autoload.php';

$pdo = new PDO('sqlite:database/database.sqlite');

echo "=== TEST INSERTION DIRECTE SQL ===\n\n";

try {
    // Test 1: Insérer un utilisateur directement
    echo "1. Insertion utilisateur directement...\n";
    $email = 'direct-' . time() . '@test.cm';
    $phone = '+237650000' . rand(1000, 9999);
    
    $pdo->exec("INSERT INTO users (prenom, nom, email, phone, password, role, is_blocked, created_at, updated_at)
               VALUES ('Centre', 'Direct Test', '$email', '$phone', 'hashed_pass', 'sante', 0, datetime('now'), datetime('now'))");
    
    $user_id = $pdo->lastInsertId();
    echo "   ✓ Utilisateur créé (ID: $user_id)\n";

    // Test 2: Vérifier que l'utilisateur existe
    echo "\n2. Vérification utilisateur...\n";
    $stmt = $pdo->query("SELECT id, email FROM users WHERE id = $user_id");
    $user = $stmt->fetch();
    echo "   ✓ Utilisateur trouvé: {$user['email']}\n";

    // Test 3: Insérer un centre de santé
    echo "\n3. Insertion centre de santé...\n";
    $code = 'AGR-DIRECT-' . time();
    
    $pdo->exec("INSERT INTO centre_santes 
               (nom, type, code_agrement, directeur, region, departement, ville, commune, quartier, email, telephone, status, user_id, created_at, updated_at)
               VALUES ('Direct Test Centre', 'clinique', '$code', 'Dr. Direct', 'Centre', 'Yaoundé', 'Yaoundé', 'Yaoundé 1', 'Centre', '$email', '$phone', 'actif', $user_id, datetime('now'), datetime('now'))");
    
    $centre_id = $pdo->lastInsertId();
    echo "   ✓ Centre créé (ID: $centre_id)\n";

    // Test 4: Vérifier le centre
    echo "\n4. Vérification centre...\n";
    $stmt = $pdo->query("SELECT id, nom FROM centre_santes WHERE id = $centre_id");
    $centre = $stmt->fetch();
    echo "   ✓ Centre trouvé: {$centre['nom']}\n";

    echo "\n✅ TEST RÉUSSI - Insertion directe fonctionne!\n";

} catch (\Exception $e) {
    echo "\n❌ ERREUR:\n";
    echo $e->getMessage() . "\n";
}
?>
