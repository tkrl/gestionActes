<!DOCTYPE html>
<html lang="fr" class="light scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Centres d'État Civil par Région - MonActe.cm</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    @vite(['resources/css/admin-dashboard.css'])

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        .region-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .region-card h2 {
            font-size: 24px;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .region-stats {
            display: flex;
            gap: 30px;
            margin-bottom: 20px;
        }

        .region-stat {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .region-stat-value {
            font-size: 20px;
            font-weight: 700;
        }

        .region-stat-label {
            font-size: 12px;
            opacity: 0.9;
        }

        .centre-table {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .centre-table table {
            margin-bottom: 0;
        }

        .centre-table tbody tr {
            border-bottom: 1px solid #f0f0f0;
        }

        .centre-table tbody tr:hover {
            background-color: #f9f9f9;
        }

        .centre-type-badge {
            font-size: 11px;
            font-weight: 600;
            padding: 4px 8px;
            border-radius: 4px;
        }

        .centre-type-primary {
            background-color: #e8f4f8;
            color: #0277bd;
        }

        .centre-type-secondary {
            background-color: #f3e5f5;
            color: #6a1b9a;
        }

        .stats-header {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            text-align: center;
        }

        .stat-box-value {
            font-size: 32px;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 5px;
        }

        .stat-box-label {
            color: #999;
            font-size: 13px;
        }

        .no-centres {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }

        .no-centres-icon {
            font-size: 48px;
            opacity: 0.3;
            margin-bottom: 15px;
        }

        .back-link {
            margin-bottom: 30px;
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
                    <a href="{{ route('admin.centres.by-region') }}" class="nav-link active">
                        <span class="material-symbols-outlined">map</span>
                        <span>Centres par Région</span>
                    </a>
                    <a href="{{ route('admin.centers.register') }}" class="nav-link">
                        <span class="material-symbols-outlined">add_circle</span>
                        <span>Ajouter un centre</span>
                    </a>
                </div>
            </nav>

            <div class="sidebar-footer">
                <form method="POST" action="{{ route('admin.logout') }}">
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
                            <h1 class="page-title">Centres d'État Civil par Région</h1>
                            <p class="page-subtitle">Liste complète des centres enregistrés sur la plateforme.</p>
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
                        <div class="stat-box">
                            <div class="stat-box-value">{{ $totalCentres }}</div>
                            <div class="stat-box-label">Centres Totaux</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-box-value">{{ $totalPrimaires }}</div>
                            <div class="stat-box-label">Centres Primaires</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-box-value">{{ $totalSecondaires }}</div>
                            <div class="stat-box-label">Centres Secondaires</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-box-value">{{ count($centresByRegion) }}</div>
                            <div class="stat-box-label">Régions Couverts</div>
                        </div>
                    </div>

                    <!-- Regions with Centers -->
                    @forelse($centresByRegion as $region => $centres)
                        <div class="region-card">
                            <h2>{{ $region }}</h2>
                            <div class="region-stats">
                                <div class="region-stat">
                                    <span class="material-symbols-outlined">account_balance</span>
                                    <div>
                                        <div class="region-stat-value">{{ $centres->count() }}</div>
                                        <div class="region-stat-label">Centres</div>
                                    </div>
                                </div>
                                <div class="region-stat">
                                    <span class="material-symbols-outlined">check_circle</span>
                                    <div>
                                        <div class="region-stat-value">{{ $centres->where('is_blocked', false)->count() }}</div>
                                        <div class="region-stat-label">Actifs</div>
                                    </div>
                                </div>
                                <div class="region-stat">
                                    <span class="material-symbols-outlined">block</span>
                                    <div>
                                        <div class="region-stat-value">{{ $centres->where('is_blocked', true)->count() }}</div>
                                        <div class="region-stat-label">Bloqués</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="centre-table mb-4">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Code</th>
                                        <th>Nom du Centre</th>
                                        <th>Type</th>
                                        <th>Email</th>
                                        <th>Téléphone</th>
                                        <th>Statut</th>
                                        <th>Date Création</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($centres as $centre)
                                        <tr>
                                            <td><strong>{{ $centre['code'] }}</strong></td>
                                            <td>{{ $centre['nom'] }}</td>
                                            <td>
                                                <span class="centre-type-badge {{ $centre['type'] === 'primary' ? 'centre-type-primary' : 'centre-type-secondary' }}">
                                                    {{ $centre['type_label'] }}
                                                </span>
                                            </td>
                                            <td><small>{{ $centre['email'] }}</small></td>
                                            <td><small>{{ $centre['phone'] }}</small></td>
                                            <td>
                                                <span class="badge {{ $centre['is_blocked'] ? 'bg-danger' : 'bg-success' }}">
                                                    {{ $centre['statut'] }}
                                                </span>
                                            </td>
                                            <td><small>{{ $centre['date_creation'] }}</small></td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="{{ route('admin.centre.edit', $centre['id']) }}" class="btn btn-outline-primary" title="Modifier">
                                                        <span class="material-symbols-outlined" style="font-size: 16px;">edit</span>
                                                    </a>
                                                    <button class="btn btn-outline-danger blockCenterBtn" data-id="{{ $centre['id'] }}" title="Bloquer">
                                                        <span class="material-symbols-outlined" style="font-size: 16px;">block</span>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @empty
                        <div class="no-centres">
                            <div class="no-centres-icon">
                                <span class="material-symbols-outlined">location_off</span>
                            </div>
                            <h4>Aucun centre d'état civil enregistré</h4>
                            <p>Les centres d'état civil créés s'afficheront ici par région.</p>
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
