<?php
require 'vendor/autoload.php';

$pdo = new PDO('sqlite:database/database.sqlite');

// Vérifier les centres de santé
echo "=== CENTRES DE SANTÉ ===\n";
$stmt = $pdo->query('SELECT * FROM centre_santes');
$centres = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "Nombre de centres: " . count($centres) . "\n";
if (count($centres) > 0) {
    echo json_encode($centres, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
} else {
    echo "Aucun centre enregistré.\n";
}

// Vérifier les utilisateurs avec le rôle 'sante'
echo "\n=== UTILISATEURS (RÔLE SANTE) ===\n";
$stmt = $pdo->query('SELECT id, email, prenom, nom, role FROM users WHERE role = "sante"');
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "Nombre d'utilisateurs sante: " . count($users) . "\n";
if (count($users) > 0) {
    echo json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
} else {
    echo "Aucun utilisateur avec le rôle 'sante'.\n";
}

echo "\n=== STRUCTURE DE LA TABLE centre_santes ===\n";
$stmt = $pdo->query("PRAGMA table_info(centre_santes)");
$columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($columns as $col) {
    echo $col['name'] . " (" . $col['type'] . ")\n";
}
?>
