<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle ?? 'Tableau de bord Hospitalier' }}</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Material Symbols (Icons) -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Page CSS (séparé) -->
    <link rel="stylesheet" href="{{ asset('assets/css/dashboard-centrehospitalier.css') }}">
</head>

<body>
<div class="app-wrapper d-flex min-vh-100">
    <!-- Sidebar -->
    <aside class="sidebar d-flex flex-column justify-content-between p-4">
        <div class="d-flex flex-column gap-4">
            <div class="d-flex align-items-center gap-3">
                <img
                    class="brand-logo"
                    src="{{ $hospitalLogoUrl ?? 'https://lh3.googleusercontent.com/aida-public/AB6AXuDAJ6IHI4WaxMvAseYeKNc1Y-qOIRnpgFoJVTyKawDJldCRdCt04aHzEoN5HLpbIFRnq3NkP1irIUTFP5BMex7prgBtjsruNMa65Q1ae_YsmYLt5EWXf5JJGleJLIdANiHnIVQq837N3du5T_rzXmA3SNyIunyuxbQeAVUMQtviJyu8sVQJr7cSeDoWz533sUeqkessOAKXuAB8VwnS2eieUyCwaXEc9P64fcXTq9z3syglrGzPToXQ-nFftsuSTLgyLljaPaYwEw' }}"
                    alt="Logo de l'hôpital"
                >
                <div>
                    <div class="fw-bold text-dark-emphasis">{{ $hospitalName ?? 'Établissement de Santé' }}</div>
                    <div class="text-primary small fw-semibold text-uppercase letter-spacing">
                        {{ $centreSante?->type ?? 'Centre de Santé' }} - {{ $centreSante?->region ?? 'Région' }}
                    </div>
                </div>
            </div>

            <nav class="nav flex-column gap-1">
                <a class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('centre-sante.hospital-dashboard') ? 'active' : '' }}"
                   href="{{ route('centre-sante.hospital-dashboard') }}">
                    <span class="material-symbols-outlined">dashboard</span>
                    <span>Tableau de bord</span>
                </a>

                <a class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('centre-sante.declarations.*') ? 'active-soft' : '' }}"
                   href="{{ route('centre-sante.declarations.index') }}">
                    <span class="material-symbols-outlined">description</span>
                    <span>Déclarations</span>
                </a>

                <a class="nav-link d-flex align-items-center gap-2"
                   href="{{ route('centre-sante.declarations.index') }}">
                    <span class="material-symbols-outlined">menu_book</span>
                    <span>Registres</span>
                </a>

                <a class="nav-link d-flex align-items-center gap-2" href="#">
                    <span class="material-symbols-outlined">monitoring</span>
                    <span>Rapports</span>
                </a>

                <hr class="my-3">

                <a class="nav-link d-flex align-items-center gap-2" href="#">
                    <span class="material-symbols-outlined">settings</span>
                    <span>Paramètres</span>
                </a>
            </nav>
        </div>

        <form action="{{ route('centre-sante.logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-logout w-100 d-flex align-items-center justify-content-center gap-2">
                <span class="material-symbols-outlined">logout</span>
                <span>Déconnexion</span>
            </button>
        </form>
    </aside>

    <!-- Main -->
    <main class="flex-grow-1 d-flex flex-column">
        <!-- Topbar -->
        <header class="topbar sticky-top d-flex align-items-center justify-content-between px-4 px-lg-5 py-3">
            <div class="d-flex align-items-center gap-3">
                <span class="material-symbols-outlined text-primary fs-2">fingerprint</span>
                <div class="d-none d-md-block">
                    <div class="fw-bold text-dark-emphasis">{{ $hospitalName ?? 'Établissement de Santé' }}</div>
                    <div class="small text-muted">
                        {{ $centreSante?->type ?? 'Centre' }} • 
                        {{ $centreSante?->departement ?? 'Département' }} • 
                        <span class="badge bg-success-subtle text-success">{{ $centreSante?->status ?? 'Actif' }}</span>
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3 gap-lg-4">
                <form id="dashboardSearchForm" class="d-none d-md-block" method="GET" action="{{ route('centre-sante.hospital-dashboard') }}">
                    <div class="input-group input-group-sm search-group">
                        <span class="input-group-text">
                            <span class="material-symbols-outlined">search</span>
                        </span>
                        <input
                            id="dashboardSearch"
                            type="text"
                            name="q"
                            class="form-control"
                            placeholder="Rechercher un dossier..."
                            value="{{ $q ?? request('q') }}"
                        >
                    </div>
                </form>

                <button type="button" class="btn btn-icon" aria-label="Notifications">
                    <span class="material-symbols-outlined">notifications</span>
                    <span class="notif-dot"></span>
                </button>

                <div class="vr d-none d-sm-block"></div>

                <div class="d-flex align-items-center gap-3">
                    <div class="text-end d-none d-sm-block">
                        <div class="fw-bold small text-dark-emphasis">{{ Auth::user()?->prenom ?? 'Agent' }} {{ Auth::user()?->nom ?? '' }}</div>
                        <div class="text-muted tiny">{{ $centreSante?->directeur ?? 'Gestionnaire' }}</div>
                    </div>

                    <div class="avatar">
                        <span class="avatar-initials">
                            {{ strtoupper(mb_substr((Auth::user()?->prenom ?? 'CS'), 0, 1)) }}{{ strtoupper(mb_substr((Auth::user()?->nom ?? ''), 0, 1)) }}
                        </span>
                    </div>
                </div>
            </div>
        </header>

        <!-- Flash -->
        <div class="container-fluid px-4 px-lg-5 pt-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif
        </div>

        <!-- Page body -->
        <div class="container-fluid px-4 px-lg-5 pb-4 flex-grow-1">
            <div class="page-header d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mt-2">
                <div>
                    <h1 class="display-6 fw-black mb-1">Tableau de bord Hospitalier</h1>
                    <p class="text-muted mb-0">
                        {{ $hospitalSubtitle ?? 'Établissement de Santé' }}
                        @if($centreSante)
                            • Code d'agrément: <span class="font-monospace fw-bold">{{ $centreSante->code_agrement }}</span>
                        @endif
                    </p>
                </div>

                <a class="btn btn-primary btn-lg d-inline-flex align-items-center gap-2"
                   href="{{ route('centre-sante.declarations.create') }}">
                    <span class="material-symbols-outlined">add_circle</span>
                    <span>Déclarer une nouvelle naissance</span>
                </a>
            </div>

            <!-- Info Centre Carte -->
            @if($centreSante)
                <div class="row g-3 mt-2 mb-4">
                    <div class="col-12">
                        <div class="card border-left-primary">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="text-muted small fw-semibold mb-1">Établissement</div>
                                        <div class="fw-bold text-dark-emphasis">{{ $centreSante->nom }}</div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="text-muted small fw-semibold mb-1">Type</div>
                                        <div class="fw-bold text-dark-emphasis text-capitalize">{{ str_replace('_', ' ', $centreSante->type) }}</div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="text-muted small fw-semibold mb-1">Localisation</div>
                                        <div class="fw-bold text-dark-emphasis">{{ $centreSante->ville ?? 'N/A' }}, {{ $centreSante->region ?? 'N/A' }}</div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="text-muted small fw-semibold mb-1">Directeur</div>
                                        <div class="fw-bold text-dark-emphasis">{{ $centreSante->directeur ?? 'Non renseigné' }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Stats -->
            <div class="row g-3 g-lg-4 mt-2">
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card stats-card h-100">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div class="d-flex align-items-start justify-content-between">
                                <div class="icon-wrap bg-soft-primary">
                                    <span class="material-symbols-outlined text-primary">child_care</span>
                                </div>
                                <span class="badge badge-soft-success">+{{ $stats['births_today_trend'] ?? 0 }}%</span>
                            </div>

                            <div class="mt-3">
                                <div class="text-muted small fw-semibold">Naissances aujourd'hui</div>
                                <div class="fs-2 fw-black mt-1">{{ $stats['births_today'] ?? 0 }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card stats-card h-100">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div class="d-flex align-items-start justify-content-between">
                                <div class="icon-wrap bg-soft-warning">
                                    <span class="material-symbols-outlined text-warning">sync</span>
                                </div>
                                <span class="badge badge-soft-secondary">Stable</span>
                            </div>

                            <div class="mt-3">
                                <div class="text-muted small fw-semibold">Transmissions en cours</div>
                                <div class="fs-2 fw-black mt-1">{{ $stats['transmissions_in_progress'] ?? 0 }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card stats-card h-100">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div class="d-flex align-items-start justify-content-between">
                                <div class="icon-wrap bg-soft-success">
                                    <span class="material-symbols-outlined text-success">verified</span>
                                </div>
                                <span class="badge badge-soft-danger">{{ $stats['bunec_validation_trend'] ?? 0 }}%</span>
                            </div>

                            <div class="mt-3">
                                <div class="text-muted small fw-semibold">Validations BUNEC</div>
                                <div class="fs-2 fw-black mt-1">{{ $stats['bunec_validation_rate'] ?? 0 }}%</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card stats-card h-100">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div class="d-flex align-items-start justify-content-between">
                                <div class="icon-wrap bg-soft-purple">
                                    <span class="material-symbols-outlined text-purple">contact_mail</span>
                                </div>
                                <span class="badge badge-soft-success">+{{ $stats['rejected_delta'] ?? 0 }}</span>
                            </div>

                            <div class="mt-3">
                                <div class="text-muted small fw-semibold">Rejets à corriger</div>
                                <div class="fs-2 fw-black mt-1 text-danger">{{ str_pad((string)($stats['rejected_to_fix'] ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Latest declarations -->
            <div class="d-flex align-items-center justify-content-between mt-5 mb-2">
                <h2 class="h5 fw-bold mb-0">Dernières déclarations</h2>
                <a class="link-primary fw-semibold" href="{{ route('centre-sante.declarations.index') }}">Voir tout le registre</a>
            </div>

            <div class="card card-table">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-head">
                        <tr>
                            <th>Mère &amp; Enfant</th>
                            <th>Date &amp; Heure</th>
                            <th>Statut Transmission</th>
                            <th>ID Dossier</th>
                            <th class="text-end">Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($recentDeclarations as $dec)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="mini-icon {{ $dec->status === 'rejected' ? 'bg-soft-danger' : 'bg-soft-primary' }}">
                                            <span class="material-symbols-outlined">
                                                {{ $dec->status === 'rejected' ? 'warning' : 'person' }}
                                            </span>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark-emphasis">{{ $dec->mother_full_name }}</div>
                                            <div class="tiny text-muted">Sexe: {{ $dec->child_sex_label }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td class="text-dark-emphasis">
                                    {{ $dec->birth_datetime_human }}
                                </td>

                                <td>
                                    <span class="badge rounded-pill {{ $dec->status_badge_class }}">
                                        {{ $dec->status_label }}
                                        @if($dec->status === 'rejected' && $dec->rejection_reason)
                                            <span class="d-none d-lg-inline"> — {{ $dec->rejection_reason }}</span>
                                        @endif
                                    </span>
                                </td>

                                <td class="text-muted font-monospace">
                                    #{{ $dec->dossier_number ?? '—' }}
                                </td>

                                <td class="text-end">
                                    @if($dec->status === 'rejected')
                                        <a class="btn btn-sm btn-danger"
                                           href="{{ route('centre-sante.declarations.edit', $dec) }}">
                                            Rectifier
                                        </a>
                                    @else
                                        <a class="btn btn-sm btn-outline-secondary"
                                           href="{{ route('centre-sante.declarations.show', $dec) }}">
                                            Détails
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">
                                    Aucune déclaration trouvée.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="card-footer d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
                    <div class="tiny text-muted">
                        @if(method_exists($recentDeclarations, 'total'))
                            Affichage de {{ $recentDeclarations->count() }} sur {{ $recentDeclarations->total() }} déclarations
                        @else
                            Affichage de {{ $recentDeclarations->count() }} déclarations
                        @endif
                    </div>

                    <div>
                        @if(method_exists($recentDeclarations, 'links'))
                            {{ $recentDeclarations->onEachSide(1)->links('pagination::bootstrap-5') }}
                        @endif
                    </div>
                </div>
            </div>

            <!-- Secondary section -->
            <div class="row g-4 mt-4">
                <div class="col-12 col-lg-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="text-uppercase tiny fw-bold text-muted mb-3">
                                Volume des déclarations (7 derniers jours)
                            </div>

                            <div class="chart-wrap">
                                <canvas
                                    id="volumeChart"
                                    height="180"
                                    data-labels='@json($volumeLabels ?? [])'
                                    data-values='@json($volumeValues ?? [])'
                                ></canvas>
                            </div>

                            <div class="tiny text-muted mt-2">
                                Données mises à jour automatiquement.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-6">
                    <div class="support-card h-100">
                        <div class="support-card-bg"></div>

                        <div class="position-relative">
                            <h3 class="h5 fw-bold mb-2">Aide &amp; Support Technique</h3>
                            <p class="mb-0 support-text">
                                Rencontrez-vous des difficultés avec la transmission BUNEC ? Notre équipe technique est disponible 24/7 pour assister le personnel hospitalier.
                            </p>

                            <div class="d-grid gap-2 mt-4">
                                <a href="#" class="btn btn-light fw-bold d-inline-flex align-items-center justify-content-center gap-2">
                                    <span class="material-symbols-outlined">support_agent</span>
                                    Contacter l'assistance
                                </a>
                                <a href="#" class="btn btn-outline-light fw-bold">
                                    Consulter le guide d'utilisation
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="footer mt-auto py-4 text-center">
            <div class="tiny text-muted">
                © {{ date('Y') }} Ministère de la Santé Publique &amp; BUNEC Cameroun. Tous droits réservés.
            </div>
        </footer>
    </main>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

<!-- Page JS (séparé) -->
<script src="{{ asset('assets/js/dashboard-centrehospitalier.js') }}"></script>
</body>
</html>
