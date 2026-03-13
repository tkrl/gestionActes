# 📋 GUIDE COMPLET - Système d'Authentification Centre de Santé

## ✅ SYSTÈME FONCTIONNEL - Livraison Complète

### 🎯 Composants Livrés

#### 1. **Backend (PHP/Laravel)**

##### Controller - `app/Http/Controllers/CentreSanteAuthController.php`
- ✅ `showLogin()` - Affiche le formulaire de connexion
- ✅ `login()` - Traite la connexion avec validation complète
- ✅ `showRegister()` - Affiche le formulaire d'inscription  
- ✅ `register()` - Traite l'inscription avec création du centre
- ✅ `dashboard()` - Affiche le tableau de bord protégé
- ✅ `logout()` - Déconnexion sécurisée
- ✅ `checkCodeAvailability()` - Vérification AJAX du code d'agrément
- ✅ `checkEmailAvailability()` - Vérification AJAX de l'email
- ✅ `checkPhoneAvailability()` - Vérification AJAX du téléphone

**Fonctionnalités:**
- Logging complet de chaque action
- Gestion des erreurs robuste
- Vérification du compte bloqué
- Relation Centre ↔ Utilisateur
- CSRF protection automatique

##### FormRequests
1. **CentreSanteRegisterRequest.php**
   - 10+ règles de validation complètes
   - Messages d'erreur en français
   - Format téléphone Camerounais (+237/237/06/02 + 8 chiffres)
   - Unicité: code_agrement, email, téléphone
   - Confirmation de mot de passe

2. **CentreSanteLoginRequest.php**
   - Validation email
   - Validation mot de passe (min 8 chars)
   - Option "Se souvenir de moi"

##### Model - `app/Models/CentreSante.php`
```php
Champs fillable:
- nom
- type (hopital_general, clinique, cms, maternite)
- code_agrement (unique)
- directeur
- region
- ville
- quartier
- email (unique)
- telephone (unique)
- status (actif, inactif)
- user_id (relation avec User)

Scopes disponibles:
- ->actif()          // Centres actifs
- ->inactif()        // Centres inactifs
- ->parRegion($r)    // Filter par région
- ->parType($t)      // Filter par type
- ->parVille($v)     // Filter par ville
- ->recherche($t)    // Recherche par nom/code/directeur

Accessors:
- nom_complet        // nom (type)
- statut_lisible     // "Actif" au lieu de "actif"
- type_lisible       // "Hôpital Général" au lieu de "hopital_general"
```

##### Middleware - `app/Http/Middleware/AuthenticateSante.php`
- Vérifie authentification
- Vérifie role = 'sante'
- Redirect vers login si non autorisé

#### 2. **Frontend (JavaScript)**

##### `resources/js/centre-sante-login.js` (Complet)
- ✅ Validation en temps réel des champs
- ✅ Toggle visibilité mot de passe avec animation
- ✅ "Se souvenir de moi" avec localStorage
- ✅ Gestion des toasts de notification
- ✅ Validation email côté client
- ✅ Messages d'erreur dynamiques
- ✅ Loading state du bouton
- ✅ Animations d'apparition
- ✅ Effets de focus sur inputs
- ✅ Gestion des messages backend

**Fonctions exportées:**
```javascript
window.CentreSanteLogin.validateEmail(email)
window.CentreSanteLogin.isValidEmail(email)
window.CentreSanteLogin.showFieldError(fieldName, message)
window.CentreSanteLogin.clearFieldError(input)
window.CentreSanteLogin.showNotification(message, type)
window.CentreSanteLogin.setLoadingState(isLoading)
```

#### 3. **Database**

##### Migration - `database/migrations/2026_01_15_update_centre_santes_table.php`
```sql
- id (PK)
- nom (string, 255)
- type (enum: hopital_general, clinique, cms, maternite)
- code_agrement (string, unique)
- directeur (string, 255)
- region (string, 255)
- ville (string, 255)
- quartier (string, 255, nullable)
- email (string, unique)
- telephone (string, unique)
- status (enum: actif, inactif, default: actif)
- user_id (FK→users, nullable)
- timestamps

Indexes:
- region, ville, type, status pour performances
```

#### 4. **Routes** - `routes/web.php`
```php
// Routes publiques
GET    /centre-sante/login              → showLogin
POST   /centre-sante/login              → login
GET    /centre-sante/register           → showRegister
POST   /centre-sante/register           → register

// Routes protégées (auth + auth.sante)
GET    /centre-sante/dashboard          → dashboard
POST   /centre-sante/logout             → logout

// API (sans auth)
POST   /centre-sante/api/check-code     → checkCodeAvailability
POST   /centre-sante/api/check-email    → checkEmailAvailability
POST   /centre-sante/api/check-phone    → checkPhoneAvailability
```

---

## 🚀 INSTALLATION & DÉMARRAGE

### Étape 1: Exécuter la migration
```bash
php artisan migrate
```

### Étape 2: Compiler les assets
```bash
npm run build
# ou pour le développement:
npm run dev
```

### Étape 3: Vérifier les routes
```bash
php artisan route:list | grep centre-sante
```

Vous devriez voir:
```
GET|HEAD   /centre-sante/login              centre-sante.login
POST       /centre-sante/login              centre-sante.login.attempt
GET|HEAD   /centre-sante/register           centre-sante.register
POST       /centre-sante/register           centre-sante.register.store
GET|HEAD   /centre-sante/dashboard          centre-sante.dashboard
POST       /centre-sante/logout             centre-sante.logout
POST       /centre-sante/api/check-code     centre-sante.api.check-code
POST       /centre-sante/api/check-email    centre-sante.api.check-email
POST       /centre-sante/api/check-phone    centre-sante.api.check-phone
```

---

## 🧪 TESTS

### Test 1: Inscription
```bash
php artisan tinker

# Vérifier qu'on peut accéder à la page
$response = app(Illuminate\Testing\TestResponse::class);

# Créer manuellement
$centre = CentreSante::create([
    'nom' => 'Test Hospital',
    'type' => 'hopital_general',
    'code_agrement' => 'TEST001',
    'directeur' => 'Dr. Test',
    'region' => 'Centre',
    'ville' => 'Yaoundé',
    'email' => 'test@hospital.cm',
    'telephone' => '+237600000000',
    'status' => 'actif',
]);

$user = User::create([
    'prenom' => 'Test Hospital',
    'nom' => 'Centre Santé',
    'email' => 'test@hospital.cm',
    'phone' => '+237600000000',
    'password' => Hash::make('SecurePass123'),
    'role' => 'sante',
]);

$centre->update(['user_id' => $user->id]);
```

### Test 2: Connexion (depuis le navigateur)
1. Aller à: `http://localhost:8000/centre-sante/login`
2. Entrer:
   - Email: `test@hospital.cm`
   - Mot de passe: `SecurePass123`
3. Cliquer "Se connecter"
4. Vous devriez être redirigé vers `/centre-sante/dashboard`

### Test 3: Validation des champs
1. Laisser l'email vide → Erreur "L'email est obligatoire"
2. Entrer un email invalide → Erreur "Format email invalide"
3. Entrer un mot de passe < 8 chars → Erreur "Minimum 8 caractères"

### Test 4: "Se souvenir de moi"
1. Cocher la case
2. Recharger la page
3. La case reste cochée (localStorage)

### Test 5: Toggle mot de passe
1. Cliquer l'icône eye/eye-slash
2. Le mot de passe devient visible/invisible
3. Icône change

---

## 📊 FLUX DE DONNÉES

```
┌─ INSCRIPTION ─┐
│               │
1. User remplit centre-sante-register.blade.php
                ↓
2. POST /centre-sante/register
                ↓
3. CentreSanteRegisterRequest valide
                ↓
4. CentreSanteAuthController::register() crée:
   - Centre dans centre_santes
   - User dans users (role='sante')
   - Relation user_id
                ↓
5. Auth::login($user)
                ↓
6. Redirect /centre-sante/dashboard
                ↓
7. dashboard() retourne vue avec $centre et $user

┌─ CONNEXION ─┐
│              │
1. User remplit centre-sante-login.blade.php
                ↓
2. POST /centre-sante/login
                ↓
3. CentreSanteLoginRequest valide
                ↓
4. CentreSanteAuthController::login():
   - Cherche CentreSante par email
   - Récupère responsable()->first()
   - Vérifie Hash::check(password)
   - Vérifie !is_blocked
                ↓
5. Auth::login($user, remember)
                ↓
6. Redirect /centre-sante/dashboard
                ↓
7. Middleware auth.sante autorise l'accès
                ↓
8. dashboard() affiche info centre
```

---

## 🔒 SÉCURITÉ

### Implémenté:
✅ **Password Hashing**
- Hash::make() / Hash::check() (bcrypt)

✅ **CSRF Protection**
- @csrf dans tous les formulaires
- X-CSRF-TOKEN dans les headers

✅ **Validation Stricte**
- Server-side FormRequests obligatoire
- Client-side pour UX

✅ **Authentification**
- Vérification role = 'sante'
- Middleware AuthenticateSante

✅ **Autorisation**
- Dashboard protégé par middleware
- Vérification user_id ↔ centre_id

✅ **Logging**
- Tentatives de connexion
- Erreurs
- Actions réussies

✅ **Compte Bloqué**
- Vérification is_blocked
- Message spécifique

✅ **Email/Phone Uniqueness**
- Index unique en DB
- Validation FormRequest

---

## 📱 DONNÉES DE TEST

### Centre de Santé Test
```php
Nom: Hôpital Central Yaoundé
Type: hopital_general
Code Agrément: HCY2025001
Directeur: Dr. Jean Dupont
Région: Centre
Ville: Yaoundé
Quartier: Bastos
Email: hcy@hospital.cm
Téléphone: +237600000001
Mot de passe: SecurePass123
Status: actif
```

---

## 🐛 DEBUGGING

### Activer le mode debug
```php
// .env
APP_DEBUG=true
APP_LOG_LEVEL=debug
```

### Voir les logs
```bash
tail -f storage/logs/laravel.log
```

### Vérifier les données
```bash
php artisan tinker

# Voir tous les centres
CentreSante::all();

# Voir les utilisateurs sante
User::where('role', 'sante')->get();

# Vérifier les relations
$centre = CentreSante::first();
$centre->responsable; // ← User associé
```

---

## ✨ FEATURES AVANCÉES

### 1. Vérification Email/Code/Phone en Temps Réel (AJAX)
```javascript
fetch('/centre-sante/api/check-code', {
    method: 'POST',
    headers: { 'X-CSRF-TOKEN': getCsrfToken() },
    body: JSON.stringify({ code: 'TEST001' })
})
.then(r => r.json())
.then(data => console.log(data.available)); // true/false
```

### 2. Logging Complet
```php
Log::info("Connexion réussie - Centre de santé", [
    'centre_id' => 123,
    'centre_name' => 'Hôpital Central',
    'ip' => '192.168.1.1'
]);
```

### 3. Remember Me
```php
Auth::login($user, $request->boolean('remember'));
// Token stocké en cookie, valide 1 année par défaut
```

### 4. Scopes Élégants
```php
CentreSante::actif()
    ->parRegion('Centre')
    ->parType('hopital_general')
    ->recherche('Yaoundé')
    ->get();
```

---

## 🎨 INTÉGRATION BLADE

### Afficher l'utilisateur actuel
```blade
{{ Auth::user()->prenom }}  <!-- Nom du centre -->
{{ Auth::user()->email }}    <!-- Email -->
{{ Auth::user()->phone }}    <!-- Téléphone -->
```

### Vérifier le rôle
```blade
@if(Auth::user()->role === 'sante')
    <!-- Contenu pour centre de santé -->
@endif
```

### Afficher les infos du centre
```blade
@php
    $centre = \App\Models\CentreSante::where('user_id', Auth::id())->first();
@endphp

{{ $centre->nom }}
{{ $centre->type_lisible }}
{{ $centre->directeur }}
{{ $centre->region }} - {{ $centre->ville }}
```

---

## 🔄 FLUX COMPLET D'UTILISATION

### 1️⃣ **Nouvel établissement arrive**
- Accès à `/centre-sante/register`
- Remplit tous les champs
- Système valide en temps réel (code, email, phone)
- Soumet le formulaire
- Centre créé dans `centre_santes`
- Utilisateur créé dans `users` (role='sante')
- Connexion automatique
- Redirigé vers dashboard

### 2️⃣ **Connexion suivante**
- Accès à `/centre-sante/login`
- Entre email + mot de passe
- Système valide les identifiants
- Crée une session
- Redirigé vers dashboard

### 3️⃣ **Utilisation du dashboard**
- Page protégée par middleware `auth.sante`
- Affiche infos centre
- Affiche infos utilisateur
- Bouton déconnexion
- Utilisation de l'application

### 4️⃣ **Déconnexion**
- Click sur "Déconnexion"
- Session détruite
- Tokens régénérés
- Redirigé vers login

---

## 📞 SUPPORT

### Fichiers à consulter:
1. `ANALYSE_CENTRE_SANTE_AUTH.md` - Analyse des problèmes (historique)
2. `PLAN_CORRECTION_CENTRE_SANTE.md` - Plan de correction appliqué
3. Cette documentation

### Commandes Utiles:
```bash
# Routes
php artisan route:list | grep centre-sante

# Migrations
php artisan migrate
php artisan migrate:rollback

# Tests
php artisan test tests/Feature/CentreSanteAuthTest.php

# Tinker
php artisan tinker

# Cache clear
php artisan cache:clear
php artisan config:cache
```

---

## ✅ CHECKLIST AVANT PRODUCTION

- [ ] Migration exécutée: `php artisan migrate`
- [ ] Assets compilés: `npm run build`
- [ ] Routes vérifiées: `php artisan route:list`
- [ ] Tests passent: `php artisan test`
- [ ] Logs configurés correctement
- [ ] Email configuration ok (si notifications)
- [ ] SSL/HTTPS activé
- [ ] APP_DEBUG=false en production
- [ ] Backup DB fait
- [ ] Tests utilisateur faire

---

**Système prêt! 🚀**
