<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== TEST CONNEXION CENTRE ETAT CIVIL ===\n\n";

// 1. Vérifier les centres
$centres = \App\Models\Centre::with('user')->limit(5)->get();
echo "1. Centres enregistrés: " . $centres->count() . "\n";
foreach ($centres as $c) {
    echo "   - Code: {$c->center_code}, Nom: {$c->center_name}\n";
    echo "     Statut: {$c->status}, User ID: {$c->user_id}\n";
    if ($c->user) {
        echo "     User Email: {$c->user->email}, Bloqué: " . ($c->user->is_blocked ? 'OUI' : 'NON') . "\n";
    }
}

echo "\n2. Utilisateurs centre-etat-civil:\n";
$users = \App\Models\User::where('role', 'centre-etat-civil')->limit(5)->get();
echo "   Trouvés: " . $users->count() . "\n";
foreach ($users as $u) {
    echo "   - ID: {$u->id}, Email: {$u->email}, Bloqué: " . ($u->is_blocked ? 'OUI' : 'NON') . "\n";
}

echo "\n3. Structure de la table centres:\n";
$columns = \DB::connection()->getSchemaBuilder()->getColumnListing('centres');
echo "   Colonnes: " . implode(', ', $columns) . "\n";

echo "\n4. Test de logique de matching:\n";
if ($centres->count() > 0) {
    $centre = $centres->first();
    $testNom = $centre->center_name ?? 'TEST';
    $testComm = $centre->commune ?? 'TEST';

    // Normalisation
    $normalize = function ($s) {
        if ($s === null) return '';
        $s = trim((string)$s);
        $s = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s) ?: $s;
        $s = mb_strtolower($s);
        $s = preg_replace('/[^a-z0-9]+/u', '', $s);
        return $s;
    };

    echo "   Centre: {$centre->center_code}\n";
    echo "   Nom original: '$testNom' => normalisé: '" . $normalize($testNom) . "'\n";
    echo "   Commune: '$testComm' => normalisé: '" . $normalize($testComm) . "'\n";
}

echo "\n=== FIN TEST ===\n";
