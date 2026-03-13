# Documentation du CentreManagementController

## Vue d'ensemble
Le `CentreManagementController` est un contrôleur dédié pour la gestion complète des centres d'état civil. Il fournit toutes les fonctionnalités CRUD (Create, Read, Update, Delete) et gestion des statuts.

---

## Routes Disponibles

### Routes Web (Affichage des formulaires)
```
GET /admin/centres/register          → showRegisterForm()
POST /admin/centres/register         → store()
```

### Routes API (Opérations de gestion)
```
GET  /admin/centres/api/list                      → getCentres()
GET  /admin/centres/api/{id}                      → show()
PUT  /admin/centres/api/{id}                      → update()
DELETE /admin/centres/api/{id}                    → delete()
POST /admin/centres/api/{id}/status               → changeStatus()
GET  /admin/centres/api/stats/all                 → getStats()
GET  /admin/centres/api/primary/list              → getPrimaryCentres()
POST /admin/centres/api/check-code                → checkCodeAvailability()
POST /admin/centres/api/check-username            → checkUsernameAvailability()
```

---

## Méthodes du Contrôleur

### 1. **showRegisterForm()** - GET
Affiche le formulaire d'enregistrement d'un nouveau centre.

**Vérifications:**
- Utilisateur authentifié
- Rôle = 'admin'

**Retourne:** Vue avec liste des centres primaires pour le dropdown

```php
Route::get('/admin/centres/register', [CentreManagementController::class, 'showRegisterForm']);
```

---

### 2. **store()** - POST
Crée un nouveau centre en base de données.

**Validation obligatoire:**
- `code` (requis): Format YD3001 (2 lettres + 4 chiffres), doit être unique
- `nom` (requis): Nom du centre, max 255 caractères
- `type` (requis): 'primary' ou 'secondary'
- `region` (requis): Région du centre
- `username` (requis): Identifiant unique, max 100 caractères
- `password` (requis): Min 8 caractères
- `agent_role` (requis): director, officer, assistant, archivist, cashier, maire

**Pour centres PRIMAIRES (type=primary):**
- `townhall_name` (requis): Nom de la mairie
- `municipality` (requis): Municipalité
- `city` (requis): Ville
- `approval_number` (requis): Numéro d'agrément

**Pour centres SECONDAIRES (type=secondary):**
- `office_name` (requis): Nom du bureau
- `primary_center_id` (requis): ID du centre primaire parent
- `neighborhood` (requis): Quartier/Localité

**Exemple de requête:**
```javascript
POST /admin/centres/register
{
    "code": "YD3001",
    "nom": "Centre État Civil Yaoundé 3",
    "type": "primary",
    "region": "Centre",
    "username": "AG202501",
    "password": "SecurePass123",
    "agent_role": "director",
    "townhall_name": "Mairie de Yaoundé 3ème",
    "municipality": "Yaoundé 3",
    "city": "Yaoundé",
    "approval_number": "AGR-2024-YD"
}
```

**Réponse:** Redirection avec message de succès

---

### 3. **getCentres()** - GET
Récupère la liste paginée de tous les centres avec filtres.

**Paramètres optionnels:**
- `type` (string): 'primary' ou 'secondary'
- `status` (string): 'actif', 'inactif', 'maintenance', 'bloque'
- `region` (string): Région
- `search` (string): Recherche par nom ou code
- `per_page` (int): Nombre de résultats par page (défaut: 15)

**Exemple de requête:**
```javascript
GET /admin/centres/api/list?type=primary&status=actif&region=Centre&search=Yaoundé&per_page=20
```

**Réponse (JSON):**
```json
{
    "data": [
        {
            "id": 1,
            "center_code": "YD3001",
            "center_type": "primary",
            "townhall_name": "Mairie de Yaoundé 3ème",
            "municipality": "Yaoundé 3",
            "region": "Centre",
            "status": "actif",
            "created_at": "2026-01-15T10:30:00Z"
        }
    ],
    "total": 1,
    "per_page": 15,
    "current_page": 1
}
```

---

### 4. **show()** - GET
Récupère les détails d'un centre spécifique.

**Paramètres:**
- `id` (int): ID du centre

**Exemple de requête:**
```javascript
GET /admin/centres/api/1
```

**Réponse (JSON):**
```json
{
    "id": 1,
    "center_code": "YD3001",
    "center_type": "primary",
    "townhall_name": "Mairie de Yaoundé 3ème",
    "municipality": "Yaoundé 3",
    "city": "Yaoundé",
    "region": "Centre",
    "status": "actif",
    "created_at": "2026-01-15T10:30:00Z",
    "secondary_centres": [
        {
            "id": 2,
            "center_code": "YD3002",
            "office_name": "Bureau Nlongkak"
        }
    ]
}
```

---

### 5. **update()** - PUT/PATCH
Modifie un centre existant.

**Paramètres:**
- `id` (int): ID du centre
- Corps de la requête: Champs à modifier

**Champs modifiables:**
- `region` (string)
- `status` (string): 'actif', 'inactif', 'maintenance', 'bloque'
- `password` (string, optionnel): Nouveau mot de passe

**Pour centres primaires:**
- `townhall_name`, `municipality`, `city`, `approval_number`

**Pour centres secondaires:**
- `office_name`, `neighborhood`, `primary_center_id`

**Exemple de requête:**
```javascript
PUT /admin/centres/api/1
{
    "townhall_name": "Mairie de Yaoundé 3ème (Mise à jour)",
    "status": "maintenance",
    "password": "NewSecurePass456"
}
```

**Réponse (JSON):**
```json
{
    "success": true,
    "message": "Centre modifié avec succès",
    "data": {
        "id": 1,
        "center_code": "YD3001",
        "townhall_name": "Mairie de Yaoundé 3ème (Mise à jour)",
        "status": "maintenance"
    }
}
```

---

### 6. **delete()** - DELETE
Supprime un centre.

**Paramètres:**
- `id` (int): ID du centre

**Restrictions:**
- Un centre primaire ne peut pas être supprimé s'il a des centres secondaires associés

**Exemple de requête:**
```javascript
DELETE /admin/centres/api/1
```

**Réponse (JSON) - Succès:**
```json
{
    "success": true,
    "message": "Centre 'Mairie de Yaoundé 3ème' supprimé avec succès"
}
```

**Réponse (JSON) - Erreur (centre primaire avec centres secondaires):**
```json
{
    "error": "Impossible de supprimer ce centre primaire car il a des centres secondaires associés",
    "secondary_count": 3
}
```

---

### 7. **changeStatus()** - POST
Change le statut d'un centre.

**Paramètres:**
- `id` (int): ID du centre
- `status` (string, requis): 'actif', 'inactif', 'maintenance', 'bloque'
- `reason` (string, optionnel): Raison du changement de statut

**Exemple de requête:**
```javascript
POST /admin/centres/api/1/status
{
    "status": "bloque",
    "reason": "Violation de protocole détectée"
}
```

**Réponse (JSON):**
```json
{
    "success": true,
    "message": "Statut du centre changé en 'bloque'"
}
```

---

### 8. **getStats()** - GET
Récupère les statistiques sur les centres.

**Exemple de requête:**
```javascript
GET /admin/centres/api/stats/all
```

**Réponse (JSON):**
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
        {
            "region": "Centre",
            "count": 15
        },
        {
            "region": "Littoral",
            "count": 10
        }
    ],
    "created_this_month": 5
}
```

---

### 9. **getPrimaryCentres()** - GET
Récupère la liste des centres primaires (pour les dropdowns des centres secondaires).

**Exemple de requête:**
```javascript
GET /admin/centres/api/primary/list
```

**Réponse (JSON):**
```json
[
    {
        "id": 1,
        "center_code": "YD3001",
        "townhall_name": "Mairie de Yaoundé 3ème",
        "municipality": "Yaoundé 3"
    },
    {
        "id": 3,
        "center_code": "DU5001",
        "townhall_name": "Mairie de Douala 1er",
        "municipality": "Douala 1"
    }
]
```

---

### 10. **checkCodeAvailability()** - POST
Vérifie la disponibilité d'un code de centre.

**Paramètres:**
- `code` (string, requis): Code à vérifier (format: YD3001)

**Exemple de requête:**
```javascript
POST /admin/centres/api/check-code
{
    "code": "YD3001"
}
```

**Réponse (JSON) - Code disponible:**
```json
{
    "available": true,
    "code": "YD3001"
}
```

**Réponse (JSON) - Code non disponible:**
```json
{
    "available": false,
    "code": "YD3001"
}
```

---

### 11. **checkUsernameAvailability()** - POST
Vérifie la disponibilité d'un nom d'utilisateur.

**Paramètres:**
- `username` (string, requis): Nom d'utilisateur à vérifier

**Exemple de requête:**
```javascript
POST /admin/centres/api/check-username
{
    "username": "AG202501"
}
```

**Réponse (JSON):**
```json
{
    "available": true,
    "username": "AG202501"
}
```

---

## Gestion des Erreurs

Tous les endpoints API retournent les codes HTTP appropriés:

- **200/201**: Succès
- **403**: Non autorisé (utilisateur pas admin)
- **404**: Ressource non trouvée
- **422**: Validation échouée
- **500**: Erreur serveur

**Exemple de réponse d'erreur:**
```json
{
    "error": "Non autorisé",
    "status": 403
}
```

---

## Enregistrement des Activités

Chaque opération est enregistrée dans la table `log_activities`:
- Création de centre
- Modification de centre
- Suppression de centre
- Changement de statut

Les logs incluent:
- `user_id`: ID de l'admin
- `action`: Type d'opération
- `description`: Détails de l'opération
- `details`: Données JSON avec avant/après
- `ip_address`: Adresse IP de la requête
- `timestamp`: Date/heure

---

## Authentification

Toutes les routes API requièrent:
- Un utilisateur authentifié via `Auth::check()`
- Le rôle 'admin' via `Auth::user()->role === 'admin'`

Les requêtes non authentifiées reçoivent une réponse 403.

---

## Exemples d'intégration JavaScript

### Créer un centre (depuis le formulaire)
```javascript
document.getElementById('centerRegisterForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    try {
        const response = await fetch('/admin/centres/register', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        if (response.ok) {
            window.location.href = '/admin/dashboard';
        } else {
            alert('Erreur lors de la création du centre');
        }
    } catch (error) {
        console.error('Erreur:', error);
    }
});
```

### Récupérer la liste des centres
```javascript
async function loadCentres() {
    try {
        const response = await fetch('/admin/centres/api/list?status=actif&per_page=20');
        const data = await response.json();
        
        console.log('Total centres:', data.total);
        data.data.forEach(centre => {
            console.log(centre.center_code, centre.townhall_name);
        });
    } catch (error) {
        console.error('Erreur:', error);
    }
}
```

### Changer le statut d'un centre
```javascript
async function blockCentre(centreId) {
    try {
        const response = await fetch(`/admin/centres/api/${centreId}/status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                status: 'bloque',
                reason: 'Violation détectée'
            })
        });
        
        const data = await response.json();
        if (data.success) {
            alert(data.message);
        }
    } catch (error) {
        console.error('Erreur:', error);
    }
}
```

### Vérifier la disponibilité du code
```javascript
document.getElementById('code').addEventListener('blur', async function() {
    const code = this.value;
    
    if (!code) return;
    
    try {
        const response = await fetch('/admin/centres/api/check-code', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ code })
        });
        
        const data = await response.json();
        if (data.available) {
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
        } else {
            this.classList.remove('is-valid');
            this.classList.add('is-invalid');
        }
    } catch (error) {
        console.error('Erreur:', error);
    }
});
```

---

## Notes Importantes

1. **Format de code:** Le code doit obligatoirement suivre le format YD3001 (2 lettres majuscules + 4 chiffres)

2. **Mot de passe:** Minimum 8 caractères, haché avec `Hash::make()` avant stockage

3. **Centres primaires vs secondaires:**
   - Primaires: Directement liés aux mairies
   - Secondaires: Antennes dépendant d'un centre primaire

4. **Supression de centres primaires:** Impossible si des centres secondaires y sont associés

5. **Logs:** Tous les changements sont enregistrés pour l'audit et la traçabilité

---

**Dernière mise à jour:** 15 janvier 2026
