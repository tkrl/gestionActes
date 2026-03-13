<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Inscription Centre Hospitalier - MonActe.cm</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/centre-sante-register.css', 'resources/js/centre-sante-register.js']); ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">
</head>
<body>
    <header class="w-100 bg-white border-bottom sticky-top">
        <div class="container py-3 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <div class="bg-primary p-2 rounded"><i class="bi bi-shield-check text-white fs-5"></i></div>
                <h1 class="fs-5 fw-bold text-primary mb-0">MonActe.cm</h1>
            </div>
            <div class="d-flex align-items-center gap-4">
                <nav class="d-none d-md-flex gap-4">
                    <a href="#" class="text-decoration-none text-dark small">Portail Public</a>
                    <a href="#" class="text-decoration-none text-dark small">Aide</a>
                </nav>
                <a href="<?php echo e(route('centre-sante.login')); ?>" class="btn btn-outline-secondary btn-sm fw-bold">Se connecter</a>
            </div>
        </div>
    </header>

    <main class="container py-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
            <div>
                <h2 class="display-6 fw-bold mb-2">Inscription Centre Hospitalier</h2>
                <p class="text-muted fs-6">Enregistrez votre établissement pour la dématérialisation des actes.</p>
            </div>
            <button class="btn btn-outline-secondary d-flex align-items-center gap-2"><i class="bi bi-headset"></i> Aide</button>
        </div>

        <div class="card border rounded-4 shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center gap-2"><i class="bi bi-building text-primary"></i><span class="fw-semibold">Informations</span></div>
                    <span class="badge bg-primary bg-opacity-10 text-primary small">Étape 1/3</span>
                </div>
                <div class="progress mb-2" style="height: 10px;"><div class="progress-bar" style="width: 33%;"></div></div>
                <div class="row text-muted small">
                    <div class="col-4 text-primary fw-bold">Général</div>
                    <div class="col-4 text-center">Localisation</div>
                    <div class="col-4 text-end">Administration</div>
                </div>
            </div>
        </div>

        <?php if($errors->any()): ?>
        <div class="alert alert-danger"><ul class="mb-0"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div>
        <?php endif; ?>

        <div class="card border rounded-4 shadow-sm">
            <div class="card-body p-4 p-md-5">
                <form action="" method="POST" id="registerForm">
                    <?php echo csrf_field(); ?>
                    <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                        <div class="icon-circle bg-primary bg-opacity-10 text-primary rounded-circle"><i class="bi bi-heart-pulse fs-5"></i></div>
                        <h3 class="fs-5 fw-bold mb-0">Identification de la structure</h3>
                    </div>
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Nom de l'établissement</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-hospital text-muted"></i></span>
                                <input type="text" name="nom" class="form-control" placeholder="Ex: Hôpital Central" value="<?php echo e(old('nom')); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Type d'établissement</label>
                            <select name="type" class="form-select" required>
                                <option value="">Sélectionner</option>
                                <option value="hopital_general">Hôpital Général</option>
                                <option value="clinique">Clinique Privée</option>
                                <option value="cms">CMS</option>
                                <option value="maternite">Maternité</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Code d'agrément sanitaire</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-award text-muted"></i></span>
                            <input type="text" name="code_agrement" class="form-control" placeholder="Numéro MINSANTE" value="<?php echo e(old('code_agrement')); ?>" required>
                        </div>
                        <small class="text-muted fst-italic">Sera vérifié auprès du Ministère.</small>
                    </div>

                    <div class="border-top pt-4 mt-4">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="icon-circle bg-primary bg-opacity-10 text-primary rounded-circle"><i class="bi bi-geo-alt fs-5"></i></div>
                            <h3 class="fs-5 fw-bold mb-0">Localisation géographique</h3>
                        </div>
                        <div class="row g-4 mb-4">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">Région</label>
                                <select name="region" class="form-select" required>
                                    <option value="Centre">Centre</option><option value="Littoral">Littoral</option>
                                    <option value="Ouest">Ouest</option><option value="Sud">Sud</option>
                                    <option value="Adamaoua">Adamaoua</option><option value="Nord">Nord</option>
                                    <option value="Extreme-Nord">Extrême-Nord</option><option value="Est">Est</option>
                                    <option value="Nord-Ouest">Nord-Ouest</option><option value="Sud-Ouest">Sud-Ouest</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">Ville</label>
                                <input type="text" name="ville" class="form-control" placeholder="Ex: Yaoundé" value="<?php echo e(old('ville')); ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">Quartier</label>
                                <input type="text" name="quartier" class="form-control" placeholder="Ex: Bastos" value="<?php echo e(old('quartier')); ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">Departement</label>
                                <input type="text" name="departement" class="form-control" placeholder="Ex: Yaoundé" value="<?php echo e(old('departement')); ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">Commune</label>
                                <input type="text" name="commune" class="form-control" placeholder="Ex: Bastos" value="<?php echo e(old('commune')); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="border-top pt-4 mt-4">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="icon-circle bg-primary bg-opacity-10 text-primary rounded-circle"><i class="bi bi-person-badge fs-5"></i></div>
                            <h3 class="fs-5 fw-bold mb-0">Responsable & Contacts</h3>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold small">Nom du Directeur Médical</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-person text-muted"></i></span>
                                <input type="text" name="directeur" class="form-control" placeholder="Dr. Nom Prénom" value="<?php echo e(old('directeur')); ?>" required>
                            </div>
                        </div>
                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Email institutionnel</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-envelope text-muted"></i></span>
                                    <input type="email" name="email" class="form-control" placeholder="contact@hopital.cm" value="<?php echo e(old('email')); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Téléphone</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-telephone text-muted"></i></span>
                                    <input type="tel" name="telephone" class="form-control" placeholder="+237 6XX XXX XXX" value="<?php echo e(old('telephone')); ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Mot de passe</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-lock text-muted"></i></span>
                                    <input type="password" name="password" id="password" class="form-control" placeholder="Min. 8 caractères" required>
                                    <button class="btn btn-light border" type="button" id="togglePassword"><i class="bi bi-eye"></i></button>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Confirmer</label>
                                <input type="password" name="password_confirmation" class="form-control" placeholder="Répéter" required>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="card-footer bg-light p-4 d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <a href="<?php echo e(route('centre-sante.login')); ?>" class="btn btn-link text-muted">Annuler</a>
                <button type="submit" form="registerForm" class="btn btn-primary btn-lg fw-bold d-flex align-items-center gap-2">
                    Continuer <i class="bi bi-arrow-right"></i>
                </button>
            </div>
        </div>
        <div class="text-center mt-4"><p class="text-muted small"><i class="bi bi-shield-lock me-1"></i> Données sécurisées et cryptées.</p></div>
    </main>

    <footer class="w-100 py-4 bg-white border-top">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <p class="text-muted small mb-0">© 2025 MonActe.cm</p>
            <div class="d-flex gap-4">
                <a href="#" class="text-muted small text-decoration-none">Conditions</a>
                <a href="#" class="text-muted small text-decoration-none">Confidentialité</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH /home/kali/Musique/Monacte/resources/views/auth/centre-sante-register.blade.php ENDPATH**/ ?>