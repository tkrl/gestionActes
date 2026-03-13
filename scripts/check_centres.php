<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';

// Bootstrap the application
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Centre;
use App\Models\User;

$code = 'YD3001';
$centre = Centre::where('center_code', $code)->first();
$user = null;
if ($centre && $centre->user_id) {
    $user = User::find($centre->user_id);
}

echo "CENTRE:\n";
if ($centre) {
    echo json_encode($centre->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
} else {
    echo "null\n";
}

echo "USER:\n";
if ($user) {
    echo json_encode($user->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
} else {
    echo "null\n";
}
