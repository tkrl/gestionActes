<?php
/**
 * 🧪 SCRIPT DE TEST - Configurer des données pour tester la connexion centre
 * 
 * Utilisation: Copier ce contenu dans tinker en utilisant:
 *   php artisan tinker
 * 
 * Ensuite copier-coller les commandes ci-dessous une par une
 * ou modifier pour s'adapter à votre base de données
 */

echo "=== SETUP DES DONNÉES DE TEST POUR CENTRE D'ÉTAT CIVIL ===\n\n";

// Test 1: Vérifier la connexion
echo "1️⃣ Vérifier la connexion à la base de données...\n";
// DB::connection()->getPdo();
// echo "✅ Connexion OK\n\n";

// Test 2: Créer un centre sans user associé (pour tester auto-création)
echo "2️⃣ Créer un centre TEST1 (sans user)...\n";
/*
$centre1 = App\Models\Centre::create([
    'center_code' => 'TB0001',
    'center_name' => 'Centre Test Base',
    'center_type' => 'primary',
    'status' => 'actif',
    'region' => 'Région Test',
    'departement' => 'Département Test',
    'commune' => 'Commune Test',
    'townhall_name' => 'Centre Test Base',
]);
echo "✅ Centre créé: {$centre1->center_code}\n";
echo "   ID: {$centre1->id}\n";
echo "   User ID: " . ($centre1->user_id ?: 'AUCUN - sera créé auto') . "\n\n";
*/

// Test 3: Créer un centre avec user pré-créé
echo "3️⃣ Créer un centre TEST2 (avec user pré-créé)...\n";
/*
$user2 = App\Models\User::create([
    'username' => 'TB0002',
    'password' => Hash::make('password123'),
    'role' => 'centre-etat-civil',
    'prenom' => 'Centre',
    'nom' => 'Test Pré-créé',
    'email' => 'test2@monacte.cm',
    'is_blocked' => false,
]);
echo "✅ User créé: {$user2->username} (ID: {$user2->id})\n";

$centre2 = App\Models\Centre::create([
    'center_code' => 'TB0002',
    'center_name' => 'Centre Test Pré-créé',
    'center_type' => 'primary',
    'status' => 'actif',
    'region' => 'Région Test',
    'departement' => 'Département Test',
    'commune' => 'Commune Test',
    'townhall_name' => 'Centre Test Pré-créé',
    'user_id' => $user2->id,
]);
echo "✅ Centre créé: {$centre2->center_code} (User: {$centre2->user_id})\n\n";
*/

// Test 4: Créer un centre inactif (pour tester erreur)
echo "4️⃣ Créer un centre TEST3 (INACTIF - pour tester erreur)...\n";
/*
$centre3 = App\Models\Centre::create([
    'center_code' => 'TB0003',
    'center_name' => 'Centre Test Inactif',
    'center_type' => 'primary',
    'status' => 'en_attente',  // ⚠️ INACTIF
    'region' => 'Région Test',
    'departement' => 'Département Test',
    'commune' => 'Commune Test',
    'townhall_name' => 'Centre Test Inactif',
]);
echo "✅ Centre créé: {$centre3->center_code}\n";
echo "   Status: {$centre3->status} (⚠️ Ce centre ne peut PAS être utilisé pour login)\n\n";
*/

// Test 5: Vérifier les centres créés
echo "5️⃣ Vérifier les centres créés...\n";
/*
$centres = App\Models\Centre::where('center_code', 'LIKE', 'TB%')->get();
echo "Centres trouvés: {$centres->count()}\n";
foreach ($centres as $c) {
    $userInfo = $c->user_id ? "User: {$c->user_id}" : "No User (sera créé auto)";
    echo "  - {$c->center_code}: {$c->center_name} [{$c->status}] ({$userInfo})\n";
}
echo "\n";
*/

// Test 6: Vérifier les users créés
echo "6️⃣ Vérifier les users créés...\n";
/*
$users = App\Models\User::where('username', 'LIKE', 'TB%')->get();
echo "Users trouvés: {$users->count()}\n";
foreach ($users as $u) {
    echo "  - {$u->username} (role: {$u->role}) - {$u->prenom}\n";
}
echo "\n";
*/

// Test 7: Instructions de test
echo "\n📋 INSTRUCTIONS DE TEST:\n";
echo "════════════════════════════════════════════════════════════\n\n";

echo "🔐 TEST 1: Login avec auto-création d'utilisateur\n";
echo "  1. Aller à: http://localhost:8000/centre-etat-civil/login\n";
echo "  2. Entrer:\n";
echo "     Code: TB0001\n";
echo "     Nom:  Centre Test Base\n";
echo "  3. Cliquer 'Se connecter'\n";
echo "  4. Vérifier:\n";
echo "     ✓ Redirection vers dashboard\n";
echo "     ✓ User créé automatiquement\n";
echo "     ✓ Role = 'centre-etat-civil'\n";
echo "     ✓ User lié au centre\n\n";

echo "🔐 TEST 2: Login avec user pré-créé\n";
echo "  1. Aller à: http://localhost:8000/centre-etat-civil/login\n";
echo "  2. Entrer:\n";
echo "     Code: TB0002\n";
echo "     Nom:  Centre Test Pré-créé\n";
echo "  3. Cliquer 'Se connecter'\n";
echo "  4. Vérifier:\n";
echo "     ✓ Connexion directe (pas d'auto-création)\n";
echo "     ✓ Session enregistrée\n";
echo "     ✓ Dashboard affiché\n\n";

echo "❌ TEST 3: Login centre inactif (doit échouer)\n";
echo "  1. Aller à: http://localhost:8000/centre-etat-civil/login\n";
echo "  2. Entrer:\n";
echo "     Code: TB0003\n";
echo "     Nom:  Centre Test Inactif\n";
echo "  3. Cliquer 'Se connecter'\n";
echo "  4. Vérifier:\n";
echo "     ✓ Erreur: 'Ce centre n\\'est pas encore activé'\n\n";

echo "❌ TEST 4: Login avec code inexistant\n";
echo "  1. Aller à: http://localhost:8000/centre-etat-civil/login\n";
echo "  2. Entrer:\n";
echo "     Code: XX9999\n";
echo "     Nom:  Fake Centre\n";
echo "  3. Cliquer 'Se connecter'\n";
echo "  4. Vérifier:\n";
echo "     ✓ Erreur: 'informations du centre ne correspondent pas'\n\n";

echo "════════════════════════════════════════════════════════════\n\n";

echo "📁 DONNÉES ATTENDUES APRÈS TÉLÉCHARGEMENT:\n\n";

echo "Centres:\n";
echo "  TB0001 - Centre Test Base (status: actif, no user initially)\n";
echo "  TB0002 - Centre Test Pré-créé (status: actif, user: TB0002)\n";
echo "  TB0003 - Centre Test Inactif (status: en_attente, CANNOT LOGIN)\n\n";

echo "Users:\n";
echo "  TB0002 (role: centre-etat-civil, centre: TB0002)\n";
echo "  [TB0001 créé auto lors du login]\n\n";

echo "════════════════════════════════════════════════════════════\n";
echo "\n✅ SETUP TERMINÉ - Prêt à tester!\n\n";

// Instructions pour exécuter via artisan
echo "💡 POUR EXÉCUTER CE SCRIPT:\n";
echo "   Option 1: Manuellement dans tinker\n";
echo "     $ php artisan tinker\n";
echo "     > DB::connection()->getPdo();\n";
echo "     > (copier les sections avec /* */ ci-dessus)\n\n";
echo "   Option 2: Via script PHP\n";
echo "     $ php test_setup_centre.php\n\n";
