# 🧪 TEST DE CONNEXION FONCTIONNEL 

## ✅ Script créé: `test_connexion_fonctionnel.php`

Un script complet de test qui:**

1. ✅ **Crée un centre de test** (`TEST0001`)
2. ✅ **Crée un user automatiquement** (role = `centre-etat-civil`)
3. ✅ **Teste toutes les étapes** du flux de connexion
4. ✅ **Vérifie les permissions d'accès** au dashboard
5. ✅ **Affiche les données de connexion** à utiliser

---

## 🚀 Comment Exécuter le Test

### Option 1: Via PHP CLI (Recommandé)
```bash
cd c:\Users\PRINCESSE\Monacte
php test_connexion_fonctionnel.php
```

### Option 2: Accès direct au fichier
Ouvrir un terminal PowerShell et exécuter:
```powershell
cd C:\Users\PRINCESSE\Monacte
& "C:\xampp\php\php.exe" test_connexion_fonctionnel.php
```

*(Adapter le chemin PHP selon votre installation)*

### Option 3: Via Browser (PHP Built-in Server)
```bash
cd c:\Users\PRINCESSE\Monacte
php -S localhost:9000
# Puis visiter: http://localhost:9000/test_connexion_fonctionnel.php
```

---

## 📋 Ce que le test vérifie

| Étape | Test | Résultat Attendu |
|-------|------|------------------|
| 1 | Connexion SQLite | ✅ OK |
| 2 | Création centre | ✅ Créé avec status='actif' |
| 3 | Recherche centre | ✅ Trouvé en base |
| 4 | Création user auto | ✅ User créé avec role='centre-etat-civil' |
| 5 | Vérification user | ✅ User listé correctement |
| 6 | Relation centre↔user | ✅ Lien établi |
| 7 | Contrôle d'accès dashboard | ✅ AUTORISÉ |
| 8 | Statistiques | ✅ Récupérables |

---

## 📊 Résultat du Test

Si tout fonctionne, vous verrez:

```
╔════════════════════════════════════════════════════════════════╗
║ 🧪 TEST DE CONNEXION CENTRE D'ÉTAT CIVIL                     ║
╚════════════════════════════════════════════════════════════════╝

✅ Connexion SQLite établie

📋 ÉTAPE 1: Nettoyage des données de test...
✅ Données de test supprimées

📋 ÉTAPE 2: Création d'un centre de test...
✅ Centre créé: TEST0001
   ID: [numéro]
   Nom: Centre Test Complet
   Status: actif
   User ID: (aucun - sera créé automatiquement)

📋 ÉTAPE 3: Vérification du centre créé...
✅ Centre trouvé en base de données
   center_code: TEST0001
   center_name: Centre Test Complet
   status: actif
   user_id: NULL (sera créé auto)

📋 ÉTAPE 4: Simulation création auto d'utilisateur...
   Username généré: TEST0001
   Mot de passe aléatoire: [12 caractères]
✅ User créé automatiquement
   ID: [numéro]
   Username: TEST0001
   Role: centre-etat-civil ⭐
   Email: centre.TEST0001@monacte.cm

✅ Centre lié à l'utilisateur (user_id=[numéro])

📋 ÉTAPE 5: Vérification du user créé...
✅ User trouvé en base de données
   ID: [numéro]
   Username: TEST0001
   Role: centre-etat-civil ⭐
   Prenom: Centre Test Complet
   is_blocked: NO ✅

📋 ÉTAPE 6: Vérification de la relation centre ↔ user...
✅ Centre avec user_id: [numéro] (attendu: [numéro])
✅ Relation OK ✅

📋 ÉTAPE 7: Simulation du contrôle d'accès dashboard...
✅ ACCÈS AUTORISÉ - Rôle correct: centre-etat-civil

📋 ÉTAPE 8: Récupération des statistiques du centre...
✅ Statistiques du centre:
   Actes: 0
   Demandes: 0

╔════════════════════════════════════════════════════════════════╗
║ ✅ TEST RÉUSSI COMPLÈTEMENT!                                  ║
╚════════════════════════════════════════════════════════════════╝

📊 RÉSUMÉ DU TEST:
═══════════════════════════════════════════════════════════════

🔐 DONNÉES DE CONNEXION CRÉÉES:
   Code du centre:  TEST0001
   Nom du centre:   Centre Test Complet
   Username:        TEST0001
   Mot de passe:    [généré aléatoirement]

🎯 FLUX TESTÉ:
   ✅ 1. Centre créé with status='actif'
   ✅ 2. Centre trouvé en base de données
   ✅ 3. User créé automatiquement (role='centre-etat-civil')
   ✅ 4. Centre lié au user
   ✅ 5. Contrôle d'accès dashboard VALIDÉ
   ✅ 6. Statistics récupérables

🚀 VOUS POUVEZ MAINTENANT TESTER:
   1. Aller à: http://localhost:8000/centre-etat-civil/login
   2. Entrer:
      Code: TEST0001
      Nom:  Centre Test Complet
   3. Cliquer 'Se connecter'
   4. RÉSULTAT ATTENDU: Redirection vers /centre-etat-civil/dashboard ✅
```

---

## 🎯 PROCHAINE ÉTAPE: Tester dans le Browser

Après avoir exécuté le script PHP:

1. **Lancer le serveur Laravel** (si pas déjà lancé):
   ```bash
   cd c:\Users\PRINCESSE\Monacte
   php artisan serve
   ```

2. **Aller à la page de login**:
   ```
   http://localhost:8000/centre-etat-civil/login
   ```

3. **Entrer les identifiants affichés par le script**:
   - Code du centre: `TEST0001`
   - Nom du centre: `Centre Test Complet`

4. **Vérifier la redirection**:
   - ✅ Si OK: Vous êtes redirigé vers le dashboard
   - ❌ Si erreur: Vérifier les logs Laravel

---

## 🔧 Dépannage

### Erreur: "PARSE ERROR PHP"
- C'est un problème de PsySH (tinker)
- Solution: Exécuter directement avec PHP CLI:
  ```bash
  php test_connexion_fonctionnel.php
  ```

### Erreur: "database.sqlite non trouvé"
- Vérifier le chemin: `c:\Users\PRINCESSE\Monacte\database.sqlite`
- Assurez-vous que la BD est bien créée

### Erreur au login: "Centre non trouvé"
- Relancer le script pour recréer les données
- Vérifier que le centre existe: `php artisan tinker → Centre::all()`

---

## 📋 Fichiers du Test

| Fichier | Purpose |
|---------|---------|
| `test_connexion_fonctionnel.php` | Script principal de test |
| `QUICK_START_CENTRE_LOGIN.md` | Référence rapide |
| `GUIDE_CONNEXION_CENTRE_ETAT_CIVIL.md` | Guide détaillé |
| `test_setup_centre_data.php` | Setup manuel des données |

---

**Prêt à tester? Exécutez:**
```bash
php test_connexion_fonctionnel.php
```

**Puis testez dans le browser:**
```
http://localhost:8000/centre-etat-civil/login
```
