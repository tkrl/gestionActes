<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

// Afficher tous les utilisateurs avec rôle centre-etat-civil ou sante
$users = User::whereIn('role', ['centre-etat-civil', 'sante'])->get();

echo "Utilisateurs avec rôle 'centre-etat-civil' ou 'sante':\n\n";
foreach ($users as $u) {
    echo "ID: {$u->id}, Nom: {$u->nom}, Email: {$u->email}, Rôle: {$u->role}, Bloqué: " . ($u->is_blocked ? "OUI" : "NON") . "\n";
}

echo "\nTotal: " . $users->count() . " utilisateur(s)\n";
