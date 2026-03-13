/**
 * MonActe.cm - JavaScript pour la page de connexion admin
 * Fichier: resources/js/auth-admin.js
 * À utiliser avec Vite pour admin1-login.blade.php
 */

// ==================================================
// INITIALISATION DU FORMULAIRE
// ==================================================

function initAdminLoginForm() {
    const form = document.getElementById('adminLoginForm');
    
    if (!form) return;
    
    // Toggle visibilité du mot de passe
    const passwordInput = document.getElementById('adminPassword');
    if (passwordInput) {
        const passwordContainer = passwordInput.closest('.input-group');
        if (passwordContainer) {
            const toggleBtn = document.createElement('button');
            toggleBtn.type = 'button';
            toggleBtn.className = 'btn btn-outline-secondary';
            toggleBtn.innerHTML = '<span class="material-symbols-outlined">visibility</span>';
            toggleBtn.style.border = 'none';
            toggleBtn.style.background = 'transparent';
            
            toggleBtn.addEventListener('click', function() {
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    toggleBtn.innerHTML = '<span class="material-symbols-outlined">visibility_off</span>';
                } else {
                    passwordInput.type = 'password';
                    toggleBtn.innerHTML = '<span class="material-symbols-outlined">visibility</span>';
                }
            });
            
            passwordContainer.appendChild(toggleBtn);
        }
    }
    
    // Validation du formulaire
    form.addEventListener('submit', function(e) {
        let isValid = true;
        
        // Validation des champs requis
        const requiredInputs = form.querySelectorAll('input[required]');
        requiredInputs.forEach(input => {
            if (!input.value.trim()) {
                isValid = false;
                highlightInvalidField(input);
            } else {
                removeHighlight(input);
            }
        });
        
        // Validation spécifique pour l'email
        const emailInput = document.getElementById('adminEmail');
        if (emailInput && emailInput.value) {
            // Pas de validation stricte pour l'email côté JS, laissé au backend
        }
        
        // Validation spécifique pour le téléphone
        const phoneInput = document.getElementById('adminTelephone');
        if (phoneInput && phoneInput.value) {
            const phoneRegex = /^\+237\s?[1-9]\d{2}\s?\d{3}\s?\d{3}$/;
            if (!phoneRegex.test(phoneInput.value)) {
                isValid = false;
                highlightInvalidField(phoneInput, 'Format de téléphone invalide (+237 XXX XXX XXX)');
            }
        }
        
        // Validation spécifique pour le mot de passe
        const passwordInput = document.getElementById('adminPassword');
        if (passwordInput && passwordInput.value) {
            if (passwordInput.value.length < 8) {
                isValid = false;
                highlightInvalidField(passwordInput, 'Le mot de passe doit contenir au moins 8 caractères');
            }
        }
        
        if (!isValid) {
            e.preventDefault();
            showToast('Veuillez corriger les erreurs dans le formulaire', 'error');
        } else {
            // Ajouter un indicateur de chargement
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span><span>AUTHENTIFICATION EN COURS...</span>';
                submitBtn.disabled = true;
            }
        }
    });
}

// ==================================================
// FONCTIONS UTILITAIRES
// ==================================================

function highlightInvalidField(input, message = 'Ce champ est requis') {
    input.classList.add('is-invalid');
    
    // Afficher le message d'erreur
    let errorDiv = input.nextElementSibling;
    if (!errorDiv || !errorDiv.classList.contains('invalid-feedback')) {
        errorDiv = document.createElement('div');
        errorDiv.className = 'invalid-feedback d-block';
        input.parentNode.insertBefore(errorDiv, input.nextSibling);
    }
    errorDiv.textContent = message;
}

function removeHighlight(input) {
    input.classList.remove('is-invalid');
    
    // Supprimer le message d'erreur
    const errorDiv = input.nextElementSibling;
    if (errorDiv && errorDiv.classList.contains('invalid-feedback')) {
        errorDiv.remove();
    }
}

function showToast(message, type = 'info') {
    // Créer le toast
    const toastContainer = document.createElement('div');
    toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
    
    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white bg-${type === 'error' ? 'danger' : 'primary'} border-0`;
    toast.setAttribute('role', 'alert');
    toast.setAttribute('aria-live', 'assertive');
    toast.setAttribute('aria-atomic', 'true');
    
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                ${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;
    
    toastContainer.appendChild(toast);
    document.body.appendChild(toastContainer);
    
    // Initialiser et afficher le toast
    const bsToast = new bootstrap.Toast(toast);
    bsToast.show();
    
    // Supprimer le toast après la fermeture
    toast.addEventListener('hidden.bs.toast', function() {
        toastContainer.remove();
    });
}

// ==================================================
// AMÉLIORATIONS D'ACCESSIBILITÉ
// ==================================================

function initAccessibility() {
    // Ajouter des labels aria aux champs
    const inputs = document.querySelectorAll('#adminLoginForm input');
    inputs.forEach(input => {
        if (input.id) {
            const label = document.querySelector(`label[for="${input.id}"]`);
            if (label) {
                input.setAttribute('aria-labelledby', label.id || `label-${input.id}`);
                if (!label.id) {
                    label.id = `label-${input.id}`;
                }
            }
        }
    });
    
    // Améliorer la navigation au clavier
    const form = document.getElementById('adminLoginForm');
    if (form) {
        form.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && e.target.tagName !== 'BUTTON') {
                e.preventDefault();
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn && !submitBtn.disabled) {
                    submitBtn.click();
                }
            }
        });
    }
}

// ==================================================
// ANIMATIONS ET TRANSITIONS AMÉLIORÉES
// ==================================================

function initEnhancedAnimations() {
    // Animation d'entrée des champs de formulaire
    const formGroups = document.querySelectorAll('#adminLoginForm .mb-3, #adminLoginForm .mb-4');
    formGroups.forEach((group, index) => {
        group.style.opacity = '0';
        group.style.transform = 'translateY(20px)';
        group.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        
        setTimeout(() => {
            group.style.opacity = '1';
            group.style.transform = 'translateY(0)';
        }, index * 100);
    });
    
    // Animation du bouton au focus
    const submitBtn = document.querySelector('.btn-primary-custom-admin');
    if (submitBtn) {
        submitBtn.addEventListener('focus', function() {
            this.style.boxShadow = '0 0 20px rgba(0, 123, 255, 0.4)';
        });
        
        submitBtn.addEventListener('blur', function() {
            this.style.boxShadow = '';
        });
    }
}

function initButtonAnimation() {
    const submitBtn = document.querySelector('.btn-primary-custom-admin');
    
    if (!submitBtn) return;
    
    submitBtn.addEventListener('mouseenter', function() {
        const arrow = this.querySelector('.material-symbols-outlined');
        if (arrow) {
            arrow.style.transform = 'translateX(4px)';
        }
    });
    
    submitBtn.addEventListener('mouseleave', function() {
        const arrow = this.querySelector('.material-symbols-outlined');
        if (arrow) {
            arrow.style.transform = 'translateX(0)';
        }
    });
}

// ==================================================
// INITIALISATION DE LA PAGE
// ==================================================

function initAdminLoginPage() {
    initAdminLoginForm();
    initButtonAnimation();
    initAccessibility();
    initEnhancedAnimations();
    
    // Auto-dismiss des alertes après 5 secondes
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = bootstrap.Alert.getInstance(alert);
            if (bsAlert) {
                bsAlert.close();
            }
        }, 5000);
    });
    
    console.log('✅ Page de connexion admin (admin1-login) initialisée avec améliorations');
}

// ==================================================
// EXÉCUTION AU CHARGEMENT
// ==================================================

// Attendre que le DOM soit complètement chargé
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAdminLoginPage);
} else {
    initAdminLoginPage();
}