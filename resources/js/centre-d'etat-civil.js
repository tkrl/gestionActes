// ============================================
// Gestion des Listes Déroulantes en Cascade
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    const regionSelect = document.getElementById('region');
    const departementSelect = document.getElementById('departement');
    const communeSelect = document.getElementById('commune');
    const copyCodeBtn = document.getElementById('copyCodeBtn');
    const togglePasswordBtn = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('loginPassword');

    // Fonction pour mettre à jour les départements
    function updateDepartements() {
        const selectedRegion = regionSelect.value;
        
        // Vider les sélections suivantes
        departementSelect.innerHTML = '<option value="">-- Sélectionner un département --</option>';
        communeSelect.innerHTML = '<option value="">-- Sélectionner une commune --</option>';

        if (selectedRegion && cameroonData[selectedRegion]) {
            const departements = cameroonData[selectedRegion].departements;
            
            for (const [key, dept] of Object.entries(departements)) {
                const option = document.createElement('option');
                option.value = key;
                option.textContent = dept.nom;
                departementSelect.appendChild(option);
            }
        }
    }

    // Fonction pour mettre à jour les communes
    function updateCommunes() {
        const selectedRegion = regionSelect.value;
        const selectedDept = departementSelect.value;
        
        // Vider la sélection des communes
        communeSelect.innerHTML = '<option value="">-- Sélectionner une commune --</option>';

        if (selectedRegion && selectedDept && cameroonData[selectedRegion] && cameroonData[selectedRegion].departements[selectedDept]) {
            const communes = cameroonData[selectedRegion].departements[selectedDept].communes;
            
            communes.forEach(commune => {
                const option = document.createElement('option');
                option.value = commune.toLowerCase().replace(/\s+/g, '-');
                option.textContent = commune;
                communeSelect.appendChild(option);
            });
        }
    }

    // Fonction pour générer le code CANIL
    function generateCANILCode() {
        const region = regionSelect.value;
        const dept = departementSelect.value;
        const commune = communeSelect.value;

        if (region && dept && commune) {
            // Format: CE-[REGION][DEPT][COMMUNE]-RANDOM
            const regionCode = region.substring(0, 2).toUpperCase();
            const deptCode = dept.substring(0, 2).toUpperCase();
            const communeCode = commune.substring(0, 2).toUpperCase();
            const randomSuffix = Math.random().toString(36).substring(2, 8).toUpperCase();
            
            const codeCANIL = `CE-${regionCode}${deptCode}${communeCode}${randomSuffix}`;
            document.getElementById('codeCANIL').value = codeCANIL;
        }
    }

    // Événements des sélects
    regionSelect.addEventListener('change', function() {
        updateDepartements();
        generateCANILCode();
    });

    departementSelect.addEventListener('change', function() {
        updateCommunes();
        generateCANILCode();
    });

    communeSelect.addEventListener('change', function() {
        generateCANILCode();
    });

    // Fonctionnalité de copie du code CANIL
    if (copyCodeBtn) {
        copyCodeBtn.addEventListener('click', function() {
            const codeInput = document.getElementById('codeCANIL');
            const code = codeInput.value;

            if (code) {
                // Copier dans le presse-papiers
                navigator.clipboard.writeText(code).then(function() {
                    // Feedback visuel
                    const originalIcon = copyCodeBtn.innerHTML;
                    copyCodeBtn.innerHTML = '<i class="fas fa-check" style="color: #84fab0;"></i>';
                    copyCodeBtn.style.backgroundColor = 'rgba(132, 250, 176, 0.2)';
                    
                    setTimeout(function() {
                        copyCodeBtn.innerHTML = originalIcon;
                        copyCodeBtn.style.backgroundColor = '';
                    }, 2000);
                });
            }
        });
    }

    // Toggle mot de passe
    if (togglePasswordBtn) {
        togglePasswordBtn.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Changer l'icône
            const icon = togglePasswordBtn.querySelector('i');
            if (type === 'password') {
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        });
    }

    // Validation du formulaire
    const form = document.getElementById('centreLoginForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validation simple
            if (!regionSelect.value) {
                alert('Veuillez sélectionner une région');
                return;
            }
            if (!departementSelect.value) {
                alert('Veuillez sélectionner un département');
                return;
            }
            if (!communeSelect.value) {
                alert('Veuillez sélectionner une commune');
                return;
            }
            if (!document.getElementById('nomCentre').value) {
                alert('Veuillez entrer le nom du centre');
                return;
            }
            if (!document.getElementById('emailCentre').value) {
                alert('Veuillez entrer l\'email de contact');
                return;
            }
            if (!document.getElementById('telephoneCentre').value) {
                alert('Veuillez entrer le téléphone de contact');
                return;
            }
            if (!document.getElementById('loginPassword').value) {
                alert('Veuillez entrer votre mot de passe');
                return;
            }
            if (!document.getElementById('acceptTerms').checked) {
                alert('Vous devez accepter les conditions d\'utilisation');
                return;
            }

            // Si validation réussie, envoyer le formulaire
            // Décommenter la ligne suivante une fois ton backend prêt :
            // this.submit();
            
            console.log('Formulaire valide, prêt à être soumis');
        });
    }
});

// Structure des régions (cette partie doit être dans le HTML avant ce script)
// Voir le HTML précédent pour la variable cameroonData