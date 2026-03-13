/**
 * ====================================
 * Centre Management - JavaScript Utilities
 * ====================================
 * Exemples prêts à utiliser pour interagir avec le CentreManagementController
 */

// ====================================
// 1. UTILITAIRES DE BASE
// ====================================

/**
 * Récupérer le token CSRF
 */
function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.content || '';
}

/**
 * Afficher une notification
 */
function showNotification(message, type = 'success') {
    const alertClass = `alert-${type}`;
    const html = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    const container = document.getElementById('formAlert') || document.body;
    container.insertAdjacentHTML('beforeend', html);
    
    // Auto-hide après 5 secondes
    setTimeout(() => {
        const alert = container.querySelector('.alert');
        if (alert) alert.remove();
    }, 5000);
}

/**
 * Afficher un toast
 */
function showToast(message, type = 'success') {
    const toastHtml = `
        <div class="toast" role="alert">
            <div class="toast-header bg-${type}">
                <strong class="me-auto">${type.toUpperCase()}</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body">
                ${message}
            </div>
        </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', toastHtml);
}

// ====================================
// 2. GESTION DES FORMULAIRES
// ====================================

/**
 * Valider le format du code (YD3001)
 */
function validateCodeFormat(code) {
    const regex = /^[A-Z]{2}[0-9]{4}$/;
    return regex.test(code);
}

/**
 * Valider le mot de passe
 */
function validatePassword(password) {
    return password && password.length >= 8;
}

/**
 * Configurer la validation en temps réel pour le formulaire
 */
function setupFormValidation() {
    const codeInput = document.getElementById('code');
    const passwordInput = document.getElementById('password');
    const typeSelect = document.getElementById('type');
    const usernameInput = document.getElementById('username');
    
    // Validation du code
    if (codeInput) {
        codeInput.addEventListener('blur', async function() {
            if (!validateCodeFormat(this.value)) {
                this.classList.remove('is-valid');
                this.classList.add('is-invalid');
                return;
            }
            
            // Vérifier la disponibilité
            await checkCodeAvailability(this.value);
        });
    }
    
    // Validation du mot de passe
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            if (validatePassword(this.value)) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            } else {
                this.classList.remove('is-valid');
                this.classList.add('is-invalid');
            }
        });
    }
    
    // Validation du username
    if (usernameInput) {
        usernameInput.addEventListener('blur', async function() {
            await checkUsernameAvailability(this.value);
        });
    }
    
    // Afficher/masquer les champs selon le type
    if (typeSelect) {
        typeSelect.addEventListener('change', function() {
            toggleFieldsByType(this.value);
        });
    }
}

/**
 * Afficher/masquer les champs selon le type de centre
 */
function toggleFieldsByType(type) {
    const primaryFields = document.getElementById('primary-fields');
    const secondaryFields = document.getElementById('secondary-fields');
    
    if (type === 'primary') {
        primaryFields.style.display = 'block';
        secondaryFields.style.display = 'none';
        // Rendre requis les champs primaires
        document.getElementById('townhall_name').required = true;
        document.getElementById('municipality').required = true;
        document.getElementById('city').required = true;
        document.getElementById('approval_number').required = true;
    } else if (type === 'secondary') {
        primaryFields.style.display = 'none';
        secondaryFields.style.display = 'block';
        // Rendre requis les champs secondaires
        document.getElementById('office_name').required = true;
        document.getElementById('primary_center_id').required = true;
        document.getElementById('neighborhood').required = true;
    }
}

// ====================================
// 3. VÉRIFICATIONS EN TEMPS RÉEL
// ====================================

/**
 * Vérifier la disponibilité du code
 */
async function checkCodeAvailability(code) {
    try {
        const response = await fetch('/admin/centres/api/check-code', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken()
            },
            body: JSON.stringify({ code })
        });
        
        const result = await response.json();
        const codeInput = document.getElementById('code');
        
        if (result.available) {
            codeInput.classList.remove('is-invalid');
            codeInput.classList.add('is-valid');
            return true;
        } else {
            codeInput.classList.remove('is-valid');
            codeInput.classList.add('is-invalid');
            return false;
        }
    } catch (error) {
        console.error('Erreur vérification code:', error);
        return false;
    }
}

/**
 * Vérifier la disponibilité du username
 */
async function checkUsernameAvailability(username) {
    try {
        const response = await fetch('/admin/centres/api/check-username', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken()
            },
            body: JSON.stringify({ username })
        });
        
        const result = await response.json();
        const usernameInput = document.getElementById('username');
        
        if (result.available) {
            usernameInput.classList.remove('is-invalid');
            usernameInput.classList.add('is-valid');
            return true;
        } else {
            usernameInput.classList.remove('is-valid');
            usernameInput.classList.add('is-invalid');
            return false;
        }
    } catch (error) {
        console.error('Erreur vérification username:', error);
        return false;
    }
}

// ====================================
// 4. RÉCUPÉRATION DE DONNÉES
// ====================================

/**
 * Récupérer la liste des centres avec filtres
 */
async function getCentres(filters = {}) {
    try {
        const params = new URLSearchParams();
        
        if (filters.type) params.append('type', filters.type);
        if (filters.status) params.append('status', filters.status);
        if (filters.region) params.append('region', filters.region);
        if (filters.search) params.append('search', filters.search);
        if (filters.per_page) params.append('per_page', filters.per_page);
        if (filters.page) params.append('page', filters.page);
        
        const url = `/admin/centres/api/list?${params.toString()}`;
        const response = await fetch(url, {
            headers: {
                'X-CSRF-TOKEN': getCsrfToken()
            }
        });
        
        return await response.json();
    } catch (error) {
        console.error('Erreur récupération centres:', error);
        return { data: [], total: 0 };
    }
}

/**
 * Récupérer les détails d'un centre
 */
async function getCentreDetails(centreId) {
    try {
        const response = await fetch(`/admin/centres/api/${centreId}`, {
            headers: {
                'X-CSRF-TOKEN': getCsrfToken()
            }
        });
        
        if (!response.ok) throw new Error('Centre non trouvé');
        return await response.json();
    } catch (error) {
        console.error('Erreur récupération détails:', error);
        return null;
    }
}

/**
 * Récupérer les centres primaires (pour dropdown)
 */
async function getPrimaryCentres() {
    try {
        const response = await fetch('/admin/centres/api/primary/list', {
            headers: {
                'X-CSRF-TOKEN': getCsrfToken()
            }
        });
        
        return await response.json();
    } catch (error) {
        console.error('Erreur récupération primaires:', error);
        return [];
    }
}

/**
 * Remplir le dropdown des centres primaires
 */
async function populatePrimaryCentresSelect() {
    const select = document.getElementById('primary_center_id');
    if (!select) return;
    
    const centres = await getPrimaryCentres();
    
    centres.forEach(centre => {
        const option = document.createElement('option');
        option.value = centre.id;
        option.textContent = `${centre.center_code} - ${centre.townhall_name} (${centre.municipality})`;
        select.appendChild(option);
    });
}

/**
 * Récupérer les statistiques
 */
async function getStatistics() {
    try {
        const response = await fetch('/admin/centres/api/stats/all', {
            headers: {
                'X-CSRF-TOKEN': getCsrfToken()
            }
        });
        
        return await response.json();
    } catch (error) {
        console.error('Erreur récupération stats:', error);
        return null;
    }
}

// ====================================
// 5. OPÉRATIONS CRUD
// ====================================

/**
 * Créer un centre via formulaire
 */
function setupFormSubmission() {
    const form = document.getElementById('centerRegisterForm');
    if (!form) return;
    
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Validation avant envoi
        if (!validateFormBeforeSubmit()) {
            showNotification('Veuillez corriger les erreurs du formulaire', 'danger');
            return;
        }
        
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Création...';
        
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form)
            });
            
            if (response.ok) {
                showNotification('Centre créé avec succès!', 'success');
                setTimeout(() => {
                    window.location.href = '/admin/dashboard';
                }, 1500);
            } else {
                const data = await response.json();
                showNotification('Erreur: ' + (data.message || 'Création échouée'), 'danger');
            }
        } catch (error) {
            showNotification('Erreur réseau: ' + error.message, 'danger');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Ajouter le Centre';
        }
    });
}

/**
 * Valider le formulaire avant soumission
 */
function validateFormBeforeSubmit() {
    const code = document.getElementById('code').value;
    const password = document.getElementById('password').value;
    const type = document.getElementById('type').value;
    
    if (!validateCodeFormat(code)) {
        showNotification('Format de code invalide (YD3001)', 'warning');
        return false;
    }
    
    if (!validatePassword(password)) {
        showNotification('Mot de passe trop court (min 8 caractères)', 'warning');
        return false;
    }
    
    if (type === 'primary') {
        const townhall = document.getElementById('townhall_name').value;
        const municipality = document.getElementById('municipality').value;
        if (!townhall || !municipality) {
            showNotification('Veuillez remplir les champs de mairie', 'warning');
            return false;
        }
    }
    
    return true;
}

/**
 * Modifier un centre
 */
async function updateCentre(centreId, updateData) {
    try {
        const response = await fetch(`/admin/centres/api/${centreId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken()
            },
            body: JSON.stringify(updateData)
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification(result.message, 'success');
            return true;
        } else {
            showNotification('Erreur: ' + result.error, 'danger');
            return false;
        }
    } catch (error) {
        showNotification('Erreur: ' + error.message, 'danger');
        return false;
    }
}

/**
 * Supprimer un centre
 */
async function deleteCentre(centreId, centreName = '') {
    if (!confirm(`Êtes-vous sûr de vouloir supprimer "${centreName}"?`)) {
        return false;
    }
    
    try {
        const response = await fetch(`/admin/centres/api/${centreId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': getCsrfToken()
            }
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification(result.message, 'success');
            setTimeout(() => location.reload(), 1500);
            return true;
        } else {
            showNotification('Erreur: ' + result.error, 'danger');
            return false;
        }
    } catch (error) {
        showNotification('Erreur: ' + error.message, 'danger');
        return false;
    }
}

/**
 * Changer le statut d'un centre
 */
async function changeCentreStatus(centreId, newStatus, reason = '') {
    try {
        const response = await fetch(`/admin/centres/api/${centreId}/status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken()
            },
            body: JSON.stringify({
                status: newStatus,
                reason: reason
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification(result.message, 'success');
            return true;
        } else {
            showNotification('Erreur: ' + result.error, 'danger');
            return false;
        }
    } catch (error) {
        showNotification('Erreur: ' + error.message, 'danger');
        return false;
    }
}

// ====================================
// 6. TABLEAUX DE GESTION
// ====================================

/**
 * Charger et afficher un tableau de centres
 */
async function loadCentresTable(containerId = 'centres-body', filters = {}) {
    const container = document.getElementById(containerId);
    if (!container) return;
    
    container.innerHTML = '<tr><td colspan="6" class="text-center">Chargement...</td></tr>';
    
    const data = await getCentres(filters);
    container.innerHTML = '';
    
    if (data.data.length === 0) {
        container.innerHTML = '<tr><td colspan="6" class="text-center text-muted">Aucun centre trouvé</td></tr>';
        return;
    }
    
    data.data.forEach(centre => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${centre.center_code}</td>
            <td>${centre.townhall_name || centre.office_name || 'N/A'}</td>
            <td>
                <span class="badge bg-${centre.center_type === 'primary' ? 'primary' : 'info'}">
                    ${centre.center_type === 'primary' ? 'Primaire' : 'Secondaire'}
                </span>
            </td>
            <td>${centre.region}</td>
            <td>
                <span class="badge bg-${getStatusBadgeClass(centre.status)}">
                    ${getStatusLabel(centre.status)}
                </span>
            </td>
            <td>
                <button onclick="viewCentreModal(${centre.id})" class="btn btn-sm btn-info">Voir</button>
                <button onclick="editCentreModal(${centre.id})" class="btn btn-sm btn-warning">Éditer</button>
                <button onclick="deleteCentre(${centre.id}, '${centre.townhall_name || centre.office_name}')" class="btn btn-sm btn-danger">Supprimer</button>
            </td>
        `;
        container.appendChild(row);
    });
}

/**
 * Obtenir la couleur du badge de statut
 */
function getStatusBadgeClass(status) {
    const map = {
        'actif': 'success',
        'inactif': 'warning',
        'maintenance': 'info',
        'bloque': 'danger'
    };
    return map[status] || 'secondary';
}

/**
 * Obtenir le label du statut
 */
function getStatusLabel(status) {
    const labels = {
        'actif': 'Actif',
        'inactif': 'Inactif',
        'maintenance': 'Maintenance',
        'bloque': 'Bloqué'
    };
    return labels[status] || status;
}

/**
 * Afficher un modal avec les détails du centre
 */
async function viewCentreModal(centreId) {
    const centre = await getCentreDetails(centreId);
    if (!centre) return;
    
    const modalBody = `
        <div class="modal fade" id="viewModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Détails du Centre</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p><strong>Code:</strong> ${centre.center_code}</p>
                        <p><strong>Nom:</strong> ${centre.townhall_name || centre.office_name}</p>
                        <p><strong>Type:</strong> ${centre.center_type === 'primary' ? 'Primaire' : 'Secondaire'}</p>
                        <p><strong>Région:</strong> ${centre.region}</p>
                        <p><strong>Statut:</strong> <span class="badge bg-${getStatusBadgeClass(centre.status)}">${getStatusLabel(centre.status)}</span></p>
                        <p><strong>Créé:</strong> ${new Date(centre.created_at).toLocaleString('fr-FR')}</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', modalBody);
    new bootstrap.Modal(document.getElementById('viewModal')).show();
}

/**
 * Afficher un modal pour éditer un centre
 */
async function editCentreModal(centreId) {
    const centre = await getCentreDetails(centreId);
    if (!centre) return;
    
    const modalBody = `
        <div class="modal fade" id="editModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Éditer le Centre</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Région</label>
                            <input type="text" id="edit-region" class="form-control" value="${centre.region}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Statut</label>
                            <select id="edit-status" class="form-select">
                                <option value="actif" ${centre.status === 'actif' ? 'selected' : ''}>Actif</option>
                                <option value="inactif" ${centre.status === 'inactif' ? 'selected' : ''}>Inactif</option>
                                <option value="maintenance" ${centre.status === 'maintenance' ? 'selected' : ''}>Maintenance</option>
                                <option value="bloque" ${centre.status === 'bloque' ? 'selected' : ''}>Bloqué</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="button" class="btn btn-primary" onclick="saveEditCentre(${centreId})">Enregistrer</button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', modalBody);
    new bootstrap.Modal(document.getElementById('editModal')).show();
}

/**
 * Enregistrer les modifications d'un centre
 */
async function saveEditCentre(centreId) {
    const region = document.getElementById('edit-region').value;
    const status = document.getElementById('edit-status').value;
    
    const success = await updateCentre(centreId, { region, status });
    
    if (success) {
        bootstrap.Modal.getInstance(document.getElementById('editModal')).hide();
        setTimeout(() => location.reload(), 1500);
    }
}

// ====================================
// 7. INITIALISATION
// ====================================

/**
 * Initialiser au chargement de la page
 */
document.addEventListener('DOMContentLoaded', function() {
    setupFormValidation();
    setupFormSubmission();
    populatePrimaryCentresSelect();
    
    // Initialiser les tableaux si présents
    const bodyElement = document.getElementById('centres-body');
    if (bodyElement) {
        loadCentresTable();
    }
});

// ====================================
// 8. UTILITAIRES D'EXPORT
// ====================================

/**
 * Exporter la liste des centres en CSV
 */
async function exportCentresAsCSV() {
    const data = await getCentres({ per_page: 1000 });
    
    if (!data.data || data.data.length === 0) {
        showNotification('Aucune donnée à exporter', 'warning');
        return;
    }
    
    let csv = 'Code,Nom,Type,Région,Statut,Créé\n';
    
    data.data.forEach(centre => {
        const row = [
            centre.center_code,
            centre.townhall_name || centre.office_name,
            centre.center_type,
            centre.region,
            centre.status,
            new Date(centre.created_at).toLocaleDateString('fr-FR')
        ];
        csv += row.map(cell => `"${cell}"`).join(',') + '\n';
    });
    
    const blob = new Blob([csv], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `centres_${new Date().toISOString().split('T')[0]}.csv`;
    a.click();
    window.URL.revokeObjectURL(url);
}

/**
 * Afficher les statistiques
 */
async function displayStatistics() {
    const stats = await getStatistics();
    if (!stats) return;
    
    console.log('==== STATISTIQUES DES CENTRES ====');
    console.log(`Total: ${stats.total_centres}`);
    console.log(`Primaires: ${stats.primary_centres}`);
    console.log(`Secondaires: ${stats.secondary_centres}`);
    console.log(`Actifs: ${stats.actif}`);
    console.log(`Inactifs: ${stats.inactif}`);
    console.log(`Maintenance: ${stats.maintenance}`);
    console.log(`Bloqués: ${stats.bloque}`);
    console.log(`Créés ce mois: ${stats.created_this_month}`);
    console.log('Par région:', stats.by_region);
}
