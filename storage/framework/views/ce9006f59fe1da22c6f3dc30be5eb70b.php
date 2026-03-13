<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MonActe.cm - Digitalisons votre État Civil</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link crossorigin href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">

    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Vite Assets -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="app-body welcome-page">
    <div class="relative flex min-h-screen w-full flex-col overflow-x-hidden">
        <!-- Navigation -->
        <header class="app-header sticky-top header-gradient">
            <div class="container-fluid px-4 px-md-5 py-3">
                <div class="d-flex align-items-center justify-content-between">
                    <!-- Logo -->
                    <div class="d-flex align-items-center gap-3 logo-section">
                        <div class="logo-icon">
                            <span class="material-symbols-outlined">verified</span>
                        </div>
                        <h2 class="logo-text mb-0">MonActe.cm</h2>
                    </div>

                    <!-- Desktop Nav -->
                    <div class="d-none d-md-flex flex-grow-1 justify-content-end align-items-center gap-4">
                        <nav class="d-flex align-items-center gap-4">
                            <a class="nav-link-custom text-white fw-500" href="#">Accueil</a>
                            <a class="nav-link-custom text-white fw-500" href="#">Demande d'acte</a>
                            <a class="nav-link-custom text-white fw-500" href="#">Suivi</a>
                        </nav>

                        <!-- Bouton Se Connecter -->
                        <button class="btn btn-light fw-bold d-flex align-items-center gap-2" type="button" id="loginBtn">
                            <span class="material-symbols-outlined">login</span>
                            <span>Se connecter</span>
                        </button>
                    </div>

                    <!-- Mobile Menu Icon -->
                    <div class="d-md-none">
                        <button class="btn btn-light mobile-menu-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
                            <span class="material-symbols-outlined">menu</span>
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <!-- Mobile Offcanvas Menu -->
        <div class="offcanvas offcanvas-end mobile-offcanvas" tabindex="-1" id="mobileMenu">
            <div class="offcanvas-header header-gradient text-white">
                <h5 class="offcanvas-title fw-bold">MonActe.cm</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
            </div>
            <div class="offcanvas-body">
                <nav class="d-flex flex-column gap-3 mb-4">
                    <a class="mobile-nav-link" href="#">Accueil</a>
                    <a class="mobile-nav-link" href="#">Demande d'acte</a>
                    <a class="mobile-nav-link" href="#">Suivi</a>
                </nav>
                <hr>
                <p class="fw-bold mb-3">Se connecter en tant que :</p>
                <div class="d-flex flex-column gap-2">
                    <a class="btn btn-primary fw-bold w-100" href="<?php echo e(route('citoyen-login')); ?>">
                        <i class="fas fa-user me-2"></i> Citoyen
                    </a>
                    <a class="btn btn-warning fw-bold w-100" href="<?php echo e(route('centre-etat-civil.login')); ?>">
                        <i class="fas fa-building-columns me-2"></i> Centre d'État Civil
                    </a>
                    <a class="btn btn-success fw-bold w-100" href="<?php echo e(route('centre-sante.login')); ?>">
                        <i class="fas fa-hospital me-2"></i> Centre de Santé
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content (simplified) -->
        <main class="flex-grow-1 w-100 d-flex flex-column align-items-center">
            <!-- Hero Section -->
            <section class="hero-section hero-gradient w-100">
                <div class="container">
                    <div class="row align-items-center flex-column-reverse flex-md-row g-5">
                        <!-- Text Content -->
                        <div class="col-md-6 hero-left">
                            <div class="d-flex flex-column gap-3">
                                <div class="badge-official d-inline-flex align-items-center gap-2">
                                    <span class="material-symbols-outlined">verified</span>
                                    <span class="fw-bold">Service Officiel Cameroun</span>
                                </div>
                                <h1 class="hero-title">
                                    Digitalisons votre <span class="text-primary-custom">État Civil</span>
                                </h1>
                                <p class="hero-description">
                                    Plateforme officielle de dématérialisation des actes de naissance au Cameroun. Un service moderne, rapide et sécurisé pour les citoyens, les hôpitaux et les mairies.
                                </p>
                            </div>

                            <div class="d-flex flex-wrap gap-3 mt-4">
                                <a href="<?php echo e(route('citoyen-register')); ?>" class="btn-primary-custom d-flex align-items-center gap-2">
                                    <span class="material-symbols-outlined">add_circle</span>
                                    Commencer
                                </a>
                                <a href="#" class="btn-secondary-custom d-flex align-items-center gap-2">
                                    <span class="material-symbols-outlined">search</span>
                                    Suivre ma demande
                                </a>
                            </div>
                        </div>

                        <!-- Illustration -->
                        <div class="col-md-6 d-flex justify-content-center hero-right">
                            <svg viewBox="0 0 400 400" class="hero-illustration" xmlns="http://www.w3.org/2000/svg">
                                <g>
                                    <rect x="50" y="80" width="100" height="200" fill="#007A5E"/>
                                    <rect x="150" y="80" width="100" height="200" fill="#CE1126"/>
                                    <rect x="250" y="80" width="100" height="200" fill="#FCD116"/>
                                    <g transform="translate(200, 180)">
                                        <polygon points="0,-30 9,-9 30,-9 11,6 20,35 0,20 -20,35 -11,6 -30,-9 -9,-9" fill="#FCD116"/>
                                    </g>
                                </g>
                            </svg>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Short Features Row -->
            <section class="features-section w-100">
                <div class="container">
                    <div class="row g-4 justify-content-center">
                        <div class="col-md-4">
                            <div class="feature-card p-4">
                                <div class="feature-icon mb-3"><i class="fas fa-user"></i></div>
                                <h5 class="fw-bold">Demande d'Acte de Naissance</h5>
                                <p class="text-muted mb-3">Effectuez vos demandes en quelques clics.</p>
                                <a href="<?php echo e(route('citoyen-register')); ?>" class="btn btn-sm btn-primary-custom">Commencer</a>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="feature-card p-4">
                                <div class="feature-icon mb-3"><i class="fas fa-hospital"></i></div>
                                <h5 class="fw-bold">Dépôt de Certificat</h5>
                                <p class="text-muted mb-3">Espace réservé aux centres de santé.</p>
                                <a href="<?php echo e(route('centre-sante.register')); ?>" class="btn btn-sm btn-success-custom">Déposer</a>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="feature-card p-4">
                                <div class="feature-icon mb-3"><i class="fas fa-building-columns"></i></div>
                                <h5 class="fw-bold">Traitement des Demandes</h5>
                                <p class="text-muted mb-3">Portail dédié aux centres d'état civil / mairies.</p>
                                <a href="<?php echo e(route('centre-etat-civil.login')); ?>" class="btn btn-sm btn-warning-custom">Accéder</a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

        </main>

        <!-- Footer -->
        <footer class="app-footer w-100 pt-5 pb-4 footer-gradient">
            <div class="container">
                <div class="row g-4 mb-4">
                    <!-- Brand Column -->
                    <div class="col-md-6 col-lg-3">
                        <div class="d-flex flex-column gap-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="material-symbols-outlined footer-brand-icon">verified</span>
                                <span class="footer-brand">MonActe.cm</span>
                            </div>
                            <p class="footer-text">
                                La plateforme officielle de dématérialisation des actes d'état civil au Cameroun. Simple, rapide et sécurisé.
                            </p>
                        </div>
                    </div>
                    <!-- Links Column 1 -->
                    <div class="col-md-6 col-lg-3">
                        <h4 class="footer-title">Navigation</h4>
                        <ul class="footer-links">
                            <li><a href="#">Accueil</a></li>
                            <li><a href="#">Faire une demande</a></li>
                            <li><a href="#">Suivre un dossier</a></li>
                            <li><a href="#">Connexion</a></li>
                        </ul>
                    </div>
                    <!-- Links Column 2 -->
                    <div class="col-md-6 col-lg-3">
                        <h4 class="footer-title">Aide & Support</h4>
                        <ul class="footer-links">
                            <li><a href="#">FAQ</a></li>
                            <li><a href="#">Contactez-nous</a></li>
                            <li><a href="#">Guide d'utilisation</a></li>
                        </ul>
                    </div>
                    <!-- Contact Column -->
                    <div class="col-md-6 col-lg-3">
                        <h4 class="footer-title">Contact</h4>
                        <ul class="footer-contact">
                            <li>
                                <span class="material-symbols-outlined">call</span>
                                <span>(+237) 659 50 82 30</span>
                            </li>
                            <li>
                                <span class="material-symbols-outlined">mail</span>
                                <span>contact@monacte.cm</span>
                            </li>
                            <li>
                                <span class="material-symbols-outlined">location_on</span>
                                <span>Yaoundé, Cameroun</span>
                            </li>
                        </ul>
                    </div>
                </div>
                <hr class="footer-divider">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                    <p class="footer-copyright">© 2025 MonActe.cm. Tous droits réservés.</p>
                    <div class="d-flex gap-4">
                        <a class="footer-legal-link" href="#">Mentions légales</a>
                        <a class="footer-legal-link" href="#">Politique de confidentialité</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Bouton "Se connecter" dans l'header
            const loginBtn = document.getElementById('loginBtn');
            if (loginBtn) {
                loginBtn.addEventListener('click', function() {
                    const loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
                    loginModal.show();
                });
            }

            // Bouton "Faire une demande" - Hero section
            const commencerBtn = document.getElementById('commencer-btn');
            if (commencerBtn) {
                commencerBtn.addEventListener('click', function() {
                    const authModal = new bootstrap.Modal(document.getElementById('authModal'));
                    authModal.show();
                });
            }

            // Bouton "Commencer ma démarche" - Process section
            const commencerBtn2 = document.getElementById('commencer-btn-2');
            if (commencerBtn2) {
                commencerBtn2.addEventListener('click', function() {
                    const authModal = new bootstrap.Modal(document.getElementById('authModal'));
                    authModal.show();
                });
            }

            // Bouton CTA "Faire une demande"
            const ctaCommencer = document.getElementById('cta-commencer');
            if (ctaCommencer) {
                ctaCommencer.addEventListener('click', function() {
                    const authModal = new bootstrap.Modal(document.getElementById('authModal'));
                    authModal.show();
                });
            }

            // Hover effects sur les boutons
            const buttons = document.querySelectorAll('.btn-primary-custom, .btn-secondary-custom');
            buttons.forEach(btn => {
                btn.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                });
                btn.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });

            // Smooth scroll
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({ behavior: 'smooth' });
                    }
                });
            });
        });
    </script>
    <div class="modal fade" id="authModal" tabindex="-1">
       <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content glass-modal">
              <div class="modal-header border-0">
                 <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body text-center p-5">
                 <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/4/4f/Flag_of_Cameroon.svg/64px-Flag_of_Cameroon.svg.png"
                     alt="Drapeau" class="hero-flag mx-auto d-block mb-4">
                 <h3 class="fw-bold mb-3 modal-title-highlight">Choisissez votre profil</h3>
                 <p class="mb-4 modal-subtext">Sélectionnez le type de compte qui vous correspond</p>

                 <div class="d-grid gap-3">
                    <a href="<?php echo e(route('citoyen-register')); ?>" class="btn btn-primary-custom btn-lg py-3 fw-bold text-decoration-none">
                        <i class="fas fa-user me-3"></i>
                        Je suis un Citoyen
                    </a>
                    <a href="<?php echo e(route('centre-etat-civil.register')); ?>" class="btn btn-lg py-3 fw-bold text-decoration-none btn-warning-modal">
                        <i class="fas fa-building-columns me-3"></i>
                        Je suis un Centre d'État Civil
                    </a>
                    <a href="<?php echo e(route('centre-sante.register')); ?>" class="btn btn-lg py-3 fw-bold text-decoration-none btn-primary-modal">
                        <i class="fas fa-hospital me-3"></i>
                        Je suis un Centre Hospitalier
                    </a>
                  </div>
              </div>
           </div>
       </div>
   </div>

    <!-- Modal de sélection de profil pour connexion (Se connecter) -->
    <div class="modal fade" id="loginModal" tabindex="-1">
       <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content glass-modal">
              <div class="modal-header border-0">
                 <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body text-center p-5">
                 <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/4/4f/Flag_of_Cameroon.svg/64px-Flag_of_Cameroon.svg.png"
                     alt="Drapeau" class="hero-flag mx-auto d-block mb-4">
                 <h3 class="fw-bold mb-3 modal-title-highlight">Connexion</h3>
                 <p class="mb-4 modal-subtext">Sélectionnez votre type d'utilisateur</p>

                 <div class="d-grid gap-3">
                    <a href="<?php echo e(route('citoyen-login')); ?>" class="btn btn-primary-custom btn-lg py-3 fw-bold text-decoration-none">
                        <i class="fas fa-user me-3"></i>
                        Citoyen
                    </a>

                    <a href="<?php echo e(route('centre-sante.login')); ?>" class="btn btn-lg py-3 fw-bold text-decoration-none btn-success-modal">
                        <i class="fas fa-hospital me-3"></i>
                        Centre de Santé
                    </a>
                  </div>
              </div>
           </div>
       </div>
   </div>

    <!-- JS déplacé dans app.js -->
</body>
</html>
<?php /**PATH /home/kali/Musique/Monacte/resources/views/welcome.blade.php ENDPATH**/ ?>