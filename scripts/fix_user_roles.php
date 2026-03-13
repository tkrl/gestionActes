<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Centre;
use App\Models\User;

// Récupérer tous les user_id des centres
$centreUserIds = Centre::whereNotNull('user_id')->pluck('user_id')->unique();

echo "Mise à jour des rôles des utilisateurs de centres...\n\n";

$updated = User::whereIn('id', $centreUserIds)
              ->where('role', '!=', 'centre-etat-civil')
              ->update(['role' => 'centre-etat-civil']);

echo "✅ {$updated} utilisateur(s) mis à jour avec le rôle 'centre-etat-civil'\n";
