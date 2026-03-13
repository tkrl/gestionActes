<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Connexion Centre Hospitalier - MonActe.cm</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/centre-sante-login.css', 'resources/js/centre-sante-login.js']); ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">
</head>
<body>
    <header class="w-100 px-4 py-3 d-flex justify-content-between align-items-center bg-white border-bottom">
        <div class="d-flex align-items-center gap-2">
            <div class="bg-primary p-2 rounded d-flex align-items-center justify-content-center">
                <i class="bi bi-file-earmark-text text-white fs-5"></i>
            </div>
            <span class="fs-5 fw-bold text-dark">MonActe<span class="text-primary">.cm</span></span>
        </div>
        <div class="d-flex align-items-center gap-4">
            <?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(route('centre-sante.dashboard')); ?>" class="small text-primary text-decoration-none fw-semibold d-flex align-items-center gap-1">
                    <i class="bi bi-box-arrow-in-right"></i> Accéder au portail
                </a>
            <?php else: ?>
                <span class="small text-muted">Connectez-vous pour accéder au portail</span>
            <?php endif; ?>
            <span class="small text-muted"><i class="bi bi-headset me-1"></i> Support technique</span>
        </div>
    </header>

    <main class="flex-grow-1 d-flex align-items-center justify-content-center position-relative px-3 py-5">
        <div class="bg-overlay position-absolute top-0 start-0 w-100 h-100"></div>
        <div class="position-relative z-1 w-100 main-card bg-white rounded-4 shadow-lg overflow-hidden border">
            <div class="row g-0">
                <div class="col-md-5 info-panel p-4 p-lg-5 d-flex flex-column justify-content-between border-end">
                    <div>
                        <div class="mb-4"><span class="badge bg-primary bg-opacity-10 text-primary fw-semibold">Portail Administratif</span></div>
                        <h1 class="display-6 fw-bold text-dark mb-3">Dématérialisation des Actes de Naissance</h1>
                        <p class="text-muted fs-6">Accédez à l'interface sécurisée de gestion des naissances pour les centres hospitaliers du Cameroun.</p>
                    </div>
                    <div class="mt-5">
                        <div class="d-flex gap-3 mb-4">
                            <div class="icon-box bg-white shadow-sm rounded p-2 text-primary"><i class="bi bi-shield-check fs-4"></i></div>
                            <div>
                                <h6 class="fw-bold mb-1">Sécurité Renforcée</h6>
                                <p class="small text-muted mb-0">Authentification et chiffrement des données.</p>
                            </div>
                        </div>
                        <div class="d-flex gap-3">
                            <div class="icon-box bg-white shadow-sm rounded p-2 text-primary"><i class="bi bi-lightning-charge fs-4"></i></div>
                            <div>
                                <h6 class="fw-bold mb-1">Traitement Rapide</h6>
                                <p class="small text-muted mb-0">Transmission instantanée vers l'état civil.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-7 p-4 p-lg-5 d-flex flex-column justify-content-center">
                    <div class="mb-4">
                        <h2 class="fs-3 fw-bold text-dark mb-2">Connexion Staff</h2>
                        <p class="text-muted">Veuillez entrer vos paramètres d'accès officiels.</p>
                    </div>

                    <?php if($errors->any()): ?><div class="alert alert-danger"><?php echo e($errors->first()); ?></div><?php endif; ?>
                    <?php if(session('success')): ?><div class="alert alert-success"><?php echo e(session('success')); ?></div><?php endif; ?>

                    <form action="<?php echo e(route('centre-sante.login.attempt')); ?>" method="POST" id="loginForm">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Email</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light"><i class="bi bi-envelope text-muted"></i></span>
                                <input type="email" name="email" class="form-control" placeholder="Ex: centre@example.com" value="<?php echo e(old('email')); ?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <label class="form-label fw-semibold small mb-0">Mot de passe</label>
                                <a href="#" class="small text-primary text-decoration-none">Oublié ?</a>
                            </div>
                            <div class="input-group input-group-lg mt-1">
                                <span class="input-group-text bg-light"><i class="bi bi-lock text-muted"></i></span>
                                <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                                <button class="btn btn-light border" type="button" id="togglePassword"><i class="bi bi-eye"></i></button>
                            </div>
                        </div>
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label small text-muted" for="remember">Maintenir la session</label>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold d-flex align-items-center justify-content-center gap-2">
                            Accéder au portail <i class="bi bi-arrow-right"></i>
                        </button>
                    </form>

                    <div class="mt-4 pt-4 border-top text-center">
                        <span class="text-muted small"><i class="bi bi-shield-lock-fill text-success me-1"></i> Serveur sécurisé TLS 1.3</span>
                    </div>
                    <div class="mt-3 text-center">
                        <span class="text-muted small">Pas encore inscrit ? <a href="<?php echo e(route('centre-sante.register')); ?>" class="text-primary">Créer un compte</a></span>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="w-100 px-4 py-4 bg-white border-top text-center">
        <div class="d-flex justify-content-center gap-4 mb-3 opacity-50">
            <span class="badge bg-secondary px-3 py-2">MINSANTE</span>
            <span class="badge bg-secondary px-3 py-2">MINDDEVEL</span>
            <span class="badge bg-secondary px-3 py-2">BUNEC</span>
        </div>
        <p class="text-muted small mb-0">© 2025 MonActe.cm - Système Intégré de Gestion de l'État Civil.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH /home/kali/Musique/Monacte/resources/views/auth/centre-sante-login.blade.php ENDPATH**/ ?>