<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MonActe.cm - Plateforme Officielle de Dématérialisation des Actes de Naissance</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@400;500;600;700;800;900&family=Orbitron:wght@400;500;600;700&family=Rajdhani:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-poppins min-h-screen">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top navbar-glass">
        <div class="container">
            <!-- Logo Container -->
            <div class="header-logo-container">
                <!-- Emblème État Civil -->
                <div class="emblem-container">
                    <svg viewBox="0 0 80 95" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="shieldGreen" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#2d8f4e"/>
                                <stop offset="100%" style="stop-color:#1a6b35"/>
                            </linearGradient>
                        </defs>

                        <!-- Laurier gauche -->
                        <g fill="#09742c" opacity="0.9">
                            <path d="M15 85 Q8 65 12 45 Q16 52 19 48 Q13 62 17 78 Z"/>
                            <ellipse cx="10" cy="55" rx="5" ry="3" transform="rotate(-30 10 55)"/>
                            <ellipse cx="9" cy="62" rx="5" ry="3" transform="rotate(-25 9 62)"/>
                            <ellipse cx="8" cy="69" rx="5" ry="3" transform="rotate(-20 8 69)"/>
                            <ellipse cx="10" cy="76" rx="5" ry="3" transform="rotate(-10 10 76)"/>
                            <ellipse cx="12" cy="48" rx="4" ry="2.5" transform="rotate(-35 12 48)"/>
                        </g>

                        <!-- Laurier droit -->
                        <g fill="#09742c" opacity="0.9">
                            <path d="M65 85 Q72 65 68 45 Q64 52 61 48 Q67 62 63 78 Z"/>
                            <ellipse cx="70" cy="55" rx="5" ry="3" transform="rotate(30 70 55)"/>
                            <ellipse cx="71" cy="62" rx="5" ry="3" transform="rotate(25 71 62)"/>
                            <ellipse cx="72" cy="69" rx="5" ry="3" transform="rotate(20 72 69)"/>
                            <ellipse cx="70" cy="76" rx="5" ry="3" transform="rotate(10 70 76)"/>
                            <ellipse cx="68" cy="48" rx="4" ry="2.5" transform="rotate(35 68 48)"/>
                        </g>

                        <!-- Écusson principal -->
                        <path d="M40 5 L70 15 L70 52 Q70 72 40 88 Q10 72 10 52 L10 15 Z"
                              fill="url(#shieldGreen)" stroke="#f5f824" stroke-width="2"/>

                        <!-- Bande bleu marine centrale -->
                        <path d="M32 5 L32 88 Q36 90 40 91 Q44 90 48 88 L48 5 Z" fill="#c50707" opacity="0.9"/>

                        <!-- Étoile jaune -->
                        <polygon points="40,22 42,28 48,28 43,32 45,39 40,35 35,39 37,32 32,28 38,28"
                                 fill="#f5f824"/>

                        <!-- Icône document -->
                        <rect x="32" y="45" width="16" height="20" rx="1.5" fill="white" opacity="0.9"/>
                        <line x1="35" y1="50" x2="45" y2="50" stroke="#20f166" stroke-width="1"/>
                        <line x1="35" y1="54" x2="45" y2="54" stroke="#20f166" stroke-width="1"/>
                        <line x1="35" y1="58" x2="45" y2="58" stroke="#20f166" stroke-width="1"/>
                        <line x1="35" y1="62" x2="41" y2="62" stroke="#20f166" stroke-width="1"/>

                        <!-- Textes -->
                        <text x="40" y="16" text-anchor="middle" fill="#f5f824" font-size="5" font-weight="bold" font-family="Arial">ÉTAT CIVIL</text>
                        <text x="40" y="78" text-anchor="middle" fill="#f5f824" font-size="4" font-weight="bold" font-family="Arial">CAMEROUN</text>
                    </svg>
                </div>

                <!-- Groupe Pattern + Texte -->
                <div class="pattern-text-group">
                    <div class="circular-pattern-nav">
                        <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="ovalGradNav" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" style="stop-color:#7eb8ff"/>
                                    <stop offset="100%" style="stop-color:#4a9fff"/>
                                </linearGradient>
                            </defs>

                            <!-- Centre - Grands ovales -->
                            <g fill="none" stroke="url(#ovalGradNav)" stroke-width="2.5" opacity="0.9">
                                <ellipse cx="50" cy="30" rx="12" ry="7" transform="rotate(0 50 50)"/>
                                <ellipse cx="50" cy="30" rx="12" ry="7" transform="rotate(60 50 50)"/>
                                <ellipse cx="50" cy="30" rx="12" ry="7" transform="rotate(120 50 50)"/>
                                <ellipse cx="50" cy="30" rx="12" ry="7" transform="rotate(180 50 50)"/>
                                <ellipse cx="50" cy="30" rx="12" ry="7" transform="rotate(240 50 50)"/>
                                <ellipse cx="50" cy="30" rx="12" ry="7" transform="rotate(300 50 50)"/>
                            </g>

                            <!-- Anneau moyen -->
                            <g fill="none" stroke="url(#ovalGradNav)" stroke-width="2" opacity="0.7">
                                <ellipse cx="50" cy="18" rx="9" ry="5" transform="rotate(30 50 50)"/>
                                <ellipse cx="50" cy="18" rx="9" ry="5" transform="rotate(90 50 50)"/>
                                <ellipse cx="50" cy="18" rx="9" ry="5" transform="rotate(150 50 50)"/>
                                <ellipse cx="50" cy="18" rx="9" ry="5" transform="rotate(210 50 50)"/>
                                <ellipse cx="50" cy="18" rx="9" ry="5" transform="rotate(270 50 50)"/>
                                <ellipse cx="50" cy="18" rx="9" ry="5" transform="rotate(330 50 50)"/>
                            </g>
                        </svg>
                    </div>

                    <!-- Texte du logo -->
                    <div class="logo-text-container">
                        <h1 class="logo-main-text">MON-ACTE.CM</h1>
                        <p class="logo-sub-text">Birth-CertificateCam</p>
                    </div>
                </div>
            </div>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
           </button>
                
                    <!-- BOUTON "SE CONNECTER" NAVBAR - Menu déroulant simple -->
                    <li class="nav-item dropdown ms-2">
                        <button class="nav-link login-link d-flex align-items-center border-0 bg-transparent"
                           type="button"
                           id="navLoginDropdown"
                           data-bs-toggle="dropdown"
                           aria-expanded="false"
                           style="cursor: pointer;">
                            <span>Se connecter</span>
                            <i class="fas fa-chevron-down ms-2" style="font-size: 0.7rem; transition: transform 0.3s;"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end simple-dropdown" aria-labelledby="navLoginDropdown">
                            <li>
                                <a class="dropdown-item simple-dropdown-item" href="{{ route('citoyen-login') }}">Citoyen</a>
                            </li>
                            <li>
                                <a class="dropdown-item simple-dropdown-item" href="{{ route('centre-login') }}">Centre d'État Civil</a>
                            </li>
                            <li>
                                <a class="dropdown-item simple-dropdown-item" href="{{ route('centre-sante.login') }}">Centre de Santé</a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- End Navigation -->

    <!-- Hero Section -->
    <section id="accueil" class="hero-gradient min-vh-100 d-flex align-items-center justify-content-center">
        <div class="container text-center">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <!-- Flag + Login Button -->
                    <div class="mb-5">
                        <div class="d-flex align-items-center justify-content-between px-3">
                            <div style="flex: 1;"></div>
                            <div class="flex-grow-0">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/4/4f/Flag_of_Cameroon.svg/64px-Flag_of_Cameroon.svg.png"
                                     alt="Drapeau" class="hero-flag">
                            </div>
                            <div style="flex: 1; text-align: right;">
                                <!-- BOUTON "SE CONNECTER" HERO - Menu déroulant simple -->
                                <div class="dropdown d-inline-block">
                                    <button class="btn btn-login-hero d-inline-flex align-items-center"
                                            type="button"
                                            id="heroLoginDropdown"
                                            data-bs-toggle="dropdown"
                                            aria-expanded="false"
                                            style="cursor: pointer;">
                                        <span>Se connecter</span>
                                        <i class="fas fa-chevron-down ms-2" style="font-size: 0.7rem; transition: transform 0.3s;"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end simple-dropdown"
                                        aria-labelledby="heroLoginDropdown">
                                        <li>
                                            <a class="dropdown-item simple-dropdown-item" href="{{ route('citoyen-login') }}">Citoyen</a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item simple-dropdown-item" href="{{ route('centre-login') }}">Centre d'État Civil</a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item simple-dropdown-item" href="{{ route('centre-sante.login') }}">Centre de Santé</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Main Title -->
                    <h1 class="display-1 fw-black mb-4 hero-title">
                        <span class="text-gradient">MonActe</span><span class="text-warning">.cm</span>
                    </h1>

                    <!-- Subtitle -->
                    <p class="lead mb-4 hero-subtitle">
                        Plateforme Officielle de Dématérialisation des actes de naissance au Cameroun
                    </p>
                    <p class="fs-5 mb-5 max-w-4xl mx-auto" style="color: #555;">
                        Pour des Procédures Simples, Sécurisées et Rapides
                        <span class="text-warning fw-bold d-block mt-2">Fini les longues files d'attente !</span>
                    </p>

                    <!-- CTA Buttons -->
                    <div class="d-flex flex-column flex-sm-row gap-4 justify-content-center mb-5">
                       <button id="commencer-btn" type="button" class="btn btn-primary-custom btn-lg px-5 py-3 rounded-pill fw-bold glow-effect">
                          <i class="fas fa-rocket me-3"></i>
                            Commencer Maintenant
                       </button>
                        <button id="savoir-plus-btn" class="btn btn-secondary-custom btn-lg px-5 py-3 rounded-pill fw-bold">
                            <i class="fas fa-cogs me-3"></i>
                            Nos Services
                        </button>
                    </div>

                    <!-- Services List -->
                    <div id="services-list" class="services-list">
                        <h4 class="text-center mb-4" style="color: #00a651; font-weight: 700;">Nos Services Disponibles</h4>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="service-item">
                                    <i class="fas fa-certificate"></i>
                                    <strong>Demande d'Acte de Naissance</strong>
                                    <p class="mb-0 mt-2" style="color: #666;">Obtenez votre acte de naissance officiel en ligne rapidement et en toute sécurité.</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="service-item">
                                    <i class="fas fa-copy"></i>
                                    <strong>Demande de Duplicata</strong>
                                    <p class="mb-0 mt-2" style="color: #666;">Demandez une copie conforme de votre acte en cas de perte ou de détérioration.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics -->
                    <div class="row g-4 mt-5">
                        <div class="col-md-4">
                            <div class="glass-card p-4 rounded-4 text-center">
                                <div class="display-4 stats-counter mb-2">50K+</div>
                                <p class="mb-0" style="color: #555;">Actes délivrés</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="glass-card p-4 rounded-4 text-center">
                                <div class="display-4 stats-counter mb-2">24h/7j</div>
                                <p class="mb-0" style="color: #555;">Service disponible</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="glass-card p-4 rounded-4 text-center">
                                <div class="display-4 stats-counter mb-2">98%</div>
                                <p class="mb-0" style="color: #555;">Satisfaction client</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="footer-gradient">
        <div class="container footer-content">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="footer-section">
                        <div class="d-flex align-items-center mb-3">
                            <svg viewBox="0 0 80 95" width="50" height="60" class="me-3" xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <linearGradient id="shieldGreenFooter" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" style="stop-color:#2d8f4e"/>
                                        <stop offset="100%" style="stop-color:#1a6b35"/>
                                    </linearGradient>
                                </defs>
                                <g fill="#4db06a" opacity="0.9">
                                    <path d="M15 85 Q8 65 12 45 Q16 52 19 48 Q13 62 17 78 Z"/>
                                    <ellipse cx="10" cy="55" rx="5" ry="3" transform="rotate(-30 10 55)"/>
                                    <ellipse cx="9" cy="62" rx="5" ry="3" transform="rotate(-25 9 62)"/>
                                    <ellipse cx="8" cy="69" rx="5" ry="3" transform="rotate(-20 8 69)"/>
                                    <path d="M65 85 Q72 65 68 45 Q64 52 61 48 Q67 62 63 78 Z"/>
                                    <ellipse cx="70" cy="55" rx="5" ry="3" transform="rotate(30 70 55)"/>
                                    <ellipse cx="71" cy="62" rx="5" ry="3" transform="rotate(25 71 62)"/>
                                    <ellipse cx="72" cy="69" rx="5" ry="3" transform="rotate(20 72 69)"/>
                                </g>
                                <path d="M40 5 L70 15 L70 52 Q70 72 40 88 Q10 72 10 52 L10 15 Z"
                                      fill="url(#shieldGreenFooter)" stroke="#f5f824" stroke-width="2"/>
                                <path d="M32 5 L32 88 Q36 90 40 91 Q44 90 48 88 L48 5 Z" fill="#f3081c" opacity="0.9"/>
                                <polygon points="40,22 42,28 48,28 43,32 45,39 40,35 35,39 37,32 32,28 38,28" fill="#f5f824"/>
                            </svg>
                            <div>
                                <h3 class="fw-bold mb-0 fs-5" style="color: #7eb8ff; font-family: 'Orbitron', sans-serif; letter-spacing: 2px;">MON-ACTE.CM</h3>
                                <p class="mb-0 small" style="color: #4a9fff;">Birth-CertificateCam</p>
                            </div>
                        </div>
                        <p class="mb-3 small lh-base" style="color: #e8f4f8;">
                            Plateforme officielle de dématérialisation des actes de naissance - République du Cameroun.
                        </p>
                        <div class="d-flex gap-2">
                            <a href="#" class="social-link">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="social-link">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="social-link">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-4">
                    <div class="footer-section">
                        <h4>Services</h4>
                        <ul>
                            <li><a href="#">Acte de Naissance</a></li>
                            <li><a href="#">Duplicata</a></li>
                            <li><a href="#">Suivi de Demande</a></li>
                            <li><a href="#">Support Client</a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-4 col-md-4">
                    <div class="footer-section">
                        <h4>Contact</h4>
                        <ul>
                            <li class="d-flex align-items-center">
                                <i class="fas fa-phone me-2" style="color: #20f166"></i>
                                <span>+237 659 508 230</span>
                            </li>
                            <li class="d-flex align-items-center">
                                <i class="fas fa-envelope me-2" style="color: #20f166;"></i>
                                <span><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="40232f2e34212334002d2f2e212334256e232d">[email&#160;protected]</a></span>
                            </li>
                            <li class="d-flex align-items-center">
                                <i class="fas fa-map-marker-alt me-2" style="color: #20f166;"></i>
                                <span>Yaoundé, Cameroun</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <hr class="border-accent my-3">
            <div class="text-center">
                <p class="mb-0 small" style="color: #e8f4f8;">&copy; 2025 MonActe.cm - République du Cameroun. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <!-- Modal de sélection de profil -->
    <div class="modal fade" id="authModal" tabindex="-1">
       <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content glass-modal">
              <div class="modal-header border-0">
                 <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body text-center p-5">
                 <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/4/4f/Flag_of_Cameroon.svg/64px-Flag_of_Cameroon.svg.png"
                     alt="Drapeau" class="hero-flag mx-auto d-block mb-4">
                 <h3 class="fw-bold mb-3" style="color: #7eb8ff;">Choisissez votre profil</h3>
                 <p class="mb-4" style="color: #e8f4f8;">Sélectionnez le type de compte qui vous correspond</p>

                 <div class="d-grid gap-3">
                    <a href="{{ route('citoyen-register') }}" class="btn btn-primary-custom btn-lg py-3 fw-bold text-decoration-none">
                        <i class="fas fa-user me-3"></i>
                        Je suis un Citoyen
                    </a>
                    <a href="{{ route('centre-login') }}" class="btn btn-secondary-custom btn-lg py-3 fw-bold text-decoration-none">
                        <i class="fas fa-user-tie me-3"></i>
                        Je suis un Centre d'État Civil/Mairie
                    </a>
                    <a href="{{ route('centre-sante.register') }}" class="btn btn-lg py-3 fw-bold text-decoration-none" style="background: linear-gradient(135deg, #5499ff 0%, #5a78ff 50%, #6b5fff 100%); border: none; color: white;">
                        <i class="fas fa-hospital me-3"></i>
                        Je suis un Centre de Santé
                    </a>
                  </div>
              </div>
           </div>
       </div>
   </div>

    <!-- Bootstrap JS -->
    <script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    // Initialisation des dropdowns
    document.addEventListener('DOMContentLoaded', function() {
        // Initialiser les dropdowns Bootstrap
        var dropdownElementList = [].slice.call(document.querySelectorAll('[data-bs-toggle="dropdown"]'))
        dropdownElementList.forEach(function (dropdownToggleEl) {
            new bootstrap.Dropdown(dropdownToggleEl)
        });

        // Gérer les clics sur les éléments du dropdown pour fermer le dropdown
        document.querySelectorAll('.dropdown-item').forEach(function(item) {
            item.addEventListener('click', function() {
                var dropdownElement = this.closest('.dropdown-menu');
                if (dropdownElement) {
                    var toggle = dropdownElement.previousElementSibling;
                    if (toggle && toggle.getAttribute('data-bs-toggle') === 'dropdown') {
                        bootstrap.Dropdown.getInstance(toggle).hide();
                    }
                }
            });
        });
    });

    // Écoute Ctrl+Alt+A pour admin
    document.addEventListener('keydown', function(event) {
        const tag = (event.target && event.target.tagName) ? event.target.tagName.toUpperCase() : null;
        if (tag === 'INPUT' || tag === 'TEXTAREA' || (event.target && event.target.isContentEditable)) {
            return;
        }

        const key = (event.key || '').toLowerCase();
        if (event.ctrlKey && event.altKey && (key === 'a' || event.code === 'KeyA')) {
            event.preventDefault();
            window.location.href = '{{ route("admin-login") }}';
        }
    });
    </script>
</body>
</html>