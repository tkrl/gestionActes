<!DOCTYPE html>
<html lang="fr" class="light scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MonActe.cm - Admin Dashboard</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    <!-- Admin Dashboard CSS -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/admin-dashboard.css']); ?>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>

    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <style>
        :root {
            --primary-sky: #0284c7;
            --primary-sky-dark: #0369a1;
        }
        .admin-sidebar {
            background: linear-gradient(135deg, var(--primary-sky) 0%, var(--primary-sky-dark) 100%);
        }
        .nav-section-title { color: rgba(255,255,255,0.7); font-size: 0.75rem; }
        .nav-link { color: rgba(255,255,255,0.8); transition: all 0.3s ease; }
        .nav-link:hover { color: white; background: rgba(255,255,255,0.1); }
        .nav-link.active { color: white; background: rgba(255,255,255,0.2); border-left: 3px solid white; }
        .brand-title { color: white; }
        .brand-subtitle { color: rgba(255,255,255,0.7); }
        .welcome-section {
            background: linear-gradient(135deg, var(--primary-sky) 0%, var(--primary-sky-dark) 100%);
            color: white;
            padding: 2rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(2, 132, 199, 0.2);
        }
        .welcome-header { display: flex; justify-content: space-between; align-items: flex-start; gap: 2rem; }
        .welcome-text h2 { margin: 0; font-size: 1.8rem; font-weight: 700; }
        .welcome-text p { margin: 0.5rem 0 0 0; opacity: 0.9; font-size: 0.95rem; }
        .admin-info {
            background: rgba(255,255,255,0.15);
            padding: 1.2rem;
            border-radius: 6px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            min-width: 300px;
        }
        .admin-info p { margin: 0.4rem 0; font-size: 0.85rem; line-height: 1.6; }
        .admin-info strong { font-weight: 600; }
        @media (max-width: 768px) {
            .welcome-header { flex-direction: column; }
            .admin-info { min-width: auto; }
        }
    </style>
</head>
<body class="admin-body">
    <div class="admin-container">
        <!-- SIDEBAR - Sky Blue Navigation -->
        <aside class="admin-sidebar" id="adminSidebar">
            <!-- Brand -->
            <div class="sidebar-brand">
                <div class="brand-icon">
                    <span class="material-symbols-outlined icon-filled">local_library</span>
                </div>
                <div class="brand-text">
                    <h1 class="brand-title">MonActe.cm</h1>
                    <p class="brand-subtitle">Super Admin</p>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="sidebar-nav">
                <div class="nav-section">
                    <p class="nav-section-title">PRINCIPAL</p>
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link active">
                        <span class="material-symbols-outlined icon-filled">dashboard</span>
                        <span>Tableau de bord</span>
                    </a>
                    <a href="<?php echo e(route('admin.utilisateurs')); ?>" class="nav-link">
                        <span class="material-symbols-outlined">group</span>
                        <span>Gestion des utilisateurs</span>
                    </a>
                    <a href="#" class="nav-link" id="archivesBtn">
                        <span class="material-symbols-outlined">archive</span>
                        <span>Archives</span>
                    </a>
                </div>

                <div class="nav-section">
                    <p class="nav-section-title">CENTRES</p>
                    <a href="<?php echo e(route('admin.centres.hierarchy')); ?>" class="nav-link">
                        <span class="material-symbols-outlined">account_balance</span>
                        <span>Centres d'État Civil</span>
                    </a>
                    <a href="<?php echo e(route('admin.centers.register')); ?>" class="nav-link">
                        <span class="material-symbols-outlined">add_circle</span>
                        <span>Ajouter un centre</span>
                    </a>
                </div>

                <div class="nav-section">
                    <p class="nav-section-title">SYSTÈME</p>
                    <a href="#" class="nav-link" id="demandsBtn">
                        <span class="material-symbols-outlined">list_alt</span>
                        <span>Demandes & Actes</span>
                    </a>
                    <a href="#" class="nav-link" id="securityBtn">
                        <span class="material-symbols-outlined">verified_user</span>
                        <span>Sécurité & Accès</span>
                        <span class="nav-badge" id="securityBadge"><?php echo e($securityAlertsCount ?? 0); ?></span>
                    </a>
                </div>
            </nav>

            <!-- User Footer -->
            <div class="sidebar-footer">
                <form method="POST" action="<?php echo e(url('/admin/logout')); ?>">
                    <?php echo csrf_field(); ?>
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
                    <div class="search-container d-none d-md-flex">
                        <span class="material-symbols-outlined search-icon">search</span>
                        <input type="text" class="search-input" placeholder="Rechercher un dossier, centre ou ID...">
                    </div>
                </div>

                <div class="header-right">
                    <div class="quick-stats d-none d-lg-flex">
                        <div class="quick-stat">
                            <span class="quick-stat-label">Demandes</span>
                            <span class="quick-stat-value" id="totalDemands"><?php echo e($totalDemands ?? 0); ?></span>
                        </div>
                        <div class="quick-stat-divider"></div>
                        <div class="quick-stat">
                            <span class="quick-stat-label">Actes</span>
                            <span class="quick-stat-value" id="totalActs"><?php echo e($totalActs ?? 0); ?></span>
                        </div>
                    </div>

                    <button class="notifications-btn" id="notificationsBtn" data-bs-toggle="dropdown">
                        <span class="material-symbols-outlined">notifications</span>
                        <span class="notification-dot"></span>
                    </button>

                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationsBtn">
                        <div class="dropdown-header">Notifications</div>
                        <a href="#" class="dropdown-item">
                            <span>Nouvelle demande reçue</span>
                        </a>
                    </div>

                    <div class="user-profile d-flex align-items-center" id="userProfileBtn" data-bs-toggle="tooltip" title="Profil Admin">
                        <div class="user-avatar me-2">
                            <img src="https://via.placeholder.com/40" alt="Admin" class="rounded-circle">
                        </div>
                        <div class="user-info d-none d-md-block">
                            <p class="user-name mb-0"><?php echo e(Auth::user()->prenom ?? 'Admin'); ?></p>
                            <p class="user-role mb-0 small">Direction Générale</p>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <div class="admin-content">
                <div class="container-fluid">

                    <!-- Welcome Section -->
                    <div class="welcome-section">
                        <div class="welcome-header">
                            <div class="welcome-text">
                                <h2>Bienvenue, <?php echo e(Auth::user()->prenom ?? 'Administrateur'); ?>! 👋</h2>
                                <p>Consultez le statut complet de votre système et de la plate-forme ici.</p>
                            </div>
                            <!-- User info moved to header; welcome section kept minimal -->
                        </div>
                    </div>

                    <!-- Stats Grid -->
                    <div class="row g-3 mb-4">
                        <div class="col-lg-3 col-sm-6">
                            <div class="stat-card">
                                <div class="stat-icon">
                                    <span class="material-symbols-outlined">account_balance</span>
                                </div>
                                <div class="stat-content">
                                    <p class="stat-label">Centres Actifs</p>
                                    <p class="stat-value" id="activeCenters"><?php echo e($activeCenters ?? 0); ?></p>
                                    <div class="stat-trend text-success">
                                        <span class="material-symbols-outlined" style="font-size: 16px;">trending_up</span>
                                        <span>+5% ce mois</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6">
                            <div class="stat-card">
                                <div class="stat-icon">
                                    <span class="material-symbols-outlined">description</span>
                                </div>
                                <div class="stat-content">
                                    <p class="stat-label">Actes Numérisés</p>
                                    <p class="stat-value" id="digitizedActs"><?php echo e($digitizedActs ?? 0); ?></p>
                                    <div class="stat-trend text-success">
                                        <span class="material-symbols-outlined" style="font-size: 16px;">trending_up</span>
                                        <span>+12% dernière semaine</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6">
                            <div class="stat-card">
                                <div class="stat-icon">
                                    <span class="material-symbols-outlined">person</span>
                                </div>
                                <div class="stat-content">
                                    <p class="stat-label">Utilisateurs</p>
                                    <p class="stat-value" id="totalUsers"><?php echo e($totalUsers ?? 0); ?></p>
                                    <div class="stat-trend text-muted">
                                        <span class="material-symbols-outlined" style="font-size: 16px;">trending_flat</span>
                                        <span>Stable</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6">
                            <div class="stat-card">
                                <div class="stat-icon">
                                    <span class="material-symbols-outlined">warning</span>
                                </div>
                                <div class="stat-content">
                                    <p class="stat-label">Alertes Sécurité</p>
                                    <p class="stat-value" id="securityAlerts"><?php echo e($securityAlerts ?? 0); ?></p>
                                    <div class="stat-trend text-danger">
                                        <span class="material-symbols-outlined" style="font-size: 16px;">priority_high</span>
                                        <span>Attention requise</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Charts Section -->
                    <div class="row g-3 mb-4">
                        <!-- Demands by Region Chart -->
                        <div class="col-lg-8">
                            <div class="chart-card">
                                <div class="chart-header">
                                    <h3>Distribution des Demandes par Région (%)</h3>
                                </div>
                                <div class="chart-container">
                                    <canvas id="demandsRegionChart"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Activities -->
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="card-header">
                                    <h3>Activités Récentes</h3>
                                </div>
                                <div class="card-body">
                                    <div class="activity-list" id="activityList">
                                        <div class="activity-item">
                                            <div class="activity-icon bg-success-50">
                                                <span class="material-symbols-outlined">check_circle</span>
                                            </div>
                                            <div class="activity-content">
                                                <p>Système chargé</p>
                                                <small>En attente des données du serveur...</small>
                                            </div>
                                            <div class="activity-time">À l'instant</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Centers Management -->
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3>Centres d'État Civil</h3>
                                    <div>
                                        <span class="badge bg-info me-2">Gestion Complète</span>
                                        <a href="<?php echo e(route('admin.centres.hierarchy')); ?>" class="btn btn-sm btn-primary">Voir tous</a>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Nom du Centre</th>
                                                    <th>Code</th>
                                                    <th>Région</th>
                                                    <th>Email</th>
                                                    <th>Statut</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody id="centersTableBody">
                                                <tr>
                                                    <td colspan="6" class="text-center py-3 text-muted">Chargement des centres...</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </main>
    </div>

    <!-- Edit Center Modal -->
    <div class="modal fade" id="editCenterModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Modifier un centre</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editCenterForm">
                        <div class="mb-3">
                            <label class="form-label">Nom du centre</label>
                            <input type="text" class="form-control" id="centreNom" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Région</label>
                            <select class="form-select" id="centreRegion" required>
                                <option>Sélectionner une région</option>
                                <option>Adamaoua</option>
                                <option>Centre</option>
                                <option>Est</option>
                                <option>Extrême-Nord</option>
                                <option>Littoral</option>
                                <option>Nord</option>
                                <option>Nord-Ouest</option>
                                <option>Ouest</option>
                                <option>Sud</option>
                                <option>Sud-Ouest</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" id="centreEmail" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Téléphone</label>
                            <input type="tel" class="form-control" id="centreTel" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary" id="saveEditCenterBtn">Enregistrer</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Block Center Modal -->
    <div class="modal fade" id="blockCenterModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger">
                    <h5 class="modal-title text-white">Bloquer un centre</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger" role="alert">
                        <strong>Attention!</strong> Cette action bloquera définitivement ce centre d'état civil.
                    </div>
                    <p>Êtes-vous sûr de vouloir bloquer le centre: <strong id="blockCenterName"></strong>?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-danger" id="confirmBlockCenterBtn">Oui, bloquer</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Admin Dashboard JS -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/admin-dashboard.js']); ?>

    <script>
        // Initialize dashboard
        document.addEventListener('DOMContentLoaded', function() {
            loadCenters();
            loadDemandsChart();
            loadRecentActivities();
        });

        // Load Centers
        async function loadCenters() {
            try {
                const response = await fetch('/api/db/centres', {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });

                if (!response.ok) throw new Error('Failed to load centers');

                const data = await response.json();
                displayCenters(data || []);
            } catch (error) {
                console.error('Error loading centers:', error);
                document.getElementById('centersTableBody').innerHTML =
                    '<tr><td colspan="6" class="text-center text-danger">Erreur lors du chargement des centres</td></tr>';
            }
        }

        function displayCenters(centers) {
            const tbody = document.getElementById('centersTableBody');

            let centresArray = Array.isArray(centers) ? centers : (centers.centre_etat_civil ? centers.centre_etat_civil : []);

            if (centresArray.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">Aucun centre trouvé</td></tr>';
                return;
            }

            tbody.innerHTML = centresArray.map(center => `
                <tr>
                    <td>${center.nom_complet || center.nom || 'N/A'}</td>
                    <td><code>${center.id || center.code || 'N/A'}</code></td>
                    <td>${center.region || 'N/A'}</td>
                    <td>${center.email || 'N/A'}</td>
                    <td><span class="badge bg-${center.statut === 'actif' || center.status === 'active' ? 'success' : 'danger'}">${center.statut || center.status || 'Inconnu'}</span></td>
                    <td>
                        <button class="btn btn-sm btn-primary editCenterBtn" data-id="${center.id}" title="Modifier">
                            <span class="material-symbols-outlined">edit</span>
                        </button>
                        <button class="btn btn-sm btn-danger blockCenterBtn" data-id="${center.id}" data-name="${center.nom_complet || center.nom}" title="Bloquer">
                            <span class="material-symbols-outlined">lock</span>
                        </button>
                    </td>
                </tr>
            `).join('');

            attachCenterEventListeners();
        }

        function attachCenterEventListeners() {
            document.querySelectorAll('.editCenterBtn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const modal = new bootstrap.Modal(document.getElementById('editCenterModal'));
                    modal.show();
                });
            });

            document.querySelectorAll('.blockCenterBtn').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.getElementById('blockCenterName').textContent = this.dataset.name;
                    const modal = new bootstrap.Modal(document.getElementById('blockCenterModal'));
                    modal.show();
                    document.getElementById('confirmBlockCenterBtn').onclick = () => blockCenter(this.dataset.id);
                });
            });
        }

        function blockCenter(centerId) {
            console.log('Blocking center:', centerId);
            alert('Fonctionnalité de blocage à implémenter');
        }

        // Load Demands Chart by Region
        async function loadDemandsChart() {
            try {
                const response = await fetch('/api/db/demandes', {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });

                if (!response.ok) throw new Error('Failed to load demands');

                const data = await response.json();
                const demands = Array.isArray(data) ? data : [];

                const regionData = {};
                demands.forEach(demand => {
                    const region = demand.region || 'Inconnu';
                    regionData[region] = (regionData[region] || 0) + 1;
                });

                const total = Object.values(regionData).reduce((a, b) => a + b, 0) || 1;
                const percentages = {};
                Object.keys(regionData).forEach(region => {
                    percentages[region] = ((regionData[region] / total) * 100).toFixed(1);
                });

                createDemandsChart(percentages);
            } catch (error) {
                console.error('Error loading demands chart:', error);
                createDemandsChart({'Cameroun': 100});
            }
        }

        function createDemandsChart(percentages) {
            const ctx = document.getElementById('demandsRegionChart');
            if (!ctx) return;

            new Chart(ctx.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: Object.keys(percentages),
                    datasets: [{
                        label: 'Pourcentage (%)',
                        data: Object.values(percentages).map(p => parseFloat(p)),
                        backgroundColor: 'rgba(2, 132, 199, 0.7)',
                        borderColor: 'rgba(2, 132, 199, 1)',
                        borderWidth: 2,
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: { legend: { display: true, position: 'top' } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            ticks: {
                                callback: function(value) { return value + '%'; }
                            }
                        }
                    }
                }
            });
        }

        // Load Recent Activities
        async function loadRecentActivities() {
            try {
                const response = await fetch('/api/db/log_activities', {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });

                if (!response.ok) {
                    console.log('No logs available');
                    return;
                }

                const logs = await response.json();
                displayRecentActivities(Array.isArray(logs) ? logs.slice(-5).reverse() : []);
            } catch (error) {
                console.error('Error loading activities:', error);
            }
        }

        function displayRecentActivities(logs) {
            const container = document.getElementById('activityList');
            if (logs.length === 0) {
                container.innerHTML = '<p class="text-muted">Aucune activité récente</p>';
                return;
            }

            container.innerHTML = logs.map(log => `
                <div class="activity-item">
                    <div class="activity-icon bg-info-50">
                        <span class="material-symbols-outlined">description</span>
                    </div>
                    <div class="activity-content">
                        <p>${log.action || log.description || 'Activité'}</p>
                        <small>${log.details || ''}</small>
                    </div>
                    <div class="activity-time">${log.created_at ? new Date(log.created_at).toLocaleString('fr-FR') : 'À l\'instant'}</div>
                </div>
            `).join('');
        }
    </script>
</body>
</html>
<?php /**PATH /home/kali/Musique/Monacte/resources/views/dashboard/dashboard-admin.blade.php ENDPATH**/ ?>