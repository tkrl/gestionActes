# 📊 TABLEAU DE BORD ADMIN - GUIDE D'UTILISATION EN FRANÇAIS

## 🎯 Vue d'ensemble

Le tableau de bord admin de **MonActe.cm** est un espace de gestion centralisé permettant à l'administrateur de superviser:
- Les utilisateurs du système (citoyens, centres hospitaliers, centres d'état civil)
- Les demandes et actes générés
- Les centres d'état civil
- Les archives

---

## 🔐 Accès au Dashboard

### URL
```
http://votre-domaine.cm/admin/dashboard
```

### Authentification
1. Aller à `/admin/login`
2. Entrer vos identifiants admin
3. Cliquer sur "Connexion"
4. Vous êtes redirigé automatiquement vers `/admin/dashboard`

---

## 📑 FONCTIONNALITÉS PRINCIPALES

### 1️⃣ Gestion des Utilisateurs

#### 🔘 Où trouver?
**Sidebar gauche → Section "Principal" → "Gestion des utilisateurs"**

#### Qu'est-ce que tu peux faire?

**Étape 1: Choisir une catégorie**
```
┌─────────────────────────────────────┐
│ Modal "Gestion des utilisateurs"    │
├─────────────────────────────────────┤
│                                     │
│  [ Citoyens ]  [ Hôpitaux ]  [ Centres ] 
│                                     │
└─────────────────────────────────────┘
```

**Pour CITOYENS:**
- 👥 Nombre total de citoyens
- 📋 Liste complète avec:
  - Nom
  - Email
  - Téléphone
  - Statut (Actif/Bloqué)
- 🎮 Actions:
  - **Voir** - Afficher les détails
  - **Bloquer** - Empêcher l'accès (avec raison)
  - **Débloquer** - Rétablir l'accès

**Pour CENTRES HOSPITALIERS:**
- 🏥 Nombre total de centres
- 📋 Liste complète avec:
  - Nom du centre
  - Email
  - Téléphone
  - Région/Ville
- 🎮 Actions:
  - **Voir** - Afficher les détails
  - **Bloquer** - Empêcher l'accès (avec raison)
  - **Débloquer** - Rétablir l'accès

**Pour CENTRES D'ÉTAT CIVIL:**
- 🏢 Nombre total de centres
- 📋 Liste complète avec:
  - Code centre (ex: YD3001)
  - Nom du centre
  - Région/Ville
  - Email/Téléphone
  - Statut
- 🎮 Actions:
  - **Voir** - Afficher les détails
  - **Modifier** - Changer les informations ✏️
  - **Bloquer** - Empêcher l'accès
  - **Débloquer** - Rétablir l'accès

#### ⚠️ Bloquer un utilisateur

```
1. Cliquer sur l'icône "Bloquer" (🚫)
   ↓
2. Une modale s'affiche:
   ┌────────────────────────────────┐
   │ Bloquer un utilisateur         │
   ├────────────────────────────────┤
   │ Raison du blocage: *           │
   │ ┌──────────────────────────┐   │
   │ │ [Écrivez la raison ici]  │   │
   │ └──────────────────────────┘   │
   │                                │
   │ [Annuler]  [Bloquer]           │
   └────────────────────────────────┘
   ↓
3. Confirmer avec "Bloquer"
   ↓
4. L'utilisateur est bloqué et peut plus se connecter
```

#### ✏️ Modifier un centre d'état civil

```
1. Cliquer sur l'icône "Modifier" (✏️) pour un centre
   ↓
2. Une grande modale s'affiche avec:
   - Nom du centre
   - Code centre (lecture seule)
   - Région (dropdown)
   - Ville
   - Email
   - Téléphone
   - Adresse
   - Statut (Actif/Inactif/Maintenance/Bloqué)
   - Numéro d'agrément
   ↓
3. Modifier les champs souhaités
   ↓
4. Cliquer "Enregistrer les modifications"
   ↓
5. Les changements sont sauvegardés
```

---

### 2️⃣ Ajouter un Centre d'État Civil/Mairie

#### 🔘 Où trouver?
**Sidebar gauche → Section "Centres" → "Ajouter un centre"**

#### Conditions d'accès
✅ **SEULEMENT l'admin peut ajouter des centres**

#### Le formulaire

```
┌─────────────────────────────────────────┐
│ Ajouter un Nouveau Centre               │
├─────────────────────────────────────────┤
│                                         │
│ Code du Centre * : [YD3001]             │
│   Format: 2 lettres + 4 chiffres        │
│                                         │
│ Nom du Centre * : [Yaoundé 3]           │
│                                         │
│ Type de Centre * : [Primaire / Secondaire] │
│                                         │
│ ═ POUR CENTRE PRIMAIRE ═                │
│ Nom d'utilisateur * : [...]             │
│ Mot de passe * : [...]                  │
│ Rôle de l'agent * : [Responsable / ...]  │
│                                         │
│ ═ CHAMPS GÉNÉRAUX ═                     │
│ Région * : [Région sélectionnée]        │
│ Ville : [...]                           │
│ Email : [...]                           │
│ Téléphone : [...]                       │
│ Adresse : [...]                         │
│                                         │
│ [Retour]  [Envoyer]                    │
│                                         │
└─────────────────────────────────────────┘
```

#### Procédure de création

```
1. Cliquer sur "Ajouter un centre"
   ↓
2. Remplir le formulaire:
   - Code unique (ex: YD3001)
   - Nom complet du centre
   - Type (primaire ou secondaire)
   - Identifiants de connexion
   - Localisation et contact
   ↓
3. Valider les erreurs (le système vous dira si manque quelque chose)
   ↓
4. Cliquer "Envoyer"
   ↓
5. Centre créé! 
   - Email de notification envoyé au centre
   - Le centre peut désormais se connecter
   - Visible dans "Centres d'état civil"
```

---

### 3️⃣ Statistiques - Demandes et Actes

#### 📊 Où voir?
**En haut du dashboard, dans la barre d'en-tête (header)**

```
┌─────────────────────────────────────┐
│  TABLEAU DE BORD ADMIN              │
├─────────────────────────────────────┤
│                                     │
│  Demandes: 1,234                    │
│  Actes générés: 5,678               │
│                                     │
└─────────────────────────────────────┘
```

#### 📈 Données complètes

Le dashboard affiche aussi:

| Métrique | Description |
|----------|-------------|
| **Centres Actifs** | Nombre de centres d'état civil actifs |
| **Actes Numérisés** | Nombre d'actes scannés/archivés |
| **Utilisateurs** | Total de tous les utilisateurs |
| **Tendance** | Évolution mensuelle en % |

---

### 4️⃣ Archives

#### 🔘 Où trouver?
**Sidebar gauche → Section "Principal" → "Archives"**

#### Accès
- ✅ Admin (toujours)
- ✅ Centres d'état civil (si configuré)

#### Qu'y a-t-il?

```
┌───────────────────────────────────────────────┐
│ Archives des Actes                            │
├───────────────────────────────────────────────┤
│                                               │
│ ID │ Numéro  │ Type │ Centre │ Utilisateur  │ Date
│    │ Acte    │      │        │              │
├────┼─────────┼──────┼────────┼──────────────┼─────
│ 1  │ ACT-... │ ...  │ ...    │ ...          │ ...
│ 2  │ ACT-... │ ...  │ ...    │ ...          │ ...
│ 3  │ ACT-... │ ...  │ ...    │ ...          │ ...
│                                               │
│ [< Précédent]  [1]  [2]  [3]  [Suivant >]  │
│                                               │
└───────────────────────────────────────────────┘
```

#### Actions possibles
- **Voir** - Consulter les détails de l'acte
- **Télécharger** - Récupérer une copie du fichier
- **Imprimer** - Imprimer l'acte

---

### 5️⃣ Informations de Connexion

#### Qui suis-je?
**En haut à droite du dashboard**

```
┌──────────────────────┐
│ [Admin Principal]    │
│ Direction Générale   │
│  [Avatar]            │
└──────────────────────┘
```

#### Se déconnecter
Cliquer sur le bouton "Déconnexion" dans le sidebar

---

## ⚡ Raccourcis Utiles

| Action | Où? |
|--------|-----|
| Bloquer un citoyen | Gestion utilisateurs → Citoyens → 🚫 |
| Débloquer un citoyen | Gestion utilisateurs → Citoyens → ✅ |
| Modifier un centre | Gestion utilisateurs → Centres → ✏️ |
| Ajouter un centre | Sidebar → "Ajouter un centre" |
| Voir les archives | Sidebar → "Archives" |
| Voir les demandes | Sidebar → "Demandes & Actes" |

---

## 🛡️ Bonnes Pratiques de Sécurité

1. ✅ **Toujours spécifier une raison** quand vous bloquez un utilisateur
2. ✅ **Vérifier les informations** avant de modifier un centre
3. ✅ **Garder les mots de passe sécurisés** quand vous créez des centres
4. ✅ **Voir les alertes de sécurité** régulièrement (badge rouge dans le sidebar)
5. ✅ **Se déconnecter** après utilisation

---

## ❓ Questions Fréquentes

### Q: Puis-je ajouter des citoyens?
**R:** Non, les citoyens s'enregistrent eux-mêmes. L'admin ajoute seulement les **centres d'état civil**.

### Q: Qu'arrive-t-il si je bloque un utilisateur?
**R:** L'utilisateur ne peut plus se connecter. Il reste bloqué jusqu'à déblocage par l'admin.

### Q: Puis-je modifier la région d'un centre?
**R:** Oui! Cliquez sur "Modifier" et changez la région dans le formulaire.

### Q: Comment voir les demandes en détail?
**R:** Cliquez sur "Demandes & Actes" dans le sidebar, puis sur une demande pour voir les détails.

### Q: Les archives sont-elles sauvegardées?
**R:** Oui! Tous les actes numérisés sont archivés automatiquement et conservés indéfiniment.

---

## 📞 Support

En cas de problème:
1. Vérifiez votre connexion internet
2. Actualisez la page (F5)
3. Videz le cache du navigateur
4. Contactez l'équipe technique

---

**Dernier ajout:** Février 2026
**Status:** ✅ Opérationnel et Testé
**Version:** 1.0 - Production Ready
