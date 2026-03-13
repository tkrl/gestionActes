// Configuration
const AUTH_CONFIG = {
    maxLoginAttempts: 5,
    lockoutTime: 10 * 60 * 1000, // 10 minutes
    passwordMinLength: 6
};

// Variables globales
let loginAttempts = 0;
let isFormBlocked = false;
let currentFormType = null;

// Initialisation
document.addEventListener('DOMContentLoaded', function() {
    console.log('🔐 Initialisation de l\'authentification...');

    // Détecter le type de formulaire
    detectFormType();

    // Initialiser les composants
    initAuthComponents();
    setupEventListeners();
    setupValidation();
    setupCSRF();

    console.log(`✅ Authentification ${currentFormType} initialisée`);
});

// Détecter le type de formulaire
function detectFormType() {
    const registerForm = document.getElementById('registerForm');
    const loginForm = document.getElementById('loginForm');

    if (registerForm) {
        currentFormType = 'register';
    } else if (loginForm) {
        currentFormType = 'login';
    } else {
        currentFormType = 'unknown';
    }
}

// Initialiser les composants
function initAuthComponents() {
    // Toggle password visibility
    initPasswordToggles();

    // Setup form validation
    initFormValidation();

    // Check session
    checkSession();
}

// Setup des événements
function setupEventListeners() {
    // Form submissions
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', handleFormSubmit);
    });

    // Real-time validation
    setupRealtimeValidation();
}

// Setup CSRF
function setupCSRF() {
    const token = document.querySelector('meta[name="csrf-token"]');
    if (token) {
        window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
        window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
    }
}

// Toggle password visibility - Simple et direct
function initPasswordToggles() {
    console.log('🔑 Initialisation toggle password...');

    const buttons = document.querySelectorAll('.toggle-password');
    console.log(`Trouvé ${buttons.length} boutons toggle-password`);

    buttons.forEach((button, index) => {
        console.log(`Configuration bouton ${index}:`, button);

        // Ajouter le listener directement
        button.onclick = function(e) {
            console.log('✅ Click détecté!');
            e.preventDefault();
            e.stopPropagation();

            // Chercher l'input dans le parent
            const parent = this.parentElement;
            console.log('Parent:', parent);

            const input = parent.querySelector('input[type="password"], input[type="text"]');
            console.log('Input trouvé:', input);

            if (!input) {
                console.error('❌ Input non trouvé!');
                return;
            }

            // Chercher l'icon
            const icon = this.querySelector('span');
            console.log('Icon:', icon);

            // Toggle le type
            if (input.type === 'password') {
                input.type = 'text';
                icon.textContent = 'visibility_off';
                console.log('✅ Mot de passe visible - type:', input.type);
            } else {
                input.type = 'password';
                icon.textContent = 'visibility';
                console.log('✅ Mot de passe caché - type:', input.type);
            }
        };
    });
}

// Form validation
function initFormValidation() {
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });
}

// Real-time validation
function setupRealtimeValidation() {
    // Email validation
    const emailInput = document.querySelector('[name="email"]');
    if (emailInput) {
        emailInput.addEventListener('blur', function() {
            validateEmail(this.value, this);
        });
    }

    // Phone validation (register only)
    const phoneInput = document.querySelector('[name="phone"]');
    if (phoneInput) {
        phoneInput.addEventListener('input', function() {
            validatePhone(this.value, this);
        });
    }

    // Password validation (register only)
    const passwordInput = document.querySelector('[name="password"]');
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            validatePassword(this.value, this);
        });
    }

    // Password confirmation (register only)
    const confirmPasswordInput = document.querySelector('[name="password_confirmation"]');
    if (confirmPasswordInput) {
        confirmPasswordInput.addEventListener('input', function() {
            const password = document.querySelector('[name="password"]')?.value || '';
            validatePasswordMatch(this.value, password, this);
        });
    }

    // Name validation (register only)
    const prenomInput = document.querySelector('[name="prenom"]');
    if (prenomInput) {
        prenomInput.addEventListener('input', function() {
            validateName(this.value, this);
        });
    }

    const nomInput = document.querySelector('[name="nom"]');
    if (nomInput) {
        nomInput.addEventListener('input', function() {
            validateName(this.value, this);
        });
    }
}

// Check existing session
async function checkSession() {
    const token = localStorage.getItem('authToken');
    if (token && currentFormType === 'login') {
        try {
            const response = await fetch('/api/verify-session', {
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Content-Type': 'application/json'
                }
            });

            if (response.ok) {
                const data = await response.json();
                if (data.success) {
                    showAlert('Session active détectée. Redirection...', 'info');
                    setTimeout(() => {
                        window.location.href = data.redirect || '/dashboard';
                    }, 1500);
                }
            }
        } catch (error) {
            localStorage.removeItem('authToken');
        }
    }
}

// Autocomplete for centre name on centre login page
function setupCentreAutocomplete() {
    const input = document.querySelector('input[name="nom_centre"]');
    if (!input) return;

    // create datalist
    const listId = 'centres-datalist';
    let dataList = document.getElementById(listId);
    if (!dataList) {
        dataList = document.createElement('datalist');
        dataList.id = listId;
        document.body.appendChild(dataList);
    }
    input.setAttribute('list', listId);

    let timer = null;
    input.addEventListener('input', function () {
        const q = this.value.trim();
        if (timer) clearTimeout(timer);
        if (q.length < 2) return;
        timer = setTimeout(async () => {
            try {
                const res = await fetch(`/centre-etat-civil/api/search?q=${encodeURIComponent(q)}`);
                if (!res.ok) return;
                const items = await res.json();
                dataList.innerHTML = '';
                items.forEach(it => {
                    const opt = document.createElement('option');
                    opt.value = `${it.name} (${it.code})`;
                    dataList.appendChild(opt);
                });
            } catch (e) {
                console.warn('Autocomplete fetch error', e);
            }
        }, 300);
    });
}

document.addEventListener('DOMContentLoaded', function() {
    setupCentreAutocomplete();
});

// Gérer la soumission du formulaire
async function handleFormSubmit(e) {
    e.preventDefault();

    if (isFormBlocked) {
        showAlert('Trop de tentatives. Veuillez patienter.', 'warning');
        return;
    }

    const form = e.target;
    const formData = new FormData(form);

    // Validation
    if (!validateForm(form)) {
        return;
    }

    setLoadingState(form, true);
    clearAllAlerts();

    try {
        const endpoint = form.action;
        const response = await fetch(endpoint, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: formData
        });

        const data = await response.json();

        if (response.ok) {
            handleSuccess(data, form);
        } else {
            handleError(data, form);
        }

    } catch (error) {
        console.error('Erreur:', error);
        showAlert('Une erreur est survenue. Veuillez réessayer.', 'danger');

        if (currentFormType === 'login') {
            loginAttempts++;
            if (loginAttempts >= AUTH_CONFIG.maxLoginAttempts) {
                blockForms();
            }
        }
    } finally {
        setLoadingState(form, false);
    }
}

// Validation du formulaire
function validateForm(form) {
    let isValid = true;

    if (currentFormType === 'register') {
        // Validation de l'inscription
        isValid = validateRegisterForm(form);
    } else if (currentFormType === 'login') {
        // Validation de la connexion
        isValid = validateLoginForm(form);
    }

    return isValid;
}

// Validation du formulaire d'inscription
function validateRegisterForm(form) {
    let isValid = true;

    // Prénom
    const prenom = form.querySelector('[name="prenom"]');
    if (prenom && !validateName(prenom.value, prenom)) isValid = false;

    // Nom
    const nom = form.querySelector('[name="nom"]');
    if (nom && !validateName(nom.value, nom)) isValid = false;

    // Email
    const email = form.querySelector('[name="email"]');
    if (email && !validateEmail(email.value, email)) isValid = false;

    // Téléphone
    const phone = form.querySelector('[name="phone"]');
    if (phone && !validatePhone(phone.value, phone)) isValid = false;

    // Mot de passe
    const password = form.querySelector('[name="password"]');
    if (password && !validatePassword(password.value, password)) isValid = false;

    // Confirmation mot de passe
    const confirmPassword = form.querySelector('[name="password_confirmation"]');
    if (confirmPassword && password) {
        if (!validatePasswordMatch(confirmPassword.value, password.value, confirmPassword)) isValid = false;
    }

    // Conditions
    const terms = form.querySelector('#acceptTerms');
    if (terms && !terms.checked) {
        showAlert('Veuillez accepter les conditions d\'utilisation.', 'warning');
        isValid = false;
    }

    return isValid;
}

// Validation du formulaire de connexion
function validateLoginForm(form) {
    let isValid = true;

    // Email
    const email = form.querySelector('#email');
    if (email && !validateEmail(email.value, email)) isValid = false;

    // Mot de passe
    const password = form.querySelector('#password');
    if (password && password.value.length < AUTH_CONFIG.passwordMinLength) {
        setFieldError(password, `Le mot de passe doit contenir au moins ${AUTH_CONFIG.passwordMinLength} caractères`);
        isValid = false;
    }

    return isValid;
}

// Fonctions de validation individuelles
function validateEmail(email, element = null) {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const isValid = regex.test(email);

    if (element) {
        isValid ? clearFieldError(element) : setFieldError(element, 'Format email invalide');
    }

    return isValid;
}

function validatePhone(phone, element = null) {
    const cleanPhone = phone.replace(/\s/g, '');
    const regex = /^\+237[1-9]\d{8}$/;
    const isValid = regex.test(cleanPhone);

    if (element) {
        isValid ? clearFieldError(element) : setFieldError(element, 'Format: +237 suivi de 9 chiffres');
    }

    return isValid;
}

function validateName(name, element = null) {
    const isValid = name.length >= 2;

    if (element) {
        isValid ? clearFieldError(element) : setFieldError(element, 'Minimum 2 caractères');
    }

    return isValid;
}

function validatePassword(password, element = null) {
    const strength = calculatePasswordStrength(password);
    const isValid = strength >= 3 && password.length >= AUTH_CONFIG.passwordMinLength;

    if (element) {
        updatePasswordStrength(password, element);
        isValid ? clearFieldError(element) : setFieldError(element, 'Mot de passe trop faible');
    }

    return isValid;
}

function validatePasswordMatch(confirmPassword, password, element = null) {
    const isValid = confirmPassword === password && password.length > 0;

    if (element) {
        isValid ? clearFieldError(element) : setFieldError(element, 'Les mots de passe ne correspondent pas');
    }

    return isValid;
}

// Calculer la force du mot de passe
function calculatePasswordStrength(password) {
    let strength = 0;

    if (password.length >= 8) strength++;
    if (/[a-z]/.test(password)) strength++;
    if (/[A-Z]/.test(password)) strength++;
    if (/\d/.test(password)) strength++;
    if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) strength++;

    return strength;
}

// Mettre à jour l'affichage de la force du mot de passe
function updatePasswordStrength(password, element) {
    const strength = calculatePasswordStrength(password);
    const strengthContainer = element.parentNode.querySelector('.password-strength');

    if (strengthContainer) {
        const progressBar = strengthContainer.querySelector('.progress-bar');
        const strengthText = strengthContainer.querySelector('small');

        const percentage = (strength / 5) * 100;
        let strengthClass = 'weak';
        let strengthLabel = 'Faible';

        if (strength >= 4) {
            strengthClass = 'strong';
            strengthLabel = 'Fort';
        } else if (strength >= 2) {
            strengthClass = 'medium';
            strengthLabel = 'Moyen';
        }

        if (progressBar) {
            progressBar.style.width = percentage + '%';
            progressBar.className = `progress-bar ${strengthClass}`;
        }

        if (strengthText) {
            strengthText.textContent = `Force: ${strengthLabel}`;
        }
    }
}

// Gérer le succès
function handleSuccess(data, form) {
    // Dans la fonction handleSuccess(data, form) : après showAlert(...)
if (data && data.success) {
    // afficher message (votre code existant)
    showAlert(data.message || 'Inscription réussie !', 'success');

    // redirection automatique si fournie par le backend
    if (data.redirect) {
        setTimeout(function() {
            window.location.href = data.redirect;
        }, 900); // délai court pour laisser l'alerte s'afficher
        return;
    }

    // comportement actuel si pas de redirect (par ex. reset du formulaire)
    form.reset();
    clearAllValidation();
}

    loginAttempts = 0;
}

// Gérer les erreurs
function handleError(data, form) {
    // Erreurs de validation
    if (data.errors) {
        Object.entries(data.errors).forEach(([field, messages]) => {
            const element = form.querySelector(`[name="${field}"]`);
            if (element) {
                setFieldError(element, messages[0]);
            }
        });
        return;
    }

    // Autres erreurs
    showAlert(data.message || 'Une erreur est survenue', 'danger');
}

// Gérer l'état de chargement
function setLoadingState(form, isLoading) {
    const button = form.querySelector('button[type="submit"]');
    if (!button) return;

    if (isLoading) {
        button.disabled = true;
        button.classList.add('btn-loading');

        const originalText = button.textContent;
        button.setAttribute('data-original-text', originalText);
        button.innerHTML = '<span class="spinner"></span> Chargement...';

        form.classList.add('loading');
    } else {
        button.disabled = false;
        button.classList.remove('btn-loading');

        const originalText = button.getAttribute('data-original-text');
        if (originalText) {
            button.textContent = originalText;
        }

        form.classList.remove('loading');
    }
}

// Bloquer les formulaires
function blockForms() {
    isFormBlocked = true;
    document.querySelectorAll('form').forEach(form => {
        form.style.pointerEvents = 'none';
        form.style.opacity = '0.5';
    });

    showAlert('Trop de tentatives. Formulaire bloqué pendant 10 minutes.', 'warning');

    setTimeout(() => {
        isFormBlocked = false;
        document.querySelectorAll('form').forEach(form => {
            form.style.pointerEvents = '';
            form.style.opacity = '';
        });
        loginAttempts = 0;
        showAlert('Formulaire débloqué. Vous pouvez réessayer.', 'info');
    }, AUTH_CONFIG.lockoutTime);
}

// Gérer les champs d'erreur
function setFieldError(element, message) {
    element.classList.add('is-invalid');
    element.classList.remove('is-valid');

    // Chercher ou créer l'élément de feedback d'erreur
    let feedback = element.parentNode.querySelector('.invalid-feedback');
    if (!feedback) {
        feedback = document.createElement('small');
        feedback.className = 'invalid-feedback text-red-500 text-xs mt-1 block';
        element.parentNode.appendChild(feedback);
    }

    feedback.textContent = message;
    feedback.style.display = 'block';
}

function clearFieldError(element) {
    element.classList.remove('is-invalid');
    element.classList.add('is-valid');

    const feedback = element.parentNode.querySelector('.invalid-feedback');
    if (feedback) {
        feedback.textContent = '';
        feedback.style.display = 'none';
    }
}

function clearAllValidation() {
    document.querySelectorAll('.is-invalid, .is-valid').forEach(field => {
        field.classList.remove('is-invalid', 'is-valid');
    });

    document.querySelectorAll('.invalid-feedback').forEach(feedback => {
        feedback.textContent = '';
        feedback.style.display = 'none';
    });
}

// Gestion des alertes
function showAlert(message, type = 'info') {
    clearAllAlerts();

    const alertContainer = document.getElementById('alert-container') || createAlertContainer();

    const alert = document.createElement('div');
    alert.className = `alert alert-${type}`;
    alert.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="fas ${getAlertIcon(type)} me-3"></i>
            <span>${message}</span>
            <button type="button" class="btn-close btn-close-white ms-auto" onclick="this.parentElement.parentElement.remove()"></button>
        </div>
    `;

    alertContainer.appendChild(alert);

    // Auto-dismiss
    setTimeout(() => {
        if (alert.parentNode) {
            alert.remove();
        }
    }, 5000);
}

function getAlertIcon(type) {
    const icons = {
        success: 'fa-check-circle',
        danger: 'fa-exclamation-triangle',
        warning: 'fa-exclamation-circle',
        info: 'fa-info-circle'
    };
    return icons[type] || 'fa-info-circle';
}

function createAlertContainer() {
    const container = document.createElement('div');
    container.id = 'alert-container';
    container.style.position = 'fixed';
    container.style.top = '20px';
    container.style.right = '20px';
    container.style.zIndex = '9999';
    container.style.maxWidth = '400px';
    document.body.appendChild(container);
    return container;
}

function clearAllAlerts() {
    const container = document.getElementById('alert-container');
    if (container) {
        container.innerHTML = '';
    }
}

function setupValidation() {
    const forms = document.querySelectorAll('form');

    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            // Validation complète du formulaire
            const isFormValid = validateForm(form);

            if (!isFormValid) {
                e.preventDefault();
                return false;
            }
        });

        // Real-time validation on input
        const inputs = form.querySelectorAll('input[required]');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                if (this.value.trim()) {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                } else {
                    this.classList.add('is-invalid');
                    this.classList.remove('is-valid');
                }
            });
        });
    });
}

// Exports pour les tests
window.Auth = {
    validateEmail,
    validatePhone,
    validatePassword,
    validateName,
    showAlert
};
