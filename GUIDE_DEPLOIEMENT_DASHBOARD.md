# 🚀 GUIDE DE DÉPLOIEMENT DU DASHBOARD CITOYEN

## ⏱️ Temps Estimé: 15-30 minutes

---

## 📋 ÉTAPE 1: PRÉPARER L'ENVIRONNEMENT (2 min)

### Vérifier les prérequis
```bash
# Vérifier PHP
php -v  # Doit être 8.1+

# Vérifier Composer
composer --version  # Doit être 2.x

# Vérifier Node.js
node -v  # Doit être 16+
npm -v   # Doit être 8+
```

### Vérifier la structure des répertoires
```bash
# À partir de c:\Users\PRINCESSE\Monacte
ls app/Http/Controllers/Citoyen/       # Doit avoir 7 fichiers
ls resources/views/demandes/            # Doit avoir 5 fichiers
ls resources/views/publications/        # Doit avoir 2 fichiers
ls database/migrations/                 # Doit avoir 23+ fichiers
```

---

## 📦 ÉTAPE 2: COMPILER LES ASSETS (3-5 min)

⚠️ **IMPORTANT**: Les assets doivent être compilés avant les tests

```bash
# Aller au répertoire du projet
cd c:\Users\PRINCESSE\Monacte

# Installer les dépendances npm (peut prendre plusieurs minutes)
npm install

# Si npm install échoue (exit code 1), essayer:
npm cache clean --force
npm install

# Compiler les assets pour le développement
npm run dev

# OU pour la production:
npm run build
```

**Résultat attendu**:
- Création d'un répertoire `public/build/` avec les manifests CSS/JS
- Pas d'erreurs de compilation
- L'interface Blade peut charger `@vite()` sans erreurs 404

---

## 🗄️ ÉTAPE 3: CONFIGURER LA BASE DE DONNÉES (5 min)

### Vérifier le fichier `.env`
```bash
# Ouvrir c:\Users\PRINCESSE\Monacte\.env

# Vérifier que ces variables existent:
DB_CONNECTION=sqlite         # ou mysql, pgsql, etc.
DB_DATABASE=database.sqlite  # Si SQLite

# Ou pour MySQL:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=monacte
DB_USERNAME=root
DB_PASSWORD=

# Vérifier aussi:
APP_KEY=base64:...  # Doit être défini (php artisan key:generate si vide)
```

### Créer la base de données (si MySQL/PostgreSQL)
```bash
# MySQ Créer base via terminal ou phpMyAdmin:
CREATE DATABASE monacte;

# Ou PostgreSQL:
createdb monacte;
```

---

## 🔄 ÉTAPE 4: EXÉCUTER LES MIGRATIONS (2-3 min)

```bash
# Dans le répertoire du projet
cd c:\Users\PRINCESSE\Monacte

# Exécuter les migrations
php artisan migrate

# Si erreur "table already exists", ajouter:
php artisan migrate:fresh  # ⚠️ Attention: efface les données!

# Vérifier le succès:
# "Migrated: 2026_02_01_000000_create_demande_status_histories_table" doit apparaître
```

**Résultat attendu**:
- ✅ Toutes les tables créées (users, demandes, publications, etc.)
- ✅ Colonne `demande_status_histories` créée
- ✅ Pas d'erreur SQL

---

## 🧹 ÉTAPE 5: GÉNÉRER CLÉ ET SYMLINK STORAGE (2 min)

```bash
# Générer la clé de l'application (si APP_KEY vide)
php artisan key:generate

# Créer le symlink pour les fichiers uploadés
php artisan storage:link
# Résultat: "The [public/storage] link has been connected to [storage/app/public]"
```

---

## 🎯 ÉTAPE 6: TESTER LE TABLEAU DE BORD (5-10 min)

### Démarrer le serveur Laravel
```bash
php artisan serve
# Server running on: http://127.0.0.1:8000
```

### Naviguer vers l'application
```
URL: http://127.0.0.1:8000/
```

### Test 1: Enregistrement Citoyen
1. Cliquer sur "S'inscrire en tant que Citoyen"
2. Remplir le formulaire:
   - Prénom: `Jean`
   - Nom: `Dupont`
   - Email: `jean@example.com`
   - Téléphone: `600000000`
   - Mot de passe: `password123`
   - Confirmer: `password123`
3. Cliquer "S'inscrire"
4. ✅ Doit rediriger vers `/dashboard-citoyen`

### Test 2: Dashboard
1. Vérifier que la page charge correctement
2. Vérifier les boutons:
   - "Voir mes demandes" → `/citoyen/demandes` ✅
   - "Modifier profil" → `/citoyen/profil` ✅
3. Vérifier l'affichage des stats (si présentes)

### Test 3: Créer Demande d'Acte
1. Cliquer sur "Demander un acte de naissance"
2. Le formulaire doit charger avec les sélects dynamiques:
   - Région: API endpoint `/citoyen/api/regions` doit fonctionner ✅
   - Département: API endpoint `/citoyen/api/departements` doit fonctionner ✅
3. Remplir tous les champs requis
4. Upload un PDF test
5. Cliquer "Valider la demande"
6. ✅ Doit créer une demande + réafficher le dashboard

### Test 4: Lister Demandes
1. Aller à `/citoyen/demandes`
2. Vérifier la pagination
3. Vérifier le filtrage par statut
4. Cliquer sur une demande → `/citoyen/demandes/{id}` ✅
5. Vérifier le détail + historique

### Test 5: Éditer Profil
1. Aller à `/citoyen/profil`
2. Modifier le prénom/email
3. Cliquer "Enregistrer"
4. ✅ Doit afficher message succès

### Test 6: Consulter Publications
1. Aller à `/citoyen/publications`
2. (Si des publications existent via admin)
3. Rechercher/filtrer
4. Cliquer sur une publication ✅

### Test 7: Télécharger Guide
1. Aller à `/citoyen/guides/procedure-judiciaire`
2. Cliquer "Télécharger PDF"
3. ✅ Doit télécharger `fiche-accompagnement-procedure-judiciaire.pdf`

---

## ✅ CHECKLIST DE VALIDATION

### Backend Routes
- [ ] `GET /dashboard-citoyen` retourne 200
- [ ] `GET /citoyen/demandes` retourne 200
- [ ] `POST /citoyen/demande-acte` crée demande
- [ ] `POST /citoyen/demande-duplicata` crée demande
- [ ] `GET /citoyen/api/regions` retourne JSON array
- [ ] `GET /citoyen/profil` retourne vue edit ✅
- [ ] Logout (`POST /logout`) fonctionne ✅

### Base de Données
- [ ] Table `demande_status_histories` existe ✅
- [ ] Colonne `demande_id` (FK) existe ✅
- [ ] Colonne `status` existe ✅
- [ ] Demandes créées sont sauvegardées ✅
- [ ] Status histories registrées auto ✅

### Vues Blade
- [ ] Aucune erreur "View not found" ✅
- [ ] `@vite()` charge les assets sans erreur 404 ✅
- [ ] Formulaires affichent les erreurs de validation ✅
- [ ] Messages de succès/erreur affichés ✅

### Sécurité
- [ ] Les utilisateurs non-auth redirects vers login ✅
- [ ] Chaque utilisateur ne voit que ses demandes ✅
- [ ] Tokens CSRF sur tous les formulaires ✅
- [ ] Mots de passe hashés (pas de plaintext) ✅

---

## 🐛 TROUBLESHOOTING

### Erreur: "View [demandes.index] not found"
```
❌ Mauvais chemin: citoyen.demandes.index
✅ Bon chemin: demandes.index
```
**Solution**: Vérifier que DemandeController.php utilise les chemins corrects (voir CORRECTION_DASHBOARD_FINALE.md)

### Erreur: "SQLSTATE[HY000]: General error: 1 table demande_status_histories already exists"
```bash
# Solution: Rouler les migrations complètement
php artisan migrate:refresh
```

### Erreur: "npm ERR! exit code 1"
```bash
# Solution 1: Nettoyer cache
npm cache clean --force
npm install

# Solution 2: Vérifier package.json syntax
# Solution 3: Mettre à jour npm
npm install -g npm@latest
```

### Erreur: "The [public/storage] link already exists"
```bash
# Solution: Supprimer le lien existant puis recréer
rm public/storage  # Linux/Mac
rmdir public\storage  # Windows
php artisan storage:link
```

### Erreur: "TokenMismatchException" sur les formulaires
✅ Normal si page du formulaire cachée. La session CSRF doit être valide.
```
Solution: Utiliser la même session (ne pas naviguer ailleurs avant de soumettre)
```

### Erreur: "Call to undefined method"
```
Possible cause: Un contrôleur oublie d'importer une Facade (Schema, Hash, Auth, etc.)
Solution: Vérifier les imports use ... en haut du fichier
```

---

## 📊 VÉRIFIER LES LOGS

Si erreur lors des tests, consulter les logs:

```bash
# Logs récents (temps réel)
tail -f storage/logs/laravel.log  # Linux/Mac
Get-Content -Path storage\logs\laravel.log -Tail 50  # PowerShell Windows

# Ou via Tinker
php artisan tinker
>>> File::tail(storage_path('logs/laravel.log'), 50)
```

---

## 📞 BESOIN D'AIDE?

1. **Vérifier le rapport**: `CORRECTION_DASHBOARD_FINALE.md`
2. **Vérifier les logs**: `storage/logs/laravel.log`
3. **Tester une route**: `php artisan route:list | grep citoyen`
4. **Debugger une vue**: Ajouter `@dump($variables)` dans la Blade

---

## 🎉 SUCCESS!

Une fois tous les tests ✅, le dashboard est **pleinement fonctionnel** et prêt pour la phase suivante!

**Fichiers clés à retenir**:
- `CORRECTION_DASHBOARD_FINALE.md` — Détails complets
- `RAPPORT_FINAL_DASHBOARD.md` — Résumé visuel
- `GUIDE_DEPLOMMENT_DASHBOARD.md` — Ce fichier (instructions)

---

**Date**: 2026-02-01  
**Version**: Dashboard v2.0  
**Status**: ✅ Prêt à tester
