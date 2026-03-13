# Guide d'Utilisation du CentreManagementController

## Résumé Exécutif

Le `CentreManagementController` est un contrôleur Laravel complet et indépendant qui gère:
- ✅ Création de centres (primaires et secondaires)
- ✅ Récupération de la liste avec filtres et recherche
- ✅ Modification des propriétés d'un centre
- ✅ Suppression avec vérifications de sécurité
- ✅ Gestion des statuts (actif, inactif, maintenance, bloqué)
- ✅ Statistiques détaillées
- ✅ Validation des codes et usernames uniques
- ✅ Enregistrement complet des activités

---

## Installation et Configuration

### 1. Fichier créé
```
app/Http/Controllers/CentreManagementController.php
```

### 2. Routes configurées
Les routes ont été ajoutées à `routes/web.php`:
```php
// Affichage du formulaire
Route::get('/admin/centres/register', [CentreManagementController::class, 'showRegisterForm']);
Route::post('/admin/centres/register', [CentreManagementController::class, 'store']);

// API pour la gestion
Route::middleware(['auth'])->prefix('admin/centres/api')->group(function () {
    Route::get('list', [CentreManagementController::class, 'getCentres']);
    Route::get('{id}', [CentreManagementController::class, 'show']);
    Route::put('{id}', [CentreManagementController::class, 'update']);
    Route::delete('{id}', [CentreManagementController::class, 'delete']);
    Route::post('{id}/status', [CentreManagementController::class, 'changeStatus']);
    Route::get('stats/all', [CentreManagementController::class, 'getStats']);
    Route::get('primary/list', [CentreManagementController::class, 'getPrimaryCentres']);
    Route::post('check-code', [CentreManagementController::class, 'checkCodeAvailability']);
    Route::post('check-username', [CentreManagementController::class, 'checkUsernameAvailability']);
});
```

### 3. Configuration requise
- Laravel 11+ (ou compatible)
- Modèle `Centre` avec relations
- Table `log_activities` pour l'enregistrement

---

## Cas d'Utilisation Pratiques

### Cas 1: Créer un centre primaire

**Formulaire HTML:**
```html
<form method="POST" action="{{ route('admin.centers.store') }}">
    @csrf
    
    <!-- Champs communs -->
    <input type="text" name="code" placeholder="YD3001" required>
    <input type="text" name="nom" placeholder="Nom du centre" required>
    <select name="type" required>
        <option value="primary">Centre Primaire</option>
    </select>
    <select name="region" required>
        <option value="Centre">Centre</option>
    </select>
    
    <!-- Champs primaires -->
    <input type="text" name="username" placeholder="AG202501" required>
    <input type="password" name="password" placeholder="Mot de passe" required>
    <select name="agent_role" required>
        <option value="director">Directeur</option>
        <option value="officer">Agent</option>
    </select>
    <input type="text" name="townhall_name" placeholder="Mairie de Yaoundé 3ème" required>
    <input type="text" name="municipality" placeholder="Yaoundé 3" required>
    <input type="text" name="city" placeholder="Yaoundé" required>
    <input type="text" name="approval_number" placeholder="AGR-2024-YD" required>
    
    <button type="submit">Créer le centre</button>
</form>
```

**Flux:**
1. Formulaire soumis à `POST /admin/centres/register`
2. Validation des données
3. Vérification de l'unicité du code et username
4. Création en base de données
5. Hash du mot de passe
6. Enregistrement dans les logs
7. Redirection avec message de succès

---

### Cas 2: Créer un centre secondaire

**Données requises:**
```json
{
    "code": "YD3002",
    "nom": "Antenne Nlongkak",
    "type": "secondary",
    "region": "Centre",
    "username": "AG202502",
    "password": "SecurePass456",
    "agent_role": "officer",
    "office_name": "Bureau État Civil Nlongkak",
    "primary_center_id": 1,
    "neighborhood": "Nlongkak"
}
```

**Flux:**
1. Validation du centre primaire parent
2. Création du centre secondaire lié
3. Association avec le centre primaire
4. Enregistrement des logs

---

### Cas 3: Récupérer et filtrer les centres

**Requête simple:**
```javascript
fetch('/admin/centres/api/list')
    .then(r => r.json())
    .then(data => console.log(data.data));
```

**Avec filtres:**
```javascript
fetch('/admin/centres/api/list?type=primary&status=actif&region=Centre&per_page=50')
    .then(r => r.json())
    .then(data => {
        console.log(`Total: ${data.total}`);
        data.data.forEach(centre => {
            console.log(centre.center_code, centre.townhall_name);
        });
    });
```

**Avec recherche:**
```javascript
fetch('/admin/centres/api/list?search=Yaoundé')
    .then(r => r.json())
    .then(data => console.log(data.data));
```

---

### Cas 4: Modifier un centre

**JavaScript:**
```javascript
async function updateCentre(centreId) {
    const response = await fetch(`/admin/centres/api/${centreId}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            region: 'Littoral',
            townhall_name: 'Mairie de Douala (Mise à jour)',
            password: 'NewPassword789',
            status: 'maintenance'
        })
    });
    
    const result = await response.json();
    if (result.success) {
        console.log('Centre modifié:', result.data);
    }
}
```

---

### Cas 5: Changer le statut d'un centre

**Bloquer un centre:**
```javascript
fetch(`/admin/centres/api/1/status`, {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify({
        status: 'bloque',
        reason: 'Activité suspecte détectée'
    })
})
.then(r => r.json())
.then(data => console.log(data.message));
```

**Statuts disponibles:**
- `actif`: Centre en fonctionnement normal
- `inactif`: Centre temporairement fermé
- `maintenance`: Centre en maintenance
- `bloque`: Centre bloqué (accès interdit)

---

### Cas 6: Supprimer un centre

**JavaScript:**
```javascript
async function deleteCentre(centreId) {
    if (!confirm('Êtes-vous sûr de vouloir supprimer ce centre?')) return;
    
    const response = await fetch(`/admin/centres/api/${centreId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    });
    
    const result = await response.json();
    if (result.success) {
        alert(result.message);
        location.reload();
    } else {
        alert('Erreur: ' + result.error);
    }
}
```

**Restrictions:**
- Un centre primaire avec des centres secondaires ne peut pas être supprimé
- Vérification automatique lors de la suppression

---

### Cas 7: Récupérer les statistiques

**JavaScript:**
```javascript
fetch('/admin/centres/api/stats/all')
    .then(r => r.json())
    .then(stats => {
        console.log(`Total: ${stats.total_centres}`);
        console.log(`Primaires: ${stats.primary_centres}`);
        console.log(`Secondaires: ${stats.secondary_centres}`);
        console.log(`Actifs: ${stats.actif}`);
        console.log(`Créés ce mois: ${stats.created_this_month}`);
        
        // Par région
        stats.by_region.forEach(r => {
            console.log(`${r.region}: ${r.count}`);
        });
    });
```

**Réponse:**
```json
{
    "total_centres": 45,
    "primary_centres": 15,
    "secondary_centres": 30,
    "actif": 40,
    "inactif": 3,
    "maintenance": 1,
    "bloque": 1,
    "by_region": [
        {"region": "Centre", "count": 15},
        {"region": "Littoral", "count": 12},
        {"region": "Nord-Ouest", "count": 10},
        {"region": "Ouest", "count": 8}
    ],
    "created_this_month": 5
}
```

---

### Cas 8: Remplir le dropdown des centres primaires

**JavaScript:**
```javascript
async function loadPrimaryCentres() {
    const response = await fetch('/admin/centres/api/primary/list');
    const centres = await response.json();
    
    const select = document.getElementById('primary_center_id');
    
    centres.forEach(centre => {
        const option = document.createElement('option');
        option.value = centre.id;
        option.textContent = `${centre.center_code} - ${centre.townhall_name} (${centre.municipality})`;
        select.appendChild(option);
    });
}

// Appeler au chargement
loadPrimaryCentres();
```

---

### Cas 9: Vérifier la disponibilité du code en temps réel

**HTML + JavaScript:**
```html
<input type="text" id="code" name="code" placeholder="YD3001">
<span id="code-status"></span>

<script>
document.getElementById('code').addEventListener('blur', async function() {
    const code = this.value;
    if (!code || !/^[A-Z]{2}[0-9]{4}$/.test(code)) {
        document.getElementById('code-status').innerHTML = '';
        return;
    }
    
    const response = await fetch('/admin/centres/api/check-code', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ code })
    });
    
    const result = await response.json();
    const status = document.getElementById('code-status');
    
    if (result.available) {
        status.innerHTML = '<span class="text-success">✓ Code disponible</span>';
        this.classList.add('is-valid');
    } else {
        status.innerHTML = '<span class="text-danger">✗ Code déjà utilisé</span>';
        this.classList.add('is-invalid');
    }
});
</script>
```

---

### Cas 10: Tableau de gestion avec actions

**HTML + JavaScript:**
```html
<table id="centres-table">
    <thead>
        <tr>
            <th>Code</th>
            <th>Nom</th>
            <th>Type</th>
            <th>Région</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody id="centres-body"></tbody>
</table>

<script>
async function loadCentresTable() {
    const response = await fetch('/admin/centres/api/list?per_page=50');
    const data = await response.json();
    
    const tbody = document.getElementById('centres-body');
    tbody.innerHTML = '';
    
    data.data.forEach(centre => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${centre.center_code}</td>
            <td>${centre.townhall_name || centre.office_name}</td>
            <td>${centre.center_type === 'primary' ? 'Primaire' : 'Secondaire'}</td>
            <td>${centre.region}</td>
            <td>
                <span class="badge bg-${getStatusColor(centre.status)}">
                    ${centre.status}
                </span>
            </td>
            <td>
                <button onclick="viewCentre(${centre.id})" class="btn-sm">Voir</button>
                <button onclick="editCentre(${centre.id})" class="btn-sm">Éditer</button>
                <button onclick="deleteCentre(${centre.id})" class="btn-sm btn-danger">Supprimer</button>
            </td>
        `;
        tbody.appendChild(row);
    });
}

function getStatusColor(status) {
    const colors = {
        'actif': 'success',
        'inactif': 'warning',
        'maintenance': 'info',
        'bloque': 'danger'
    };
    return colors[status] || 'secondary';
}

// Charger au démarrage
loadCentresTable();
</script>
```

---

## Gestion des Erreurs Courantes

### Erreur: Code invalide
**Cause:** Format ne correspond pas à YD3001 (2 lettres + 4 chiffres)
**Solution:** Vérifier le format avant envoi

```javascript
const codeRegex = /^[A-Z]{2}[0-9]{4}$/;
if (!codeRegex.test(code)) {
    alert('Format invalide. Exemple: YD3001');
}
```

### Erreur: Code ou username déjà utilisé
**Cause:** Un centre utilise déjà ce code/username
**Solution:** Utiliser les endpoints de vérification avant création

```javascript
// Vérifier avant création
const check = await fetch('/admin/centres/api/check-code', {
    method: 'POST',
    body: JSON.stringify({ code })
});
const { available } = await check.json();
if (!available) {
    alert('Ce code est déjà utilisé');
}
```

### Erreur: Impossible de supprimer le centre primaire
**Cause:** Le centre primaire a des centres secondaires associés
**Solution:** Supprimer d'abord les centres secondaires

```javascript
// Récupérer les détails du centre
const centre = await fetch(`/admin/centres/api/${id}`).then(r => r.json());
if (centre.secondary_centres && centre.secondary_centres.length > 0) {
    alert(`Impossible: ce centre a ${centre.secondary_centres.length} antennes.`);
}
```

### Erreur: Non autorisé (403)
**Cause:** L'utilisateur n'a pas le rôle 'admin'
**Solution:** Vérifier l'authentification

```javascript
// Le contrôleur vérifie automatiquement
// Si Auth::user()->role !== 'admin' → erreur 403
```

---

## Bonnes Pratiques

1. **Toujours valider côté client:**
   ```javascript
   const codeRegex = /^[A-Z]{2}[0-9]{4}$/;
   const passwordMinLength = 8;
   ```

2. **Utiliser la vérification avant création:**
   ```javascript
   // Avant de créer, vérifier la disponibilité
   const available = await checkCodeAvailability(code);
   if (!available) return;
   ```

3. **Gérer les erreurs réseau:**
   ```javascript
   try {
       const response = await fetch(url);
       if (!response.ok) {
           const error = await response.json();
           console.error(error);
       }
   } catch (err) {
       console.error('Erreur réseau:', err);
   }
   ```

4. **Enregistrer les actions importantes:**
   - Le contrôleur enregistre automatiquement dans `log_activities`
   - Inclut: user_id, action, description, timestamp, IP

5. **Pagination pour les listes:**
   ```javascript
   // Par défaut: 15 par page
   fetch('/admin/centres/api/list?per_page=50&page=1')
   ```

---

## Architecture

```
Utilisateur (Admin)
    ↓
    ↓ Requête HTTP
    ↓
routes/web.php
    ↓
CentreManagementController
    ↓
    ├─ Validation (validateCentreData, validateCentreUpdate)
    ├─ Business Logic (createCentre, etc.)
    └─ Logging (LogActivity::create)
    ↓
Modèle Centre
    ↓
Base de données
```

---

## Fichiers concernés

- ✅ **Créé:** `app/Http/Controllers/CentreManagementController.php` (650+ lignes)
- ✅ **Modifié:** `routes/web.php` (ajout des routes)
- ✅ **Utilisé:** `app/Models/Centre.php` (modèle existant)
- ✅ **Utilisé:** `app/Models/LogActivity.php` (enregistrement des logs)

---

**Version:** 1.0  
**Date:** 15 janvier 2026  
**Statut:** Production Ready ✅
