<?php
require 'vendor/autoload.php';

$pdo = new PDO('sqlite:database/database.sqlite');

echo "=== ADMINISTRATEURS ===\n";
$stmt = $pdo->query('SELECT id, email, prenom, nom, role, is_blocked FROM users WHERE role = "admin"');
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "Nombre d'admins: " . count($users) . "\n";
if (count($users) > 0) {
    echo json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
} else {
    echo "Aucun admin trouvé.\n";
}

echo "\n=== TOUS LES UTILISATEURS ===\n";
$stmt = $pdo->query('SELECT id, email, prenom, nom, role, is_blocked FROM users');
$all_users = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "Nombre total d'utilisateurs: " . count($all_users) . "\n";
if (count($all_users) > 0) {
    echo json_encode($all_users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
}
?>
