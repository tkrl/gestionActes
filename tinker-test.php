$email = 'test-' . time() . '@test.cm';
$phone = '237' . rand(600000000, 699999999);

$user = User::create([
    'prenom' => 'Centre',
    'nom' => 'Test Registration 2026',
    'email' => $email,
    'phone' => $phone,
    'password' => Hash::make('password123'),
    'role' => 'sante',
]);

echo "Utilisateur créé: {$user->id}\n";

$centre = \App\Models\CentreSante::create([
    'nom' => 'Test Registration 2026',
    'type' => 'hopital_general',
    'code_agrement' => 'TEST-' . time(),
    'directeur' => 'Dr Test',
    'region' => 'Centre',
    'departement' => 'Yaoundé',
    'ville' => 'Yaoundé',
    'commune' => 'Test',
    'quartier' => 'Test',
    'email' => $email,
    'telephone' => $phone,
    'status' => 'actif',
    'user_id' => $user->id,
]);

echo "Centre créé: {$centre->id}\n";
echo "Total utilisateurs: " . User::count() . "\n";
echo "Total centres: " . \App\Models\CentreSante::count() . "\n";
