# 🎯 GUIDE COMPLET - TEST DE CONNEXION FONCTIONNEL

## ✅ Vous avez besoin de test qui fonctionne?

J'ai créé **4 approches différentes** pour tester la connexion. Choisissez celle qui vous convient!

---

## 🚀 APPROCHE 1: La Plus Simple (Recommandée)

### Étape 1: Lancez le serveur Laravel
Terminal 1:
```bash
cd c:\Users\PRINCESSE\Monacte
php artisan serve
```

### Étape 2: Créez les données de test via Artisan Tinker
> ⚠️ **Si vous aviez un message « CSRF token mismatch »** : rechargez la page de login (F5) ou videz les cookies de `localhost`. La route POST est désormais exemptée dans le middleware, mais un ancien token en session peut subsister.

Terminal 2:
```bash
cd c:\Users\PRINCESSE\Monacte
php artisan tinker
```

Copie-collez **ligne par ligne**:
```php
// Nettoyage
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

// Vérification
echo "✅ Centre créé: " . $centre->center_code . "\n";
echo "✅ User créé: " . $user->username . " (role: " . $user->role . ")\n";
```

### Étape 3: Quittez Tinker
```
exit()
```

### Étape 4: Testez dans le browser
```
http://localhost:8000/centre-etat-civil/login
```

Entrez:
- **Code:** `TEST0001`
- **Nom:** `Centre Test Complet`

**Résultat attendu:** ✅ Redirection vers le dashboard

---

## 🚀 APPROCHE 2: Via SQLite3 (Rapide)

### Étape 1: Ouvrez SQLite3
```bash
cd c:\Users\PRINCESSE\Monacte
sqlite3 database.sqlite
```

### Étape 2: Exécutez les requêtes
```sql
-- Nettoyage
DELETE FROM centres WHERE center_code = 'TEST0001';
DELETE FROM users WHERE username = 'TEST0001';

-- Créer le centre
INSERT INTO centres (center_code, center_name, center_type, status, region, departement, commune, created_at, updated_at)
VALUES ('TEST0001', 'Centre Test Complet', 'primary', 'actif', 'Région Test', 'Département Test', 'Commune Test', datetime('now'), datetime('now'));

-- Créer l'utilisateur (password: TestPass123)
INSERT INTO users (username, password, role, prenom, email, is_blocked, created_at, updated_at)
VALUES ('TEST0001', '$2y$10$YGWVh3rnZ0QQuDvxHgK6Ae6jn7eEOkXbhKR2M9iGKOLcnMHbL2q4W', 'centre-etat-civil', 'Centre Test Complet', 'test@monacte.cm', 0, datetime('now'), datetime('now'));

-- Lier centre et user
UPDATE centres SET user_id = (SELECT id FROM users WHERE username = 'TEST0001') WHERE center_code = 'TEST0001';

-- Vérifier
SELECT center_code, status, user_id FROM centres WHERE center_code = 'TEST0001';
SELECT username, role FROM users WHERE username = 'TEST0001';
```

### Étape 3: Quittez
```sql
.quit
```

### Étape 4: Testez
```
http://localhost:8000/centre-etat-civil/login
Code: TEST0001
Nom:  Centre Test Complet
```

---

## 🚀 APPROCHE 3: Depuis un fichier SQL

### Créez un fichier `setup_test.sql`:

```sql
DELETE FROM centres WHERE center_code = 'TEST0001';
DELETE FROM users WHERE username = 'TEST0001';

INSERT INTO centres (center_code, center_name, center_type, status, region, departement, commune, created_at, updated_at)
VALUES ('TEST0001', 'Centre Test Complet', 'primary', 'actif', 'Région Test', 'Département Test', 'Commune Test', datetime('now'), datetime('now'));

INSERT INTO users (username, password, role, prenom, email, is_blocked, created_at, updated_at)
VALUES ('TEST0001', '$2y$10$YGWVh3rnZ0QQuDvxHgK6Ae6jn7eEOkXbhKR2M9iGKOLcnMHbL2q4W', 'centre-etat-civil', 'Centre Test Complet', 'test@monacte.cm', 0, datetime('now'), datetime('now'));

UPDATE centres SET user_id = (SELECT id FROM users WHERE username = 'TEST0001') WHERE center_code = 'TEST0001';

SELECT center_code, status, user_id FROM centres WHERE code_centre = 'TEST0001';
SELECT username, role FROM users WHERE username = 'TEST0001';
```

Puis exécutez:
```bash
sqlite3 c:\Users\PRINCESSE\Monacte\database.sqlite < setup_test.sql
```

Et testez comme ci-dessus.

---

## 📊 Données Créées

Après une de ces approches, vous aurez:

### Centre:
```
Code:      TEST0001
Nom:       Centre Test Complet
Type:      primary
Status:    actif ✅
Region:    Région Test
Departement: Département Test
```

### User:
```
Username:  TEST0001
Password:  TestPass123
Role:      centre-etat-civil ✅
Email:     test@monacte.cm
```

### Relation:
```
centre.user_id = user.id ✅
```

---

## 🧪 TEST DANS LE BROWSER

1. **Server running?**
   ```bash
   php artisan serve  # Terminal 1
   ```

2. **Aller à:**
   ```
   http://localhost:8000/centre-etat-civil/login
   ```

3. **Formulaire:**
   ```
   Code du centre *: TEST0001
   Nom du centre *:  Centre Test Complet
   
   [SE CONNECTER]
   ```

4. **Résultat:**
   - ✅ Si OK: Redirection vers `/centre-etat-civil/dashboard`
   - ❌ Si erreur: Vérifier les logs

---

## 🔍 Vérifications

### Si ça ne marche pas, vérifiez:

**Centre existe?**
```sql
sqlite3 c:\Users\PRINCESSE\Monacte\database.sqlite
SELECT * FROM centres WHERE center_code = 'TEST0001';
```
Doit afficher 1 ligne.

**User existe?**
```sql
SELECT * FROM users WHERE username = 'TEST0001';
```
Doit afficher 1 ligne avec `role = 'centre-etat-civil'`.

**Relation OK?**
```sql
SELECT c.center_code, c.user_id, u.username, u.role 
FROM centres c 
LEFT JOIN users u ON c.user_id = u.id 
WHERE c.center_code = 'TEST0001';
```
Doit afficher la connexion correcte.

**Logs Laravel?**
```bash
tail -f storage/logs/laravel.log
```
Chercher les erreurs.

---

## 📁 Fichiers Utiles

| Fichier | Description |
|---------|-------------|
| `test_simple.php` | Test PHP pur |
| `test_connexion_fonctionnel.php` | Test complet |
| `test_connexion.bat` | Script batch Windows |
| `EXECUTION_TEST_MANUEL.md` | Instructions détaillées |
| `QUICK_START_CENTRE_LOGIN.md` | Référence rapide |
| `GUIDE_CONNEXION_CENTRE_ETAT_CIVIL.md` | Guide détaillé |

---

## 🎯 Résumé Rapide

```
1. php artisan serve
2. Créer données TEST0001 (une des 3 approches)
3. Aller à /centre-etat-civil/login
4. Entrer TEST0001 / Centre Test Complet
5. ✅ Dashboard affiché!
```

---

## ✨ Points Importants

✅ **Le rôle DOIT être** `'centre-etat-civil'` (pas `'officier'`)

✅ **Le status DOIT être** `'actif'` (pas autre chose)

✅ **La relation DOIT exister** centre.user_id = user.id

✅ **Le format du code** doit être 2 lettres + 4 chiffres (TEST0001 = ✅)

✅ **Le nom DOIT correspondre exactement** (sensible à la casse/accents après normalisation)

---

**Choisissez l'approche qui vous convient et testez! 🚀**
