/**
 * MonActe.cm - Authentication JavaScript
 * resources/js/auth.js
 * Script pour les pages d'authentification des centres d'état civil
 */

// ============================================
// Dark Mode Detection
// ============================================

function initDarkMode() {
    if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
        document.documentElement.classList.add('dark');
    }

    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', event => {
        if (event.matches) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    });
}

// ============================================
// Region and City Dropdowns
// ============================================

function initRegionCityDropdowns() {
    const regionSelect = document.getElementById('region');
    const citySelect = document.getElementById('city');

    if (!regionSelect || !citySelect) return;

    // Check if camerounData is available (from cameroun-data.js)
    if (typeof camerounData !== 'undefined') {
        // Populate regions
        populateRegions(regionSelect);

        // Handle region change
        regionSelect.addEventListener('change', function() {
            const selectedRegion = this.value;
            populateCities(citySelect, selectedRegion);
        });
    } else {
        // Fallback: populate with static data
        populateRegionsStatic(regionSelect);
        regionSelect.addEventListener('change', function() {
            populateCitiesStatic(citySelect, this.value);
        });
    }
}

function populateRegions(selectElement) {
    // Clear existing options
    selectElement.innerHTML = '<option value="">Sélectionnez une région...</option>';

    // Add regions from camerounData
    if (typeof camerounData !== 'undefined' && camerounData.regions) {
        camerounData.regions.forEach(region => {
            const option = document.createElement('option');
            option.value = region.code || region.name;
            option.textContent = region.name;
            selectElement.appendChild(option);
        });
    }
}

function populateCities(selectElement, regionCode) {
    // Clear existing options
    selectElement.innerHTML = '<option value="">Sélectionnez une ville...</option>';

    if (!regionCode) return;

    // Add cities from camerounData
    if (typeof camerounData !== 'undefined' && camerounData.cities) {
        const cities = camerounData.cities[regionCode] || [];
        cities.forEach(city => {
            const option = document.createElement('option');
            option.value = city.code || city.name;
            option.textContent = city.name;
            selectElement.appendChild(option);
        });
    }
}

// Static fallback data
function populateRegionsStatic(selectElement) {
    const regions = [
        { code: 'AD', name: 'Adamaoua' },
        { code: 'CE', name: 'Centre' },
        { code: 'ES', name: 'Est' },
        { code: 'EN', name: 'Extrême-Nord' },
        { code: 'LT', name: 'Littoral' },
        { code: 'NO', name: 'Nord' },
        { code: 'NW', name: 'Nord-Ouest' },
        { code: 'OU', name: 'Ouest' },
        { code: 'SU', name: 'Sud' },
        { code: 'SW', name: 'Sud-Ouest' }
    ];

    selectElement.innerHTML = '<option value="">Sélectionnez une région...</option>';
    regions.forEach(region => {
        const option = document.createElement('option');
        option.value = region.code;
        option.textContent = region.name;
        selectElement.appendChild(option);
    });
}

function populateCitiesStatic(selectElement, regionCode) {
    const citiesByRegion = {
        'CE': ['Yaoundé', 'Mbalmayo', 'Obala', 'Monatélé', 'Nanga-Eboko'],
        'LT': ['Douala', 'Edéa', 'Nkongsamba', 'Loum', 'Mbanga'],
        'OU': ['Bafoussam', 'Dschang', 'Mbouda', 'Bandjoun', 'Foumban'],
        'EN': ['Maroua', 'Kousseri', 'Mokolo', 'Mora', 'Yagoua'],
        'NO': ['Garoua', 'Guider', 'Figuil', 'Pitoa', 'Lagdo'],
        'AD': ['Ngaoundéré', 'Meiganga', 'Tibati', 'Banyo', 'Tignère'],
        'ES': ['Bertoua', 'Batouri', 'Abong-Mbang', 'Yokadouma', 'Belabo'],
        'SU': ['Ebolowa', 'Kribi', 'Sangmélima', 'Ambam', 'Lolodorf'],
        'NW': ['Bamenda', 'Kumbo', 'Wum', 'Ndop', 'Nkambe'],
        'SW': ['Buea', 'Limbe', 'Kumba', 'Mamfe', 'Tiko']
    };

    selectElement.innerHTML = '<option value="">Sélectionnez une ville...</option>';

    const cities = citiesByRegion[regionCode] || [];
    cities.forEach(city => {
        const option = document.createElement('option');
        option.value = city;
        option.textContent = city;
        selectElement.appendChild(option);
    });
}

// ============================================
// Form Validation
// ============================================

function initFormValidation() {
    const form = document.getElementById('centreForm');

    if (!form) return;

    // Real-time validation on input
    const inputs = form.querySelectorAll('input, select');

    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateField(this);
        });

        input.addEventListener('input', function() {
            // Remove error state on input
            if (this.classList.contains('is-invalid')) {
                this.classList.remove('is-invalid');
            }
        });
    });

    // Form submission
    form.addEventListener('submit', function(event) {
        let isValid = true;

        // Validate all visible required fields
        const visibleInputs = form.querySelectorAll('input:not([style*="display: none"]), select:not([style*="display: none"])');

        visibleInputs.forEach(input => {
            if (input.hasAttribute('required') || input.closest('[style*="display: block"]') || !input.closest('[style*="display: none"]')) {
                if (!validateField(input)) {
                    isValid = false;
                }
            }
        });

        if (!isValid) {
            event.preventDefault();
            showAlert('Veuillez corriger les erreurs dans le formulaire.', 'danger');

            // Focus first invalid field
            const firstInvalid = form.querySelector('.is-invalid');
            if (firstInvalid) {
                firstInvalid.focus();
            }
        } else {
            // Show loading state
            const submitBtn = document.getElementById('submitBtn');
            if (submitBtn) {
                showButtonLoading(submitBtn);
            }
        }
    });
}

function validateField(field) {
    const value = field.value.trim();
    const isRequired = field.hasAttribute('required');
    const pattern = field.getAttribute('pattern');
    const minLength = field.getAttribute('minlength');

    // Skip validation for hidden fields
    if (field.closest('[style*="display: none"]')) {
        return true;
    }

    // Remove existing validation classes
    field.classList.remove('is-valid', 'is-invalid');

    // Required field check
    if (isRequired && !value) {
        field.classList.add('is-invalid');
        return false;
    }

    // Pattern validation
    if (pattern && value) {
        const regex = new RegExp('^' + pattern + '$');
        if (!regex.test(value)) {
            field.classList.add('is-invalid');
            return false;
        }
    }

    // Min length validation
    if (minLength && value && value.length < parseInt(minLength)) {
        field.classList.add('is-invalid');
        return false;
    }

    // Email validation
    if (field.type === 'email' && value) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(value)) {
            field.classList.add('is-invalid');
            return false;
        }
    }

    // If we got here and there's a value, it's valid
    if (value) {
        field.classList.add('is-valid');
    }

    return true;
}

// ============================================
// Alert Messages
// ============================================

function showAlert(message, type = 'info') {
    const alertContainer = document.getElementById('formAlert');

    if (!alertContainer) return;

    const iconMap = {
        'success': 'check_circle',
        'danger': 'error',
        'warning': 'warning',
        'info': 'info'
    };

    alertContainer.innerHTML = `
        <div class="alert alert-${type} d-flex align-items-center gap-2" role="alert">
            <span class="material-symbols-outlined">${iconMap[type] || 'info'}</span>
            <span>${message}</span>
            <button type="button" class="btn-close ms-auto" onclick="hideAlert()"></button>
        </div>
    `;

    alertContainer.style.display = 'block';
    alertContainer.style.animation = 'fadeIn 0.3s ease-out';

    // Auto hide after 5 seconds for non-error messages
    if (type !== 'danger') {
        setTimeout(() => {
            hideAlert();
        }, 5000);
    }
}

function hideAlert() {
    const alertContainer = document.getElementById('formAlert');
    if (alertContainer) {
        alertContainer.style.display = 'none';
    }
}

// ============================================
// Button Loading State
// ============================================

function showButtonLoading(button) {
    const originalContent = button.innerHTML;
    button.disabled = true;
    button.dataset.originalContent = originalContent;
    button.innerHTML = `
        <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
        Connexion en cours...
    `;
}

function hideButtonLoading(button) {
    button.disabled = false;
    if (button.dataset.originalContent) {
        button.innerHTML = button.dataset.originalContent;
        delete button.dataset.originalContent;
    }
}

// ============================================
// Password Visibility Toggle
// ============================================

function initPasswordToggle() {
    const passwordFields = document.querySelectorAll('input[type="password"]');

    passwordFields.forEach(field => {
        const wrapper = field.parentElement;

        // Create toggle button
        const toggleBtn = document.createElement('button');
        toggleBtn.type = 'button';
        toggleBtn.className = 'password-toggle-btn';
        toggleBtn.innerHTML = '<span class="material-symbols-outlined">visibility</span>';
        toggleBtn.setAttribute('aria-label', 'Afficher le mot de passe');

        // Add toggle functionality
        toggleBtn.addEventListener('click', function() {
            const type = field.getAttribute('type');
            if (type === 'password') {
                field.setAttribute('type', 'text');
                this.innerHTML = '<span class="material-symbols-outlined">visibility_off</span>';
                this.setAttribute('aria-label', 'Masquer le mot de passe');
            } else {
                field.setAttribute('type', 'password');
                this.innerHTML = '<span class="material-symbols-outlined">visibility</span>';
                this.setAttribute('aria-label', 'Afficher le mot de passe');
            }
        });

        // Style the wrapper for positioning
        if (!wrapper.classList.contains('input-with-icon')) {
            wrapper.style.position = 'relative';
        }

        // Add button styling
        toggleBtn.style.cssText = `
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            padding: 0;
            cursor: pointer;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            justify-content: center;
        `;

        wrapper.appendChild(toggleBtn);

        // Adjust input padding for toggle button
        field.style.paddingRight = '44px';
    });
}

// ============================================
// Input Formatting
// ============================================

function initInputFormatting() {
    // Center code formatting (uppercase)
    const centerCodeInput = document.getElementById('center_code') || document.getElementById('code');
    if (centerCodeInput) {
        centerCodeInput.addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
    }

    // Username/Matricule formatting (uppercase)
    const usernameInput = document.getElementById('username');
    if (usernameInput) {
        usernameInput.addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
    }

    // Approval number formatting (uppercase)
    const approvalInput = document.getElementById('approval_number');
    if (approvalInput) {
        approvalInput.addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
    }
}

// ============================================
// Keyboard Navigation
// ============================================

function initKeyboardNavigation() {
    const form = document.getElementById('centreForm');

    if (!form) return;

    // Enter key to move to next field
    form.addEventListener('keydown', function(event) {
        if (event.key === 'Enter' && event.target.tagName !== 'BUTTON') {
            event.preventDefault();

            const inputs = Array.from(form.querySelectorAll('input:not([type="hidden"]), select'));
            const currentIndex = inputs.indexOf(event.target);

            if (currentIndex > -1 && currentIndex < inputs.length - 1) {
                // Find next visible input
                for (let i = currentIndex + 1; i < inputs.length; i++) {
                    const nextInput = inputs[i];
                    if (!nextInput.closest('[style*="display: none"]') && !nextInput.disabled) {
                        nextInput.focus();
                        break;
                    }
                }
            } else {
                // Submit form on last field
                form.dispatchEvent(new Event('submit', { cancelable: true }));
            }
        }
    });
}

// ============================================
// Session Timeout Warning
// ============================================

let sessionWarningTimeout;
let sessionExpireTimeout;

function initSessionTimeout(warningTime = 25 * 60 * 1000, expireTime = 30 * 60 * 1000) {
    // Reset timers on user activity
    const resetTimers = () => {
        clearTimeout(sessionWarningTimeout);
        clearTimeout(sessionExpireTimeout);

        sessionWarningTimeout = setTimeout(() => {
            showAlert('Votre session expire dans 5 minutes. Veuillez sauvegarder votre travail.', 'warning');
        }, warningTime);

        sessionExpireTimeout = setTimeout(() => {
            showAlert('Votre session a expiré. Veuillez vous reconnecter.', 'danger');
            // Optionally redirect to login
            // window.location.href = '/login';
        }, expireTime);
    };

    // Listen for user activity
    ['mousedown', 'keydown', 'scroll', 'touchstart'].forEach(event => {
        document.addEventListener(event, resetTimers, { passive: true });
    });

    // Initialize timers
    resetTimers();
}

// ============================================
// CSRF Token Handler
// ============================================

function getCSRFToken() {
    const metaTag = document.querySelector('meta[name="csrf-token"]');
    return metaTag ? metaTag.getAttribute('content') : '';
}

// ============================================
// Initialize Application
// ============================================

function initAuth() {
    // Initialize dark mode
    initDarkMode();

    // Initialize form components
    initCentreTypeToggle();
    initRegionDepartmentToggle();
    initRegionCityDropdowns();
    initFormValidation();
    initPasswordToggle();
    initInputFormatting();
    initKeyboardNavigation();

    // Initialize Bootstrap components
    initBootstrapComponents();

    console.log('MonActe.cm - Auth module initialized');
}

function initBootstrapComponents() {
    // Initialize dropdowns
    const dropdownElementList = document.querySelectorAll('.dropdown-toggle');
    dropdownElementList.forEach(dropdownToggleEl => {
        if (typeof bootstrap !== 'undefined' && bootstrap.Dropdown) {
            new bootstrap.Dropdown(dropdownToggleEl);
        }
    });

    // Initialize tooltips
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltipTriggerList.forEach(tooltipTriggerEl => {
        if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
            new bootstrap.Tooltip(tooltipTriggerEl);
        }
    });
}

// ============================================
// DOM Ready
// ============================================

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAuth);
} else {
    initAuth();
}

// ============================================
// Centre Registration Form - Primary/Secondary Toggle
// ============================================

function initCentreTypeToggle() {
    const typeSelect = document.getElementById('type');

    if (!typeSelect) return;

    typeSelect.addEventListener('change', function() {
        const primaryFields = document.getElementById('primary-fields');
        const secondaryFields = document.getElementById('secondary-fields');

        console.log('Centre type changed to:', this.value);

        if (this.value === 'primary') {
            if (primaryFields) {
                primaryFields.style.display = 'block';
                console.log('Showing primary fields');
            }
            if (secondaryFields) secondaryFields.style.display = 'none';

            // Rendre les champs primaires requis
            setFieldsRequired(['username', 'password', 'agent_role', 'townhall_name', 'municipality', 'approval_number', 'region', 'city'], true);

            // Rendre les champs secondaires non requis
            setFieldsRequired(['username_secondary', 'password_secondary', 'agent_role_secondary', 'office_name', 'primary_center_id', 'neighborhood'], false);
        } else if (this.value === 'secondary') {
            if (primaryFields) primaryFields.style.display = 'none';
            if (secondaryFields) {
                secondaryFields.style.display = 'block';
                console.log('Showing secondary fields');
            }

            // Rendre les champs secondaires requis
            setFieldsRequired(['username_secondary', 'password_secondary', 'agent_role_secondary', 'office_name', 'primary_center_id', 'neighborhood'], true);

            // Rendre les champs primaires non requis
            setFieldsRequired(['username', 'password', 'agent_role', 'townhall_name', 'municipality', 'approval_number', 'region', 'city'], false);

            // Charger les centres primaires
            loadPrimaryCenters();
        } else {
            if (primaryFields) primaryFields.style.display = 'none';
            if (secondaryFields) secondaryFields.style.display = 'none';
        }
    });
}

function setFieldsRequired(fieldIds, required) {
    fieldIds.forEach(id => {
        const field = document.getElementById(id);
        if (field) {
            if (required) {
                field.setAttribute('required', 'required');
            } else {
                field.removeAttribute('required');
            }
        }
    });
}

// ============================================
// Region/Department Dynamic Loading
// ============================================

function initRegionDepartmentToggle() {
    const regionSelect = document.getElementById('region');
    const departmentSelect = document.getElementById('departement');

    if (!regionSelect || !departmentSelect) return;

    regionSelect.addEventListener('change', function() {
        const selectedRegion = this.value;
        loadDepartments(selectedRegion);
    });
}

function loadDepartments(regionName) {
    const departmentSelect = document.getElementById('departement');

    if (!departmentSelect) return;

    // Convertir le nom de la région en clé pour cameroonData
    const regionKey = regionName.toLowerCase()
        .replace(/\s+/g, '_')
        .replace(/[éè]/g, 'e')
        .replace(/à/g, 'a');

    // Chercher dans cameroonData (qui doit être disponible globalement)
    if (window.cameroonData && window.cameroonData[regionKey]) {
        const departments = window.cameroonData[regionKey].departements;

        departmentSelect.innerHTML = '<option value="">Sélectionnez un département...</option>';

        if (departments) {
            Object.keys(departments).forEach(key => {
                const dept = departments[key];
                const option = document.createElement('option');
                option.value = dept.nom;
                option.textContent = dept.nom;
                departmentSelect.appendChild(option);
            });
        }
    } else {
        departmentSelect.innerHTML = '<option value="">Sélectionnez d\'abord une région valide</option>';
    }
}

async function loadPrimaryCenters() {
    try {
        const response = await fetch('/api/centre/centres-primaires');
        const centers = await response.json();
        const select = document.getElementById('primary_center_id');

        if (select) {
            select.innerHTML = '<option value="">Sélectionnez un centre primaire...</option>';
            centers.forEach(center => {
                const option = document.createElement('option');
                option.value = center.id;
                option.textContent = center.townhall_name || center.nom;
                select.appendChild(option);
            });
        }
    } catch (error) {
        console.error('Erreur lors du chargement des centres primaires:', error);
    }
}

// ============================================
// Export Functions
// ============================================

export {
    initAuth,
    showAlert,
    hideAlert,
    showButtonLoading,
    hideButtonLoading,
    validateField,
    getCSRFToken
};
