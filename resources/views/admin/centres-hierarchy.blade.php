<!DOCTYPE html>
<html lang="fr" class="light scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Centres d'État Civil - MonActe.cm</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    @vite(['resources/css/admin-dashboard.css'])

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        .stats-header {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            text-align: center;
            border-left: 4px solid #667eea;
        }

        .stat-card-value {
            font-size: 28px;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 5px;
        }

        .stat-card-label {
            color: #999;
            font-size: 12px;
        }

        .primary-centre-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
            border-left: 5px solid #0277bd;
        }

        .primary-header {
            background: linear-gradient(135deg, #0277bd 0%, #0288d1 100%);
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .primary-info {
            flex: 1;
        }

        .primary-code {
            font-size: 12px;
            opacity: 0.8;
            margin-bottom: 5px;
        }

        .primary-nom {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .primary-details {
            display: flex;
            gap: 20px;
            font-size: 13px;
        }

        .primary-detail-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .primary-header-actions {
            display: flex;
            gap: 8px;
        }

        .btn-icon {
            width: 36px;
            height: 36px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            transition: all 0.2s;
        }

        .btn-icon:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .secondary-centres {
            padding: 20px;
        }

        .secondary-centre-item {
            background: #f5f5f5;
            border-left: 3px solid #9c27b0;
            padding: 15px;
            margin-bottom: 12px;
            border-radius: 4px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .secondary-centre-info {
            flex: 1;
        }

        .secondary-code {
            font-size: 11px;
            color: #999;
            margin-bottom: 3px;
        }

        .secondary-nom {
            font-size: 14px;
            font-weight: 600;
            color: #333;
            margin-bottom: 6px;
        }

        .secondary-details {
            font-size: 12px;
            color: #666;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .secondary-detail {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .no-secondary {
            text-align: center;
            padding: 20px;
            color: #999;
            background: #fafafa;
            border-radius: 4px;
            font-size: 13px;
        }

        .secondary-centre-actions {
            display: flex;
            gap: 6px;
        }

        .secondary-centre-actions button {
            padding: 4px 8px;
            font-size: 11px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .secondary-centre-actions .btn-edit {
            background: #e3f2fd;
            color: #0277bd;
        }

        .secondary-centre-actions .btn-edit:hover {
            background: #bbdefb;
        }

        .secondary-centre-actions .btn-block {
            background: #ffebee;
            color: #c62828;
        }

        .secondary-centre-actions .btn-block:hover {
            background: #ffcdd2;
        }

        .badge-status {
            font-size: 11px;
            padding: 4px 8px;
        }

        .no-centres-message {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .no-centres-icon {
            font-size: 48px;
            opacity: 0.2;
            margin-bottom: 15px;
        }
    </style>
</head>
<body class="admin-body">
    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="sidebar-brand">
                <div class="brand-icon">
                    <span class="material-symbols-outlined icon-filled">local_library</span>
                </div>
                <div class="brand-text">
                    <h1 class="brand-title">MonActe.cm</h1>
                    <p class="brand-subtitle">Admin</p>
                </div>
            </div>

            <nav class="sidebar-nav">
                <div class="nav-section">
                    <p class="nav-section-title">Principal</p>
                    <a href="{{ route('admin.dashboard') }}" class="nav-link">
                        <span class="material-symbols-outlined">dashboard</span>
                        <span>Tableau de bord</span>
                    </a>
                </div>

                <div class="nav-section">
                    <p class="nav-section-title">Centres</p>
                    <a href="{{ route('admin.centres.hierarchy') }}" class="nav-link active">
                        <span class="material-symbols-outlined">account_balance</span>
                        <span>Centres d'État Civil</span>
                    </a>
                    <a href="{{ route('admin.centers.register') }}" class="nav-link">
                        <span class="material-symbols-outlined">add_circle</span>
                        <span>Ajouter un centre</span>
                    </a>
                </div>
            </nav>

                <div class="sidebar-footer">
                <form method="POST" action="{{ route('admin-logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <span class="material-symbols-outlined">logout</span>
                        <span>Déconnexion</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <!-- Top Navbar -->
            <header class="admin-header">
                <div class="header-left">
                    <button class="sidebar-toggle d-md-none" id="sidebarToggle">
                        <span class="material-symbols-outlined">menu</span>
                    </button>
                </div>

                <div class="header-right">
                    <div class="user-profile">
                        <div class="user-avatar">
                            <img src="https://via.placeholder.com/40" alt="Admin">
                        </div>
                        <div class="user-info">
                            <p class="user-name">{{ Auth::user()->prenom ?? 'Admin' }}</p>
                            <p class="user-role">Administration</p>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <div class="admin-content">
                <div class="container-fluid">
                    <!-- Page Header -->
                    <div class="page-header mb-4">
                        <div>
                            <h1 class="page-title">Centres d'État Civil</h1>
                            <p class="page-subtitle">Gestion hiérarchique des centres primaires et secondaires.</p>
                        </div>
                        <div class="header-actions">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                                <span class="material-symbols-outlined">arrow_back</span>
                                <span>Retour</span>
                            </a>
                        </div>
                    </div>

                    <!-- Statistics -->
                    <div class="stats-header">
                        <div class="stat-card">
                            <div class="stat-card-value">{{ $totalCentres }}</div>
                            <div class="stat-card-label">Centres Totaux</div>
                        </div>
                        <div class="stat-card" style="border-left-color: #0277bd;">
                            <div class="stat-card-value" style="color: #0277bd;">{{ $totalPrimaires }}</div>
                            <div class="stat-card-label">Centres Primaires</div>
                        </div>
                        <div class="stat-card" style="border-left-color: #9c27b0;">
                            <div class="stat-card-value" style="color: #9c27b0;">{{ $totalSecondaires }}</div>
                            <div class="stat-card-label">Centres Secondaires</div>
                        </div>
                    </div>

                    <!-- Centres Hierarchy -->
                    @forelse($centresPrimaires as $primaire)
                        <div class="primary-centre-card">
                            <!-- Primary Centre Header -->
                            <div class="primary-header">
                                <div class="primary-info">
                                    <div class="primary-code">{{ $primaire['code'] }}</div>
                                    <div class="primary-nom">{{ $primaire['nom'] }}</div>
                                    <div class="primary-details">
                                        <div class="primary-detail-item">
                                            <span class="material-symbols-outlined" style="font-size: 16px;">location_on</span>
                                            <span>{{ $primaire['municipality'] }}</span>
                                        </div>
                                        <div class="primary-detail-item">
                                            <span class="material-symbols-outlined" style="font-size: 16px;">map</span>
                                            <span>{{ $primaire['region'] }}</span>
                                        </div>
                                        <div class="primary-detail-item">
                                            <span class="material-symbols-outlined" style="font-size: 16px;">email</span>
                                            <span>{{ $primaire['email'] }}</span>
                                        </div>
                                        <div class="primary-detail-item">
                                            <span class="material-symbols-outlined" style="font-size: 16px;">phone</span>
                                            <span>{{ $primaire['phone'] }}</span>
                                        </div>
                                        <div class="primary-detail-item">
                                            <span class="badge badge-status {{ $primaire['is_blocked'] ? 'bg-danger' : 'bg-success' }}">
                                                {{ $primaire['statut'] }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="primary-header-actions">
                                    <a href="{{ route('admin.centre.edit', $primaire['id']) }}" class="btn-icon" title="Modifier">
                                        <span class="material-symbols-outlined">edit</span>
                                    </a>
                                    <button class="btn-icon blockCenterBtn" data-id="{{ $primaire['id'] }}" title="Bloquer">
                                        <span class="material-symbols-outlined">block</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Secondary Centres -->
                            <div class="secondary-centres">
                                @if(count($primaire['secondaires']) > 0)
                                    <div style="margin-bottom: 15px;">
                                        <h6 style="color: #666; font-size: 13px; margin-bottom: 12px;">
                                            <span class="material-symbols-outlined" style="font-size: 16px; vertical-align: middle; margin-right: 5px;">account_balance</span>
                                            Centres Secondaires Rattachés ({{ count($primaire['secondaires']) }})
                                        </h6>
                                    </div>

                                    @foreach($primaire['secondaires'] as $secondaire)
                                        <div class="secondary-centre-item">
                                            <div class="secondary-centre-info">
                                                <div class="secondary-code">Code: {{ $secondaire['code'] }}</div>
                                                <div class="secondary-nom">{{ $secondaire['nom'] }}</div>
                                                <div class="secondary-details">
                                                    <div class="secondary-detail">
                                                        <span class="material-symbols-outlined" style="font-size: 14px;">location_on</span>
                                                        <span>{{ $secondaire['neighborhood'] }}</span>
                                                    </div>
                                                    <div class="secondary-detail">
                                                        <span class="material-symbols-outlined" style="font-size: 14px;">domain</span>
                                                        <span>{{ $secondaire['municipality'] }} (hérité)</span>
                                                    </div>
                                                    <div class="secondary-detail">
                                                        <span class="material-symbols-outlined" style="font-size: 14px;">email</span>
                                                        <span>{{ $secondaire['email'] }}</span>
                                                    </div>
                                                    <div class="secondary-detail">
                                                        <span class="material-symbols-outlined" style="font-size: 14px;">phone</span>
                                                        <span>{{ $secondaire['phone'] }}</span>
                                                    </div>
                                                    <span class="badge badge-status {{ $secondaire['is_blocked'] ? 'bg-danger' : 'bg-success' }}">
                                                        {{ $secondaire['statut'] }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="secondary-centre-actions">
                                                <a href="{{ route('admin.centre.edit', $secondaire['id']) }}" class="btn-edit">Modifier</a>
                                                <button class="btn-block blockCenterBtn" data-id="{{ $secondaire['id'] }}">Bloquer</button>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="no-secondary">
                                        <span class="material-symbols-outlined" style="font-size: 24px; opacity: 0.3;">folder_open</span>
                                        <p style="margin-top: 8px;">Aucun centre secondaire rattaché</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="no-centres-message">
                            <div class="no-centres-icon">
                                <span class="material-symbols-outlined">account_balance</span>
                            </div>
                            <h4>Aucun centre d'état civil enregistré</h4>
                            <p>Commencez par ajouter un centre d'état civil primaire.</p>
                            <a href="{{ route('admin.centers.register') }}" class="btn btn-primary mt-3">
                                <span class="material-symbols-outlined">add</span>
                                Ajouter un centre
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>
        </main>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle sidebar on mobile
            const sidebarToggle = document.getElementById('sidebarToggle');
            const adminSidebar = document.getElementById('adminSidebar');

            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', () => {
                    adminSidebar.classList.toggle('active');
                });
            }
        });
    </script>
</body>
</html>
