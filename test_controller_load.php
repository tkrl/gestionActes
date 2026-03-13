<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    // Load autoloader
    require_once __DIR__ . '/vendor/autoload.php';
    echo "[OK] Autoloader loaded\n";

    // Boot app
    require_once __DIR__ . '/bootstrap/app.php';
    echo "[OK] App bootstrapped\n";

    // Load controller class
    $controller = new \App\Http\Controllers\HospitalDashboardController();
    echo "[OK] HospitalDashboardController loaded\n";
    echo "[OK] Method index exists: " . (method_exists($controller, 'index') ? 'yes' : 'no') . "\n";

} catch (Throwable $e) {
    echo "[ERROR] " . $e->getMessage() . "\n";
    echo "[TRACE] " . $e->getFile() . ":" . $e->getLine() . "\n";
    echo $e->getTraceAsString();
}
?>
