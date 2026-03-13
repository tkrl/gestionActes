<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';

// Bootstrap Laravel application for tinker-like environment
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Centre;

$centres = Centre::where('status','actif')->get();

if ($centres->isEmpty()) {
    echo "Aucun centre actif trouvé\n";
} else {
    echo "Centres actifs :\n";
    foreach ($centres as $c) {
        echo "{$c->center_code} - {$c->center_name} (status={$c->status})\n";
    }
}
