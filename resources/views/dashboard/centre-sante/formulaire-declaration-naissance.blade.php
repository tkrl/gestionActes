<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $birthDeclaration ? 'Éditer' : 'Nouvelle' }} Déclaration - MonActe</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="{{ asset('assets/css/dashboard-centrehospitalier.css') }}">
    <style>
        .form-section {
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: white;
            border-radius: 8px;
            border-left: 4px solid var(--color-primary);
        }

        .form-section h3 {
            color: var(--color-dark);
            margin-bottom: 1.5rem;
            font-weight: 700;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-weight: 600;
            color: var(--color-dark);
            margin-bottom: 0.5rem;
        }

        .form-control, .form-select {
            border: 1px solid #e9ecef;
            border-radius: 6px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--color-primary);
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.1);
        }

        .form-control.is-invalid, .form-select.is-invalid {
            border-color: #dc3545;
        }

        .invalid-feedback {
            display: block;
            font-size: 0.85rem;
            color: #dc3545;
            margin-top: 0.25rem;
        }

        .required-marker {
            color: #dc3545;
            margin-left: 0.25rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .btn-group-form {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn-group-form .btn {
            flex: 1;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
        }

        .progress-steps {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .step {
            flex: 1;
            text-align: center;
        }

        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.5rem;
            font-weight: 700;
            color: #6c757d;
        }

        .step.active .step-number {
            background: var(--color-primary);
            color: white;
        }

        .step-label {
            font-size: 0.85rem;
            color: #6c757d;
        }

        .step.active .step-label {
            color: var(--color-primary);
            font-weight: 600;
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
                    <div class="text-white small fw-semibold text-uppercase" style="letter-spacing: 0.5px;">Formulaire</div>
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
                <span class="material-symbols-outlined text-primary fs-2">edit</span>
                <div class="fw-bold text-dark-emphasis d-none d-md-block">
                    {{ $birthDeclaration ? 'Éditer' : 'Nouvelle' }} Déclaration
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
                    <div class="page-header mb-4">
                        <h1 class="display-6 fw-black mb-2">{{ $birthDeclaration ? 'Éditer' : 'Créer' }} une Déclaration</h1>
                        <p class="text-muted">
                            {{ $birthDeclaration ? 'Modifiez les informations de la déclaration' : 'Veuillez remplir tous les champs obligatoires marqués avec un astérisque' }}
                        </p>
                    </div>

                    <!-- Progress Steps -->
                    <div class="progress-steps mb-4">
                        <div class="step active">
                            <div class="step-number">1</div>
                            <div class="step-label">Mère</div>
                        </div>
                        <div class="step">
                            <div class="step-number">2</div>
                            <div class="step-label">Enfant</div>
                        </div>
                        <div class="step">
                            <div class="step-number">3</div>
                            <div class="step-label">Accouchement</div>
                        </div>
                        <div class="step">
                            <div class="step-number">4</div>
                            <div class="step-label">Validation</div>
                        </div>
                    </div>

                    <form action="{{ $birthDeclaration ? route('centre-sante.declarations.update', $birthDeclaration) : route('centre-sante.declarations.store') }}" 
                          method="POST" 
                          enctype="multipart/form-data" 
                          novalidate>
                        @csrf
                        @if($birthDeclaration)
                            @method('PUT')
                        @endif

                        <!-- Section: Informations Mère -->
                        <div class="form-section">
                            <h3 class="d-flex align-items-center gap-2">
                                <span class="material-symbols-outlined">person_4</span>
                                Informations de la Mère
                            </h3>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">
                                        Nom complet <span class="required-marker">*</span>
                                    </label>
                                    <input type="text" name="mother_full_name" class="form-control @error('mother_full_name') is-invalid @enderror"
                                           value="{{ $birthDeclaration?->mother_full_name ?? old('mother_full_name') }}" required>
                                    @error('mother_full_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label class="form-label">
                                        Numéro CNI/Passeport <span class="required-marker">*</span>
                                    </label>
                                    <input type="text" name="mother_cni_number" class="form-control @error('mother_cni_number') is-invalid @enderror"
                                           value="{{ $birthDeclaration?->mother_cni_number ?? old('mother_cni_number') }}" required>
                                    @error('mother_cni_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Section: Informations Enfant -->
                        <div class="form-section">
                            <h3 class="d-flex align-items-center gap-2">
                                <span class="material-symbols-outlined">child_care</span>
                                Informations de l'Enfant
                            </h3>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">
                                        Sexe <span class="required-marker">*</span>
                                    </label>
                                    <select name="child_sex" class="form-select @error('child_sex') is-invalid @enderror" required>
                                        <option value="">-- Sélectionner --</option>
                                        <option value="M" {{ ($birthDeclaration?->child_sex ?? old('child_sex')) === 'M' ? 'selected' : '' }}>Masculin</option>
                                        <option value="F" {{ ($birthDeclaration?->child_sex ?? old('child_sex')) === 'F' ? 'selected' : '' }}>Féminin</option>
                                    </select>
                                    @error('child_sex')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label class="form-label">
                                        Poids (kg) <span class="required-marker">*</span>
                                    </label>
                                    <input type="number" name="child_weight_kg" class="form-control @error('child_weight_kg') is-invalid @enderror"
                                           value="{{ $birthDeclaration?->child_weight_kg ?? old('child_weight_kg') }}" step="0.1" required>
                                    @error('child_weight_kg')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">
                                        Date de naissance <span class="required-marker">*</span>
                                    </label>
                                    <input type="date" name="birth_date" class="form-control @error('birth_date') is-invalid @enderror"
                                           value="{{ $birthDeclaration?->birth_date?->format('Y-m-d') ?? old('birth_date') }}" required>
                                    @error('birth_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label class="form-label">
                                        Heure de naissance (HH:MM) <span class="required-marker">*</span>
                                    </label>
                                    <input type="time" name="birth_time" class="form-control @error('birth_time') is-invalid @enderror"
                                           value="{{ $birthDeclaration?->birth_time ?? old('birth_time') }}" required>
                                    @error('birth_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Section: Accouchement -->
                        <div class="form-section">
                            <h3 class="d-flex align-items-center gap-2">
                                <span class="material-symbols-outlined">local_hospital</span>
                                Détails de l'Accouchement
                            </h3>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">
                                        Type d'accouchement <span class="required-marker">*</span>
                                    </label>
                                    <select name="delivery_type" class="form-select @error('delivery_type') is-invalid @enderror" required>
                                        <option value="">-- Sélectionner --</option>
                                        <option value="normal" {{ ($birthDeclaration?->delivery_type ?? old('delivery_type')) === 'normal' ? 'selected' : '' }}>Normal</option>
                                        <option value="cesarienne" {{ ($birthDeclaration?->delivery_type ?? old('delivery_type')) === 'cesarienne' ? 'selected' : '' }}>Césarienne</option>
                                        <option value="instrumental" {{ ($birthDeclaration?->delivery_type ?? old('delivery_type')) === 'instrumental' ? 'selected' : '' }}>Instrumental</option>
                                    </select>
                                    @error('delivery_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label class="form-label">
                                        Nom du médecin <span class="required-marker">*</span>
                                    </label>
                                    <input type="text" name="doctor_name" class="form-control @error('doctor_name') is-invalid @enderror"
                                           value="{{ $birthDeclaration?->doctor_name ?? old('doctor_name') }}" required>
                                    @error('doctor_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label class="form-label">
                                        Département <span class="required-marker">*</span>
                                    </label>
                                    <input type="text" name="department" class="form-control @error('department') is-invalid @enderror"
                                           value="{{ $birthDeclaration?->department ?? old('department') ?? $defaultDepartment }}" required>
                                    @error('department')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">
                                        Commune <span class="required-marker">*</span>
                                    </label>
                                    <select name="commune" id="communeSelect" class="form-select @error('commune') is-invalid @enderror" required>
                                        <option value="">-- Sélectionner une commune --</option>
                                        @foreach(['Yaoundé', 'Douala', 'Bafoussam', 'Garoua', 'Buéa', 'Bamenda', 'Kribi', 'Limbé', 'Ngaoundéré', 'Maroua'] as $commune)
                                            <option value="{{ $commune }}" 
                                                {{ ($birthDeclaration?->commune ?? old('commune')) === $commune ? 'selected' : '' }}>
                                                {{ $commune }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('commune')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label class="form-label">
                                        Centre d'État Civil <span class="required-marker">*</span>
                                    </label>
                                    <select name="civil_registry_id" id="civilRegistrySelect" class="form-select @error('civil_registry_id') is-invalid @enderror" required>
                                        <option value="">-- Sélectionner un centre d'état civil --</option>
                                    </select>
                                    @error('civil_registry_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted d-block mt-1">Les centres disponibles s'affichent une fois la commune sélectionnée</small>
                                </div>
                            </div>
                        </div>

                        <!-- Section: Documents -->
                        <div class="form-section">
                            <h3 class="d-flex align-items-center gap-2">
                                <span class="material-symbols-outlined">description</span>
                                Certificat Médical
                            </h3>

                            <div class="form-group">
                                <label class="form-label">
                                    Certificat d'accouchement (PDF) 
                                    @if(!$birthDeclaration)
                                        <span class="required-marker">*</span>
                                    @endif
                                </label>
                                <input type="file" name="certificate_path" class="form-control @error('certificate_path') is-invalid @enderror"
                                       accept=".pdf" {{ !$birthDeclaration ? 'required' : '' }}>
                                <small class="text-muted">Format: PDF uniquement, max 5 MB</small>
                                @error('certificate_path')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Section: Numéro de Dossier (lecture seule) -->
                        @if($birthDeclaration)
                            <div class="form-section">
                                <div class="alert alert-info mb-0">
                                    <div class="fw-bold">Numéro de dossier</div>
                                    <div class="font-monospace fs-5">{{ $birthDeclaration->dossier_number }}</div>
                                </div>
                            </div>
                        @endif

                        <!-- Action Buttons -->
                        <div class="form-row mt-4">
                            <div class="form-group">
                                <a href="{{ route('centre-sante.declarations.index') }}" class="btn btn-outline-secondary w-100">
                                    <span class="material-symbols-outlined">close</span> Annuler
                                </a>
                            </div>

                            <div class="form-group">
                                <button type="submit" name="action" value="draft" class="btn btn-warning w-100">
                                    <span class="material-symbols-outlined">save</span> Enregistrer comme brouillon
                                </button>
                            </div>

                            <div class="form-group">
                                <button type="submit" name="action" value="submit" class="btn btn-primary w-100">
                                    <span class="material-symbols-outlined">send</span> Soumettre
                                </button>
                            </div>
                        </div>

                        <!-- Validation Errors Summary -->
                        @if ($errors->any())
                            <div class="alert alert-danger mt-4" role="alert">
                                <div class="fw-bold mb-2">
                                    <span class="material-symbols-outlined" style="font-size: 20px; vertical-align: middle;">error</span>
                                    Veuillez corriger les erreurs suivantes:
                                </div>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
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
<script>
    // Form validation
    (function() {
        'use strict';
        window.addEventListener('load', function() {
            let forms = document.querySelectorAll('form[novalidate]');
            Array.prototype.slice.call(forms).forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    if (form.checkValidity() === false) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        }, false);
    })();

    // Charger les centres d'état civil dynamiquement
    document.addEventListener('DOMContentLoaded', function() {
        const communeSelect = document.getElementById('communeSelect');
        const civilRegistrySelect = document.getElementById('civilRegistrySelect');
        const apiBaseUrl = "{{ url('/centre-sante/api/civil-registries') }}";

        async function loadCivilRegistries(commune) {
            if (!commune) {
                civilRegistrySelect.innerHTML = '<option value="">-- Sélectionner un centre d\'état civil --</option>';
                civilRegistrySelect.disabled = true;
                return;
            }

            try {
                civilRegistrySelect.innerHTML = '<option value="">Chargement...</option>';
                civilRegistrySelect.disabled = true;

                const response = await fetch(`${apiBaseUrl}/${encodeURIComponent(commune)}`);
                const registries = await response.json();

                civilRegistrySelect.innerHTML = '<option value="">-- Sélectionner un centre d\'état civil --</option>';
                
                if (Array.isArray(registries) && registries.length > 0) {
                    registries.forEach(registry => {
                        const option = document.createElement('option');
                        option.value = registry.id;
                        option.textContent = registry.nom;
                        civilRegistrySelect.appendChild(option);
                    });
                    civilRegistrySelect.disabled = false;
                } else {
                    const option = document.createElement('option');
                    option.textContent = 'Aucun centre trouvé pour cette commune';
                    option.disabled = true;
                    civilRegistrySelect.appendChild(option);
                    civilRegistrySelect.disabled = true;
                }
            } catch (error) {
                console.error('Erreur lors du chargement des centres:', error);
                civilRegistrySelect.innerHTML = '<option value="">Erreur lors du chargement</option>';
                civilRegistrySelect.disabled = true;
            }
        }

        communeSelect.addEventListener('change', function() {
            loadCivilRegistries(this.value);
        });

        // Si la page charge avec une commune déjà sélectionnée
        if (communeSelect.value) {
            loadCivilRegistries(communeSelect.value);
        }

        @if($centreSante)
            // Pré-sélectionner la commune du centre de santé si disponible
            if ('{{ $centreSante->commune }}') {
                communeSelect.value = '{{ $centreSante->commune }}';
                loadCivilRegistries('{{ $centreSante->commune }}');
            }
        @endif
    });
</script>
</body>
</html>
