<?php
require 'vendor/autoload.php';

$pdo = new PDO('sqlite:database/database.sqlite');

echo "=== TABLES SQLite ===\n";
$stmt = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' ORDER BY name;");
$tables = $stmt->fetchAll();
foreach ($tables as $table) {
    echo "- " . $table['name'] . "\n";
}

echo "\n=== CENTRE_SANTES STRUCTURE ===\n";
$stmt = $pdo->query("PRAGMA table_info(centre_santes);");
$columns = $stmt->fetchAll();
foreach ($columns as $col) {
    echo "- " . $col['name'] . " (" . $col['type'] . ")\n";
}

echo "\n=== TRIGGERS SQLite ===\n";
$stmt = $pdo->query("SELECT name, tbl_name, sql FROM sqlite_master WHERE type='trigger';");
$triggers = $stmt->fetchAll();
if (count($triggers) > 0) {
    foreach ($triggers as $trigger) {
        echo "Trigger: {$trigger['name']} sur {$trigger['tbl_name']}\n";
        echo "SQL: {$trigger['sql']}\n\n";
    }
} else {
    echo "Aucun trigger\n";
}
?>
