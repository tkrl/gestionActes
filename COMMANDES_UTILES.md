# 🛠️ COMMANDES UTILES - CentreManagementController

## 🚀 Commandes Essentielles

### Lister les routes
```bash
php artisan route:list | grep centres
```

### Vérifier le contrôleur
```bash
php artisan tinker
> new App\Http\Controllers\CentreManagementController()
```

---

## 🧪 TESTS

### Exécuter tous les tests
```bash
php artisan test tests/Feature/CentreManagementTest.php
```

### Test spécifique
```bash
php artisan test tests/Feature/CentreManagementTest.php --filter=test_create_primary_centre_successfully
```

### Tests avec verbosité
```bash
php artisan test tests/Feature/CentreManagementTest.php -v
```

### Voir la couverture de code
```bash
php artisan test tests/Feature/CentreManagementTest.php --coverage
```

---

## 💾 DONNÉES DE TEST

### Créer un centre via Tinker
```bash
php artisan tinker

# Créer un centre primaire
$centre = App\Models\Centre::create([
    'center_code' => 'YD3001',
    'center_type' => 'primary',
    'username' => 'AG202501',
    'password' => Hash::make('SecurePass123'),
    'agent_role' => 'director',
    'townhall_name' => 'Mairie de Yaoundé 3ème',
    'municipality' => 'Yaoundé 3',
    'city' => 'Yaoundé',
    'region' => 'Centre',
    'approval_number' => 'AGR-2024-YD',
    'status' => 'actif'
]);

$centre;

# Créer un centre secondaire
$secondary = App\Models\Centre::create([
    'center_code' => 'YD3002',
    'center_type' => 'secondary',
    'username' => 'AG202502',
    'password' => Hash::make('SecurePass456'),
    'agent_role' => 'officer',
    'office_name' => 'Bureau État Civil Nlongkak',
    'neighborhood' => 'Nlongkak',
    'region' => 'Centre',
    'primary_center_id' => $centre->id,
    'status' => 'actif'
]);

$secondary;

# Vérifier les relations
$centre->secondaryCentres;
$secondary->primaryCenter;

# Vérifier les logs
App\Models\LogActivity::latest()->first();
```

---

## 🔍 REQUÊTES D'INSPECTION

### Voir tous les centres
```bash
php artisan tinker
> App\Models\Centre::all();
```

### Voir un centre spécifique
```bash
> App\Models\Centre::where('center_code', 'YD3001')->first();
```

### Compter les centres par type
```bash
> App\Models\Centre::groupBy('center_type')->selectRaw('center_type, count(*) as count')->get();
```

### Voir les centres par statut
```bash
> App\Models\Centre::groupBy('status')->selectRaw('status, count(*) as count')->get();
```

### Voir les logs d'activité
```bash
> App\Models\LogActivity::where('action', 'creation_centre')->latest()->get();
```

---

## 🗑️ NETTOYER LES DONNÉES

### Réinitialiser les migrations
```bash
# ⚠️ ATTENTION: Cela supprime TOUTES les données!
php artisan migrate:fresh
```

### Réinitialiser et seed
```bash
php artisan migrate:fresh --seed
```

### Supprimer tous les centres
```bash
php artisan tinker
> App\Models\Centre::truncate();
```

### Supprimer les logs
```bash
> App\Models\LogActivity::where('action', 'like', '%centre%')->delete();
```

---

## 📊 STATISTIQUES

### Via Tinker
```bash
php artisan tinker

# Total des centres
> App\Models\Centre::count();

# Centres primaires
> App\Models\Centre::where('center_type', 'primary')->count();

# Centres secondaires
> App\Models\Centre::where('center_type', 'secondary')->count();

# Centres actifs
> App\Models\Centre::where('status', 'actif')->count();

# Centres bloqués
> App\Models\Centre::where('status', 'bloque')->count();

# Centres par région
> App\Models\Centre::groupBy('region')->selectRaw('region, count(*) as count')->get();

# Centres créés aujourd'hui
> App\Models\Centre::whereDate('created_at', today())->count();

# Centres créés ce mois
> App\Models\Centre::whereMonth('created_at', now()->month)->count();
```

---

## 🐛 DÉBOGUER

### Activer les logs détaillés
```bash
# Dans .env
LOG_LEVEL=debug
```

### Lire les logs
```bash
php artisan logs

# Ou directement
tail -f storage/logs/laravel.log
```

### Voir les requêtes SQL
```bash
php artisan tinker
> DB::listen(function($query) { var_dump($query->sql, $query->bindings); });
> App\Models\Centre::all();
```

---

## 🔐 GÉRER LES UTILISATEURS ADMIN

### Créer un utilisateur admin pour tester
```bash
php artisan tinker

> App\Models\User::create([
    'name' => 'Admin Test',
    'email' => 'admin@test.com',
    'password' => Hash::make('AdminPass123'),
    'role' => 'admin',
    'email_verified_at' => now()
]);
```

### Vérifier les utilisateurs
```bash
> App\Models\User::where('role', 'admin')->get();
```

---

## 🔄 MAINTENANCE

### Vider le cache
```bash
php artisan cache:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Optimiser
```bash
php artisan optimize
```

### Régénérer le cache d'autoload
```bash
composer dump-autoload
```

---

## 📝 COMMANDES PERSONNALISÉES

### Créer une commande pour remplir les centres de test
```bash
php artisan make:command CreateTestCentres
```

### Contenu (app/Console/Commands/CreateTestCentres.php)
```php
<?php

namespace App\Console\Commands;

use App\Models\Centre;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateTestCentres extends Command
{
    protected $signature = 'centre:create-test';
    protected $description = 'Créer des centres de test';

    public function handle()
    {
        // Créer 5 centres primaires
        for ($i = 1; $i <= 5; $i++) {
            Centre::create([
                'center_code' => 'TEST' . $i . '001',
                'center_type' => 'primary',
                'username' => 'AGENT' . $i . '001',
                'password' => Hash::make('Password123'),
                'agent_role' => 'director',
                'townhall_name' => "Mairie Test $i",
                'municipality' => "Ville Test $i",
                'city' => "Ville Test $i",
                'region' => ['Centre', 'Littoral', 'Ouest', 'Nord', 'Est'][$i - 1],
                'approval_number' => "AGR-TEST-$i",
                'status' => 'actif'
            ]);
        }

        // Créer 10 centres secondaires
        $primary = Centre::where('center_type', 'primary')->first();
        for ($i = 1; $i <= 10; $i++) {
            Centre::create([
                'center_code' => 'TEST0' . $i . '002',
                'center_type' => 'secondary',
                'username' => 'AGENT0' . $i . '002',
                'password' => Hash::make('Password123'),
                'agent_role' => 'officer',
                'office_name' => "Antenne Test $i",
                'neighborhood' => "Quartier Test $i",
                'primary_center_id' => $primary->id,
                'region' => 'Centre',
                'status' => 'actif'
            ]);
        }

        $this->info('15 centres de test créés avec succès!');
    }
}
```

### Utiliser
```bash
php artisan centre:create-test
```

---

## 🌐 TESTER LES API VIA CURL

### Lister les centres
```bash
curl -H "Authorization: Bearer YOUR_TOKEN" \
     http://localhost:8000/admin/centres/api/list
```

### Créer un centre
```bash
curl -X POST http://localhost:8000/admin/centres/register \
     -H "Content-Type: application/x-www-form-urlencoded" \
     -H "X-CSRF-TOKEN: YOUR_TOKEN" \
     -d "code=YD3001&nom=Test&type=primary&region=Centre&username=AG202501&password=SecurePass123&agent_role=director&townhall_name=Mairie&municipality=Ville&city=Ville&approval_number=AGR123"
```

### Vérifier la disponibilité du code
```bash
curl -X POST http://localhost:8000/admin/centres/api/check-code \
     -H "Content-Type: application/json" \
     -H "X-CSRF-TOKEN: YOUR_TOKEN" \
     -d '{"code":"YD3001"}'
```

---

## 📱 TESTER AVEC POSTMAN

### 1. Créer une collection "Centre Management"

### 2. Ajouter les requêtes

**GET - Lister les centres**
```
GET http://localhost:8000/admin/centres/api/list?type=primary&status=actif
```

**POST - Vérifier code**
```
POST http://localhost:8000/admin/centres/api/check-code
Body (JSON): {"code":"YD3001"}
```

**PUT - Modifier centre**
```
PUT http://localhost:8000/admin/centres/api/1
Body (JSON): {"status":"maintenance","region":"Littoral"}
```

**DELETE - Supprimer centre**
```
DELETE http://localhost:8000/admin/centres/api/1
```

**POST - Changer statut**
```
POST http://localhost:8000/admin/centres/api/1/status
Body (JSON): {"status":"bloque","reason":"Test"}
```

---

## 🔍 DIAGNOSTIQUER LES PROBLÈMES

### Vérifier les permissions
```bash
php artisan tinker
> Auth::user()->role;  // doit retourner 'admin'
```

### Vérifier les migrations
```bash
php artisan migrate:status
```

### Vérifier les routes
```bash
php artisan route:list --path=/admin/centres
```

### Tester l'enregistrement des logs
```bash
php artisan tinker
> App\Models\LogActivity::latest()->first();
```

---

## 🎯 QUICK CHECKLIST

- [ ] Routes visibles: `php artisan route:list | grep centres`
- [ ] Tests verts: `php artisan test`
- [ ] Contrôleur accessible: `php artisan tinker` → `new App\Http\Controllers\CentreManagementController()`
- [ ] Données créées: `php artisan tinker` → `App\Models\Centre::count();`
- [ ] Formulaire accessible: `/admin/centres/register`
- [ ] API fonctionnelle: `/admin/centres/api/list`

---

**Référence rapide:** Gardez cet fichier à côté de vous lors du développement! 📋
