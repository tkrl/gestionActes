/**
 * MonActe.cm - Admin Dashboard JavaScript
 * resources/js/admin-dashboard.js
 */

(function() {
    'use strict';

    // Initialize when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        initializeChart();
        attachEventListeners();
    });

    /**
     * Initialize the digitalization chart
     */
    function initializeChart() {
        const chartCanvas = document.getElementById('digitalisationChart');
        if (!chartCanvas) return;

        const ctx = chartCanvas.getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['01 Nov', '08 Nov', '15 Nov', '22 Nov', '29 Nov'],
                datasets: [{
                    label: 'Actes numérisés',
                    data: [8000, 12000, 15000, 18000, 22000],
                    borderColor: '#135BEC',
                    backgroundColor: 'rgba(19, 91, 236, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 6,
                    pointBackgroundColor: '#135BEC',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'bottom'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString('fr-FR');
                            }
                        }
                    }
                }
            }
        });
    }

    /**
     * Attach all event listeners
     */
    function attachEventListeners() {
        // Navigation
        document.getElementById('archivesBtn')?.addEventListener('click', handleArchives);
        document.getElementById('usersManagementBtn')?.addEventListener('click', handleUsersManagement);
        document.getElementById('demandsBtn')?.addEventListener('click', handleDemands);
        document.getElementById('securityBtn')?.addEventListener('click', handleSecurity);

        // Header actions
        document.getElementById('refreshBtn')?.addEventListener('click', refreshDashboard);
        document.getElementById('reportBtn')?.addEventListener('click', generateReport);

        // Center actions
        document.querySelectorAll('.editCenterBtn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                handleEditCenter(this.dataset.id);
            });
        });

        document.querySelectorAll('.blockCenterBtn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                handleBlockCenter(this.dataset.id);
            });
        });

        // Modal actions
        document.getElementById('saveEditCenterBtn')?.addEventListener('click', handleSaveEditCenter);
        document.getElementById('confirmBlockCenterBtn')?.addEventListener('click', handleConfirmBlockCenter);

        // Other
        document.getElementById('viewAllLogsBtn')?.addEventListener('click', handleViewAllLogs);
    }

    /**
     * Handle Archives navigation
     */
    function handleArchives(e) {
        e.preventDefault();
        console.log('Opening archives...');
        window.location.href = '/admin/archives';
    }

    /**
     * Handle Users Management
     */
    function handleUsersManagement(e) {
        e.preventDefault();
        console.log('Opening users management...');
        window.location.href = '/admin/utilisateurs';
    }

    /**
     * Handle Demands & Acts
     */
    function handleDemands(e) {
        e.preventDefault();
        console.log('Opening demands...');
        window.location.href = '/admin/demandes';
    }

    /**
     * Handle Security
     */
    function handleSecurity(e) {
        e.preventDefault();
        console.log('Opening security...');
        window.location.href = '/admin/securite';
    }

    /**
     * Refresh dashboard data
     */
    function refreshDashboard() {
        console.log('Refreshing dashboard...');
        
        // Show loading indicator
        showLoadingIndicator();

        // Fetch updated data
        fetch('/api/admin/dashboard-stats', {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            updateDashboardStats(data);
            hideLoadingIndicator();
            showNotification('Dashboard actualisé avec succès', 'success');
        })
        .catch(error => {
            console.error('Error refreshing dashboard:', error);
            hideLoadingIndicator();
            showNotification('Erreur lors de l\'actualisation', 'danger');
        });
    }

    /**
     * Generate PDF report
     */
    function generateReport() {
        console.log('Generating report...');
        window.location.href = '/admin/rapport/pdf';
    }

    /**
     * Handle Edit Center
     */
    function handleEditCenter(centerId) {
        console.log('Editing center:', centerId);

        // Fetch center data
        fetch(`/api/admin/centers/${centerId}`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                populateEditForm(data.center);
                document.getElementById('editCenterModal').dataset.centerId = centerId;
                new bootstrap.Modal(document.getElementById('editCenterModal')).show();
            } else {
                showNotification('Impossible de charger les données du centre', 'danger');
            }
        })
        .catch(error => {
            console.error('Error fetching center data:', error);
            showNotification('Erreur lors du chargement', 'danger');
        });
    }

    /**
     * Populate edit form with center data
     */
    function populateEditForm(centerData) {
        document.getElementById('centreNom').value = centerData.nom || '';
        document.getElementById('centreRegion').value = centerData.region || '';
        document.getElementById('centreEmail').value = centerData.email || '';
        document.getElementById('centreTel').value = centerData.tel || '';
    }

    /**
     * Save edited center
     */
    function handleSaveEditCenter() {
        const centerId = document.getElementById('editCenterModal').dataset.centerId;
        const formData = {
            nom: document.getElementById('centreNom').value,
            region: document.getElementById('centreRegion').value,
            email: document.getElementById('centreEmail').value,
            tel: document.getElementById('centreTel').value
        };

        fetch(`/api/admin/centers/${centerId}`, {
            method: 'PUT',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(formData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('editCenterModal')).hide();
                showNotification('Centre modifié avec succès', 'success');
                // Refresh centers table
                refreshCentersTable();
            } else {
                showNotification(data.message || 'Erreur lors de la modification', 'danger');
            }
        })
        .catch(error => {
            console.error('Error saving center:', error);
            showNotification('Erreur lors de l\'enregistrement', 'danger');
        });
    }

    /**
     * Handle Block Center
     */
    function handleBlockCenter(centerId) {
        console.log('Blocking center:', centerId);

        // Fetch center name
        fetch(`/api/admin/centers/${centerId}`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('blockCenterName').textContent = data.center.nom;
                document.getElementById('blockCenterModal').dataset.centerId = centerId;
                new bootstrap.Modal(document.getElementById('blockCenterModal')).show();
            }
        })
        .catch(error => {
            console.error('Error fetching center data:', error);
        });
    }

    /**
     * Confirm blocking center
     */
    function handleConfirmBlockCenter() {
        const centerId = document.getElementById('blockCenterModal').dataset.centerId;

        fetch(`/api/admin/centers/${centerId}/block`, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ status: 'blocked' })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('blockCenterModal')).hide();
                showNotification('Centre bloqué avec succès', 'success');
                refreshCentersTable();
            } else {
                showNotification(data.message || 'Erreur lors du blocage', 'danger');
            }
        })
        .catch(error => {
            console.error('Error blocking center:', error);
            showNotification('Erreur lors du blocage', 'danger');
        });
    }

    /**
     * Handle Block Citizen
     */
    function handleBlockCitizen(citizenId) {
        console.log('Blocking citizen:', citizenId);

        if (!confirm('Êtes-vous sûr de vouloir bloquer ce citoyen?')) {
            return;
        }

        fetch(`/api/admin/citizens/${citizenId}/block`, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ status: 'blocked' })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Citoyen bloqué avec succès', 'success');
                refreshCitizensList();
            } else {
                showNotification(data.message || 'Erreur lors du blocage', 'danger');
            }
        })
        .catch(error => {
            console.error('Error blocking citizen:', error);
            showNotification('Erreur lors du blocage', 'danger');
        });
    }

    /**
     * Handle Block Health Center
     */
    function handleBlockHealthCenter(healthCenterId) {
        console.log('Blocking health center:', healthCenterId);

        if (!confirm('Êtes-vous sûr de vouloir bloquer ce centre de santé?')) {
            return;
        }

        fetch(`/api/admin/health-centers/${healthCenterId}/block`, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ status: 'blocked' })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Centre de santé bloqué avec succès', 'success');
                refreshHealthCentersList();
            } else {
                showNotification(data.message || 'Erreur lors du blocage', 'danger');
            }
        })
        .catch(error => {
            console.error('Error blocking health center:', error);
            showNotification('Erreur lors du blocage', 'danger');
        });
    }

    /**
     * Handle View All Logs
     */
    function handleViewAllLogs(e) {
        e.preventDefault();
        window.location.href = '/admin/logs';
    }

    /**
     * Update dashboard statistics
     */
    function updateDashboardStats(data) {
        document.getElementById('activeCenters').textContent = data.activeCenters || 0;
        document.getElementById('digitizedActs').textContent = data.digitizedActs || 0;
        document.getElementById('totalUsers').textContent = data.totalUsers || 0;
        document.getElementById('securityAlerts').textContent = data.securityAlerts || 0;
        document.getElementById('totalDemands').textContent = data.totalDemands || 0;
        document.getElementById('totalActs').textContent = data.totalActs || 0;
    }

    /**
     * Refresh Centers Table
     */
    function refreshCentersTable() {
        fetch('/api/admin/centers', {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const tbody = document.getElementById('centersTableBody');
                if (tbody) {
                    tbody.innerHTML = data.centers.map(center => `
                        <tr>
                            <td>${center.nom}</td>
                            <td>${center.region}</td>
                            <td><span class="badge bg-success">${center.status === 'active' ? 'Actif' : 'Inactif'}</span></td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-sm btn-primary editCenterBtn" data-id="${center.id}">Modifier</button>
                                    <button class="btn btn-sm btn-danger blockCenterBtn" data-id="${center.id}">Bloquer</button>
                                </div>
                            </td>
                        </tr>
                    `).join('');
                    
                    // Re-attach event listeners
                    attachEventListeners();
                }
            }
        })
        .catch(error => console.error('Error refreshing centers:', error));
    }

    /**
     * Refresh Citizens Table
     */
    function refreshCitizensList() {
        // To be implemented based on your citizens data structure
    }

    /**
     * Refresh Health Centers Table
     */
    function refreshHealthCentersList() {
        // To be implemented based on your health centers data structure
    }

    /**
     * Show Loading Indicator
     */
    function showLoadingIndicator() {
        const loader = document.createElement('div');
        loader.id = 'loader';
        loader.style.cssText = `
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 9999;
            background: rgba(255, 255, 255, 0.9);
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        `;
        loader.innerHTML = '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Chargement...</span></div>';
        document.body.appendChild(loader);
    }

    /**
     * Hide Loading Indicator
     */
    function hideLoadingIndicator() {
        const loader = document.getElementById('loader');
        if (loader) {
            loader.remove();
        }
    }

    /**
     * Show Notification
     */
    function showNotification(message, type = 'info') {
        const alert = document.createElement('div');
        alert.className = `alert alert-${type} alert-dismissible fade show`;
        alert.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9998;
            min-width: 300px;
        `;
        alert.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(alert);

        // Auto dismiss after 5 seconds
        setTimeout(() => {
            alert.remove();
        }, 5000);
    }

    // Export functions for external use
    window.adminDashboard = {
        handleBlockCitizen,
        handleBlockHealthCenter,
        refreshDashboard,
        generateReport
    };

})();
