/**
 * DASHBOARD CENTRE DE SANTÉ - JAVASCRIPT
 * Gestion des graphiques, animations et interactions
 */

document.addEventListener('DOMContentLoaded', function() {
    initializeChart();
    initializeSearchForm();
    initializeNotifications();
});

/**
 * Initialiser le graphique de volume
 */
function initializeChart() {
    const chartElement = document.getElementById('volumeChart');
    if (!chartElement) return;

    try {
        const labels = JSON.parse(chartElement.dataset.labels || '[]');
        const values = JSON.parse(chartElement.dataset.values || '[]');

        const ctx = chartElement.getContext('2d');
        
        const gradient = ctx.createLinearGradient(0, 0, 0, 200);
        gradient.addColorStop(0, 'rgba(13, 110, 253, 0.3)');
        gradient.addColorStop(1, 'rgba(13, 110, 253, 0.01)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Déclarations',
                    data: values,
                    borderColor: '#0d6efd',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    fill: true,
                    pointRadius: 5,
                    pointBackgroundColor: '#0d6efd',
                    pointBorderColor: 'white',
                    pointBorderWidth: 2,
                    pointHoverRadius: 7,
                    tension: 0.4,
                    segment: {
                        borderDash: ctx => ctx.p0DataIndex === undefined ? [0] : undefined,
                    }
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        borderRadius: 8,
                        titleFont: {
                            size: 14,
                            weight: 'bold'
                        },
                        bodyFont: {
                            size: 13
                        },
                        callbacks: {
                            label: function(context) {
                                return context.parsed.y + ' déclaration(s)';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            drawBorder: false,
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            font: {
                                size: 12
                            },
                            color: '#6c757d'
                        }
                    },
                    x: {
                        grid: {
                            display: false,
                            drawBorder: false
                        },
                        ticks: {
                            font: {
                                size: 12
                            },
                            color: '#6c757d'
                        }
                    }
                }
            }
        });
    } catch (error) {
        console.error('Erreur initialisation graphique:', error);
    }
}

/**
 * Gestion du formulaire de recherche
 */
function initializeSearchForm() {
    const searchForm = document.getElementById('dashboardSearchForm');
    const searchInput = document.getElementById('dashboardSearch');

    if (!searchForm || !searchInput) return;

    // Auto-submit après délai
    let searchTimeout;
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        
        // Feedback visuel
        searchInput.style.opacity = '0.6';
        
        searchTimeout = setTimeout(() => {
            searchForm.submit();
        }, 500);
    });

    // Focus effect
    searchInput.addEventListener('focus', function() {
        this.style.opacity = '1';
    });
}

/**
 * Gestion des notifications
 */
function initializeNotifications() {
    const notifButton = document.querySelector('.btn-icon[aria-label="Notifications"]');
    if (!notifButton) return;

    notifButton.addEventListener('click', function() {
        // Animation du dot
        const dot = this.querySelector('.notif-dot');
        if (dot) {
            dot.style.animation = 'none';
            setTimeout(() => {
                dot.style.animation = 'pulse 2s infinite';
            }, 10);
        }
        
        // Afficher notification (à implémenter)
        showNotification('Aucune nouvelle notification', 'info');
    });
}

/**
 * Afficher une notification toast
 */
function showNotification(message, type = 'info') {
    const toastContainer = document.getElementById('toastContainer') || createToastContainer();
    
    const toast = document.createElement('div');
    toast.className = `toast alert alert-${type} alert-dismissible fade show`;
    toast.setAttribute('role', 'alert');
    toast.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
    `;
    
    toastContainer.appendChild(toast);
    
    // Auto-remove après 5s
    setTimeout(() => {
        toast.remove();
    }, 5000);
}

/**
 * Créer le conteneur de notifications
 */
function createToastContainer() {
    const container = document.createElement('div');
    container.id = 'toastContainer';
    container.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        max-width: 400px;
    `;
    document.body.appendChild(container);
    return container;
}

/**
 * Format une date en français
 */
function formatDateFR(date) {
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

/**
 * Confirmation avant action destructive
 */
function confirmAction(message = 'Êtes-vous sûr ?') {
    return confirm(message);
}

/**
 * Export des données du tableau en CSV
 */
function exportTableToCSV(filename = 'export.csv') {
    const table = document.querySelector('.table');
    if (!table) return;

    let csv = [];
    
    // Headers
    const headers = [];
    table.querySelectorAll('thead th').forEach(th => {
        headers.push('"' + th.textContent.trim().replace(/"/g, '""') + '"');
    });
    csv.push(headers.join(','));

    // Rows
    table.querySelectorAll('tbody tr').forEach(tr => {
        const row = [];
        tr.querySelectorAll('td').forEach(td => {
            row.push('"' + td.textContent.trim().replace(/"/g, '""') + '"');
        });
        csv.push(row.join(','));
    });

    // Download
    const csvContent = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv.join('\n'));
    const link = document.createElement('a');
    link.setAttribute('href', csvContent);
    link.setAttribute('download', filename);
    link.click();
}

/**
 * Rafraîchir les données du dashboard
 */
function refreshDashboard() {
    location.reload();
}

/**
 * Animation de chargement
 */
function showLoadingSpinner() {
    const spinner = document.createElement('div');
    spinner.className = 'spinner-border text-primary';
    spinner.setAttribute('role', 'status');
    spinner.innerHTML = '<span class="visually-hidden">Chargement...</span>';
    
    document.body.appendChild(spinner);
    return spinner;
}

/**
 * Masquer le spinner
 */
function hideLoadingSpinner(spinner) {
    if (spinner && spinner.parentNode) {
        spinner.parentNode.removeChild(spinner);
    }
}

/**
 * Gestion des erreurs API
 */
async function handleApiError(response) {
    if (!response.ok) {
        const error = await response.json();
        showNotification(error.message || 'Une erreur est survenue', 'danger');
        throw new Error(error.message);
    }
    return response.json();
}

/**
 * Marquer une notification comme lue
 */
function markNotificationAsRead(notificationId) {
    fetch(`/notifications/${notificationId}/read`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        }
    }).catch(err => console.error('Erreur:', err));
}

/**
 * Logger les actions de l'utilisateur (pour analytics)
 */
function logUserAction(action, details = {}) {
    console.log(`[${new Date().toISOString()}] Action: ${action}`, details);
    
    // Envoyer à un endpoint analytics
    fetch('/api/log-action', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ action, details })
    }).catch(err => console.error('Erreur logging:', err));
}

/**
 * Ajouter des raccourcis clavier
 */
function initializeKeyboardShortcuts() {
    document.addEventListener('keydown', function(event) {
        // Cmd/Ctrl + K : Focus sur la recherche
        if ((event.ctrlKey || event.metaKey) && event.key === 'k') {
            event.preventDefault();
            const searchInput = document.getElementById('dashboardSearch');
            if (searchInput) searchInput.focus();
        }

        // Cmd/Ctrl + / : Afficher l'aide
        if ((event.ctrlKey || event.metaKey) && event.key === '/') {
            event.preventDefault();
            showHelp();
        }
    });
}

/**
 * Afficher l'aide
 */
function showHelp() {
    alert(`
Raccourcis clavier:
Cmd/Ctrl + K : Focus sur la recherche
Cmd/Ctrl + / : Afficher cette aide
    `);
}

// Initialiser les raccourcis clavier
initializeKeyboardShortcuts();

// Exporter les fonctions pour usage externe
window.DashboardAPI = {
    showNotification,
    exportTableToCSV,
    refreshDashboard,
    formatDateFR,
    confirmAction,
    logUserAction
};
