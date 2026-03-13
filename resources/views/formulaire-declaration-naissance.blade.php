<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle ?? 'Déclaration de Naissance' }}</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700;800;900&family=Noto+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Material Symbols (Icons) -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Page CSS (séparé) -->
    <link rel="stylesheet" href="{{ asset('assets/css/formulaire-declaration-naissance.css') }}">
</head>

<body>
<div class="page-shell min-vh-100 d-flex flex-column">
    <!-- Top Navigation -->
    <header class="topnav border-bottom bg-white">
        <div class="container-fluid px-3 px-md-5 py-3 d-flex align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="brand-mark text-primary">
                    <span class="material-symbols-outlined fs-2">account_balance</span>
                </div>
                <div class="fw-bold">État Civil Cameroun</div>
            </div>

            <nav class="d-none d-lg-flex align-items-center gap-4">
                <a class="navlink" href="{{ route('centre-sante.hospital-dashboard') }}">Tableau de bord</a>
                <a class="navlink active" href="{{ route('centre-sante.declarations.create') }}">Déclarations</a>
                <a class="navlink" href="{{ route('centre-sante.declarations.index') }}">Archives</a>
            </nav>

            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-icon" aria-label="Notifications">
                    <span class="material-symbols-outlined">notifications</span>
                </button>
                <button type="button" class="btn btn-icon" aria-label="Paramètres">
                    <span class="material-symbols-outlined">settings</span>
                </button>

                <div class="avatar ms-2" title="{{ Auth::user()?->name ?? 'Agent' }}">
                    <span class="avatar-initials">
                        {{ strtoupper(mb_substr(Auth::user()?->name ?? Auth::user()?->email ?? 'CS', 0, 2)) }}
                    </span>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-grow-1 py-4 py-md-5">
        <div class="container-fluid px-3 px-md-5">
            <div class="form-container mx-auto">

                <!-- Breadcrumb -->
                <div class="d-flex flex-wrap align-items-center gap-2 mb-4 small">
                    <a class="text-muted text-decoration-none" href="{{ route('centre-sante.hospital-dashboard') }}">{{ $hospitalName ?? 'Hôpital Central' }}</a>
                    <span class="text-muted">/</span>
                    <a class="text-muted text-decoration-none" href="{{ route('centre-sante.declarations.index') }}">Déclarations</a>
                    <span class="text-muted">/</span>
                    <span class="fw-semibold">Nouvelle Déclaration de Naissance</span>
                </div>

                <!-- Heading -->
                <div class="mb-4">
                    <h1 class="display-6 fw-black mb-1">Déclaration de Naissance</h1>
                    <p class="text-muted mb-0">
                        Enregistrement officiel d'un accouchement pour la génération du certificat de déclaration.
                    </p>
                </div>

                <!-- Progress -->
                <div class="card progress-card mb-4">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="fw-semibold">
                                Étape {{ $step ?? 2 }} sur {{ $stepsTotal ?? 4 }} : Informations de l'enfant
                            </div>
                            <div class="fw-bold text-primary">{{ $progressPercent ?? 50 }}%</div>
                        </div>

                        <div class="progress mt-3" role="progressbar" aria-valuenow="{{ $progressPercent ?? 50 }}" aria-valuemin="0" aria-valuemax="100">
                            <div id="progressBar" class="progress-bar" data-progress="{{ $progressPercent ?? 50 }}"></div>
                        </div>

                        <div class="text-muted tiny fst-italic mt-2">
                            Dernière modification sauvegardée {{ $lastSavedText ?? "il y a quelques instants" }}
                        </div>
                    </div>
                </div>

                <!-- Flash + Errors -->
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <div class="fw-bold mb-1">Veuillez corriger les erreurs :</div>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @php
                    /** @var \App\Models\BirthDeclaration|null $birthDeclaration */
                    $isEdit = isset($birthDeclaration) && $birthDeclaration;
                @endphp

                <form
                    id="birthDeclarationForm"
                    class="vstack gap-4"
                    method="POST"
                    enctype="multipart/form-data"
                    action="{{ $isEdit ? route('centre-sante.declarations.update', $birthDeclaration) : route('centre-sante.declarations.store') }}"
                >
                    @csrf
                    @if($isEdit)
                        @method('PUT')
                    @endif

                    <!-- Section: Mère -->
                    <section class="card section-card">
                        <div class="section-head">
                            <span class="material-symbols-outlined text-primary">person</span>
                            <div class="h5 mb-0 fw-bold">Informations de la Mère</div>
                        </div>

                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-semibold">Nom complet de la mère (tel que sur la CNI)</label>
                                    <input
                                        type="text"
                                        name="mother_full_name"
                                        class="form-control"
                                        placeholder="Ex: NDEDI Marie Claire"
                                        value="{{ old('mother_full_name', $birthDeclaration->mother_full_name ?? '') }}"
                                        required
                                    >
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-semibold">Numéro CNI</label>
                                    <input
                                        type="text"
                                        name="mother_cni_number"
                                        class="form-control"
                                        placeholder="112233445"
                                        value="{{ old('mother_cni_number', $birthDeclaration->mother_cni_number ?? '') }}"
                                        required
                                    >
                                    <div class="form-text">Validation automatique possible selon vos règles métier.</div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Section: Enfant -->
                    <section class="card section-card">
                        <div class="section-head">
                            <span class="material-symbols-outlined text-primary">child_care</span>
                            <div class="h5 mb-0 fw-bold">Informations de l'Enfant</div>
                        </div>

                        <div class="card-body">
                            <input
                                type="hidden"
                                id="child_sex"
                                name="child_sex"
                                value="{{ old('child_sex', $birthDeclaration->child_sex ?? 'M') }}"
                            >

                            <div class="row g-3 mb-1">
                                <div class="col-12 col-md-4">
                                    <label class="form-label fw-semibold">Sexe</label>
                                    <div class="segmented" role="group" aria-label="Sexe">
                                        <button type="button" class="segmented-btn" data-sex="M">Masculin</button>
                                        <button type="button" class="segmented-btn" data-sex="F">Féminin</button>
                                    </div>
                                </div>

                                <div class="col-12 col-md-4">
                                    <label class="form-label fw-semibold">Poids (kg)</label>
                                    <input
                                        type="number"
                                        step="0.1"
                                        min="0"
                                        name="child_weight_kg"
                                        class="form-control"
                                        placeholder="3.5"
                                        value="{{ old('child_weight_kg', $birthDeclaration->child_weight_kg ?? '') }}"
                                    >
                                </div>

                                <div class="col-12 col-md-4">
                                    <label class="form-label fw-semibold">Type d'accouchement</label>
                                    <select name="delivery_type" class="form-select" required>
                                        @php $dt = old('delivery_type', $birthDeclaration->delivery_type ?? 'normal'); @endphp
                                        <option value="normal" {{ $dt === 'normal' ? 'selected' : '' }}>Normal</option>
                                        <option value="cesarienne" {{ $dt === 'cesarienne' ? 'selected' : '' }}>Césarienne</option>
                                        <option value="instrumental" {{ $dt === 'instrumental' ? 'selected' : '' }}>Instrumental</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row g-3 mt-1">
                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-semibold">Date de naissance</label>
                                    <input
                                        type="date"
                                        name="birth_date"
                                        class="form-control"
                                        value="{{ old('birth_date', isset($birthDeclaration->birth_date) ? $birthDeclaration->birth_date->format('Y-m-d') : '') }}"
                                        required
                                    >
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-semibold">Heure précise</label>
                                    <input
                                        type="time"
                                        name="birth_time"
                                        class="form-control"
                                        value="{{ old('birth_time', $birthDeclaration->birth_time ?? '') }}"
                                        required
                                    >
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Section: Médical -->
                    <section class="card section-card">
                        <div class="section-head">
                            <span class="material-symbols-outlined text-primary">medical_services</span>
                            <div class="h5 mb-0 fw-bold">Personnel Médical</div>
                        </div>

                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-semibold">Nom du Médecin ou Accoucheur</label>
                                    <input
                                        type="text"
                                        name="doctor_name"
                                        class="form-control"
                                        placeholder="Dr. Mbezeley Jean"
                                        value="{{ old('doctor_name', $birthDeclaration->doctor_name ?? '') }}"
                                        required
                                    >
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-semibold">Service / Département</label>
                                    <input
                                        type="text"
                                        name="department"
                                        class="form-control"
                                        value="{{ old('department', $birthDeclaration->department ?? ($defaultDepartment ?? 'Maternité')) }}"
                                    >
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Section: Certificat -->
                    <section class="card section-card">
                        <div class="section-head">
                            <span class="material-symbols-outlined text-primary">upload_file</span>
                            <div class="h5 mb-0 fw-bold">Certificat d'accouchement</div>
                        </div>

                        <div class="card-body">
                            <input
                                type="file"
                                class="d-none"
                                id="certificate_file"
                                name="certificate_file"
                                accept=".pdf,.jpg,.jpeg,.png"
                            >

                            <div id="dropzone" class="dropzone" tabindex="0" role="button" aria-label="Téléverser le certificat">
                                <div class="dropzone-icon">
                                    <span class="material-symbols-outlined">cloud_upload</span>
                                </div>
                                <div class="fw-bold">Cliquez pour télécharger le certificat scanné</div>
                                <div class="text-muted small">Ou glissez-déposez le fichier ici (PDF, JPG, PNG)</div>

                                <div class="mt-3">
                                    <button id="browseBtn" type="button" class="btn btn-primary fw-bold">
                                        Parcourir les fichiers
                                    </button>
                                </div>

                                <div id="fileName" class="small text-muted mt-3"></div>

                                @if($isEdit && !empty($birthDeclaration->certificate_path))
                                    <div class="small mt-2">
                                        <span class="fw-semibold">Fichier actuel :</span>
                                        <a href="{{ asset('storage/'.$birthDeclaration->certificate_path) }}" target="_blank" rel="noopener">
                                            Voir le certificat
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </section>

                    <!-- Footer actions -->
                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 py-2">
                        <a
                            href="{{ url()->previous() }}"
                            class="btn btn-outline-secondary fw-bold d-inline-flex align-items-center gap-2"
                        >
                            <span class="material-symbols-outlined">arrow_back</span>
                            Précédent
                        </a>

                        <div class="d-flex flex-column flex-sm-row gap-2">
                            <button
                                id="btnDraft"
                                type="submit"
                                name="action"
                                value="draft"
                                class="btn btn-light fw-bold"
                            >
                                Enregistrer le brouillon
                            </button>

                            <button
                                type="submit"
                                name="action"
                                value="submit"
                                class="btn btn-primary fw-bold d-inline-flex align-items-center gap-2"
                            >
                                {{ $isEdit ? 'Mettre à jour' : 'Étape suivante' }}
                                <span class="material-symbols-outlined">arrow_forward</span>
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Helpful tips -->
                <div class="tip-box mt-4">
                    <span class="material-symbols-outlined text-primary">info</span>
                    <div>
                        <div class="fw-bold text-primary mb-1">Aide à la saisie</div>
                        <div class="text-muted small">
                            Assurez-vous que le nom de la mère correspond exactement à celui inscrit sur sa Carte Nationale d'Identité.
                            En cas de naissance multiple, une déclaration distincte doit être créée pour chaque enfant.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Status Bar -->
    <footer class="statusbar mt-auto border-top bg-white">
        <div class="container-fluid px-3 px-md-5 py-2 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
            <div class="small text-uppercase text-muted fw-bold d-flex align-items-center gap-3 flex-wrap">
                <span class="d-inline-flex align-items-center gap-2">
                    <span class="status-dot"></span>
                    Serveur Connecté
                </span>
                <span>ID Session: {{ $sessionId ?? 'HOSP-YAO-00129' }}</span>
            </div>
            <div class="small text-uppercase text-muted fw-bold">
                © {{ date('Y') }} Bunec Cameroun - Tous droits réservés
            </div>
        </div>
    </footer>
</div>

<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

<!-- Page JS (séparé) -->
<script src="{{ asset('assets/js/formulaire-declaration-naissance.js') }}"></script>
</body>
</html>
