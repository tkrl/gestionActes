# 🔐 Guide Complet - Connexion Centre d'État Civil

## 📋 Résumé du Flux de Connexion

Le système de connexion pour les **Centres d'État Civil** fonctionne de la manière suivante :

### 1️⃣ **Accès à la page de login**
**URL:** `GET /centre-etat-civil/login`
- Affiche le formulaire avec deux champs obligatoires
- Contrôleur: `CenterEtatCivilAuthController@showLoginForm`

### 2️⃣ **Soumission du formulaire**
**URL:** `POST /centre-etat-civil/login`

#### Champs requis:
| Champ | Format | Exemple | Validation |
|-------|--------|---------|-----------|
| `code_centre` | 2 lettres majuscules + 4 chiffres | `YD3001` | Required, regex^[A-Z]{2}[0-9]{4}$ |
| `nom_centre` | 3-255 caractères | `Centre d'État Civil Yaoundé 3` | Required, min:3, max:255 |

#### Optionnel:
| Champ | Format | Usage | Validation |
|-------|--------|-------|-----------|
| `password` | string | Si un compte existe avec mot de passe | Utilisé seulement si fourni |

### 3️⃣ **Traitement du login** 
**Contrôleur:** `CenterEtatCivilAuthController@login`

#### Étape A: Vérification du code format
```php
// Validation
code_centre: regex^[A-Z]{2}[0-9]{4}$
nom_centre: string, min:3, max:255
```

#### Étape B: Recherche d'un utilisateur existant
```php
// Première tentative: chercher un User avec username = code_centre
$user = User::where('username', $code)
    ->whereIn('role', ['centre-etat-civil', 'officier'])
    ->first();

if ($user && !$user->is_blocked) {
    // Auto-login (pas de mot de passe requis)
    // OU redirection vers set-password si nécessaire
    // OU tentative Auth::attempt() si mot de passe fourni
}
```

#### Étape C: Recherche du Centre
```php
// Si pas de user trouvé, chercher le centre
$centre = Centre::where('center_code', $code)->first();

// Normaliser les noms et comparer avec les colonnes du centre:
// - center_name
// - townhall_name
// - nom
// - office_name

// Vérifier: $centre->status === 'actif'
```

#### Étape D: Création automatique d'utilisateur (si nécessaire)
Si le centre existe mais n'a pas d'`user_id` associé:
```php
// Générer username unique basé sur le code
$username = 'TB0001' (ou 'TB00011' si déjà utilisé, etc.)

// Mot de passe aléatoire
$plainPassword = random hex 12 characters

// Créer l'utilisateur avec RÔLE = 'centre-etat-civil' ✅ (CORRIGÉ)
User::create([
    'username' => $username,
    'password' => Hash::make($plainPassword),
    'role' => 'centre-etat-civil',  // ⭐ IMPORTANT
    'prenom' => $centre->center_name,
    'nom' => '',
    'email' => $centre->email,
    'is_blocked' => false,
])
```

#### Étape E: Authentification
```php
// Une fois l'utilisateur obtenu/créé:
Auth::login($user);
$request->session()->regenerate();

// Enregistrer activité
LogActivity::create([...])

// Redirection
return redirect()->route('centre.dashboard')
    ->with('success', 'Connexion réussie...');
```

### 4️⃣ **Redirection vers le Dashboard**
**URL:** `GET /centre-etat-civil/dashboard`
**Route:** `centre.dashboard`

#### Dashboard Controller
```php
// Vérifie que l'utilisateur a un rôle autorisé
if (!in_array($user->role, ['centre-etat-civil', 'officier'])) {
    return redirect()->route('home')
        ->with('error', 'Accès non autorisé.');
}

// Récupère le centre associé
$centre = Centre::where('user_id', $user->id)->first();

// Affiche statistiques et données
return view('centers.dashboard', compact('centre', 'stats', ...));
```

#### Vue: `resources/views/centers/dashboard.blade.php`
- Tableau de bord avec statistiques (actes, demandes)
- Liste des demandes récentes
- Outils d'administration du centre

---

## 🔧 **Corrections Appliquées** ✅

### 1. CenterEtatCivilAuthController (ligne 345)
**Avant:**
```php
'role' => 'officier',
```

**Après:**
```php
'role' => 'centre-etat-civil',  // ✅ CORRIGÉ
```

### 2. CenterEtatCivilAuthController (ligne 633 - méthode register)
**Avant:**
```php
'role' => 'officier',
```

**Après:**
```php
'role' => 'centre-etat-civil',  // ✅ CORRIGÉ
```

### 3. CenterDashboardController (ligne 25)
**Avant:**
```php
if ($user->role !== 'centre-etat-civil') {
    return redirect()->route('home')
        ->with('error', 'Accès non autorisé.');
}
```

**Après:**
```php
// Accepte 'centre-etat-civil' ET 'officier' pour compatibilité
if (!in_array($user->role, ['centre-etat-civil', 'officier'])) {
    return redirect()->route('home')
        ->with('error', 'Accès non autorisé.');
}
```

### 4. EnsureCentreRole Middleware
**Avant:**
```php
if ($user->role !== 'centre-etat-civil') {
    Auth::logout();
    return redirect()->route('home')
        ->with('error', 'Accès non autorisé.');
}
```

**Après:**
```php
// Accepte les deux rôles
if (!in_array($user->role, ['centre-etat-civil', 'officier'])) {
    Auth::logout();
    return redirect()->route('home')
        ->with('error', 'Accès non autorisé.');
}
```

---

## 📝 **Cas d'Usage - Exemple Complet**

### Scenario: Connexion d'un centre existant

**1. User accède à:** `http://localhost:8000/centre-etat-civil/login`

**2. Formulaire affiché:**
```
┌─────────────────────────────────────┐
│  Accès Centre d'État Civil          │
├─────────────────────────────────────┤
│                                     │
│  Code du Centre *                   │
│  [______YD3001______]               │
│  Format: 2 lettres + 4 chiffres     │
│                                     │
│  Nom du Centre d'État Civil *       │
│  [___Centre État Civil Yaoundé___]  │
│                                     │
│  [SE CONNECTER]                     │
│                                     │
└─────────────────────────────────────┘
```

**3. Utilisateur soumet:**
```
POST /centre-etat-civil/login
code_centre=YD3001
nom_centre=Centre État Civil Yaoundé
```

**4. Le serveur:**
- ✅ Valide les formats
- ✅ Cherche User avec `username='YD3001'` et `role` dans ['centre-etat-civil', 'officier']
  - Si trouvé + actif → Connexion directe (SANS mot de passe)
  - Si pas trouvé → Cherche Centre avec `center_code='YD3001'`
- ✅ Trouve le Centre
- ✅ Vérifie que `status='actif'`
- ✅ Si Centre a `user_id` → authentifie cet utilisateur
- ✅ Si Centre SANS `user_id` → crée User auto (avec rôle='centre-etat-civil')
- ✅ Connecte l'utilisateur

**5. Redirection:**
```
GET /centre-etat-civil/dashboard
→ HTTP 302 Redirect
→ Route: centre.dashboard
```

**6. Dashboard affiche:**
```
Tableau de Bord - Centre d'État Civil YD3001
├── Statistiques
│   ├── Demandes reçues: 142
│   ├── Demandes validées: 89
│   └── Demandes rejetées: 12
└── Liste des demandes récentes (5 derniers)
```

---

## 🚨 **Erreurs Possibles & Solutions**

| Erreur | Cause | Solution |
|--------|-------|----------|
| "Les informations du centre ne correspondent pas" | Code/nom pas trouvés | Vérifier code format et existence du centre |
| "Ce centre n'est pas encore activé" | `status ≠ 'actif'` | Admin doit activer le centre |
| "Accès non autorisé" au dashboard | Rôle != centre-etat-civil/officier | Créer user avec bon rôle |
| "Cette page n'existe pas" | Pas authentifié | Doit avoir session valid avec Auth::check() |

---

## 📊 **Flux Diagramme**

```
┌─────────────────────────────────────────────────────────────┐
│ GET /centre-etat-civil/login                                │
│ → showLoginForm() → affiche formulaire                       │
└─────────────────┬───────────────────────────────────────────┘
                  │
                  ▼ POST /centre-etat-civil/login
          ┌───────────────────┐
          │  Validation       │
          │  code + nom       │
          └────────┬──────────┘
                   │
    ┌──────────────┴──────────────┐
    │                             │
    ▼ OK                          ▼ FAIL
┌──────────────────┐       ┌──────────────────┐
│ Chercher User    │       │ Erreur validéion │
│ username=$code   │       └──────────────────┘
└────────┬─────────┘
         │
    ┌────┴───────────────┐
    │User trouvé?        │
YES │                    │ NO
    ▼                    ▼
┌────────┐       ┌──────────────────┐
│ Utilise│       │ Chercher Centre   │
│ ce User│       │ code=$code        │
└────┬───┘       └────────┬──────────┘
     │                    │
     │               ┌────┴───────────────┐
     │               │Centre trouvé?      │
     │           YES │                    │ NO
     │               ▼                    ▼
     │         ┌──────────────┐    ┌────────────────┐
     │         │ Vérif status │    │ Erreur 404     │
     │         │ = 'actif'?   │    └────────────────┘
     │         └──────┬───────┘
     │                │
     │            ┌───┴────────────┐
     │         OK │                │ FAIL
     │            ▼                ▼
     │      ┌──────────┐    ┌────────────────┐
     │      │User_id   │    │Erreur non-actif│
     │      │exist?    │    └────────────────┘
     │      └──┬───┬───┘
     │    NO   │   │ YES
     │         ▼   ▼
     │    ┌─────────────────┐
     │    │ Crée User Auto  │  (role='centre-etat-civil')
     │    │ ou récupère     │
     │    └────────┬────────┘
     │             │
     └─────────┬───┘
               ▼
         ┌──────────────┐
         │ Auth::login()│
         │ Regen session│
         └────────┬─────┘
                  ▼
         ┌──────────────────┐
         │ Redirect to      │
         │ centre.dashboard │
         │ (avec msg succès)│
         └────────┬─────────┘
                  ▼
         ┌──────────────────┐
         │ GET /centre-etat │
         │ -civil/dashboard │
         │ Affiche view     │
         └──────────────────┘
```

---

## 🧪 **Test Rapide de Connexion**

### Créer un centre de test (via admin/artisan)

```php
// Via tinker ou script
$centre = Centre::create([
    'center_code' => 'TB0001',
    'center_name' => 'Centre Test',
    'center_type' => 'primary',
    'status' => 'actif',
    'region' => 'Test',
]);

// Connexion avec:
// code_centre = TB0001
// nom_centre = Centre Test
```

### Tester via browser
1. Aller à `http://localhost:8000/centre-etat-civil/login`
2. Entrer:
   - Code: `TB0001`
   - Nom: `Centre Test`
3. Cliquer "Se connecter"
4. Vérifier redirection vers `/centre-etat-civil/dashboard`

---

**Version:** 1.0 - 2026-03-03  
**Status:** ✅ Fonctionnel  
**Rôles supportés:** `centre-etat-civil`, `officier`
