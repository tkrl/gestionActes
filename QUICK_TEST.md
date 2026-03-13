# ⚡ QUICK REFERENCE - Test Connexion en 3 Étapes

## Copy-Paste Ready - Pas de complications!

---

## 🚀 ÉTAPE 1: Terminal 1 - Démarrer le serveur
```bash
cd c:\Users\PRINCESSE\Monacte
php artisan serve
```

Laissez tourner! ✅

---

## 🚀 ÉTAPE 2: Terminal 2 - Créer les données de test
```bash
cd c:\Users\PRINCESSE\Monacte
php artisan tinker
```

Copie-colle ceci entièrement:
```php
DB::table('centres')->where('center_code', 'TEST0001')->delete();
DB::table('users')->where('username', 'TEST0001')->delete();
$centre = App\Models\Centre::create(['center_code' => 'TEST0001', 'center_name' => 'Centre Test Complet', 'center_type' => 'primary', 'status' => 'actif', 'region' => 'Région', 'departement' => 'Département', 'commune' => 'Commune']);
$user = App\Models\User::create(['username' => 'TEST0001', 'password' => Hash::make('TestPass123'), 'role' => 'centre-etat-civil', 'prenom' => 'Centre Test', 'email' => 'test@test.com', 'is_blocked' => false]);
$centre->user_id = $user->id;
$centre->save();
echo "✅ FAIT!\n";
exit()
```

---

## 🚀 ÉTAPE 3: Browser - Tester

Aller à:
```
http://localhost:8000/centre-etat-civil/login
```

Entrer exactement:
```
Code du centre:  TEST0001
Nom du centre:   Centre Test Complet
```

Cliquer: **"Se connecter"**

---

## 📊 RÉSULTAT ATTENDU

```
✅ Redirection vers:
   http://localhost:8000/centre-etat-civil/dashboard

✅ Dashboard affiché avec:
   - Statistiques (Demandes, Actes, etc.)
   - Liste des demandes
   - Outils d'administration
```

---

## ❌ SI ÇA NE MARCHE PAS

### Erreur: "Les informations du centre ne correspondent pas"
- Vérifier code exact: `TEST0001` (majuscules)
- Vérifier nom exact: `Centre Test Complet`

### Erreur: "Ce centre n'est pas encore activé"
- Vérifier status=`actif` en DB: `SELECT * FROM centres WHERE center_code='TEST0001';`

### Erreur: "Accès non autorisé"
- Vérifier role=`centre-etat-civil` en DB: `SELECT * FROM users WHERE username='TEST0001';`

### Centre pas trouvé
- Relancer l'étape 2 (données de test)
- Vérifier données en DB

---

## 📁 FICHIERS UTILES
- `DEMARRER_ICI.md` - Plus de détails
- `GUIDE_TEST_SIMPLE.md` - 3 approches différentes
- `GUIDE_CONNEXION_CENTRE_ETAT_CIVIL.md` - Comprendre le flux

---

**C'est tout! Facile non? 🚀**
