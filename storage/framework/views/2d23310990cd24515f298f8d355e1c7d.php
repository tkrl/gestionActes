<!DOCTYPE html>
<html lang="fr" class="scroll-smooth dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>MonActe.cm - Connexion Administration Centrale</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Vite Assets -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/auth-admin.css', 'resources/js/auth-admin.js']); ?>
</head>

<body class="admin-login-body">
    <!-- Subtle Ambient Background Effects -->
    <div class="bg-gradient-radial"></div>

    <!-- Navigation / Header -->
    <header class="admin-header">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between w-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="logo-icon-admin">
                        <svg fill="currentColor" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                            <path d="M44 11.2727C44 14.0109 39.8386 16.3957 33.69 17.6364C39.8386 18.877 44 21.2618 44 24C44 26.7382 39.8386 29.123 33.69 30.3636C39.8386 31.6043 44 33.9891 44 36.7273C44 40.7439 35.0457 44 24 44C12.9543 44 4 40.7439 4 36.7273C4 33.9891 8.16144 31.6043 14.31 30.3636C8.16144 29.123 4 26.7382 4 24C4 21.2618 8.16144 18.877 14.31 17.6364C8.16144 16.3957 4 14.0109 4 11.2727C4 7.25611 12.9543 4 24 4C35.0457 4 44 7.25611 44 11.2727Z"></path>
                        </svg>
                    </div>
                    <div class="d-flex flex-column">
                        <h1 class="logo-main-text-admin">MonActe.cm</h1>
                        <span class="logo-sub-text-admin">République du Cameroun</span>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-4">
                    <a href="#" class="header-link">Support Technique</a>
                    <div class="header-divider"></div>
                    <span class="header-security-text">SECURE NODE: 237-ADMIN</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="admin-login-main">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-7 col-sm-10">
                    <!-- Alert Messages -->
                    <?php if(session('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i> <?php echo e(session('success')); ?>

                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if(session('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i> <?php echo e(session('error')); ?>

                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Hero Image / Visual Header for the Card -->
                    <div class="text-center mb-5">
                        <h2 class="admin-login-title">Administration Centrale</h2>
                        <p class="admin-login-subtitle">Portail de dématérialisation des actes d'état civil</p>
                    </div>

                    <!-- Login Card -->
                    <div class="glass-panel electric-glow rounded-4 p-4 p-md-5">
                        <div class="text-center mb-4">
                            <div class="admin-icon-container">
                                <span class="material-symbols-outlined admin-icon">verified_user</span>
                            </div>
                        </div>

                        <form id="adminLoginForm" method="POST" action="<?php echo e(route('admin-login.attempt')); ?>" class="space-y-4">
                            <?php echo csrf_field(); ?>

                            <!-- Nom -->
                            <div class="mb-3">
                                <label for="name" class="form-label admin-form-label">
                                    <i class="fas fa-user me-2"></i>Nom
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text admin-input-icon">
                                        <span class="material-symbols-outlined">person</span>
                                    </span>
                                    <input type="text"
                                           class="form-control admin-input <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                           id="adminName"
                                           name="name"
                                           value="<?php echo e(old('name')); ?>"
                                           required>
                                </div>
                                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label admin-form-label">
                                    <i class="fas fa-envelope me-2"></i>Email
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text admin-input-icon">
                                        <span class="material-symbols-outlined">mail</span>
                                    </span>
                                    <input type="email"
                                           class="form-control admin-input <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                           id="adminEmail"
                                           name="email"
                                           value="<?php echo e(old('email')); ?>"
                                           required>
                                </div>
                                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <!-- Téléphone -->
                            <div class="mb-3">
                                <label for="phone" class="form-label admin-form-label">
                                    <i class="fas fa-phone me-2"></i>Téléphone
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text admin-input-icon">
                                        <span class="material-symbols-outlined">phone</span>
                                    </span>
                                    <input type="text"
                                           class="form-control admin-input <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                           id="adminTelephone"
                                           name="phone"
                                           placeholder="+237XXXXXXXXX"
                                           value="<?php echo e(old('phone')); ?>"
                                           required>
                                </div>
                                <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <!-- Mot de passe -->
                            <div class="mb-4">
                                <label for="password" class="form-label admin-form-label">
                                    <i class="fas fa-lock me-2"></i>Mot de passe
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text admin-input-icon">
                                        <span class="material-symbols-outlined">vpn_key</span>
                                    </span>
                                    <input type="password"
                                           class="form-control admin-input <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                           id="adminPassword"
                                           name="password"
                                           placeholder="Entrez votre mot de passe"
                                           required>
                                </div>
                                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-primary-custom-admin w-100 py-3 fw-bold">
                                <span class="me-2">AUTHENTIFICATION SÉCURISÉE</span>
                                <span class="material-symbols-outlined">arrow_forward</span>
                            </button>
                        </form>

                        <!-- Additional links -->
                        <div class="d-flex justify-content-between align-items-center mt-4 admin-links">
                            <a href="#" class="admin-link">
                                <span class="material-symbols-outlined">help</span>
                                Besoin d'assistance ?
                            </a>
                            <a href="#" class="admin-link">
                                <span class="material-symbols-outlined">refresh</span>
                                Réinitialiser les accès
                            </a>
                        </div>
                    </div>

                    <!-- Security Footer Message -->
                    <div class="text-center mt-4">
                        <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
                            <span class="material-symbols-outlined legal-icon">gavel</span>
                            <span class="legal-warning-text">Avertissement Légal</span>
                        </div>
                        <p class="security-message">
                            Accès strictement réservé au personnel autorisé de l'Administration Centrale.
                            Toute tentative de connexion non autorisée est enregistrée et fera l'objet de poursuites pénales
                            conformément aux lois en vigueur en République du Cameroun sur la cybercriminalité.
                        </p>
                    </div>

                    <!-- Bouton Retour -->
                    <div class="text-center mt-4">
                        <a href="<?php echo e(route('home')); ?>" class="btn btn-outline-light btn-sm">
                            <i class="fas fa-arrow-left me-2"></i>Retour à l'accueil
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Page Footer -->
    <footer class="admin-footer">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <div class="footer-copyright">
                    © 2024 MonActe.cm - Système National de Dématérialisation
                </div>
                <div class="d-flex align-items-center gap-4">
                    <div class="d-flex align-items-center gap-2">
                        <div class="system-status-indicator"></div>
                        <span class="system-status-text">SYSTÈME OPÉRATIONNEL</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined encryption-icon">lock_open</span>
                        <span class="encryption-text">Encryption AES-256</span>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH /home/kali/Musique/Monacte/resources/views/auth/admin-login.blade.php ENDPATH**/ ?>