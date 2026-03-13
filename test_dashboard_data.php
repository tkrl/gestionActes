<?php

// Test script to check if dashboard data loads correctly
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/bootstrap/app.php';

use App\Models\User;
use App\Models\Centre;
use App\Models\CentreSante;

// Get counts
$citoyensCount = User::where('role', 'citoyen')->count();
$hospitalsCount = CentreSante::count();
$centersCount = Centre::count();

echo "Dashboard Data Test\n";
echo "====================\n";
echo "Citoyens: $citoyensCount\n";
echo "Hôpitaux: $hospitalsCount\n";
echo "Centres État Civil: $centersCount\n";
echo "\n";

// Get sample users
$citoyens = User::where('role', 'citoyen')->limit(3)->get(['id', 'prenom', 'nom', 'email', 'phone']);
echo "Sample Citoyens:\n";
foreach ($citoyens as $user) {
    echo "  - {$user->prenom} {$user->nom} ({$user->email})\n";
}

echo "\n";

// Get sample hospitals
$hospitals = CentreSante::limit(3)->get(['id', 'nom', 'email', 'telephone']);
echo "Sample Hôpitaux:\n";
foreach ($hospitals as $hospital) {
    echo "  - {$hospital->nom} ({$hospital->email})\n";
}

echo "\n";

// Get sample centers
$centers = Centre::limit(3)->get(['id', 'nom', 'email', 'telephone']);
echo "Sample Centres État Civil:\n";
foreach ($centers as $center) {
    echo "  - {$center->nom} ({$center->email})\n";
}
?>
