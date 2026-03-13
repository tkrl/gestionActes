<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Détails Déclaration - MonActe</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="{{ asset('assets/css/dashboard-centrehospitalier.css') }}">
    <style>
        .detail-section {
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: white;
            border-radius: 8px;
            border-left: 4px solid var(--color-primary);
        }

        .detail-section h3 {
            color: var(--color-dark);
            margin-bottom: 1.5rem;
            font-weight: 700;
        }

        .detail-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 1.5rem;
        }

        .detail-item {
            padding-bottom: 1rem;
            border-bottom: 1px solid #e9ecef;
        }

        .detail-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.5rem;
        }

        .detail-value {
            font-size: 1.1rem;
            color: var(--color-dark);
            font-weight: 500;
        }

        .status-badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
        }
    </style>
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
                    <div class="text-white small fw-semibold text-uppercase" style="letter-spacing: 0.5px;">Détails</div>
                </div>
            </div>

            <nav class="nav flex-column gap-1">
                <a class="nav-link d-flex align-items-center gap-2"
                   href="{{ route('centre-sante.hospital-dashboard') }}">
                    <span class="material-symbols-outlined">dashboard</span>
                    <span>Tableau de bord</span>
                </a>

                <a class="nav-link d-flex align-items-center gap-2 active"
                   href="{{ route('centre-sante.declarations.index') }}">
                    <span class="material-symbols-outlined">description</span>
                    <span>Déclarations</span>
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
                <span class="material-symbols-outlined text-primary fs-2">info</span>
                <div class="fw-bold text-dark-emphasis d-none d-md-block">
                    Détails de la Déclaration
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('centre-sante.declarations.index') }}" class="btn btn-sm btn-outline-secondary">
                    <span class="material-symbols-outlined" style="font-size: 18px;">arrow_back</span>
                    <span class="d-none d-md-inline">Retour</span>
                </a>
            </div>
        </header>

        <!-- Page Body -->
        <div class="container-fluid px-4 px-lg-5 py-4 flex-grow-1">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <!-- Header -->
                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
                        <div>
                            <h1 class="display-6 fw-black mb-2">Déclaration #{{ $birthDeclaration->dossier_number }}</h1>
                            <p class="text-muted mb-0">
                                Créée le {{ $birthDeclaration->created_at->locale('fr')->translatedFormat('d F Y à H:i') }}
                            </p>
                        </div>

                        <span class="status-badge {{ $birthDeclaration->status_badge_class ?? 'bg-secondary' }}">
                            {{ $birthDeclaration->status_label ?? ucfirst($birthDeclaration->status) }}
                        </span>
                    </div>

                    <!-- Mère Section -->
                    <div class="detail-section">
                        <h3 class="d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined">person_4</span>
                            Informations de la Mère
                        </h3>

                        <div class="detail-row">
                            <div class="detail-item">
                                <div class="detail-label">Nom complet</div>
                                <div class="detail-value">{{ $birthDeclaration->mother_full_name }}</div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Numéro CNI/Passeport</div>
                                <div class="detail-value font-monospace">{{ $birthDeclaration->mother_cni_number }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Enfant Section -->
                    <div class="detail-section">
                        <h3 class="d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined">child_care</span>
                            Informations de l'Enfant
                        </h3>

                        <div class="detail-row">
                            <div class="detail-item">
                                <div class="detail-label">Sexe</div>
                                <div class="detail-value">{{ $birthDeclaration->child_sex_label }}</div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Poids à la naissance</div>
                                <div class="detail-value">{{ $birthDeclaration->child_weight_kg }} kg</div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Date & Heure de naissance</div>
                                <div class="detail-value">{{ $birthDeclaration->birth_datetime_human }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Accouchement Section -->
                    <div class="detail-section">
                        <h3 class="d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined">local_hospital</span>
                            Détails de l'Accouchement
                        </h3>

                        <div class="detail-row">
                            <div class="detail-item">
                                <div class="detail-label">Type d'accouchement</div>
                                <div class="detail-value text-capitalize">{{ str_replace('_', ' ', $birthDeclaration->delivery_type) }}</div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Médecin accoucheur</div>
                                <div class="detail-value">{{ $birthDeclaration->doctor_name }}</div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Département</div>
                                <div class="detail-value">{{ $birthDeclaration->department }}</div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Commune</div>
                                <div class="detail-value">{{ $birthDeclaration->commune }}</div>
                            </div>

                            @if($birthDeclaration->civilRegistry)
                                <div class="detail-item">
                                    <div class="detail-label">Centre d'État Civil</div>
                                    <div class="detail-value">{{ $birthDeclaration->civilRegistry->nom }}</div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Statut Section -->
                    <div class="detail-section">
                        <h3 class="d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined">task_alt</span>
                            Historique du Statut
                        </h3>

                        <div class="detail-row">
                            <div class="detail-item">
                                <div class="detail-label">Statut actuel</div>
                                <div class="detail-value">
                                    <span class="status-badge {{ $birthDeclaration->status_badge_class ?? 'bg-secondary' }}">
                                        {{ $birthDeclaration->status_label ?? ucfirst($birthDeclaration->status) }}
                                    </span>
                                </div>
                            </div>

                            @if($birthDeclaration->transmitted_at)
                                <div class="detail-item">
                                    <div class="detail-label">Transmission BUNEC</div>
                                    <div class="detail-value">{{ $birthDeclaration->transmitted_at->locale('fr')->translatedFormat('d F Y à H:i') }}</div>
                                </div>
                            @endif

                            @if($birthDeclaration->validated_at)
                                <div class="detail-item">
                                    <div class="detail-label">Validation BUNEC</div>
                                    <div class="detail-value">{{ $birthDeclaration->validated_at->locale('fr')->translatedFormat('d F Y à H:i') }}</div>
                                </div>
                            @endif

                            @if($birthDeclaration->rejection_reason)
                                <div class="detail-item">
                                    <div class="detail-label">Motif du rejet</div>
                                    <div class="detail-value text-danger">{{ $birthDeclaration->rejection_reason }}</div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="d-flex gap-2 mt-4">
                        @if($birthDeclaration->status === 'draft')
                            <a href="{{ route('centre-sante.declarations.edit', $birthDeclaration) }}" class="btn btn-primary">
                                <span class="material-symbols-outlined">edit</span> Éditer
                            </a>
                        @elseif($birthDeclaration->status === 'rejected')
                            <a href="{{ route('centre-sante.declarations.edit', $birthDeclaration) }}" class="btn btn-warning">
                                <span class="material-symbols-outlined">edit</span> Rectifier et Renvoyer
                            </a>
                        @endif

                        <a href="{{ route('centre-sante.declarations.index') }}" class="btn btn-outline-secondary">
                            <span class="material-symbols-outlined">close</span> Fermer
                        </a>
                    </div>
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
</body>
</html>
