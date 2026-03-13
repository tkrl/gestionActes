<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Déclarations de Naissance - MonActe</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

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
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuDAJ6IHI4WaxMvAseYeKNc1Y-qOIRnpgFoJVTyKawDJldCRdCt04aHzEoN5HLpbIFRnq3NkP1irIUTFP5BMex7prgBtjsruNMa65Q1ae_YsmYLt5EWXf5JJGleJLIdANiHnIVQq837N3du5T_rzXmA3SNyIunyuxbQeAVUMQtviJyu8sVQJr7cSeDoWz533sUeqkessOAKXuAB8VwnS2eieUyCwaXEc9P64fcXTq9z3syglrGzPToXQ-nFftsuSTLgyLljaPaYwEw"
                    alt="Logo">
                <div>
                    <div class="fw-bold text-dark-emphasis" style="color: white;">Hôpital Central</div>
                    <div class="text-white small fw-semibold text-uppercase" style="letter-spacing: 0.5px;">Déclarations</div>
                </div>
            </div>

            <nav class="nav flex-column gap-1">
                <a class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('centre-sante.hospital-dashboard') ? 'active' : '' }}"
                   href="{{ route('centre-sante.hospital-dashboard') }}">
                    <span class="material-symbols-outlined">dashboard</span>
                    <span>Tableau de bord</span>
                </a>

                <a class="nav-link d-flex align-items-center gap-2 active"
                   href="{{ route('centre-sante.declarations.index') }}">
                    <span class="material-symbols-outlined">description</span>
                    <span>Déclarations</span>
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
                <span class="material-symbols-outlined text-primary fs-2">description</span>
                <div class="fw-bold text-dark-emphasis d-none d-md-block">
                    Registre des Déclarations
                </div>
            </div>

            <div class="d-flex align-items-center gap-3 gap-lg-4">
                <form id="searchForm" class="d-none d-md-block" method="GET" action="{{ route('centre-sante.declarations.index') }}">
                    <div class="input-group input-group-sm search-group">
                        <span class="input-group-text">
                            <span class="material-symbols-outlined">search</span>
                        </span>
                        <input
                            type="text"
                            name="q"
                            class="form-control"
                            placeholder="Rechercher une déclaration..."
                            value="{{ $q ?? '' }}"
                        >
                    </div>
                </form>

                <div class="vr d-none d-sm-block"></div>

                <div class="d-flex align-items-center gap-3">
                    <div class="text-end d-none d-sm-block">
                        <div class="fw-bold small text-dark-emphasis">{{ Auth::user()?->prenom ?? 'Agent' }}</div>
                        <div class="text-muted tiny">Chef de Service</div>
                    </div>

                    <div class="avatar">
                        <span class="avatar-initials">
                            {{ strtoupper(mb_substr((Auth::user()?->prenom ?? 'CS'), 0, 1)) }}
                        </span>
                    </div>
                </div>
            </div>
        </header>

        <!-- Flash Messages -->
        <div class="container-fluid px-4 px-lg-5 pt-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <span class="material-symbols-outlined" style="font-size: 18px; margin-right: 8px; vertical-align: middle;">check_circle</span>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <span class="material-symbols-outlined" style="font-size: 18px; margin-right: 8px; vertical-align: middle;">error</span>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif
        </div>

        <!-- Page Body -->
        <div class="container-fluid px-4 px-lg-5 pb-4 flex-grow-1">
            <div class="page-header d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mt-2 mb-4">
                <div>
                    <h1 class="display-6 fw-black mb-1">Déclarations de Naissance</h1>
                    <p class="text-muted mb-0">
                        Gestion complète du registre des déclarations
                    </p>
                </div>

                <a class="btn btn-primary btn-lg d-inline-flex align-items-center gap-2"
                   href="{{ route('centre-sante.declarations.create') }}">
                    <span class="material-symbols-outlined">add_circle</span>
                    <span>Nouvelle Déclaration</span>
                </a>
            </div>

            <!-- Stats Summary -->
            <div class="row g-3 mb-4">
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card stats-card h-100">
                        <div class="card-body">
                            <div class="text-muted small fw-semibold mb-2">Total déclarations</div>
                            <div class="fs-2 fw-black">{{ $declarations->total() ?? 0 }}</div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card stats-card h-100">
                        <div class="card-body">
                            <div class="text-muted small fw-semibold mb-2">En cours</div>
                            <div class="fs-2 fw-black text-warning">{{ $declarations->filter(fn($d) => in_array($d->status, ['draft', 'awaiting_signature', 'sending']))->count() }}</div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card stats-card h-100">
                        <div class="card-body">
                            <div class="text-muted small fw-semibold mb-2">Validées</div>
                            <div class="fs-2 fw-black text-success">{{ $declarations->filter(fn($d) => $d->status === 'validated')->count() }}</div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card stats-card h-100">
                        <div class="card-body">
                            <div class="text-muted small fw-semibold mb-2">Rejets</div>
                            <div class="fs-2 fw-black text-danger">{{ $declarations->filter(fn($d) => $d->status === 'rejected')->count() }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Declarations Table -->
            <div class="card card-table">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-head">
                        <tr>
                            <th style="width: 20%;">Mère & Enfant</th>
                            <th style="width: 15%;">Commune</th>
                            <th style="width: 15%;">Centre d'État Civil</th>
                            <th style="width: 15%;">Date & Heure</th>
                            <th style="width: 12%;">Statut</th>
                            <th style="width: 23%;" class="text-end">Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($declarations as $declaration)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="mini-icon {{ $declaration->status === 'rejected' ? 'bg-soft-danger' : 'bg-soft-primary' }}">
                                            <span class="material-symbols-outlined">
                                                {{ $declaration->status === 'rejected' ? 'error' : 'person' }}
                                            </span>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark-emphasis">{{ $declaration->mother_full_name }}</div>
                                            <div class="tiny text-muted">{{ $declaration->child_sex_label ?? 'N/A' }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td class="text-dark-emphasis">
                                    {{ $declaration->commune ?? '—' }}
                                </td>

                                <td class="text-dark-emphasis">
                                    @if($declaration->civilRegistry)
                                        {{ $declaration->civilRegistry->nom }}
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                <td class="text-dark-emphasis">
                                    <div class="fw-500">{{ $declaration->created_at?->format('d/m/Y') }}</div>
                                    <div class="tiny text-muted">{{ $declaration->created_at?->format('H:i') }}</div>
                                </td>

                                <td>
                                    <span class="badge rounded-pill {{ $declaration->status_badge_class ?? 'bg-secondary' }}">
                                        {{ $declaration->status_label ?? ucfirst($declaration->status) }}
                                    </span>
                                </td>

                                <td class="text-end">
                                    <div class="d-flex align-items-center justify-content-end gap-2">
                                        @if($declaration->status === 'rejected')
                                            <a class="btn btn-sm btn-warning"
                                               href="{{ route('centre-sante.declarations.edit', $declaration) }}"
                                               title="Rectifier">
                                                <span class="material-symbols-outlined" style="font-size: 16px;">edit</span>
                                            </a>
                                        @else
                                            <a class="btn btn-sm btn-outline-secondary"
                                               href="{{ route('centre-sante.declarations.show', $declaration) }}"
                                               title="Voir détails">
                                                <span class="material-symbols-outlined" style="font-size: 16px;">visibility</span>
                                            </a>
                                        @endif

                                        @if($declaration->status === 'draft')
                                            <a class="btn btn-sm btn-primary"
                                               href="{{ route('centre-sante.declarations.edit', $declaration) }}"
                                               title="Éditer">
                                                <span class="material-symbols-outlined" style="font-size: 16px;">edit</span>
                                            </a>
                                        @endif

                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                <span class="material-symbols-outlined" style="font-size: 16px;">more_vert</span>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('centre-sante.declarations.show', $declaration) }}">
                                                        <span class="material-symbols-outlined">info</span> Détails complets
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="#">
                                                        <span class="material-symbols-outlined">download</span> Télécharger
                                                    </a>
                                                </li>
                                                @if($declaration->status !== 'validated')
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <form action="{{ route('centre-sante.declarations.destroy', $declaration) }}" method="POST" style="display: inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Confirmer la suppression ?')">
                                                                <span class="material-symbols-outlined">delete</span> Supprimer
                                                            </button>
                                                        </form>
                                                    </li>
                                                @endif
                                            </ul>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">
                                    <div style="font-size: 3rem; color: #d0d0d0; margin-bottom: 1rem;">
                                        <span class="material-symbols-outlined" style="font-size: inherit;">folder_open</span>
                                    </div>
                                    <p class="mb-0">Aucune déclaration trouvée</p>
                                    <small><a href="{{ route('centre-sante.declarations.create') }}" class="link-primary">Créer une nouvelle déclaration</a></small>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                @if(method_exists($declarations, 'total'))
                    <div class="card-footer d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
                        <div class="tiny text-muted">
                            Affichage de {{ $declarations->count() }} sur {{ $declarations->total() }} déclarations
                        </div>

                        <div>
                            {{ $declarations->onEachSide(1)->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                @endif
            </div>

            <!-- Filters Card -->
            <div class="card mt-4">
                <div class="card-body">
                    <h6 class="card-title fw-bold mb-3">Filtres</h6>
                    <form method="GET" action="{{ route('centre-sante.declarations.index') }}" class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Recherche</label>
                            <input type="text" name="q" class="form-control form-control-sm" 
                                   placeholder="Mère, CNI, dossier..." value="{{ $q ?? '' }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Statut</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="">Tous les statuts</option>
                                <option value="draft">Brouillon</option>
                                <option value="awaiting_signature">Attente Signature</option>
                                <option value="sending">En cours d'envoi</option>
                                <option value="validated">Validé</option>
                                <option value="rejected">Rejeté</option>
                            </select>
                        </div>
                        <div class="col-md-4 d-flex align-items-end gap-2">
                            <button type="submit" class="btn btn-sm btn-primary w-100">
                                <span class="material-symbols-outlined" style="font-size: 16px;">search</span> Filtrer
                            </button>
                            <a href="{{ route('centre-sante.declarations.index') }}" class="btn btn-sm btn-outline-secondary">
                                <span class="material-symbols-outlined" style="font-size: 16px;">refresh</span>
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="footer mt-auto py-4 text-center">
            <div class="tiny text-muted">
                © {{ date('Y') }} Ministère de la Santé Publique. Tous droits réservés.
            </div>
        </footer>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="{{ asset('assets/js/dashboard-centrehospitalier.js') }}"></script>
</body>
</html>
