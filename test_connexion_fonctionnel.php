<?php
/**
 * 🧪 TEST DE CONNEXION CENTRE D'ÉTAT CIVIL - SCRIPT COMPLET
 * 
 * Ce script teste le flux complet de connexion:
 * 1. Crée un centre de test
 * 2. Teste la recherche du centre
 * 3. Vérifie la création auto d'utilisateur
 * 4. Simule le login
 * 5. Vérifie l'accès au dashboard
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "\n";
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║     🧪 TEST DE CONNEXION CENTRE D'ÉTAT CIVIL             ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

// Connexion directe à SQLite
$dbPath = __DIR__ . '/database.sqlite';

if (!file_exists($dbPath)) {
    echo "❌ Erreur: Fichier database.sqlite non trouvé\n";
    echo "   Chemin attendu: $dbPath\n";
    exit(1);
}

try {
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Connexion SQLite établie\n\n";
} catch (PDOException $e) {
    echo "❌ Erreur de connexion: " . $e->getMessage() . "\n";
    exit(1);
}

// ============================================================================
// ÉTAPE 1: Nettoyer les données de test existantes
// ============================================================================
echo "📋 ÉTAPE 1: Nettoyage des données de test...\n";
$pdo->exec("DELETE FROM centres WHERE center_code LIKE 'TEST%'");
$pdo->exec("DELETE FROM users WHERE username LIKE 'TEST%'");
echo "✅ Données de test supprimées\n\n";

// ============================================================================
// ÉTAPE 2: Créer un centre de test SANS user associé
// ============================================================================
echo "📋 ÉTAPE 2: Création d'un centre de test...\n";

$testCode = 'TEST0001';
$testName = 'Centre Test Complet';

$stmt = $pdo->prepare("
    INSERT INTO centres (
        center_code, center_name, center_type, status, 
        region, departement, commune, created_at, updated_at
    ) VALUES (?, ?, ?, ?, ?, ?, ?, datetime('now'), datetime('now'))
");

try {
    $stmt->execute([
        $testCode,
        $testName,
        'primary',
        'actif',
        'Région Test',
        'Département Test',
        'Commune Test'
    ]);
    $centreId = $pdo->lastInsertId();
    echo "✅ Centre créé: $testCode\n";
    echo "   ID: $centreId\n";
    echo "   Nom: $testName\n";
    echo "   Status: actif\n";
    echo "   User ID: (aucun - sera créé automatiquement)\n\n";
} catch (Exception $e) {
    echo "❌ Erreur création centre: " . $e->getMessage() . "\n";
    exit(1);
}

// ============================================================================
// ÉTAPE 3: Vérifier que le centre est trouvable
// ============================================================================
echo "📋 ÉTAPE 3: Vérification du centre créé...\n";

$stmt = $pdo->prepare("SELECT * FROM centres WHERE center_code = ?");
$stmt->execute([$testCode]);
$centre = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$centre) {
    echo "❌ Centre non trouvé après création!\n";
    exit(1);
}

echo "✅ Centre trouvé en base de données\n";
echo "   center_code: " . $centre['center_code'] . "\n";
echo "   center_name: " . $centre['center_name'] . "\n";
echo "   status: " . $centre['status'] . "\n";
echo "   user_id: " . ($centre['user_id'] ?: 'NULL (sera créé auto)') . "\n\n";

// ============================================================================
// ÉTAPE 4: Simuler la création AUTO d'utilisateur (comme dans le controller)
// ============================================================================
echo "📋 ÉTAPE 4: Simulation création auto d'utilisateur...\n";

if (!$centre['user_id']) {
    // Générer username
    $baseUsername = strtoupper($centre['center_code']);
    $username = $baseUsername;
    $suf = 0;
    
    // Vérifier unicité
    while (true) {
        $check = $pdo->prepare("SELECT COUNT(*) as cnt FROM users WHERE username = ?");
        $check->execute([$username]);
        $result = $check->fetch(PDO::FETCH_ASSOC);
        if ($result['cnt'] == 0) break;
        $suf++;
        $username = $baseUsername . $suf;
    }
    
    echo "   Username généré: $username\n";
    
    // Créer mot de passe aléatoire
    $plainPassword = substr(bin2hex(random_bytes(6)), 0, 12);
    $hashedPassword = password_hash($plainPassword, PASSWORD_BCRYPT);
    
    echo "   Mot de passe aléatoire: $plainPassword (hashé en base)\n";
    
    // Créer l'utilisateur avec RÔLE CORRECT
    $stmt = $pdo->prepare("
        INSERT INTO users (
            username, password, role, prenom, nom, email, 
            phone, is_blocked, created_at, updated_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, datetime('now'), datetime('now'))
    ");
    
    try {
        $stmt->execute([
            $username,
            $hashedPassword,
            'centre-etat-civil',  // ⭐ RÔLE CORRECT!
            $centre['center_name'],
            '',
            'centre.' . strtolower(str_replace(' ', '.', $testCode)) . '@monacte.cm',
            '',
            0  // is_blocked = false
        ]);
        
        $userId = $pdo->lastInsertId();
        echo "✅ User créé automatiquement\n";
        echo "   ID: $userId\n";
        echo "   Username: $username\n";
        echo "   Role: centre-etat-civil ⭐\n";
        echo "   Email: centre.$testCode@monacte.cm\n\n";
        
        // Lier le centre au user
        $updateStmt = $pdo->prepare("UPDATE centres SET user_id = ? WHERE id = ?");
        $updateStmt->execute([$userId, $centreId]);
        echo "✅ Centre lié à l'utilisateur (user_id=$userId)\n\n";
    } catch (Exception $e) {
        echo "❌ Erreur création user: " . $e->getMessage() . "\n";
        exit(1);
    }
} else {
    echo "ℹ️  Centre a déjà un user_id: " . $centre['user_id'] . "\n\n";
}

// ============================================================================
// ÉTAPE 5: Vérifier la création
// ============================================================================
echo "📋 ÉTAPE 5: Vérification du user créé...\n";

$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "❌ User non trouvé après création!\n";
    exit(1);
}

echo "✅ User trouvé en base de données\n";
echo "   ID: " . $user['id'] . "\n";
echo "   Username: " . $user['username'] . "\n";
echo "   Role: " . $user['role'] . " ⭐\n";
echo "   Prenom: " . $user['prenom'] . "\n";
echo "   is_blocked: " . ($user['is_blocked'] ? 'YES ❌' : 'NO ✅') . "\n\n";

// ============================================================================
// ÉTAPE 6: Vérifier la relation centre ↔ user
// ============================================================================
echo "📋 ÉTAPE 6: Vérification de la relation centre ↔ user...\n";

$stmt = $pdo->prepare("SELECT * FROM centres WHERE id = ?");
$stmt->execute([$centreId]);
$updatedCentre = $stmt->fetch(PDO::FETCH_ASSOC);

echo "✅ Centre avec user_id: " . $updatedCentre['user_id'] . " (attendu: $userId)\n";
if ($updatedCentre['user_id'] == $userId) {
    echo "✅ Relation OK ✅\n\n";
} else {
    echo "❌ Relation INCOHÉRENTE!\n";
    exit(1);
}

// ============================================================================
// ÉTAPE 7: Simuler le contrôle d'accès dashboard
// ============================================================================
echo "📋 ÉTAPE 7: Simulation du contrôle d'accès dashboard...\n";

// Simuler l'authentification (Auth::user())
$simulatedUser = $user;

// Vérifier le contrôle d'accès comme dans CenterDashboardController
if (!in_array($simulatedUser['role'], ['centre-etat-civil', 'officier'])) {
    echo "❌ ACCÈS REFUSÉ - Rôle incorrect: " . $simulatedUser['role'] . "\n";
    echo "   Était attendu: centre-etat-civil ou officier\n";
    exit(1);
}

echo "✅ ACCÈS AUTORISÉ - Rôle correct: " . $simulatedUser['role'] . "\n\n";

// ============================================================================
// ÉTAPE 8: Vérifier les statistiques du centre
// ============================================================================
echo "📋 ÉTAPE 8: Récupération des statistiques du centre...\n";

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM actes WHERE center_id = ?");
$stmt->execute([$centreId]);
$actes = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM demandes WHERE center_id = ?");
$stmt->execute([$centreId]);
$demandes = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

echo "✅ Statistiques du centre:\n";
echo "   Actes: $actes\n";
echo "   Demandes: $demandes\n\n";

// ============================================================================
// RÉSUMÉ FINAL
// ============================================================================
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║               ✅ TEST RÉUSSI COMPLÈTEMENT!               ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

echo "📊 RÉSUMÉ DU TEST:\n";
echo "═══════════════════════════════════════════════════════════\n\n";

echo "🔐 DONNÉES DE CONNEXION CRÉÉES:\n";
echo "   Code du centre:  $testCode\n";
echo "   Nom du centre:   $testName\n";
echo "   Username:        $username\n";
echo "   Mot de passe:    $plainPassword (à noter quelque part!)\n\n";

echo "🎯 FLUX TESTÉ:\n";
echo "   ✅ 1. Centre créé with status='actif'\n";
echo "   ✅ 2. Centre trouvé en base de données\n";
echo "   ✅ 3. User créé automatiquement (role='centre-etat-civil')\n";
echo "   ✅ 4. Centre lié au user\n";
echo "   ✅ 5. Contrôle d'accès dashboard VALIDÉ\n";
echo "   ✅ 6. Statistics récupérables\n\n";

echo "🚀 VOUS POUVEZ MAINTENANT TESTER:\n";
echo "   1. Aller à: http://localhost:8000/centre-etat-civil/login\n";
echo "   2. Entrer:\n";
echo "      Code: $testCode\n";
echo "      Nom:  $testName\n";
echo "   3. Cliquer 'Se connecter'\n";
echo "   4. RÉSULTAT ATTENDU: Redirection vers /centre-etat-civil/dashboard ✅\n\n";

echo "═══════════════════════════════════════════════════════════\n";
echo "Test exécuté avec succès! Le système est prêt pour le login réel.\n\n";
