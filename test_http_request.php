<?php
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

// Load autoloader FIRST
require_once __DIR__ . '/vendor/autoload.php';

// Create app
$app = new Application(
    $_SERVER['APP_BASE_PATH'] ?? dirname(__DIR__)
);

// Load bootstrap config
$app->make('config')->set(require __DIR__ . '/config/app.php');

// Boot services
$app->boot();

try {
    // Simulate a logged-in user
    $user = \App\Models\User::firstOrCreate(
        ['email' => 'test@sante.com'],
        [
            'prenom' => 'Test',
            'nom' => 'Sante',
            'phone' => '+237612345678',
            'password' => bcrypt('password'),
            'role' => 'sante'
        ]
    );

    // Create request
    $request = \Illuminate\Http\Request::create('/centre-sante/hospital-dashboard', 'GET');
    
    // Set auth
    $app['auth']->setUser($user);
    $app['auth']->guard()->setUser($user);
    
    // Simulate with HTTP kernel
    $kernel = $app[\Illuminate\Contracts\Http\Kernel::class];
    $response = $kernel->handle($request);
    
    echo "Status: " . $response->getStatusCode() . "\n";
    echo "Content-Type: " . $response->headers->get('Content-Type') . "\n";
    
    // Show first 500 chars of response
    $content = $response->getContent();
    echo "Content (first 500 chars):\n";
    echo substr($content, 0, 500) . "\n";
    
} catch (Throwable $e) {
    echo "[ERROR] " . get_class($e) . ": " . $e->getMessage() . "\n";
    echo "[FILE] " . $e->getFile() . ":" . $e->getLine() . "\n";
    die($e->getTraceAsString());
}
?>
