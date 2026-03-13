# 🏗️ ARCHITECTURE COMPLÈTE - CentreManagementController

## 📐 ARCHITECTURE GÉNÉRALE

```
┌─────────────────────────────────────────────────────────────────┐
│                        UTILISATEUR (Admin)                       │
└──────────────────────────────┬──────────────────────────────────┘
                               │
                  ┌────────────┴────────────┐
                  │                         │
           ▼                          ▼
    ┌──────────────┐        ┌──────────────┐
    │ FORMULAIRE   │        │  API REST    │
    │ HTML/Blade   │        │  Endpoints   │
    └──────┬───────┘        └──────┬───────┘
           │                       │
           └───────────┬───────────┘
                       │
                  ▼▼▼▼▼▼▼▼▼▼▼
        ┌─────────────────────────────┐
        │  CENTREMANAGEMENT           │
        │  CONTROLLER                 │
        │  ━━━━━━━━━━━━━━━━━━━━━━━━━ │
        │  11 méthodes publiques      │
        │  4 méthodes privées         │
        │  Validation complète        │
        │  Logs d'audit               │
        └─────────────┬───────────────┘
                      │
        ┌─────────────┴────────────────┐
        │                              │
        ▼                              ▼
    ┌────────────┐            ┌──────────────┐
    │ Validation │            │ Business     │
    │ - Format   │            │ Logic        │
    │ - Unicité  │            │ - CRUD       │
    │ - Longueur │            │ - Relations  │
    └────────────┘            └──────┬───────┘
                                     │
                              ▼▼▼▼▼▼▼▼▼▼▼
                        ┌──────────────────┐
                        │ MODÈLES ELOQUENT │
                        │ ━━━━━━━━━━━━━━━ │
                        │ Centre           │
                        │ LogActivity      │
                        └────────┬─────────┘
                                 │
                        ┌────────┴──────────┐
                        │                   │
                        ▼                   ▼
                    ┌────────┐         ┌─────────┐
                    │ centres│         │ log_    │
                    │ table  │         │activities
                    └────────┘         └─────────┘
```

---

## 🔄 FLUX DE CRÉATION D'UN CENTRE

```
START (Utilisateur)
  │
  ▼
┌─────────────────────────────┐
│ 1. AFFICHAGE FORMULAIRE     │
│ GET /admin/centres/register │
└──────────────┬──────────────┘
               │
               ▼
        ┌─────────────┐
        │ Vérification│
        │ Admin?      │
        └──────┬──────┘
         oui  │  non
              │─────→ ERREUR 403
               │
               ▼
        ┌──────────────────┐
        │ Charger formulaire│
        │ Centres primaires │
        └────────┬─────────┘
                 │
                 ▼
        ┌────────────────────────┐
        │ AFFICHER FORMULAIRE    │
        │ + Validation client JS │
        └─────────────┬──────────┘
                      │
                      │ Utilisateur remplit
                      │
                      ▼
┌─────────────────────────────┐
│ 2. SOUMISSION FORMULAIRE    │
│ POST /admin/centres/register│
└──────────────┬──────────────┘
               │
               ▼
        ┌──────────────────┐
        │ Vérifier Admin?  │
        └────────┬─────────┘
         oui    │   non
               │─────→ ERREUR 403
                │
                ▼
        ┌─────────────────┐
        │ VALIDER DONNÉES │
        │ ・Format code   │
        │ ・Unicité code  │
        │ ・Unicité user  │
        │ ・Longueur pwd  │
        │ ・Champs requis │
        └────────┬────────┘
         valide│   invalide
               │──────→ ERREUR 422 + Messages
                │
                ▼
        ┌────────────────┐
        │ HASH PASSWORD  │
        │ Bcrypt         │
        └────────┬───────┘
                 │
                 ▼
        ┌────────────────────────┐
        │ CRÉER CENTRE           │
        │ Centre::create()       │
        │ ・Tous les champs      │
        │ ・Status: 'actif'      │
        │ ・Timestamps           │
        └────────┬───────────────┘
                 │
                 ▼
        ┌────────────────────┐
        │ ENREGISTRER LOG     │
        │ LogActivity::create │
        │ ・Action            │
        │ ・Description       │
        │ ・User ID           │
        │ ・IP Address        │
        └────────┬───────────┘
                 │
                 ▼
        ┌────────────────────┐
        │ REDIRECTION        │
        │ → Dashboard        │
        │ + Message Success  │
        └────────┬───────────┘
                 │
                 ▼
              SUCCESS
```

---

## 🔀 FLUX DE MODIFICATION

```
START
  │
  ▼
┌──────────────────────────────────┐
│ PUT /admin/centres/api/{id}      │
│ JSON: {status, region, password} │
└──────────────┬───────────────────┘
               │
               ▼
        ┌──────────────────┐
        │ Vérifier Admin?  │
        └────────┬─────────┘
         oui    │   non
               │─────→ ERREUR 403
                │
                ▼
        ┌──────────────────┐
        │ Récupérer Centre │
        │ by ID            │
        └────────┬─────────┘
                 │ trouvé?
         oui    │   non
               │─────→ ERREUR 404
                │
                ▼
        ┌───────────────────┐
        │ VALIDER DONNÉES   │
        │ Selon type centre │
        └────────┬──────────┘
         valide│   invalide
               │──────→ ERREUR 422
                │
                ▼
        ┌────────────────────┐
        │ Sauvegarder ANCIEN │
        │ État du centre     │
        └────────┬───────────┘
                 │
                 ▼
        ┌────────────────────┐
        │ HASH password si   │
        │ fourni             │
        └────────┬───────────┘
                 │
                 ▼
        ┌────────────────────┐
        │ METTRE À JOUR      │
        │ Centre::update()   │
        └────────┬───────────┘
                 │
                 ▼
        ┌────────────────────┐
        │ ENREGISTRER LOG    │
        │ Ancien vs Nouveau  │
        └────────┬───────────┘
                 │
                 ▼
        ┌────────────────────┐
        │ RETOURNER JSON     │
        │ Success + Données  │
        └────────┬───────────┘
                 │
                 ▼
              SUCCESS
```

---

## 🗑️ FLUX DE SUPPRESSION

```
START
  │
  ▼
┌──────────────────────────────┐
│ DELETE /admin/centres/api/{id}│
└──────────────┬───────────────┘
               │
               ▼
        ┌──────────────────┐
        │ Vérifier Admin?  │
        └────────┬─────────┘
         oui    │   non
               │─────→ ERREUR 403
                │
                ▼
        ┌──────────────────┐
        │ Récupérer Centre │
        │ by ID            │
        └────────┬─────────┘
                 │ trouvé?
         oui    │   non
               │─────→ ERREUR 404
                │
                ▼
        ┌──────────────────┐
        │ Est Primaire?    │
        └────────┬─────────┘
                 │
        oui     │     non
         │      │      │
         ▼      │      ▼
    ┌────────┐ │   (Suppression OK)
    │ A des  │ │
    │ Centre │ │
    │Second? │ │
    └─┬──────┘ │
   oui│   non  │
      │──┐     │
         │     │
       ERREUR 400
         │     │
         └─────┼──→ Aucun centre secondaire
               │
               ▼
        ┌────────────────────┐
        │ SUPPRIMER CENTRE   │
        │ Centre::delete()   │
        └────────┬───────────┘
                 │
                 ▼
        ┌────────────────────┐
        │ ENREGISTRER LOG    │
        │ Suppression        │
        └────────┬───────────┘
                 │
                 ▼
        ┌────────────────────┐
        │ RETOURNER JSON     │
        │ Success            │
        └────────┬───────────┘
                 │
                 ▼
              SUCCESS
```

---

## 📊 STRUCTURE DE LA TABLE `centres`

```
┌──────────────────────────────────────────────┐
│              Table: centres                   │
├──────────────────────────────────────────────┤
│ id (PK)                 │ int unsigned       │
├─────────────────────────┼────────────────────┤
│ CHAMPS COMMUNS                               │
├──────────────────────────────────────────────┤
│ center_code (UNIQUE)    │ string             │
│ center_type             │ enum               │
│ username (UNIQUE)       │ string             │
│ password                │ string (hashed)    │
│ agent_role              │ enum               │
│ region                  │ string             │
│ status                  │ enum               │
├──────────────────────────────────────────────┤
│ CHAMPS CENTRE PRIMAIRE                       │
├──────────────────────────────────────────────┤
│ townhall_name           │ string (nullable)  │
│ municipality            │ string (nullable)  │
│ city                    │ string (nullable)  │
│ approval_number         │ string (nullable)  │
├──────────────────────────────────────────────┤
│ CHAMPS CENTRE SECONDAIRE                     │
├──────────────────────────────────────────────┤
│ office_name             │ string (nullable)  │
│ neighborhood            │ string (nullable)  │
│ primary_center_id       │ int FK (nullable)  │
├──────────────────────────────────────────────┤
│ TIMESTAMPS                                   │
├──────────────────────────────────────────────┤
│ created_at              │ timestamp          │
│ updated_at              │ timestamp          │
└──────────────────────────────────────────────┘
```

---

## 🔗 RELATIONS ENTRE MODÈLES

```
┌──────────────────┐
│ Centre (Primary) │
└────────┬─────────┘
         │
         │ one-to-many
         │
         ▼
    ┌──────────────────────┐
    │ Centre (Secondary)   │
    │ primary_center_id FK │
    └──────────────────────┘


┌──────────────────┐        ┌──────────────────┐
│ User (Admin)     │        │ LogActivity      │
└────────┬─────────┘        └────────┬─────────┘
         │                          │
         │ one-to-many            │ user_id FK
         │                          │
         ▼                          │
    ┌──────────────────┐            │
    │ LogActivity      │◄───────────┘
    │ user_id FK       │
    └──────────────────┘
```

---

## 🎭 RÔLES ET PERMISSIONS

```
┌─────────────────────────────────────────────┐
│            CONTRÔLE D'ACCÈS                  │
├─────────────────────────────────────────────┤
│                                             │
│  Utilisateur Non Connecté                   │
│  ├─ Accès Refusé (302 redirect)            │
│  │  ├─ /admin/centres/register             │
│  │  └─ /admin/centres/api/*                │
│  │                                          │
│  └─ Message: "Accès non autorisé"          │
│                                             │
│  ───────────────────────────────────────   │
│                                             │
│  Utilisateur Non-Admin                      │
│  ├─ Accès Refusé (403 Forbidden)           │
│  │  ├─ /admin/centres/register             │
│  │  └─ /admin/centres/api/*                │
│  │                                          │
│  └─ Message: "Non autorisé"                │
│                                             │
│  ───────────────────────────────────────   │
│                                             │
│  Utilisateur Admin                          │
│  ├─ Accès Complet                          │
│  │  ├─ Créer centre (store)                │
│  │  ├─ Lister centre (getCentres)          │
│  │  ├─ Voir détails (show)                 │
│  │  ├─ Modifier (update)                   │
│  │  ├─ Supprimer (delete)                  │
│  │  ├─ Changer statut (changeStatus)       │
│  │  ├─ Stats (getStats)                    │
│  │  └─ Vérifier dispo (check*)             │
│  │                                          │
│  └─ Message: "Opération réussie"           │
│                                             │
└─────────────────────────────────────────────┘
```

---

## 🧪 ARCHITECTURE DES TESTS

```
┌──────────────────────────────────────┐
│     CentreManagementTest             │
├──────────────────────────────────────┤
│                                      │
│ ✅ 30+ Tests Unitaires              │
│                                      │
│ ├─ Affichage Formulaire             │
│ │  └─ test_show_register_form       │
│ │                                   │
│ ├─ Création                         │
│ │  ├─ test_create_primary           │
│ │  ├─ test_create_secondary         │
│ │  └─ test_validation_*             │
│ │                                   │
│ ├─ Récupération                    │
│ │  ├─ test_get_centres_list         │
│ │  ├─ test_filter_*                 │
│ │  ├─ test_search_*                 │
│ │  └─ test_show_centre_details      │
│ │                                   │
│ ├─ Modification                    │
│ │  ├─ test_update_centre            │
│ │  └─ test_update_password          │
│ │                                   │
│ ├─ Suppression                     │
│ │  ├─ test_delete_centre            │
│ │  └─ test_cannot_delete_primary    │
│ │                                   │
│ ├─ Statuts                         │
│ │  └─ test_change_status            │
│ │                                   │
│ ├─ Statistiques                    │
│ │  └─ test_get_statistics           │
│ │                                   │
│ ├─ Vérifications                   │
│ │  ├─ test_check_code_availability  │
│ │  └─ test_check_username_avail     │
│ │                                   │
│ └─ Permissions                     │
│    ├─ test_non_admin_cannot_create  │
│    └─ test_non_admin_cannot_access  │
│                                      │
└──────────────────────────────────────┘
```

---

## 📈 FLUX DE DONNÉES

```
Frontend (Vue/JS)
  │
  │ Form Data / JSON
  ├─────────────────────────────────┐
  │                                 │
  ▼                                 ▼
Routes                         API Routes
 GET ─────→ showRegisterForm ─→ View
 POST ────→ store() ────────→ Redirect/Error
            │
            ▼
         Controller
         │
         ├─ Validate
         ├─ Business Logic
         ├─ Logging
         │
         ▼
         Models (Eloquent)
         │
         ├─ Centre
         ├─ LogActivity
         │
         ▼
         Database
         │
         ├─ centres table
         └─ log_activities table
         │
         ▼
         Response JSON
         │
         ▼
Frontend Display
```

---

## ⚡ PERFORMANCE

```
┌──────────────────────────────────────┐
│      OPTIMISATIONS                   │
├──────────────────────────────────────┤
│                                      │
│ ✅ Index sur:                        │
│    - center_code (UNIQUE)           │
│    - username (UNIQUE)               │
│    - status                          │
│    - region                          │
│    - primary_center_id               │
│    - created_at                      │
│                                      │
│ ✅ Pagination:                       │
│    - Défaut: 15 par page            │
│    - Configurable: ?per_page=50     │
│                                      │
│ ✅ Lazy Loading:                    │
│    - Relations chargées si besoin    │
│    - Évite les N+1 queries          │
│                                      │
│ ✅ Caching:                         │
│    - Statistiques peuvent être      │
│      mises en cache                  │
│                                      │
└──────────────────────────────────────┘
```

---

## 🔐 SÉCURITÉ

```
┌──────────────────────────────────────┐
│      COUCHES DE SÉCURITÉ             │
├──────────────────────────────────────┤
│                                      │
│ 1️⃣ AUTHENTIFICATION                │
│    └─ Auth::check()                 │
│       └─ Session utilisateur        │
│                                      │
│ 2️⃣ AUTORISATION                   │
│    └─ Auth::user()->role === 'admin'
│       └─ Vérification de rôle       │
│                                      │
│ 3️⃣ VALIDATION                     │
│    ├─ Format (regex)                │
│    ├─ Unicité (base de données)     │
│    ├─ Longueur (min/max)            │
│    └─ Type (enum)                   │
│                                      │
│ 4️⃣ HACHAGE                        │
│    └─ Hash::make() → bcrypt         │
│       └─ Mots de passe              │
│                                      │
│ 5️⃣ PROTECTION CSRF                │
│    └─ X-CSRF-TOKEN                 │
│       └─ Prévention CSRF            │
│                                      │
│ 6️⃣ AUDIT LOGGING                  │
│    ├─ User ID                       │
│    ├─ Action                        │
│    ├─ Timestamp                     │
│    └─ IP Address                    │
│                                      │
│ 7️⃣ GESTION DES ERREURS            │
│    ├─ 403 - Non autorisé            │
│    ├─ 404 - Non trouvé              │
│    ├─ 422 - Validation échouée      │
│    └─ 500 - Erreur serveur          │
│                                      │
│ 8️⃣ RESTRICTIONS                   │
│    └─ Impossible de supprimer       │
│       un centre primaire avec       │
│       centres secondaires associés  │
│                                      │
└──────────────────────────────────────┘
```

---

**Diagrammes créés:** 8  
**Niveaux d'abstraction:** 5  
**Points de sécurité:** 8  

Tous les diagrammes sont textuels et copiables! 📋
