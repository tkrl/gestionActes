/**
 * Centre Santé Login - JavaScript Utilities
 * Fichier: resources/js/centre-sante-login.js
 * Description: Gestion de la connexion avec validation, animations et UX améliorée
 */

document.addEventListener('DOMContentLoaded', function () {
    initializeLoginForm();
    initializePasswordToggle();
    initializeRememberMe();
});

/**
 * Initialiser le formulaire de connexion
 */
function initializeLoginForm() {
    const loginForm = document.getElementById('loginForm');
    if (!loginForm) return;

    loginForm.addEventListener('submit', function (e) {
        e.preventDefault();
        handleLoginSubmit(this);
    });

    // Valider en temps réel
    const emailInput = document.querySelector('input[name="email"]');
    const passwordInput = document.querySelector('input[name="password"]');

    if (emailInput) {
        emailInput.addEventListener('blur', function () {
            validateEmail(this.value);
        });
        emailInput.addEventListener('input', function () {
            clearFieldError(this);
        });
    }

    if (passwordInput) {
        passwordInput.addEventListener('input', function () {
            clearFieldError(this);
        });
    }
}

/**
 * Gérer la soumission du formulaire de connexion
 */
async function handleLoginSubmit(form) {
    // Récupérer les valeurs
    const email = form.querySelector('input[name="email"]').value.trim();
    const password = form.querySelector('input[name="password"]').value;

    // Valider côté client
    if (!validateClientSide(email, password)) {
        return;
    }

    // Désactiver le bouton
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Connexion...';

    try {
        // Soumettre le formulaire normalement (le backend traite)
        form.submit();
    } catch (error) {
        console.error('Erreur lors de la soumission:', error);
        showNotification('Une erreur s\'est produite. Veuillez réessayer.', 'danger');
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    }
}

/**
 * Valider côté client
 */
function validateClientSide(email, password) {
    let isValid = true;

    // Valider email
    if (!email) {
        showFieldError('email', 'L\'email est obligatoire');
        isValid = false;
    } else if (!isValidEmail(email)) {
        showFieldError('email', 'Veuillez entrer une adresse email valide');
        isValid = false;
    }

    // Valider mot de passe
    if (!password) {
        showFieldError('password', 'Le mot de passe est obligatoire');
        isValid = false;
    } else if (password.length < 8) {
        showFieldError('password', 'Le mot de passe doit contenir au moins 8 caractères');
        isValid = false;
    }

    return isValid;
}

/**
 * Initialiser le toggle de visibilité du mot de passe
 */
function initializePasswordToggle() {
    const toggleBtn = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    if (toggleBtn && passwordInput) {
        toggleBtn.addEventListener('click', function (e) {
            e.preventDefault();
            const type = passwordInput.type === 'password' ? 'text' : 'password';
            passwordInput.type = type;

            // Changer l'icône
            const icon = this.querySelector('i');
            if (icon) {
                icon.classList.toggle('bi-eye');
                icon.classList.toggle('bi-eye-slash');
            }

            // Ajouter une animation
            this.classList.add('toggled');
            setTimeout(() => this.classList.remove('toggled'), 150);
        });

        // Initialiser l'icône correcte
        updatePasswordIcon();
    }
}

/**
 * Mettre à jour l'icône du mot de passe
 */
function updatePasswordIcon() {
    const toggleBtn = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    if (toggleBtn && passwordInput) {
        const icon = toggleBtn.querySelector('i');
        if (icon) {
            if (passwordInput.type === 'password') {
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            } else {
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            }
        }
    }
}

/**
 * Initialiser la case "Se souvenir de moi"
 */
function initializeRememberMe() {
    const rememberInput = document.querySelector('input[name="remember"]');
    if (!rememberInput) return;

    // Charger l'état sauvegardé
    const savedRemember = localStorage.getItem('centre_sante_remember');
    if (savedRemember === 'true') {
        rememberInput.checked = true;
    }

    // Sauvegarder l'état
    rememberInput.addEventListener('change', function () {
        localStorage.setItem('centre_sante_remember', this.checked);
    });
}

/**
 * Valider le format de l'email
 */
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

/**
 * Valider l'email
 */
function validateEmail(email) {
    const emailInput = document.querySelector('input[name="email"]');
    if (!emailInput) return;

    if (!email) {
        showFieldError('email', 'L\'email est obligatoire');
        return false;
    }

    if (!isValidEmail(email)) {
        showFieldError('email', 'Format email invalide');
        return false;
    }

    clearFieldError(emailInput);
    return true;
}

/**
 * Afficher l'erreur d'un champ
 */
function showFieldError(fieldName, message) {
    const input = document.querySelector(`input[name="${fieldName}"]`);
    if (!input) return;

    // Ajouter la classe d'erreur
    input.classList.add('is-invalid');
    input.classList.remove('is-valid');

    // Afficher le message d'erreur
    let errorElement = input.parentElement.querySelector('.invalid-feedback');
    if (!errorElement) {
        errorElement = document.createElement('div');
        errorElement.className = 'invalid-feedback d-block';
        input.parentElement.appendChild(errorElement);
    }
    errorElement.textContent = message;
}

/**
 * Effacer l'erreur d'un champ
 */
function clearFieldError(input) {
    input.classList.remove('is-invalid');
    const errorElement = input.parentElement.querySelector('.invalid-feedback');
    if (errorElement) {
        errorElement.remove();
    }
}

/**
 * Afficher une notification (toast)
 */
function showNotification(message, type = 'info') {
    const toastContainer = document.getElementById('toastContainer');
    if (!toastContainer) {
        console.log('Message:', message, 'Type:', type);
        return;
    }

    const toastId = 'toast-' + Date.now();
    const toast = document.createElement('div');
    toast.id = toastId;
    toast.className = `toast align-items-center border-0 mb-2`;
    toast.setAttribute('role', 'alert');

    // Déterminer la couleur
    const bgClass = {
        'success': 'bg-success',
        'danger': 'bg-danger',
        'warning': 'bg-warning',
        'info': 'bg-info'
    }[type] || 'bg-info';

    const icon = {
        'success': '<i class="bi bi-check-circle"></i>',
        'danger': '<i class="bi bi-exclamation-circle"></i>',
        'warning': '<i class="bi bi-exclamation-triangle"></i>',
        'info': '<i class="bi bi-info-circle"></i>'
    }[type] || '<i class="bi bi-info-circle"></i>';

    toast.innerHTML = `
        <div class="d-flex ${bgClass} text-white p-3 rounded w-100">
            <div class="me-2">
                ${icon}
            </div>
            <div class="flex-grow-1">
                ${message}
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
        </div>
    `;

    toastContainer.appendChild(toast);

    // Auto-remove après 5 secondes
    setTimeout(() => {
        toast.remove();
    }, 5000);
}

/**
 * Afficher/masquer le spinner de chargement
 */
function setLoadingState(isLoading) {
    const submitBtn = document.querySelector('button[type="submit"]');
    if (!submitBtn) return;

    if (isLoading) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Connexion...';
    } else {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="bi bi-box-arrow-in-right me-2"></i>Se connecter';
    }
}

/**
 * Ajouter des event listeners pour les messages d'erreur Laravel
 */
function handleLaravelErrors() {
    const errorMessages = document.querySelectorAll('.invalid-feedback');
    errorMessages.forEach(error => {
        const input = error.previousElementSibling;
        if (input && input.tagName === 'INPUT') {
            input.classList.add('is-invalid');
        }
    });
}

// Appeler au chargement
handleLaravelErrors();

/**
 * Export pour utilisation externe
 */
window.CentreSanteLogin = {
    validateEmail,
    isValidEmail,
    showFieldError,
    clearFieldError,
    showNotification,
    setLoadingState,
    handleLoginSubmit,
};

// ============================================
// ANIMATIONS ET EFFETS VISUELS
// ============================================

/**
 * Ajouter des animations au formulaire
 */
function addFormAnimations() {
    const formContainer = document.querySelector('.login-container');
    if (!formContainer) return;

    // Animation d'apparition
    formContainer.style.opacity = '0';
    formContainer.style.transform = 'translateY(10px)';
    formContainer.style.transition = 'all 0.4s ease-out';

    setTimeout(() => {
        formContainer.style.opacity = '1';
        formContainer.style.transform = 'translateY(0)';
    }, 100);
}

addFormAnimations();

/**
 * Ajouter des effets de focus aux inputs
 */
function addInputEffects() {
    const inputs = document.querySelectorAll('input[type="text"], input[type="email"], input[type="password"]');

    inputs.forEach(input => {
        // Focus
        input.addEventListener('focus', function () {
            this.parentElement.classList.add('focused');
        });

        // Blur
        input.addEventListener('blur', function () {
            if (!this.value.trim()) {
                this.parentElement.classList.remove('focused');
            }
        });

        // Initial check
        if (input.value.trim()) {
            input.parentElement.classList.add('focused');
        }
    });
}

addInputEffects();

/**
 * Gérer les messages de succès/erreur du backend
 */
function handleBackendMessages() {
    // Messages d'erreur
    const alertDangers = document.querySelectorAll('.alert-danger');
    alertDangers.forEach(alert => {
        const message = alert.textContent.trim();
        if (message) {
            showNotification(message, 'danger');
        }
    });

    // Messages de succès
    const alertSuccesses = document.querySelectorAll('.alert-success');
    alertSuccesses.forEach(alert => {
        const message = alert.textContent.trim();
        if (message) {
            showNotification(message, 'success');
        }
    });
}

handleBackendMessages();

// Optionnel: Imprimer les données de débogage
console.log('✓ Centre Santé Login JS chargé');
