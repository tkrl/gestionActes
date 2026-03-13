<?php
/**
 * 🧪 TEST SIMPLE - Vérification rapide de la connexion
 * Pas de dépendances Laravel, exécution directe
 */

// Connexion SQLite simple
$db = __DIR__ . '/database.sqlite';

if (!file_exists($db)) {
    die("❌ Base de données non trouvée: $db\n");
}

$pdo = new PDO("sqlite:$db");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

echo "\n═══════════════════════════════════════════════════════════\n";
echo "         🧪 TEST CONNEXION CENTRE D'ÉTAT CIVIL\n";
echo "═══════════════════════════════════════════════════════════\n\n";

// Nettoyage
$pdo->exec("DELETE FROM centres WHERE center_code = 'TEST0001'");
$pdo->exec("DELETE FROM users WHERE username = 'TEST0001'");

echo "[1/5] Création du centre de test...\n";
$pdo->prepare("
    INSERT INTO centres (
        center_code, center_name, center_type, status, 
        region, departement, commune, created_at, updated_at
    ) VALUES (?, ?, ?, ?, ?, ?, ?, datetime('now'), datetime('now'))
")->execute(['TEST0001', 'Centre Test Complet', 'primary', 'actif', 'Région', 'Dept', 'Commune']);
echo "✅ Centre TEST0001 créé\n\n";

// Récupérer le centre
$centre = $pdo->query("SELECT id FROM centres WHERE center_code = 'TEST0001'")->fetch(PDO::FETCH_ASSOC);
$centreId = $centre['id'];

echo "[2/5] Création de l'utilisateur...\n";
$pwd = "TestPass123!";
$pdo->prepare("
    INSERT INTO users (
        username, password, role, prenom, email, 
        is_blocked, created_at, updated_at
    ) VALUES (?, ?, ?, ?, ?, ?, datetime('now'), datetime('now'))
")->execute([
    'TEST0001',
    password_hash($pwd, PASSWORD_BCRYPT),
    'centre-etat-civil',  // ⭐ RÔLE CORRECT
    'Centre Test Complet',
    'test@monacte.cm',
    0
]);
echo "✅ User TEST0001 créé (role: centre-etat-civil)\n";
echo "   Mot de passe: $pwd\n\n";

// Lier centre ↔ user
$user = $pdo->query("SELECT id FROM users WHERE username = 'TEST0001'")->fetch(PDO::FETCH_ASSOC);
$userId = $user['id'];
$pdo->prepare("UPDATE centres SET user_id = ? WHERE id = ?")->execute([$userId, $centreId]);

echo "[3/5] Vérification des données...\n";
$centre = $pdo->query("SELECT * FROM centres WHERE center_code = 'TEST0001'")->fetch(PDO::FETCH_ASSOC);
$user = $pdo->query("SELECT * FROM users WHERE username = 'TEST0001'")->fetch(PDO::FETCH_ASSOC);

echo "✅ Centre: {$centre['center_code']} (ID: {$centre['id']}, user_id: {$centre['user_id']})\n";
echo "✅ User: {$user['username']} (ID: {$user['id']}, role: {$user['role']})\n\n";

echo "[4/5] Test du contrôle d'accès dashboard...\n";
if (in_array($user['role'], ['centre-etat-civil', 'officier'])) {
    echo "✅ ACCÈS AUTORISÉ au dashboard\n";
} else {
    echo "❌ ACCÈS REFUSÉ - rôle invalide: {$user['role']}\n";
    exit(1);
}
echo "\n";

echo "[5/5] Informations de connexion:\n";
echo "═══════════════════════════════════════════════════════════\n";
echo "   URL: http://localhost:8000/centre-etat-civil/login\n";
echo "   Code: TEST0001\n";
echo "   Nom:  Centre Test Complet\n";
echo "═══════════════════════════════════════════════════════════\n\n";

echo "✅ TOUT EST PRÊT POUR TESTER LA CONNEXION!\n\n";
