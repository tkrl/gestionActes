<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Centre;
use Illuminate\Support\Facades\DB;

echo "=== DIAGNOSTIC CENTRES SECONDAIRES ===\n\n";

// 1. Vérifier les centres existants
echo "1. CENTRES EXISTANTS:\n";
$centres = Centre::all();
foreach($centres as $c) {
    echo "  - Code: {$c->center_code} | Type: {$c->center_type} | Primary ID: {$c->primary_center_id} | User ID: {$c->user_id}\n";
}
echo "Total: " . count($centres) . "\n\n";

// 2. Vérifier les centres primaires
echo "2. CENTRES PRIMAIRES (pour dropdown):\n";
$primaries = Centre::where('center_type', 'primary')->where('status', '!=', 'bloque')->get();
foreach($primaries as $p) {
    echo "  - ID: {$p->id} | Code: {$p->center_code} | Nom: {$p->nom}\n";
}
echo "Total primaires: " . count($primaries) . "\n\n";

// 3. Vérifier les utilisateurs avec role 'sante'
echo "3. UTILISATEURS AVEC ROLE 'SANTE':\n";
$users = DB::table('users')->where('role', 'sante')->get();
foreach($users as $u) {
    echo "  - ID: {$u->id} | Email: {$u->email} | Phone: {$u->phone}\n";
}
echo "Total: " . count($users) . "\n\n";

// 4. Vérifier les dernières erreurs
echo "4. DERNIERS LOGS:\n";
$logs = DB::table('activity_log')->orderBy('id', 'desc')->limit(5)->get();
foreach($logs as $l) {
    echo "  - {$l->created_at}: {$l->description}\n";
}

echo "\nDiagnostic terminé.\n";
