<?php
require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);

$user = \App\Models\User::where('role', 'admin')->first();

if ($user) {
    echo "Admin found:\n";
    echo "ID: " . $user->id . "\n";
    echo "Nom: " . $user->nom . "\n";
    echo "Prenom: " . $user->prenom . "\n";
    echo "Email: " . $user->email . "\n";
    echo "Phone: " . $user->phone . "\n";
    echo "Phone (no spaces): " . str_replace(' ', '', $user->phone) . "\n";
    echo "Role: " . $user->role . "\n";
} else {
    echo "No admin found\n";
}
