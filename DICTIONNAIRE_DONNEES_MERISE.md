# DICTIONNAIRE DE DONNÉES - MERISE
## Système de Gestion des Actes d'État Civil

---

## 1. TABLE UTILISATEURS (users)

| **Code attribut** | **Désignation** | **Type de donnée** | **Longueur** | **Contraintes** | **Description** |
|---|---|---|---|---|---|
| id | Clé primaire utilisateur | Entier Auto | 20 | PK, NOT NULL | Identifiant unique de l'utilisateur |
| nom | Nom de l'utilisateur | Chaîne | 120 | NOT NULL | Nom patronymique ou nom de famille |
| prenom | Prénom de l'utilisateur | Chaîne | 120 | NOT NULL | Prénom della personne |
| username | Nom d'utilisateur | Chaîne | 255 | UNIQUE, NULL | Identifiant de connexion (optionnel pour citoyens) |
| email | Adresse email | Chaîne | 255 | UNIQUE, NOT NULL | Adresse email de contact |
| email_verified_at | Date de vérification email | Horodatage | - | NULL | Date/heure de vérification de l'email |
| telephone | Numéro de téléphone | Chaîne | 40 | NULL | Numéro de téléphone principal |
| adresse | Adresse postale | Chaîne | 190 | NULL | Adresse complète de l'utilisateur |
| avatar_path | Chemin de l'avatar | Chaîne | 255 | NULL | Chemin du fichier d'avatar/photo |
| password | Mot de passe | Chaîne | 255 | NOT NULL | Mot de passe hashé (bcrypt) |
| role | Rôle dans le système | Énumération | - | NOT NULL, DEFAULT 'citoyen' | `citoyen` \| `officier` \| `admin` \| `sante` \| `centre-etat-civil` |
| is_blocked | Compte bloqué | Booléen | 1 | DEFAULT false | Indicateur de blocage du compte |
| remember_token | Token "Se souvenir" | Chaîne | 100 | NULL | Token pour la fonctionnalité "Remember me" |
| created_at | Créé le | Horodatage | - | NOT NULL, AUTO | Horodatage de création |
| updated_at | Modifié le | Horodatage | - | NOT NULL, AUTO | Horodatage de dernière modification |

**Index** : `email`, `username`, `role`, `is_blocked`

---

## 2. TABLE SESSIONS (sessions)

| **Code attribut** | **Désignation** | **Type de donnée** | **Longueur** | **Contraintes** | **Description** |
|---|---|---|---|---|---|
| id | Clé primaire session | Chaîne | 255 | PK, NOT NULL | Identifiant unique de session |
| user_id | Clé étrangère utilisateur | Entier | 20 | FK(users), NULL, INDEX | Référence à l'utilisateur |
| ip_address | Adresse IP | Chaîne | 45 | NULL | Adresse IP du client |
| user_agent | User Agent navigateur | Texte | - | NULL | Informations du navigateur/client |
| payload | Données de session | Texte long | - | NOT NULL | Données sérialisées de session (JSON) |
| last_activity | Dernière activité | Entier | 11 | INDEX | Timestamp Unix de la dernière activité |

**Index** : `user_id`, `last_activity`

---

## 3. TABLE CENTRES (centres)

| **Code attribut** | **Désignation** | **Type de donnée** | **Longueur** | **Contraintes** | **Description** |
|---|---|---|---|---|---|
| id | Clé primaire centre | Entier Auto | 20 | PK, NOT NULL | Identifiant unique du centre |
| user_id | Clé étrangère utilisateur | Entier | 20 | FK(users), NULL | Responsable/gestionnaire du centre |
| center_code | Code du centre | Chaîne | 30 | UNIQUE, INDEX | Code d'identification unique du centre |
| center_name | Nom du centre | Chaîne | 255 | NULL | Nom affiché du centre (alternative) |
| nom | Nom complet du centre | Chaîne | 255 | NULL | Nom officiel du centre |
| center_type | Type de centre | Énumération | - | NULL | `primary` pour centre principal \| `secondary` pour centre secondaire |
| townhall_name | Nom de la mairie | Chaîne | 255 | NULL | Nom de la mairie (pour centre primaire) |
| office_name | Nom du bureau | Chaîne | 255 | NULL | Nom du bureau annexe (pour centre secondaire) |
| municipality | Municipalité | Chaîne | 120 | NULL | Code ou nom de la commune |
| commune | Commune | Chaîne | 120 | INDEX | Commune d'implantation |
| region | Région | Chaîne | 120 | INDEX | Région administrative |
| department | Département | Chaîne | 120 | INDEX | Département administratif |
| departement | Département (alternatif) | Chaîne | 120 | NULL | Autre format de département |
| city | Ville | Chaîne | 120 | NULL | Ville principale |
| locality | Localité | Chaîne | 120 | INDEX | Localité/quartier précis |
| neighborhood | Quartier | Chaîne | 120 | NULL | Quartier ou secteur |
| address | Adresse | Chaîne | 190 | NULL | Adresse complète du centre |
| approval_number | Numéro d'approbation | Chaîne | 100 | NULL | Numéro d'agrément/approbation |
| phone | Téléphone | Chaîne | 40 | NULL | Numéro de téléphone |
| username | Nom utilisateur centre | Chaîne | 255 | UNIQUE, NULL | Identifiant de connexion du centre |
| password | Mot de passe centre | Chaîne | 255 | NULL | Mot de passe du centre (si applicable) |
| agent_role | Rôle de l'agent | Énumération | - | NULL | `officer` \| `assistant` \| `archivist` \| `cashier` \| `maire` \| `director` |
| primary_center_id | Clé étrangère centre primaire | Entier | 20 | FK(centres), NULL | Référence au centre primaire (si secondaire) |
| status | Statut du centre | Énumération | - | DEFAULT 'actif', INDEX | `actif` \| `inactif` \| `suspendu` \| `bloque` |
| is_active | Centre actif | Booléen | 1 | DEFAULT true, INDEX | Indicateur d'activité du centre |
| created_at | Créé le | Horodatage | - | NOT NULL, AUTO | Horodatage de création |
| updated_at | Modifié le | Horodatage | - | NOT NULL, AUTO | Horodatage de dernière modification |
| deleted_at | Supprimé le | Horodatage | - | NULL | Horodatage de suppression logique (soft delete) |

**Index** : `center_code`, `user_id`, `commune`, `department`, `region`, `locality`, `is_active`, `status`

**Clés étrangères** :
- `user_id` → `users.id` (ON DELETE SET NULL)
- `primary_center_id` → `centres.id` (ON DELETE SET NULL)

---

## 4. TABLE ACTES (actes)

| **Code attribut** | **Désignation** | **Type de donnée** | **Longueur** | **Contraintes** | **Description** |
|---|---|---|---|---|---|
| id | Clé primaire acte | Entier Auto | 20 | PK, NOT NULL | Identifiant unique de l'acte |
| centre_id | Clé étrangère centre | Entier | 20 | FK(centres), NOT NULL | Référence au centre d'enregistrement |
| numero_acte | Numéro de l'acte | Chaîne | 255 | UNIQUE, NOT NULL | Numéro d'enregistrement unique |
| type_acte | Type de l'acte | Énumération | - | DEFAULT 'naissance' | `naissance` \| `mariage` \| `deces` \| etc. |
| date_naissance | Date de naissance | Date | - | NOT NULL | Date de naissance de l'enfant |
| lieu_naissance | Lieu de naissance | Chaîne | 255 | NOT NULL | Localité de naissance |
| nom_enfant | Nom de l'enfant | Chaîne | 120 | NOT NULL | Prénom(s) de l'enfant |
| prenom_enfant | Prénom de l'enfant | Chaîne | 120 | NOT NULL | Prénoms donnés à l'enfant |
| sexe | Sexe | Énumération | - | NOT NULL | `M` = Masculin \| `F` = Féminin |
| nom_pere | Nom du père | Chaîne | 120 | NULL | Nom du père (si connu) |
| prenom_pere | Prénom du père | Chaîne | 120 | NULL | Prénom(s) du père |
| nom_mere | Nom de la mère | Chaîne | 120 | NOT NULL | Nom de la mère |
| prenom_mere | Prénom de la mère | Chaîne | 120 | NOT NULL | Prénom(s) de la mère |
| date_declaration | Date de déclaration | Date | - | NOT NULL | Date de toute la déclaration à l'état-civil |
| status | Statut de l'acte | Énumération | - | DEFAULT 'en_attente' | `en_attente` \| `valide` \| `rejete` |
| fichier_num | Fichier numérisé | Chaîne | 255 | NULL | Chemin ou référence du fichier scanné |
| created_at | Créé le | Horodatage | - | NOT NULL, AUTO | Horodatage de création |
| updated_at | Modifié le | Horodatage | - | NOT NULL, AUTO | Horodatage de dernière modification |

**Index** : `numero_acte`, `centre_id`, `date_naissance`, `status`

**Clés étrangères** :
- `centre_id` → `centres.id` (ON DELETE CASCADE)

---

## 5. TABLE DEMANDES (demandes)

| **Code attribut** | **Désignation** | **Type de donnée** | **Longueur** | **Contraintes** | **Description** |
|---|---|---|---|---|---|
| id | Clé primaire demande | Entier Auto | 20 | PK, NOT NULL | Identifiant unique de la demande |
| user_id | Clé étrangère utilisateur | Entier | 20 | FK(users), NOT NULL | Demandeur (citoyen) |
| centre_id | Clé étrangère centre | Entier | 20 | FK(centres), NULL | Centre traité (si applicable) |
| acte_id | Clé étrangère acte | Entier | 20 | FK(actes), NULL | Acte référencé (si applicable) |
| reference | Référence demande | Chaîne | 40 | UNIQUE, INDEX | Numéro de référence externe |
| tracking_number | Numéro de suivi | Chaîne | 40 | UNIQUE, INDEX | Numéro de suivi pour le citoyen |
| type | Type de demande | Énumération | 30 | NOT NULL, INDEX | `acte_naissance` \| `duplicata` \| etc. |
| status | Statut de la demande | Énumération | 30 | DEFAULT 'en_attente', INDEX | `en_attente` \| `en_cours` \| `pieces_manquantes` \| `validee` \| `rejetee` \| `disponible` |
| details | Détails de la demande | JSON | - | NULL | Données JSON des détails |
| documents | Fichiers fournis | JSON | - | NULL | Liste JSON des documents fournis |
| payload | Données additionnelles | JSON | - | NULL | Données JSON additionnelles |
| required_documents | Documents requis | JSON | - | NULL | Liste JSON des documents requis |
| uploaded_documents_path | Chemin docs chargés | Chaîne | 255 | NULL | Chemin du dossier des documents |
| extra_documents_path | Chemin docs supplémentaires | Chaîne | 255 | NULL | Chemin pour documents additionnels |
| missing_documents | Documents manquants | JSON | - | NULL | Liste JSON des documents manquants |
| rejection_reason | Motif de rejet | Texte | - | NULL | Raison du rejet si applicable |
| validated_at | Validée le | Horodatage | - | NULL | Horodatage de validation |
| available_at | Disponible le | Horodatage | - | NULL | Horodatage de disponibilité |
| created_at | Créée le | Horodatage | - | NOT NULL, AUTO | Horodatage de création |
| updated_at | Modifiée le | Horodatage | - | NOT NULL, AUTO | Horodatage de dernière modification |

**Index** : `user_id`, `centre_id`, `reference`, `tracking_number`, `type`, `status`

**Clés étrangères** :
- `user_id` → `users.id` (ON DELETE CASCADE)
- `centre_id` → `centres.id` (ON DELETE SET NULL)
- `acte_id` → `actes.id` (ON DELETE SET NULL)

---

## 6. TABLE JOURNAUX D'ACTIVITÉ (log_activities)

| **Code attribut** | **Désignation** | **Type de donnée** | **Longueur** | **Contraintes** | **Description** |
|---|---|---|---|---|---|
| id | Clé primaire log | Entier Auto | 20 | PK, NOT NULL | Identifiant unique du log |
| user_id | Clé étrangère utilisateur | Entier | 20 | FK(users), NULL | Utilisateur auteur de l'action |
| action | Action effectuée | Chaîne | 255 | NOT NULL | Nom de l'action (ex: CREATE, UPDATE, DELETE) |
| description | Description détaillée | Texte | - | NULL | Description textuelle de l'action |
| ip_address | Adresse IP | Chaîne | 45 | NULL | Adresse IP du client |
| user_agent | User Agent | Texte | - | NULL | Informations du navigateur |
| metadata | Métadonnées | JSON | - | NULL | Données JSON supplémentaires |
| created_at | Créé le | Horodatage | - | NOT NULL, AUTO | Horodatage de création |
| updated_at | Modifié le | Horodatage | - | NOT NULL, AUTO | Horodatage de dernière modification |

**Index** : `user_id`, `action`

**Clés étrangères** :
- `user_id` → `users.id` (ON DELETE CASCADE)

---

## 7. TABLE ALERTES DE SÉCURITÉ (security_alerts)

| **Code attribut** | **Désignation** | **Type de donnée** | **Longueur** | **Contraintes** | **Description** |
|---|---|---|---|---|---|
| id | Clé primaire alerte | Entier Auto | 20 | PK, NOT NULL | Identifiant unique de l'alerte |
| user_id | Clé étrangère utilisateur | Entier | 20 | FK(users), NULL | Utilisateur concerné |
| type | Type d'alerte | Chaîne | 255 | NOT NULL | Catégorie de l'alerte (tentative_connexion, accès_non_autorisé, etc.) |
| message | Message d'alerte | Texte | - | NOT NULL | Message détaillé de l'alerte |
| severity | Niveau de gravité | Énumération | - | DEFAULT 'medium' | `low` \| `medium` \| `high` \| `critical` |
| ip_address | Adresse IP | Chaîne | 45 | NULL | Adresse IP impliquée |
| resolved_at | Résolue le | Horodatage | - | NULL | Horodatage de résolution |
| metadata | Métadonnées | JSON | - | NULL | Données JSON supplémentaires |
| created_at | Créée le | Horodatage | - | NOT NULL, AUTO | Horodatage de création |
| updated_at | Modifiée le | Horodatage | - | NOT NULL, AUTO | Horodatage de dernière modification |

**Index** : `user_id`, `type`, `severity`

**Clés étrangères** :
- `user_id` → `users.id` (ON DELETE CASCADE)

---

## 8. TABLE CENTRES DE SANTÉ (centre_santes)

| **Code attribut** | **Désignation** | **Type de donnée** | **Longueur** | **Contraintes** | **Description** |
|---|---|---|---|---|---|
| id | Clé primaire centre de santé | Entier Auto | 20 | PK, NOT NULL | Identifiant unique du centre |
| user_id | Clé étrangère utilisateur | Entier | 20 | FK(users), NULL | Responsable du centre de santé |
| nom | Nom du centre | Chaîne | 255 | NOT NULL | Dénomination officielle |
| type | Type de structure | Chaîne | 255 | DEFAULT 'hopital' | `hopital` \| `clinique` \| `dispensaire` \| etc. |
| code_agrement | Numéro d'agrément | Chaîne | 255 | UNIQUE, NOT NULL | Code d'agrément sanitaire |
| directeur | Nom du directeur | Chaîne | 255 | NOT NULL | Directeur/gestionnaire |
| telephone | Téléphone | Chaîne | 40 | UNIQUE, NOT NULL | Numéro de téléphone |
| email | Adresse email | Chaîne | 255 | UNIQUE, NOT NULL | Contact email |
| region | Région | Chaîne | 120 | NOT NULL | Région administrative |
| departement | Département | Chaîne | 120 | NULL | Département administratif |
| ville | Ville | Chaîne | 120 | NOT NULL | Localité principale |
| commune | Commune | Chaîne | 120 | NULL | Commune d'implantation |
| quartier | Quartier | Chaîne | 120 | NULL | Quartier/secteur |
| status | Statut du centre | Énumération | - | DEFAULT 'actif' | `actif` \| `inactif` |
| created_at | Créé le | Horodatage | - | NOT NULL, AUTO | Horodatage de création |
| updated_at | Modifié le | Horodatage | - | NOT NULL, AUTO | Horodatage de dernière modification |

**Index** : `user_id`, `code_agrement`, `region`, `ville`

**Clés étrangères** :
- `user_id` → `users.id` (ON DELETE SET NULL)

---

## 9. TABLE DÉCLARATIONS DE NAISSANCE (birth_declarations)

| **Code attribut** | **Désignation** | **Type de donnée** | **Longueur** | **Contraintes** | **Description** |
|---|---|---|---|---|---|
| id | Clé primaire déclaration | Entier Auto | 20 | PK, NOT NULL | Identifiant unique |
| user_id | Clé étrangère utilisateur | Entier | 20 | FK(users), NOT NULL | Structure sanitaire déclarante |
| dossier_number | Numéro de dossier | Chaîne | 255 | UNIQUE, NULL, INDEX | Identifiant métier (ex: H-2026-00001) |
| mother_full_name | Nom complet mère | Chaîne | 255 | NOT NULL | Dénomination complète de la mère |
| mother_cni_number | Numéro CNI mère | Chaîne | 30 | NOT NULL | Numéro de pièce d'identité de la mère |
| child_sex | Sexe enfant | Énumération | - | NOT NULL | `M` = Masculin \| `F` = Féminin |
| child_weight_kg | Poids enfant (kg) | Décimal(4,1) | - | NULL | Poids à la naissance en kilogrammes |
| delivery_type | Type d'accouchement | Énumération | - | DEFAULT 'normal' | `normal` \| `cesarienne` \| `instrumental` |
| birth_date | Date de naissance | Date | - | NOT NULL, INDEX | Date exacte de la naissance |
| birth_time | Heure de naissance | Chaîne | 5 | NOT NULL | Heure au format HH:MM |
| doctor_name | Nom du médecin | Chaîne | 255 | NOT NULL | Praticien ayant assisté |
| department | Département/Service | Chaîne | 120 | NULL | Service médical d'accouchement |
| certificate_path | Chemin certificat | Chaîne | 255 | NULL | Chemin du certificat numérisé |
| status | Statut déclaration | Énumération | - | DEFAULT 'draft', INDEX | `draft` \| `awaiting_signature` \| `sending` \| `validated` \| `rejected` |
| rejection_reason | Motif de rejet | Chaîne | 255 | NULL | Raison du rejet |
| transmitted_at | Transmise le | Horodatage | - | NULL | Horodatage de transmission |
| validated_at | Validée le | Horodatage | - | NULL | Horodatage de validation |
| created_at | Créée le | Horodatage | - | NOT NULL, AUTO | Horodatage de création |
| updated_at | Modifiée le | Horodatage | - | NOT NULL, AUTO | Horodatage de dernière modification |

**Index** : `user_id`, `dossier_number`, `status`, `birth_date`, `mother_full_name`

**Clés étrangères** :
- `user_id` → `users.id` (ON DELETE CASCADE)

---

## 10. TABLE PUBLICATIONS (publications)

| **Code attribut** | **Désignation** | **Type de donnée** | **Longueur** | **Contraintes** | **Description** |
|---|---|---|---|---|---|
| id | Clé primaire publication | Entier Auto | 20 | PK, NOT NULL | Identifiant unique |
| centre_id | Clé étrangère centre | Entier | 20 | FK(centres), NULL | Centre ayant publié l'acte |
| acte_number | Numéro de l'acte | Chaîne | 80 | INDEX, NOT NULL | Référence de l'acte publié |
| child_full_name | Nom complet enfant | Chaîne | 190 | INDEX, NOT NULL | Identité de l'enfant |
| birth_date | Date de naissance | Date | - | NULL, INDEX | Date de la naissance |
| status | Statut publication | Chaîne | 20 | DEFAULT 'published', INDEX | `published` \| `draft` \| `archived` |
| published_at | Publiée le | Horodatage | - | NULL | Horodatage de publication |
| pdf_path | Chemin du PDF | Chaîne | 255 | NULL | Chemin du fichier PDF généré |
| created_at | Créée le | Horodatage | - | NOT NULL, AUTO | Horodatage de création |
| updated_at | Modifiée le | Horodatage | - | NOT NULL, AUTO | Horodatage de dernière modification |

**Index** : `centre_id`, `acte_number`, `child_full_name`, `birth_date`, `status`

**Clés étrangères** :
- `centre_id` → `centres.id` (ON DELETE SET NULL)

---

## 11. TABLE HISTORIQUE STATUT DEMANDES (demande_status_histories)

| **Code attribut** | **Désignation** | **Type de donnée** | **Longueur** | **Contraintes** | **Description** |
|---|---|---|---|---|---|
| id | Clé primaire historique | Entier Auto | 20 | PK, NOT NULL | Identifiant unique |
| demande_id | Clé étrangère demande | Entier | 20 | FK(demandes), NOT NULL | Demande concernée |
| changed_by_user_id | Clé étrangère utilisateur | Entier | 20 | FK(users), NULL | Responsable du changement |
| status | Statut enregistré | Chaîne | 30 | INDEX, NOT NULL | Statut à cet instant |
| comment | Commentaire | Texte | - | NULL | Remarques du changement |
| created_at | Créé le | Horodatage | - | NOT NULL, AUTO | Horodatage de création |
| updated_at | Modifié le | Horodatage | - | NOT NULL, AUTO | Horodatage de dernière modification |

**Index** : `demande_id`, `status`, `changed_by_user_id`

**Clés étrangères** :
- `demande_id` → `demandes.id` (ON DELETE CASCADE)
- `changed_by_user_id` → `users.id` (ON DELETE SET NULL)

---

## DIAGRAMME ENTITÉ-ASSOCIATION (MCD - MERISE)

```
┌─────────────────────┐
│      UTILISATEURS   │
├─────────────────────┤
│ id (PK)             │
│ nom                 │
│ prenom              │
│ email (UNIQUE)      │
│ username (UNIQUE)   │
│ password            │
│ telephone           │
│ adresse             │
│ avatar_path         │
│ role (ENUM)         │
│ is_blocked (BOOL)   │
│ created_at          │
│ updated_at          │
└──────────┬──────────┘
           │ 1
           │
      ┌────┴────┐
      │          │ n
      │    ┌─────────────────┐
      │    │      CENTRES    │
      │    ├─────────────────┤
      │    │ id (PK)         │
      │    │ user_id (FK)    │
      │    │ center_code     │
      │    │ center_type     │
      │    │ nom             │
      │    │ region          │
      │    │ commune         │
      │    │ status          │
      │    │ created_at      │
      │    └────────┬────────┘
      │             │ 1
      │             │
      │        ┌────┴───────────┐
      │    ┌───┴──────────────┐ │ n
      │    │   PUBLICATIONS   │ │
      │    ├──────────────────┤ │
      │    │ id (PK)          │ │
      │    │ centre_id (FK)   │ │
      │    │ acte_number      │ │
      │    │ child_full_name  │ │
      │    │ status           │ │
      │    │ published_at     │ │
      │    └──────────────────┘ │
      │                         │
      │    ┌────────────────┐   │
      │    │     ACTES      │◄──┘
      │    ├────────────────┤
      └────┤ id (PK)        │
      n │  │ centre_id (FK) │
        │  │ numero_acte    │
        │  │ type_acte      │
        │  │ date_naissance │
        │  │ nom_enfant     │
        │  │ status         │
        │  │ created_at     │
        │  └────────┬───────┘
        │           │ 1
        └───────────┤
                    │ n
            ┌───────┴────────┐
            │    DEMANDES    │
            ├────────────────┤
            │ id (PK)        │
            │ user_id (FK)   │
            │ centre_id (FK) │
            │ acte_id (FK)   │
            │ reference      │
            │ type           │
            │ status         │
            │ created_at     │
            └────┬───────────┘
                 │ 1
                 │
           ┌─────┴──────────────────┐
           │  DEMANDE_STATUS_       │
           │    HISTORIES           │
           ├────────────────────────┤
           │ id (PK)                │
           │ demande_id (FK)        │
           │ changed_by_user_id (FK)│
           │ status                 │
           │ comment                │
           │ created_at             │
           └────────────────────────┘

┌─────────────────────────┐
│   BIRTH_DECLARATIONS    │
├─────────────────────────┤
│ id (PK)                 │
│ user_id (FK)            │
│ dossier_number (UNIQUE) │
│ mother_full_name        │
│ mother_cni_number       │
│ child_sex               │
│ child_weight_kg         │
│ birth_date              │
│ birth_time              │
│ doctor_name             │
│ status (ENUM)           │
│ certificate_path        │
│ created_at              │
└─────────────────────────┘

┌─────────────────────────┐
│    CENTRE_SANTES        │
├─────────────────────────┤
│ id (PK)                 │
│ user_id (FK)            │
│ nom                     │
│ type                    │
│ code_agrement (UNIQUE)  │
│ directeur               │
│ telephone (UNIQUE)      │
│ email (UNIQUE)          │
│ region                  │
│ ville                   │
│ status                  │
│ created_at              │
└─────────────────────────┘

┌─────────────────────────┐
│    LOG_ACTIVITIES       │
├─────────────────────────┤
│ id (PK)                 │
│ user_id (FK)            │
│ action                  │
│ description             │
│ ip_address              │
│ user_agent              │
│ metadata (JSON)         │
│ created_at              │
└─────────────────────────┘

┌─────────────────────────┐
│   SECURITY_ALERTS       │
├─────────────────────────┤
│ id (PK)                 │
│ user_id (FK)            │
│ type                    │
│ message                 │
│ severity (ENUM)         │
│ ip_address              │
│ resolved_at             │
│ metadata (JSON)         │
│ created_at              │
└─────────────────────────┘

┌─────────────────────────┐
│      SESSIONS           │
├─────────────────────────┤
│ id (PK)                 │
│ user_id (FK)            │
│ ip_address              │
│ user_agent              │
│ payload (LONGTEXT)      │
│ last_activity           │
└─────────────────────────┘
```

---

## LÉGENDE ET CONVENTIONS MERISE

### **Symboles utilisés:**
- **PK** = Clé Primaire (Primary Key)
- **FK** = Clé Étrangère (Foreign Key)
- **UNIQUE** = Contrainte d'unicité
- **NOT NULL** = Obligatoire
- **NULL** = Optionnel
- **ENUM** = Énumération (liste de valeurs)
- **AUTO** = Auto-incrémentation
- **INDEX** = Indexé pour optimisation requête
- **BOOL** = Booléen (Vrai/Faux)
- **ON DELETE CASCADE** = Suppression en cascade
- **ON DELETE SET NULL** = Mise à zéro lors suppression

### **Types de données standardisés:**
- **Entier Auto** = INTEGER AUTO_INCREMENT
- **Chaîne** = VARCHAR(longueur)
- **Texte** = TEXT
- **Texte long** = LONGTEXT
- **Date** = DATE (Format: YYYY-MM-DD)
- **Horodatage** = TIMESTAMP
- **Booléen** = TINYINT(1)
- **JSON** = JSON (structure de données sérialisées)
- **Décimal** = DECIMAL(précision, échelle)
- **Énumération** = ENUM (liste discrète)

---

## DÉPENDANCES ENTRE TABLES

### **Intégrité Référentielle:**

1. **UTILISATEURS → SESSIONS** (1:n)
   - Un utilisateur peut avoir plusieurs sessions

2. **UTILISATEURS → CENTRES** (1:n)
   - Un utilisateur peut gérer plusieurs centres

3. **UTILISATEURS → ACTES** (via CENTRES) (1:n)
   - Les actes sont enregistrés par des centres gérés par des utilisateurs

4. **UTILISATEURS → DEMANDES** (1:n)
   - Un citoyen (utilisateur) peut faire plusieurs demandes

5. **UTILISATEURS → LOG_ACTIVITIES** (1:n)
   - Chaque action d'un utilisateur est enregistrée

6. **UTILISATEURS → SECURITY_ALERTS** (1:n)
   - Les alertes de sécurité sont liées aux utilisateurs

7. **UTILISATEURS → CENTRE_SANTES** (1:n)
   - Un utilisateur peut gérer un centre de santé

8. **UTILISATEURS → BIRTH_DECLARATIONS** (1:n)
   - Chaque déclaration est créée par une structure sanitaire (utilisateur)

9. **CENTRES → CENTRES** (Self-join, 1:n)
   - Un centre primaire peut avoir plusieurs centres secondaires

10. **CENTRES → ACTES** (1:n)
    - Un centre enregistre plusieurs actes

11. **CENTRES → DEMANDES** (1:n)
    - Un centre traite plusieurs demandes

12. **CENTRES → PUBLICATIONS** (1:n)
    - Un centre publie plusieurs actes

13. **ACTES → DEMANDES** (1:n)
    - Un acte peut référencé dans plusieurs demandes

14. **DEMANDES → DEMANDE_STATUS_HISTORIES** (1:n)
    - Une demande a un historique de changements de statut

---

## NOTES IMPORTANTES

1. **Polyvalence des CENTRES:** La table `centres` supporte plusieurs structures:
   - Centres d'état-civil (mairies et antennes)
   - Centres de santé (hôpitaux, cliniques)
   - Structures administratives

2. **Gestion des statuts:** Chaque entité importante dispose d'un statut pour suivre son cycle de vie

3. **Audit et traçabilité:** Toutes les tables disposent de `created_at` et `updated_at` pour l'audit

4. **Données sensibles:** Les mots de passe sont hashés, les données personnelles sont sécurisées

5. **Extensibilité:** Les colonnes JSON permettent de stocker des données additionnelles sans modifier le schéma

6. **Soft Delete:** La table `centres` utilise un soft delete avec `deleted_at` pour l'archivage

---

**Document généré le:** 28 février 2026  
**Version:** 1.0  
**Statut:** Documentation officielle
