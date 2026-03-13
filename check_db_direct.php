<?php
// Direct diagnostic without tinker complications
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if database file exists
$dbPath = __DIR__ . '/database.sqlite';
echo "Database file: " . ($dbPath . "\n");
echo "Exists: " . (file_exists($dbPath) ? "YES" : "NO") . "\n\n";

// Try to connect directly
try {
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ SQLite connection established\n\n";
    
    // Check tables
    $stmt = $pdo->prepare("SELECT name FROM sqlite_master WHERE type='table' ORDER BY name");
    $stmt->execute();
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "Tables in database:\n";
    foreach ($tables as $table) {
        $count = $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
        echo "  - $table: $count rows\n";
    }
    
    echo "\n=== USERS TABLE ===\n";
    $stmt = $pdo->prepare("SELECT id, username, role, prenom, created_at FROM users LIMIT 10");
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($users as $user) {
        echo "ID {$user['id']}: {$user['username']} ({$user['role']}) - {$user['prenom']}\n";
    }
    
    echo "\n=== CENTRES TABLE ===\n";
    $stmt = $pdo->prepare("SELECT id, center_code, center_name, status, user_id FROM centres LIMIT 10");
    $stmt->execute();
    $centres = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($centres as $centre) {
        $userInfo = $centre['user_id'] ? "(User: {$centre['user_id']})" : "(No User)";
        echo "ID {$centre['id']}: {$centre['center_code']} - {$centre['center_name']} [{$centre['status']}] {$userInfo}\n";
    }
    
    // Check schema of centres table
    echo "\n=== CENTRES TABLE SCHEMA ===\n";
    $stmt = $pdo->prepare("PRAGMA table_info(centres)");
    $stmt->execute();
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($columns as $col) {
        echo "  - {$col['name']}: {$col['type']}\n";
    }
    
    // Check schema of users table
    echo "\n=== USERS TABLE SCHEMA ===\n";
    $stmt = $pdo->prepare("PRAGMA table_info(users)");
    $stmt->execute();
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($columns as $col) {
        echo "  - {$col['name']}: {$col['type']}\n";
    }
    
} catch (PDOException $e) {
    echo "❌ Connection failed: " . $e->getMessage() . "\n";
}
