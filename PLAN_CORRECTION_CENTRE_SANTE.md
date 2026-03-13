# 🔧 PLAN DE CORRECTION - Centre de Santé Auth

## 📋 RÉSUMÉ DES CORRECTIONS À APPLIQUER

**Durée estimée:** 30 minutes  
**Complexité:** Moyen  
**Impact:** Critique (déblocage du système)

---

## ✅ CORRECTION 1: FormRequest (Synchronisation)

**Fichier:** `app/Http/Requests/CentreSanteRegisterRequest.php`

### Avant (❌ INCORRECT):
```php
public function rules()
{
    return [
        'nom_centre' => 'required|string|min:3',      // ← Vue envoie 'nom'!
        'region' => 'required|string',
        'commune' => 'required|string',                // ← Vue envoie rien
        'departement' => 'required|string',            // ← Vue envoie rien
        'quartier' => 'required|string',
        'phone' => 'required|string|unique:users,phone',
        'password' => 'required|string|min:6|confirmed', // ← 6 au lieu de 8
    ];
}
```

### Après (✓ CORRECT):
```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CentreSanteRegisterRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            // Identification
            'nom' => 'required|string|min:3|max:255',
            'type' => 'required|in:hopital_general,clinique,cms,maternite',
            'code_agrement' => 'required|string|min:3|unique:centre_santes,code_agrement',
            
            // Localisation
            'region' => 'required|string',
            'ville' => 'required|string|min:2',
            'quartier' => 'nullable|string|max:255',
            
            // Responsable
            'directeur' => 'required|string|min:3|max:255',
            'email' => 'required|email|unique:centre_santes,email',
            'telephone' => 'required|string|unique:centre_santes,telephone',
            
            // Authentification
            'password' => 'required|string|min:8|confirmed',
        ];
    }

    public function messages()
    {
        return [
            'nom.required' => 'Le nom de l\'établissement est obligatoire.',
            'type.required' => 'Le type d\'établissement est obligatoire.',
            'code_agrement.unique' => 'Ce code d\'agrément existe déjà.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'telephone.unique' => 'Ce téléphone est déjà utilisé.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
        ];
    }
}
```

---

## ✅ CORRECTION 2: Model CentreSante (Complète)

**Fichier:** `app/Models/CentreSante.php`

### Avant (⚠️ INCOMPLÈTE):
```php
class CentreSante extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'type',
        'adresse',
        'telephone',
        'email',
        'region',
        'ville',
        'status',
        'user_id',
    ];
}
```

### Après (✓ COMPLÈTE):
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CentreSante extends Model
{
    use HasFactory;

    protected $table = 'centre_santes';

    protected $fillable = [
        'nom',
        'type',
        'code_agrement',
        'directeur',
        'region',
        'ville',
        'quartier',
        'email',
        'telephone',
        'status',
        'user_id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relation avec l'utilisateur
    public function responsable()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Scopes útiles
    public function scopeActif($query)
    {
        return $query->where('status', 'actif');
    }

    public function scopeParRegion($query, $region)
    {
        return $query->where('region', $region);
    }

    public function scopeParType($query, $type)
    {
        return $query->where('type', $type);
    }
}
```

---

## ✅ CORRECTION 3: Controller (Utiliser CentreSante)

**Fichier:** `app/Http/Controllers/CentreSanteAuthController.php`

### Avant (❌ UTILISE USER AU LIEU DE CENTRE_SANTE):
```php
public function login(CentreSanteLoginRequest $request)
{
    $data = $request->validated();

    $user = User::where('prenom', $data['nom_centre'])
        ->where('phone', $data['phone'])
        ->where('role', 'sante')
        ->first();

    // ... reste du code
}

public function register(CentreSanteRegisterRequest $request)
{
    $v = $request->validated();

    $user = User::create([
        'prenom' => $v['nom_centre'],
        'nom' => 'Centre Santé',
        'email' => ($v['phone'] ?? time()) . '@centre-sante.local',  // ← Email généré!
        'phone' => $v['phone'],
        'password' => Hash::make($v['password']),
        'role' => 'sante',
    ]);

    Auth::login($user);
    return redirect()->route('centre-sante.dashboard');
}
```

### Après (✓ UTILISE CENTRE_SANTE):
```php
<?php

namespace App\Http\Controllers;

use App\Http\Requests\CentreSanteLoginRequest;
use App\Http\Requests\CentreSanteRegisterRequest;
use App\Models\CentreSante;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class CentreSanteAuthController extends Controller
{
    // 1. Afficher le formulaire de connexion
    public function showLogin()
    {
        return view('auth.centre-sante-login');
    }

    // 2. Traiter la connexion
    public function login(CentreSanteLoginRequest $request)
    {
        $data = $request->validated();

        // Chercher le centre par email/phone
        $centreSante = CentreSante::where('email', $data['email'])
            ->orWhere('telephone', $data['telephone'])
            ->first();

        if (!$centreSante) {
            return back()->withErrors([
                'email' => 'Centre de santé introuvable.'
            ])->withInput();
        }

        // Vérifier le mot de passe via l'utilisateur associé
        $user = $centreSante->responsable;

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return back()->withErrors([
                'password' => 'Identifiants invalides.'
            ])->withInput();
        }

        if ($user->is_blocked) {
            return back()->withErrors([
                'email' => 'Ce compte a été bloqué.'
            ])->withInput();
        }

        Auth::login($user);
        return redirect()->route('centre-sante.dashboard')
            ->with('success', 'Connexion réussie.');
    }

    // 3. Afficher le formulaire d'inscription
    public function showRegister()
    {
        return view('auth.centre-sante-register');
    }

    // 4. Traiter l'inscription
    public function register(CentreSanteRegisterRequest $request)
    {
        $v = $request->validated();

        try {
            // Créer le centre de santé
            $centreSante = CentreSante::create([
                'nom' => $v['nom'],
                'type' => $v['type'],
                'code_agrement' => $v['code_agrement'],
                'directeur' => $v['directeur'],
                'region' => $v['region'],
                'ville' => $v['ville'],
                'quartier' => $v['quartier'] ?? null,
                'email' => $v['email'],
                'telephone' => $v['telephone'],
                'status' => 'actif',
            ]);

            // Créer l'utilisateur associé
            $user = User::create([
                'prenom' => $v['nom'],
                'nom' => 'Centre Santé',
                'email' => $v['email'],
                'phone' => $v['telephone'],
                'password' => Hash::make($v['password']),
                'role' => 'sante',
            ]);

            // Lier le centre à l'utilisateur
            $centreSante->update(['user_id' => $user->id]);

            // Connecter l'utilisateur
            Auth::login($user);

            return redirect()->route('centre-sante.dashboard')
                ->with('success', 'Inscription réussie! Vous êtes connecté.');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Erreur lors de l\'inscription: ' . $e->getMessage());
        }
    }

    // 5. Afficher le tableau de bord
    public function dashboard()
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'sante') {
            return redirect()->route('centre-sante.login')
                ->with('error', 'Accès non autorisé.');
        }

        $centre = CentreSante::where('user_id', $user->id)->first();

        return view('dashboard.dashboard-sante', [
            'user' => $user,
            'centre' => $centre,
        ]);
    }

    // 6. Déconnexion
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('centre-sante.login')
            ->with('success', 'Déconnexion réussie.');
    }
}
```

---

## ✅ CORRECTION 4: FormRequest de Connexion

**Fichier:** `app/Http/Requests/CentreSanteLoginRequest.php`

### Avant (❌ INCORRECT):
```php
public function rules()
{
    return [
        'nom_centre' => 'required|string',
        'phone' => 'required|string',
        'password' => 'required|string',
    ];
}
```

### Après (✓ CORRECT):
```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CentreSanteLoginRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'email' => 'required|email',        // Ou 'telephone' selon le formulaire
            'password' => 'required|string|min:8',
        ];
    }

    public function messages()
    {
        return [
            'email.required' => 'L\'email est obligatoire.',
            'email.email' => 'Veuillez entrer un email valide.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
        ];
    }
}
```

---

## ✅ CORRECTION 5: Migration (Ajouter les colonnes manquantes)

**Fichier:** `database/migrations/2026_01_XX_XXXXXX_update_centre_santes_table.php` (NOUVELLE)

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('centre_santes', function (Blueprint $table) {
            // Ajouter les colonnes manquantes
            if (!Schema::hasColumn('centre_santes', 'code_agrement')) {
                $table->string('code_agrement')->unique()->after('type');
            }

            if (!Schema::hasColumn('centre_santes', 'directeur')) {
                $table->string('directeur')->after('code_agrement');
            }

            if (!Schema::hasColumn('centre_santes', 'quartier')) {
                $table->string('quartier')->nullable()->after('ville');
            }

            // Mettre à jour les colonnes existantes
            if (Schema::hasColumn('centre_santes', 'email')) {
                $table->string('email')->unique()->change();
            }

            if (Schema::hasColumn('centre_santes', 'telephone')) {
                $table->string('telephone')->unique()->change();
            }

            // Renommer 'adresse' en 'quartier' si nécessaire
            if (Schema::hasColumn('centre_santes', 'adresse') && !Schema::hasColumn('centre_santes', 'quartier')) {
                $table->renameColumn('adresse', 'quartier');
            }
        });
    }

    public function down(): void
    {
        Schema::table('centre_santes', function (Blueprint $table) {
            //
        });
    }
};
```

**Commande à exécuter:**
```bash
php artisan make:migration update_centre_santes_table
# Puis copier le code ci-dessus dans le fichier généré
php artisan migrate
```

---

## ✅ CORRECTION 6: Blade Vue - Corriger les noms

**Fichier:** `resources/views/auth/centre-sante-register.blade.php`

Vérifier les noms d'attributs dans le formulaire:

```html
<!-- ✓ OK - Correspond à FormRequest -->
<input type="text" name="nom" ... />
<select name="type" ... />
<input type="text" name="code_agrement" ... />
<select name="region" ... />
<input type="text" name="ville" ... />
<input type="text" name="quartier" ... />

<!-- ✓ OK - Correspond à FormRequest -->
<input type="text" name="directeur" ... />
<input type="email" name="email" ... />
<input type="tel" name="telephone" ... />

<!-- ✓ OK - Correspond à FormRequest -->
<input type="password" name="password" ... />
<input type="password" name="password_confirmation" ... />
```

---

## ✅ CORRECTION 7: Routes (Ajouter Guard)

**Fichier:** `routes/web.php`

### Avant (❌ MANQUE LE GUARD):
```php
Route::middleware('auth')->group(function () {
    Route::get('dashboard', ...);
    Route::post('logout', ...);
});
```

### Après (✓ AVEC GUARD SPÉCIFIQUE):
```php
Route::middleware('auth:web')->group(function () {  // ← Explicite 'web'
    Route::get('dashboard', [CentreSanteAuthController::class, 'dashboard'])->name('centre-sante.dashboard');
    Route::post('logout', [CentreSanteAuthController::class, 'logout'])->name('centre-sante.logout');
});
```

---

## 📋 CHECKLIST DE CORRECTION

### Phase 1: Mise à jour des fichiers (10 min)
- [ ] Mettre à jour `CentreSanteRegisterRequest.php` avec les nouvelles règles
- [ ] Mettre à jour `CentreSanteLoginRequest.php`
- [ ] Mettre à jour `app/Models/CentreSante.php` avec tous les champs
- [ ] Mettre à jour `CentreSanteAuthController.php` pour utiliser CentreSante
- [ ] Vérifier les noms d'input dans la Vue Blade

### Phase 2: Migration (5 min)
- [ ] Créer la migration: `php artisan make:migration update_centre_santes_table`
- [ ] Copier le code de migration ci-dessus
- [ ] Exécuter: `php artisan migrate`

### Phase 3: Tests (10 min)
- [ ] Tester l'inscription avec tous les champs
- [ ] Vérifier les données dans `centre_santes`
- [ ] Vérifier les données dans `users` (role='sante')
- [ ] Tester la connexion
- [ ] Tester le dashboard
- [ ] Tester la déconnexion

### Phase 4: Validation (5 min)
- [ ] Vérifier l'unicité du code_agrement
- [ ] Vérifier l'unicité de l'email
- [ ] Vérifier l'unicité du téléphone
- [ ] Tester les messages d'erreur

---

## 🧪 TESTS À EXÉCUTER

```bash
# 1. Vérifier la structure
php artisan migrate:status

# 2. Tester l'inscription
php artisan tinker

# 3. Créer un centre manuellement
$centre = CentreSante::create([
    'nom' => 'Test Hospital',
    'type' => 'hopital_general',
    'code_agrement' => 'TEST001',
    'directeur' => 'Dr. Test',
    'region' => 'Centre',
    'ville' => 'Yaoundé',
    'email' => 'test@hospital.cm',
    'telephone' => '237600000000',
    'status' => 'actif',
]);

# 4. Vérifier
$centre = CentreSante::first();
$centre->all();
```

---

## 🎯 RÉSULTAT FINAL

**Après les corrections:**

✓ Le formulaire envoie les bons champs  
✓ La FormRequest valide correctement  
✓ Le Controller crée dans `centre_santes`  
✓ Les données sont sauvegardées correctement  
✓ La connexion fonctionne  
✓ Le système est cohérent

---

## ⏱️ TEMPS ESTIMÉ

| Tâche | Durée |
|-------|-------|
| Mettre à jour les fichiers | 10 min |
| Créer et exécuter la migration | 5 min |
| Tester | 10 min |
| **TOTAL** | **25 min** |

---

**Êtes-vous prêt? Voulez-vous que j'applique ces corrections?**
