<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Centre Santé - MonActe.cm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0d6efd;
            --sidebar-width: 280px;
            --header-height: 70px;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Public Sans', sans-serif;
            background-color: #f8f9fa;
        }
        .wrapper {
            display: flex;
            min-height: 100vh;
        }
        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            overflow-y: auto;
            padding-top: var(--header-height);
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }
        .sidebar-menu {
            list-style: none;
            padding: 20px 0;
        }
        .sidebar-menu li {
            margin: 0;
        }
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            padding: 12px 20px;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            color: white;
            background-color: rgba(255, 255, 255, 0.1);
            border-left-color: white;
        }
        .sidebar-menu i {
            font-size: 18px;
            min-width: 24px;
        }
        /* Header */
        .header {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            height: var(--header-height);
            background: white;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            z-index: 999;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        .header-title h1 {
            font-size: 24px;
            font-weight: 700;
            color: #2d3748;
            margin: 0;
        }
        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 16px;
            background: #f8f9fa;
            border-radius: 50px;
            cursor: pointer;
        }
        .user-profile img {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
        }
        .user-info {
            display: flex;
            flex-direction: column;
        }
        .user-info .name {
            font-size: 13px;
            font-weight: 600;
            color: #2d3748;
        }
        .user-info .role {
            font-size: 11px;
            color: #718096;
        }
        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--header-height);
            flex: 1;
            padding: 30px;
        }
        /* Cards */
        .card {
            border: 0;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }
        .card:hover {
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 24px;
            border-radius: 12px;
            position: relative;
            overflow: hidden;
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }
        .stat-card-content {
            position: relative;
            z-index: 1;
        }
        .stat-value {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .stat-label {
            font-size: 14px;
            opacity: 0.9;
        }
        /* Buttons */
        .btn-custom {
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            cursor: pointer;
        }
        .btn-primary-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
            color: white;
            text-decoration: none;
        }
        .btn-danger-custom {
            background-color: #dc3545;
            color: white;
        }
        .btn-danger-custom:hover {
            background-color: #c82333;
        }
        /* Table */
        .table-responsive {
            border-radius: 12px;
            overflow: hidden;
        }
        .table {
            margin-bottom: 0;
        }
        .table thead {
            background-color: #f8f9fa;
            border-top: 1px solid #e9ecef;
        }
        .table th {
            border-color: #e9ecef;
            font-weight: 600;
            color: #2d3748;
            padding: 16px;
        }
        .table td {
            border-color: #e9ecef;
            padding: 16px;
            vertical-align: middle;
        }
        .table tbody tr:hover {
            background-color: #f8f9fa;
        }
        /* Breadcrumb */
        .breadcrumb-container {
            margin-bottom: 30px;
        }
        .breadcrumb-container a {
            text-decoration: none;
            color: var(--primary);
        }
        .breadcrumb-container a:hover {
            text-decoration: underline;
        }
        /* Info Section */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        .info-item {
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        .info-item label {
            font-size: 12px;
            font-weight: 600;
            color: #718096;
            text-transform: uppercase;
            margin-bottom: 5px;
            display: block;
        }
        .info-item p {
            font-size: 16px;
            font-weight: 500;
            color: #2d3748;
            margin: 0;
        }
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            .sidebar.active {
                transform: translateX(0);
            }
            .header {
                left: 0;
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <ul class="sidebar-menu">
                <li><a href="{{ route('centre-sante.dashboard') }}" class="active"><i class="bi bi-house"></i> Accueil</a></li>
                <li><a href="#"><i class="bi bi-file-earmark-text"></i> Mes Actes</a></li>
                <li><a href="#"><i class="bi bi-file-earmark-plus"></i> Déclarer un Acte</a></li>
                <li><a href="#"><i class="bi bi-search"></i> Rechercher</a></li>
                <li><a href="#"><i class="bi bi-bar-chart"></i> Statistiques</a></li>
                <li><a href="#"><i class="bi bi-gear"></i> Paramètres</a></li>
                <li>
                    <form action="{{ route('centre-sante.logout') }}" method="POST" style="display: inline; width: 100%;">
                        @csrf
                        <button type="submit" style="border: none; background: none; color: rgba(255, 255, 255, 0.8); text-align: left; width: 100%; padding: 12px 20px; cursor: pointer; display: flex; align-items: center; gap: 12px; transition: all 0.3s ease;">
                            <i class="bi bi-box-arrow-right"></i> Déconnexion
                        </button>
                    </form>
                </li>
            </ul>
        </aside>

        <!-- Header -->
        <header class="header">
            <div class="header-title">
                <h1><i class="bi bi-hospital"></i> Dashboard Centre Santé</h1>
            </div>
            <div class="header-right">
                <div class="user-profile">
                    <div class="user-avatar" style="width: 32px; height: 32px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 12px;">
                        {{ substr(Auth::user()?->name ?? Auth::user()?->email ?? 'CS', 0, 2) }}
                    </div>
                    <div class="user-info">
                        <div class="name">{{ Auth::user()?->name ?? Auth::user()?->email ?? 'Centre Santé' }}</div>
                        <div class="role">Administrateur</div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Breadcrumb -->
            <div class="breadcrumb-container">
                <small class="text-muted">
                    <a href="{{ route('centre-sante.dashboard') }}">Accueil</a>
                </small>
            </div>

            <!-- Welcome Section -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card p-4">
                        <h2 class="mb-2">Bienvenue, {{ Auth::user()?->name ?? Auth::user()?->email ?? 'Centre Santé' }} 👋</h2>
                        <p class="text-muted mb-0">Vous êtes connecté au portail de gestion des actes de naissance. Utilisez le menu à gauche pour naviguer.</p>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="stat-card">
                        <div class="stat-card-content">
                            <div class="stat-value">0</div>
                            <div class="stat-label">Actes Déclarés</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                        <div class="stat-card-content">
                            <div class="stat-value">0</div>
                            <div class="stat-label">Actes en Attente</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="stat-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                        <div class="stat-card-content">
                            <div class="stat-value">0</div>
                            <div class="stat-label">Actes Validés</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="stat-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                        <div class="stat-card-content">
                            <div class="stat-value">0</div>
                            <div class="stat-label">Actes Rejetés</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Centre Info Section -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card p-4">
                        <h5 class="mb-3">Informations du Centre</h5>
                        <div class="info-grid">
                            <div class="info-item">
                                <label>Nom du Centre</label>
                                <p>{{ $centreSante?->nom ?? Auth::user()?->name ?? 'N/A' }}</p>
                            </div>
                            <div class="info-item">
                                <label>Email</label>
                                <p>{{ $centreSante?->email ?? Auth::user()?->email ?? 'N/A' }}</p>
                            </div>
                            <div class="info-item">
                                <label>Téléphone</label>
                                <p>{{ $centreSante?->telephone ?? Auth::user()?->phone ?? 'N/A' }}</p>
                            </div>
                            <div class="info-item">
                                <label>Localité</label>
                                <p>{{ $centreSante?->ville ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions Section -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card p-4">
                        <h5 class="mb-4">Actions Rapides</h5>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="#" class="btn-custom btn-primary-custom">
                                <i class="bi bi-plus-circle"></i> Déclarer un Acte
                            </a>
                            <a href="#" class="btn-custom btn-primary-custom">
                                <i class="bi bi-search"></i> Consulter les Actes
                            </a>
                            <a href="#" class="btn-custom btn-primary-custom">
                                <i class="bi bi-download"></i> Télécharger les Rapports
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activities -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header" style="border-bottom: 1px solid #e9ecef; padding: 20px;">
                            <h5 class="mb-0">Activités Récentes</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Type d'Acte</th>
                                            <th>Numéro</th>
                                            <th>Statut</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">
                                                <i class="bi bi-inbox"></i> Aucune activité pour le moment
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
security
MonActe.cm
Accueil
Demande d'acte
Suivi

Service Officiel
Votre acte de naissance, dématérialisé et sécurisé

Simplifiez vos démarches administratives au Cameroun. Obtenez vos documents d'état civil certifiés sans vous déplacer, depuis votre mobile ou ordinateur.

Déjà plus de 15,000 documents délivrés.
verified Officiel & Sécurisé

Plateforme agréée par les services d'état civil.
Pourquoi nous choisir
Les avantages de la plateforme MonActe.cm

Un service public modernisé pour simplifier la vie de tous les citoyens, où qu'ils soient.
schedule
Gain de temps

Plus besoin de faire la queue aux guichets. Faites vos demandes en quelques clics depuis chez vous.
verified_user
Sécurité garantie

Vos actes sont certifiés numériquement et protégés contre la falsification par QR Code sécurisé.
public
Accessible partout

Service disponible 24h/24 et 7j/7, accessible depuis n'importe quel appareil connecté.
Comment ça marche ?

Obtenez votre acte en 3 étapes simples
edit_note
1. Remplissez le formulaire

Renseignez les informations nécessaires sur le titulaire de l'acte et téléchargez les pièces justificatives requises.
hourglass_top
2. Traitement par l'officier

Votre demande est vérifiée et traitée par un officier d'état civil compétent. Vous pouvez suivre l'avancement en temps réel.
file_download
3. Réception du document

Une fois validé, votre acte est disponible en téléchargement sécurisé ou envoyé par courrier selon votre choix.
security MonActe.cm

La plateforme officielle de dématérialisation des actes d'état civil au Cameroun. Simple, rapide et sécurisé.
Navigation

    Accueil
    Faire une demande
    Suivre un dossier
    Connexion

Aide & Support

    FAQ
    Contactez-nous
    Guide d'utilisation

Contact

    call (+237) 659 50 82 30
    mail contact@monacte.cm
    location_on Yaoundé, Cameroun

© 2025 MonActe.cm. Tous droits réservés.
Mentions légales
Politique de confidentialité

[plugin:vite:css] Failed to load PostCSS config (searchPath: C:/Users/PRINCESSE/Monacte): [Error] Loading PostCSS Plugin failed: Cannot find module 'autoprefixer'
Require stack:
- C:\Users\PRINCESSE\Monacte\postcss.config.js

(@C:\Users\PRINCESSE\Monacte\postcss.config.js)
Error: Loading PostCSS Plugin failed: Cannot find module 'autoprefixer'
Require stack:
- C:\Users\PRINCESSE\Monacte\postcss.config.js

(@C:\Users\PRINCESSE\Monacte\postcss.config.js)
    at load (file:///C:/Users/PRINCESSE/Monacte/node_modules/vite/dist/node/chunks/config.js:7660:10)
    at async Promise.all (index 1)
    at async plugins (file:///C:/Users/PRINCESSE/Monacte/node_modules/vite/dist/node/chunks/config.js:7682:11)
    at async processResult (file:///C:/Users/PRINCESSE/Monacte/node_modules/vite/dist/node/chunks/config.js:7721:13)

C:/Users/PRINCESSE/Monacte/resources/css/app.css

Click outside, press Esc key, or fix the code to dismiss.
You can also disable this overlay by setting server.hmr.overlay to false in vite.config.js.

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



