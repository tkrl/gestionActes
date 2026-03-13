# 🚀 DÉMARRAGE RAPIDE (5 MINUTES)

## ⚡ Étape 1: Vérifier l'installation (1 min)

```bash
php artisan route:list | grep centres
```

Vous devriez voir:
```
GET|HEAD   /admin/centres/register              admin.centers.register
POST       /admin/centres/register              admin.centers.store
GET|HEAD   /admin/centres/api/list              api.centres.list
GET|HEAD   /admin/centres/api/{id}              api.centres.show
PUT        /admin/centres/api/{id}              api.centres.update
DELETE     /admin/centres/api/{id}              api.centres.delete
POST       /admin/centres/api/{id}/status       api.centres.status
GET|HEAD   /admin/centres/api/stats/all         api.centres.stats
GET|HEAD   /admin/centres/api/primary/list      api.centres.primary-list
POST       /admin/centres/api/check-code        api.centres.check-code
POST       /admin/centres/api/check-username    api.centres.check-username
```

**✅ Si vous voyez 11 routes → OK!**

---

## ⚡ Étape 2: Exécuter les tests (2 min)

```bash
php artisan test tests/Feature/CentreManagementTest.php
```

Vous devriez voir:
```
PASSED (30 tests)
```

**✅ Si tous les tests passent → OK!**

---

## ⚡ Étape 3: Créer un centre test (1 min)

### Via Tinker:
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

# Vérifier
$centre;
# => Centre {#1234
#      id: 1
#      center_code: "YD3001"
#      ...
#    }
```

**✅ Si le centre est créé → OK!**

---

## ⚡ Étape 4: Accéder au formulaire (1 min)

1. Se connecter comme **admin** (si pas déjà fait)
2. Aller à: `http://localhost:8000/admin/centres/register`
3. Vous devriez voir le formulaire

**✅ Si le formulaire s'affiche → PRÊT!**

---

## 🎯 PREMIERS PAS

### A. Créer un centre via formulaire (2 min)

1. Aller à `/admin/centres/register`
2. Remplir le formulaire:
```
Code: YD3002
Nom: Centre Douala
Type: primary
Région: Littoral
Username: AG202502
Mot de passe: SecurePass456
Rôle: director
Mairie: Mairie de Douala 1er
Municipalité: Douala 1
Ville: Douala
Agrément: AGR-2024-DL
```
3. Cliquer "Ajouter le Centre"
4. Vous devriez être redirigé vers le dashboard

### B. Récupérer la liste via API (30 sec)

```bash
curl http://localhost:8000/admin/centres/api/list \
  -H "Authorization: Bearer YOUR_TOKEN"
```

Ou dans le navigateur:
```javascript
fetch('/admin/centres/api/list')
    .then(r => r.json())
    .then(data => console.log(data.data));
```

### C. Vérifier la disponibilité du code (30 sec)

```javascript
fetch('/admin/centres/api/check-code', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify({ code: 'YD3003' })
})
.then(r => r.json())
.then(data => console.log(data.available)); // true or false
```

---

## 📋 CHECKLIST DE DÉMARRAGE

- [ ] Routes visibles: `php artisan route:list | grep centres`
- [ ] Tests verts: `php artisan test`
- [ ] Centre créé via Tinker
- [ ] Formulaire affiché: `/admin/centres/register`
- [ ] API fonctionne: `/admin/centres/api/list`

**Si tout est coché → Vous êtes prêt! 🚀**

---

## 📚 DOCUMENTATION RAPIDE

| Besoin | Fichier |
|--------|---------|
| Vue d'ensemble | `RESUME_FINAL.md` |
| API détaillée | `DOCUMENTATION_CENTRE_MANAGEMENT.md` |
| Exemples pratiques | `GUIDE_UTILISATION_CENTRE.md` |
| Commandes utiles | `COMMANDES_UTILES.md` |
| Questions/Réponses | `FAQ.md` |
| Architecture | `ARCHITECTURE_VISUELLE.md` |

---

## 💡 EXEMPLES RAPIDES

### Modifier un centre
```javascript
fetch('/admin/centres/api/1', {
    method: 'PUT',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': getCsrfToken()
    },
    body: JSON.stringify({
        status: 'maintenance',
        region: 'Littoral'
    })
})
.then(r => r.json())
.then(data => console.log(data.success ? '✓' : '✗'));
```

### Supprimer un centre
```javascript
fetch('/admin/centres/api/1', { method: 'DELETE' })
    .then(r => r.json())
    .then(data => console.log(data.message));
```

### Bloquer un centre
```javascript
fetch('/admin/centres/api/1/status', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': getCsrfToken()
    },
    body: JSON.stringify({
        status: 'bloque',
        reason: 'Violation détectée'
    })
})
.then(r => r.json())
.then(data => console.log(data.success ? '✓' : '✗'));
```

### Récupérer les statistiques
```javascript
fetch('/admin/centres/api/stats/all')
    .then(r => r.json())
    .then(stats => {
        console.log('Total:', stats.total_centres);
        console.log('Actifs:', stats.actif);
        console.log('Bloqués:', stats.bloque);
    });
```

---

## 🔑 POINTS CLÉS À RETENIR

| Point | Détail |
|-------|--------|
| **Code format** | YD3001 (2 lettres + 4 chiffres) |
| **Password min** | 8 caractères |
| **Auth requis** | Role = 'admin' |
| **Type centre** | primary (mairie) ou secondary (antenne) |
| **Statuts** | actif, inactif, maintenance, bloque |
| **Routes bases** | `/admin/centres/register` et `/admin/centres/api/list` |

---

## ✅ SUCCÈS?

Si vous avez:
- [x] Vu les 11 routes
- [x] Les 30+ tests passent
- [x] Créé un centre test
- [x] Accédé au formulaire
- [x] Compris les exemples

**Vous êtes prêt à utiliser le système! 🎉**

---

## 🆘 Problème?

| Problème | Solution |
|----------|----------|
| Routes non visibles | `php artisan route:cache` puis `php artisan route:clear` |
| Tests échouent | `php artisan migrate:fresh` |
| Formulaire 403 | Vérifier que vous êtes admin: `Auth::user()->role` |
| Code invalide | Format YD3001 (2 lettres majuscules + 4 chiffres) |
| Impossible supprimer | Centre primaire a des centres secondaires |

Consulter `COMMANDES_UTILES.md` pour plus de solutions.

---

## 📞 BESOIN D'AIDE?

1. Consulter `FAQ.md` (50+ questions)
2. Lire `GUIDE_UTILISATION_CENTRE.md` (10 cas d'usage)
3. Vérifier `DOCUMENTATION_CENTRE_MANAGEMENT.md` (API complète)
4. Exécuter les tests pour voir des exemples
5. Utiliser Tinker: `php artisan tinker`

---

**Prêt? Allons-y! 🚀**

```bash
php artisan serve
# Puis accédez à http://localhost:8000/admin/centres/register
```

Bienvenue dans le CentreManagementController! 🎉
