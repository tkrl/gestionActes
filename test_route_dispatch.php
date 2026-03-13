<?php
use Illuminate\Http\Request;
use Illuminate\Routing\Router;
use App\Models\User;

require_once __DIR__ . '/bootstrap/app.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

try {
    // Créer un utilisateur test
    $user = User::firstOrCreate(
        ['email' => 'test@sante.com'],
        [
            'prenom' => 'Test',
            'nom' => 'Sante',
            'phone' => '+237612345678',
            'password' => bcrypt('password'),
            'role' => 'sante'
        ]
    );
    
    echo "[OK] Test user created/found: {$user->email}\n";
    
    // Teste la route existe
    echo "[OK] Testing route middleware and controller dispatch\n";
    
    // Simulation d'une vraie requête
    $request = Request::create('/centre-sante/hospital-dashboard', 'GET');
    $request->setUserResolver(function() use ($user) {
        return $user;
    });
    
    // Force l'authentification
    auth()->setUser($user);
    
    echo "[OK] Auth user set: " . auth()->user()?->email . "\n";
    
    // Essayons de dispatcher la requête
    $router = app(Router::class);
    $route = $router->getRoutes()->match($request);
    
    echo "[OK] Route matched: " . $route->getName() . "\n";
    echo "[OK] Route action: " . json_encode($route->getAction()) . "\n";
    
} catch (Throwable $e) {
    echo "[ERROR] " . get_class($e) . ": " . $e->getMessage() . "\n";
    echo "[FILE] " . $e->getFile() . ":" . $e->getLine() . "\n";
    echo "[TRACE] " . $e->getTraceAsString() . "\n";
}
?>
