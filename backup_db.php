<?php
require 'vendor/autoload.php';

$pdo = new PDO('sqlite:database/database.sqlite');

$tables = ['centre_santes', 'users', 'centres', 'demandes', 'actes', 'log_activities', 'security_alerts', 'migrations'];
$backup = [];

foreach ($tables as $table) {
    try {
        $stmt = $pdo->query("SELECT * FROM $table");
        $backup[$table] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "✓ Table '$table' sauvegardée (" . count($backup[$table]) . " lignes)\n";
    } catch (Exception $e) {
        echo "⚠ Table '$table' non trouvée ou erreur: " . $e->getMessage() . "\n";
    }
}

// Sauvegarder en JSON
file_put_contents('database_backup.json', json_encode($backup, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "\n✅ Sauvegarde complète créée : database_backup.json\n";

// Afficher un résumé
echo "\n📊 Résumé de la sauvegarde :\n";
foreach ($backup as $table => $rows) {
    echo "  - $table: " . count($rows) . " lignes\n";
}
?>
