<?php
require 'vendor/autoload.php';

$pdo = new PDO('sqlite:database/database.sqlite');

echo "=== DERNIERS UTILISATEURS ===\n";
$stmt = $pdo->query('SELECT id, email, nom, role, created_at FROM users ORDER BY id DESC LIMIT 5');
foreach ($stmt->fetchAll() as $user) {
    echo "ID: {$user['id']} | {$user['email']} | {$user['nom']} | {$user['role']} | {$user['created_at']}\n";
}

echo "\n=== DERNIERS CENTRES ===\n";
$stmt = $pdo->query('SELECT id, nom, email, user_id, created_at FROM centre_santes ORDER BY id DESC LIMIT 5');
foreach ($stmt->fetchAll() as $centre) {
    echo "ID: {$centre['id']} | {$centre['nom']} | {$centre['email']} | user: {$centre['user_id']} | {$centre['created_at']}\n";
}

echo "\n=== LOGS LARAVEL (derniers) ===\n";
$logFile = 'storage/logs/laravel.log';
if (file_exists($logFile)) {
    $lines = file($logFile);
    $recent = array_slice($lines, -30);
    foreach ($recent as $line) {
        if (stripos($line, 'error') !== false || stripos($line, 'centre') !== false || stripos($line, 'inscription') !== false) {
            echo trim($line) . "\n";
        }
    }
} else {
    echo "Pas de fichier de log\n";
}
?>
