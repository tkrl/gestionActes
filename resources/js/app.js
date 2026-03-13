// --- Code déplacé depuis welcome.blade.php ---
document.addEventListener('DOMContentLoaded', function() {
    // Initialisation des dropdowns Bootstrap
    var dropdownElementList = [].slice.call(document.querySelectorAll('[data-bs-toggle="dropdown"]'));
    dropdownElementList.forEach(function (dropdownToggleEl) {
        new bootstrap.Dropdown(dropdownToggleEl);
    });

    // Gérer les clics sur les éléments du dropdown pour fermer le dropdown
    document.querySelectorAll('.dropdown-item').forEach(function(item) {
        item.addEventListener('click', function() {
            var dropdownElement = this.closest('.dropdown-menu');
            if (dropdownElement) {
                var toggle = dropdownElement.previousElementSibling;
                if (toggle && toggle.classList.contains('dropdown-toggle')) {
                    bootstrap.Dropdown.getInstance(toggle).hide();
                }
            }
        });
    });

    // Initialisation des modals
    const authModalEl = document.getElementById('authModal');
    const authModal = authModalEl ? new bootstrap.Modal(authModalEl) : null;
    const loginModalEl = document.getElementById('loginModal');
    const loginModal = loginModalEl ? new bootstrap.Modal(loginModalEl) : null;

    // Boutons principaux
    const commencerBtn = document.getElementById('commencer-btn');
    const commencerBtn2 = document.getElementById('commencer-btn-2');
    const loginBtn = document.getElementById('loginBtn');

    // Lier les événements
    if (commencerBtn) {
        commencerBtn.addEventListener('click', function() {
            if (authModal) authModal.show();
        });
    }
    if (commencerBtn2) {
        commencerBtn2.addEventListener('click', function() {
            if (authModal) authModal.show();
        });
    }
    if (loginBtn) {
        loginBtn.addEventListener('click', function() {
            if (loginModal) loginModal.show();
        });
    }
});

// Raccourci clavier Ctrl+Alt+A pour accès direct à la page de connexion admin
document.addEventListener('keydown', function(event) {
    const tag = (event.target && event.target.tagName) ? event.target.tagName.toUpperCase() : null;
    if (tag === 'INPUT' || tag === 'TEXTAREA' || (event.target && event.target.isContentEditable)) {
        return;
    }
    const key = (event.key || '').toLowerCase();
    if (event.ctrlKey && event.altKey && (key === 'a' || event.code === 'KeyA')) {
        event.preventDefault();
        window.location.href = '/admin/login';
    }
});

// Raccourci clavier Ctrl+Alt+L pour ouvrir le modal de connexion
document.addEventListener('keydown', function(event) {
    const tag = (event.target && event.target.tagName) ? event.target.tagName.toUpperCase() : null;
    if (tag === 'INPUT' || tag === 'TEXTAREA' || (event.target && event.target.isContentEditable)) {
        return;
    }
    const key = (event.key || '').toLowerCase();
    if (event.ctrlKey && event.altKey && (key === 'l' || event.code === 'KeyL')) {
        event.preventDefault();
        const loginModalEl = document.getElementById('loginModal');
        const loginModal = loginModalEl ? new bootstrap.Modal(loginModalEl) : null;
        if (loginModal) loginModal.show();
    }
});
import './bootstrap';
import 'bootstrap/dist/js/bootstrap.bundle.min.js';
// Variables globales
let adminClickCount = 0;
let adminClickTimer = null;

// Initialisation après chargement du DOM
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

// Fonction principale d'initialisation
function initializeApp() {
    initializeElements();
    bindEvents();
    initializeAnimations();
    startCounterAnimations();
    initializeScrollEffects();

    // Message de bienvenue
    setTimeout(() => {
        showAlert('Bienvenue sur MonActe.cm ! 🇨🇲', 'success');
    }, 1000);
}

// Initialiser les éléments DOM et événements
function initializeElements() {
    // Modal d'authentification (inscription)
    const authModalEl = document.getElementById('authModal');
    const authModal = authModalEl ? new bootstrap.Modal(authModalEl) : null;

    // Modal de connexion
    const loginModalEl = document.getElementById('loginModal');
    const loginModal = loginModalEl ? new bootstrap.Modal(loginModalEl) : null;

    // Boutons principaux
    const commencerBtn = document.getElementById('commencer-btn');
    const commencerBtn2 = document.getElementById('commencer-btn-2');
    const savoirPlusBtn = document.getElementById('savoir-plus-btn');

    // Boutons de profil
    const citoyenBtn = document.getElementById('citoyen-btn');
    const officierBtn = document.getElementById('officier-btn');

    // Accès administrateur
    const adminTrigger = document.getElementById('adminAccessTrigger');

    // Bouton Se connecter du Hero - initialiser le dropdown Bootstrap
    const heroLoginDropdownBtn = document.getElementById('heroLoginDropdown');
    if (heroLoginDropdownBtn && typeof bootstrap !== 'undefined') {
        try {
            new bootstrap.Dropdown(heroLoginDropdownBtn);
        } catch (e) {
            console.warn('Erreur initialisation Dropdown:', e);
        }
    }

    // Bouton Se connecter de la Navbar - initialiser le dropdown Bootstrap
    const navLoginDropdownBtn = document.getElementById('navLoginDropdown');
    if (navLoginDropdownBtn && typeof bootstrap !== 'undefined') {
        try {
            new bootstrap.Dropdown(navLoginDropdownBtn);
        } catch (e) {
            console.warn('Erreur initialisation Navbar Dropdown:', e);
        }
    }

    // Bouton Se connecter de la navbar desktop
    const loginBtn = document.getElementById('loginBtn');

    // Stocker les références globalement
    window.MonActeApp = {
        authModal,
        loginModal,
        elements: {
            commencerBtn,
            commencerBtn2,
            savoirPlusBtn,
            citoyenBtn,
            officierBtn,
            adminTrigger,
            heroLoginDropdownBtn,
            navLoginDropdownBtn,
            loginBtn
        }
    };
}

// Lier les événements
function bindEvents() {
    if (!window.MonActeApp) {
        console.error('MonActeApp non initialisé');
        return;
    }

    const appData = window.MonActeApp;
    const authModal = appData.authModal;
    const elements = appData.elements;

    // Bouton commencer - ouvre le modal de sélection de profil
    if (elements.commencerBtn) {
        elements.commencerBtn.addEventListener('click', function() {
            if (authModal) authModal.show();
        });
    }

    // Bouton en savoir plus - affiche les services
    if (elements.savoirPlusBtn) {
        elements.savoirPlusBtn.addEventListener('click', function() {
            toggleServices();
        });
    }

    // Accès administrateur secret
    if (elements.adminTrigger) {
        elements.adminTrigger.addEventListener('click', handleAdminAccess);
    }

    // Combinaison de touches secrète pour l'admin
    document.addEventListener('keydown', handleSecretKeyCombo);

    // Smooth scrolling pour les liens d'ancrage
    document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
        anchor.addEventListener('click', handleSmoothScroll);
    });

    // Gestion des événements clavier
    document.addEventListener('keydown', handleKeyboardEvents);
}

// Gestion du scroll fluide
function handleSmoothScroll(e) {
    e.preventDefault();
    const targetId = this.getAttribute('href').substring(1);
    scrollToSection(targetId);
}

// Faire défiler vers une section
function scrollToSection(sectionId) {
    const section = document.getElementById(sectionId);
    if (section) {
        const navHeight = document.querySelector('nav').offsetHeight;
        const targetPosition = section.offsetTop - navHeight;

        window.scrollTo({
            top: targetPosition,
            behavior: 'smooth'
        });
    }
}

// Redirection avec animation de chargement
function redirectWithLoading(button, route, message) {
    // Afficher l'état de chargement
    showLoadingState(button);
    showAlert(message, 'info');

    // Simuler la redirection après 1.5 secondes
    setTimeout(() => {
        window.location.href = `/${route}`;
    }, 1500);
}

// Afficher l'état de chargement sur un bouton
function showLoadingState(button) {
    const originalContent = button.innerHTML;
    button.classList.add('btn-loading');
    button.disabled = true;
    button.innerHTML = '<i class="fas fa-spinner fa-spin me-3"></i>Redirection...';

    // Restaurer l'état original si nécessaire (au cas où la redirection échoue)
    setTimeout(() => {
        button.classList.remove('btn-loading');
        button.disabled = false;
        button.innerHTML = originalContent;
    }, 5000);
}

// Gestion de l'accès administrateur secret
function handleAdminAccess() {
    adminClickCount++;

    if (adminClickCount === 1) {
        adminClickTimer = setTimeout(() => {
            adminClickCount = 0;
        }, 3000);
    }

    // Si 5 clics rapides, demander confirmation pour accès admin
    if (adminClickCount >= 5) {
        clearTimeout(adminClickTimer);
        adminClickCount = 0;

        showConfirmDialog(
            'Accéder à l\'espace administrateur ?',
            () => {
                window.location.href = '/admin-login';
            }
        );
    }
}

// Combinaison de touches secrète (Ctrl+Alt+A)
function handleSecretKeyCombo(e) {
    if (e.ctrlKey && e.altKey && e.key === 'A') {
        e.preventDefault();
        showConfirmDialog(
            'Accéder à l\'espace administrateur ?',
            () => {
                window.location.href = '/admin-login';
            }
        );
    }
}

// Gestion des événements clavier
function handleKeyboardEvents(e) {
    if (e.key === 'Escape') {
        // Fermer les modals si ouverts
        const { authModal, loginModal } = window.MonActeApp;
        if (authModal && authModal._isShown) {
            authModal.hide();
        }
        if (loginModal && loginModal._isShown) {
            loginModal.hide();
        }
    }
}

// Effets de scroll pour la navbar
function initializeScrollEffects() {
    let lastScrollTop = 0;
    const navbar = document.querySelector('.navbar');

    window.addEventListener('scroll', () => {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

        // Ajouter classe scrolled après 100px
        if (scrollTop > 100) {
            navbar.classList.add('navbar-scrolled');
        } else {
            navbar.classList.remove('navbar-scrolled');
        }

        lastScrollTop = scrollTop;
    });
}

// Animations de compteurs
function startCounterAnimations() {
    const counters = document.querySelectorAll('.stats-counter');
    const observerOptions = {
        threshold: 0.5,
        rootMargin: '0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    counters.forEach(counter => {
        observer.observe(counter);
    });
}

// Animer un compteur
function animateCounter(element) {
    const text = element.textContent.trim();
    let targetValue, suffix = '';

    if (text.includes('%')) {
        targetValue = parseInt(text);
        suffix = '%';
    } else if (text.includes('K+')) {
        targetValue = parseInt(text);
        suffix = 'K+';
    } else if (text.includes('h/')) {
        // Pour "24h/7j"
        element.textContent = text; // Garde le texte tel quel
        return;
    } else {
        targetValue = parseInt(text);
    }

    let currentValue = 0;
    const increment = targetValue / 50;
    const timer = setInterval(() => {
        currentValue += increment;
        if (currentValue >= targetValue) {
            currentValue = targetValue;
            clearInterval(timer);
        }
        element.textContent = Math.ceil(currentValue) + suffix;
    }, 40);
}

// Initialiser les animations on scroll
function initializeAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                entry.target.classList.add('animate-in');
            }
        });
    }, observerOptions);

    // Observer les cartes
    document.querySelectorAll('.glass-card').forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = `opacity 0.6s ease ${index * 0.1}s, transform 0.6s ease ${index * 0.1}s`;
        observer.observe(card);
    });
}

// Système d'alertes personnalisées
function showAlert(message, type = 'info') {
    const alertContainer = document.createElement('div');

    const alertColors = {
        error: 'alert-danger',
        success: 'alert-success',
        warning: 'alert-warning',
        info: 'alert-primary'
    };

    const alertIcons = {
        error: 'fa-exclamation-circle',
        success: 'fa-check-circle',
        warning: 'fa-exclamation-triangle',
        info: 'fa-info-circle'
    };

    alertContainer.className = `alert ${alertColors[type]} alert-dismissible fade show position-fixed top-0 end-0 m-3`;
    alertContainer.style.zIndex = '9999';
    alertContainer.style.minWidth = '300px';

    alertContainer.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="fas ${alertIcons[type]} me-2"></i>
            <span>${message}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    `;

    document.body.appendChild(alertContainer);

    // Suppression automatique après 5 secondes
    setTimeout(() => {
        if (alertContainer.parentNode) {
            alertContainer.remove();
        }
    }, 5000);
}

// Dialog de confirmation personnalisé
function showConfirmDialog(message, onConfirm) {
    const modalHtml = `
        <div class="modal fade" id="confirmModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content glass-modal">
                    <div class="modal-header border-0">
                        <h5 class="modal-title text-white">Confirmation</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-light-blue mb-0">${message}</p>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="button" class="btn btn-primary-custom" id="confirmBtn">Confirmer</button>
                    </div>
                </div>
            </div>
        </div>
    `;

    document.body.insertAdjacentHTML('beforeend', modalHtml);

    const modal = new bootstrap.Modal(document.getElementById('confirmModal'));
    const confirmBtn = document.getElementById('confirmBtn');

    confirmBtn.addEventListener('click', () => {
        modal.hide();
        onConfirm();
    });

    // Supprimer le modal après fermeture
    document.getElementById('confirmModal').addEventListener('hidden.bs.modal', function() {
        this.remove();
    });

    modal.show();
}

// Fonction pour afficher/masquer les services
function toggleServices() {
    const servicesList = document.getElementById('services-list');
    if (servicesList) {
        // Vérifier si la liste est visible
        const isVisible = servicesList.style.display !== 'none' && servicesList.classList.contains('show');

        if (isVisible) {
            // Masquer avec animation
            servicesList.classList.remove('show');
            setTimeout(() => {
                servicesList.style.display = 'none';
            }, 300);
        } else {
            // Afficher avec animation
            servicesList.style.display = 'block';
            setTimeout(() => {
                servicesList.classList.add('show');
            }, 10);

            // Scroll vers les services
            setTimeout(() => {
                servicesList.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }, 100);
        }
    }
}

// Export des fonctions utilitaires
window.MonActeUtils = {
    showAlert,
    showConfirmDialog,
    scrollToSection
};
