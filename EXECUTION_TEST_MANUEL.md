# 🧪 EXÉCUTION MANUELLE DU TEST DE CONNEXION

## 📌 Problème Temporaire
Le terminal intercepte les commandes. Voici comment exécuter le test **manuellement**:

---

## ✅ OPTION 1: Copier-Coller les Commandes SQL (Recommandé)

### Étape 1: Ouvrir une invite de commande SQLite3
```bash
cd c:\Users\PRINCESSE\Monacte
sqlite3 database.sqlite
```

### Étape 2: Nettoyer les anciennes données de test
```sql
DELETE FROM centres WHERE center_code = 'TEST0001';
DELETE FROM users WHERE username = 'TEST0001';
```

### Étape 3: Créer le centre de test
```sql
INSERT INTO centres (
    center_code, center_name, center_type, status, 
    region, departement, commune, created_at, updated_at
) VALUES (
    'TEST0001', 'Centre Test Complet', 'primary', 'actif',
    'Région Test', 'Département Test', 'Commune Test',
    datetime('now'), datetime('now')
);
```

### Étape 4: Créer l'utilisateur
```sql
INSERT INTO users (
    username, password, role, prenom, email, 
    is_blocked, created_at, updated_at
) VALUES (
    'TEST0001',
    '$2y$10$YGWVh3rnZ0QQuDvxHgK6Ae6jn7eEOkXbhKR2M9iGKOLcnMHbL2q4W',
    'centre-etat-civil',
    'Centre Test Complet',
    'test@monacte.cm',
    0,
    datetime('now'), datetime('now')
);
```

### Étape 5: Lier le centre à l'utilisateur
```sql
UPDATE centres SET user_id = (
    SELECT id FROM users WHERE username = 'TEST0001'
) WHERE center_code = 'TEST0001';
```

### Étape 6: Vérifier les données créées
```sql
SELECT center_code, center_name, status, user_id FROM centres WHERE center_code = 'TEST0001';
SELECT id, username, role, prenom FROM users WHERE username = 'TEST0001';
```

### Résultat attendu:
```
TEST0001|Centre Test Complet|actif|[numéro_user_id]
[numéro_user_id]|TEST0001|centre-etat-civil|Centre Test Complet
```

### Étape 7: Quitter SQLite
```sql
.quit
```

---

## ✅ OPTION 2: Utiliser Artisan Tinker

```bash
cd c:\Users\PRINCESSE\Monacte
php artisan tinker
```

Puis exécuter dans tinker:

```php
// Nettoyer
DB::table('centres')->where('center_code', 'TEST0001')->delete();
DB::table('users')->where('username', 'TEST0001')->delete();

// Créer le centre
$centre = App\Models\Centre::create([
    'center_code' => 'TEST0001',
    'center_name' => 'Centre Test Complet',
    'center_type' => 'primary',
    'status' => 'actif',
    'region' => 'Région Test',
    'departement' => 'Département Test',
    'commune' => 'Commune Test',
]);

// Créer l'utilisateur
$user = App\Models\User::create([
    'username' => 'TEST0001',
    'password' => Hash::make('TestPass123'),
    'role' => 'centre-etat-civil',
    'prenom' => 'Centre Test Complet',
    'email' => 'test@monacte.cm',
    'is_blocked' => false,
]);

// Lier centre et user
$centre->user_id = $user->id;
$centre->save();

// Vérifier
echo "✅ Centre: " . $centre->center_code . " (ID: " . $centre->id . ")\n";
echo "✅ User: " . $user->username . " (ID: " . $user->id . ", role: " . $user->role . ")\n";
```

---

## ✅ OPTION 3: Via un fichier SQL

### Créer un fichier `setup_test.sql`:
```sql
-- Nettoyage
DELETE FROM centres WHERE center_code = 'TEST0001';
DELETE FROM users WHERE username = 'TEST0001';

-- Créer le centre
INSERT INTO centres (center_code, center_name, center_type, status, region, departement, commune, created_at, updated_at)
VALUES ('TEST0001', 'Centre Test Complet', 'primary', 'actif', 'Région Test', 'Département Test', 'Commune Test', datetime('now'), datetime('now'));

-- Créer l'utilisateur
INSERT INTO users (username, password, role, prenom, email, is_blocked, created_at, updated_at)
VALUES ('TEST0001', '$2y$10$YGWVh3rnZ0QQuDvxHgK6Ae6jn7eEOkXbhKR2M9iGKOLcnMHbL2q4W', 'centre-etat-civil', 'Centre Test Complet', 'test@monacte.cm', 0, datetime('now'), datetime('now'));

-- Lier le centre
UPDATE centres SET user_id = (SELECT id FROM users WHERE username = 'TEST0001') WHERE center_code = 'TEST0001';

-- Vérifier
SELECT 'Centre créé:';
SELECT center_code, center_name, status, user_id FROM centres WHERE center_code = 'TEST0001';
SELECT 'User créé:';
SELECT id, username, role FROM users WHERE username = 'TEST0001';
```

Puis exécuter:
```bash
sqlite3 c:\Users\PRINCESSE\Monacte\database.sqlite < setup_test.sql
```

---

## 🧪 APRÈS UNE DE CES ÉTAPES

Vous aurez créé:

**Centre:**
- Code: `TEST0001`
- Nom: `Centre Test Complet`
- Status: `actif` ✅
- User ID: Lié ✅

**User:**
- Username: `TEST0001`
- Role: `centre-etat-civil` ✅
- Password: `TestPass123` (ou voir ci-dessous)

**Mot de passe hash fourni:**
```
$2y$10$YGWVh3rnZ0QQuDvxHgK6Ae6jn7eEOkXbhKR2M9iGKOLcnMHbL2q4W
```
Correspond à: `TestPass123`

---

## 🚀 TESTER LA CONNEXION

1. **Démarrer le serveur Laravel:**
   ```bash
   php artisan serve
   ```

2. **Aller à l'URL de login:**
   ```
   http://localhost:8000/centre-etat-civil/login
   ```

3. **Entrer les identifiants:**
   - Code du centre: `TEST0001`
   - Nom du centre: `Centre Test Complet`

4. **Résultat attendu:**
   - ✅ Redirection vers `/centre-etat-civil/dashboard`
   - ✅ Dashboard affiché avec statistiques

---

## 🔍 Si ça ne marche pas...

### Vérifier que le centre existe:
```sql
SELECT * FROM centres WHERE center_code = 'TEST0001';
```
Doit afficher une ligne.

### Vérifier que l'utilisateur existe:
```sql
SELECT * FROM users WHERE username = 'TEST0001';
```
Doit afficher une ligne avec `role = 'centre-etat-civil'`.

### Vérifier la relation:
```sql
SELECT c.center_code, c.user_id, u.username, u.role 
FROM centres c 
JOIN users u ON c.user_id = u.id 
WHERE c.center_code = 'TEST0001';
```
Doit afficher une ligne cohérente.

### Vérifier les logs Laravel:
```bash
tail -f storage/logs/laravel.log
```
Chercher les erreurs lors du login.

---

## 📋 Scripts Fournis

| Fichier | Description |
|---------|-------------|
| `test_simple.php` | Test en PHP pur (sans Laravel) |
| `test_connexion_fonctionnel.php` | Test complet du flux |
| `test_connexion.bat` | Script batch Windows |
| `test_setup_centre_data.php` | Setup de données |

---

## ✅ Résumé

Vous doivent avoir:
- ✅ Centre `TEST0001` with status `actif`
- ✅ User `TEST0001` with role `centre-etat-civil`
- ✅ Centre lié à user
- ✅ Credentials prêts pour login

**Puis testez:** `http://localhost:8000/centre-etat-civil/login`
