/**
 * demande-acte.js
 * Interactions spécifiques pour le formulaire d'acte de naissance
 * Importe les fonctions de base de demande-duplicata.js
 */

document.addEventListener('DOMContentLoaded', function() {
  // All base interactions are handled by demande-duplicata.js
  // This file can be used for acte-specific logic if needed

  // ============================================
  // REQUIRED DOCUMENTS UPDATER
  // ============================================

  const maritalStatusRadios = document.querySelectorAll('input[name="marital_status"]');
  const requiredDocumentsDiv = document.getElementById('requiredDocuments');

  const documentSets = {
    marie: [
      'Photocopie certifiée de la CNI du père',
      'Photocopie certifiée de la CNI de la mère',
      'Certificat de mariage des parents',
    ],
    celibataire: [
      'Reconnaissance de paternité scannée',
      'Photocopie certifiée de la CNI du père',
      'Photocopie certifiée de la CNI de la mère',
      'Photocopie certifiée et signée de deux témoins',
    ],
  };

  function updateRequiredDocuments() {
    const checkedStatus = document.querySelector('input[name="marital_status"]:checked');
    const status = checkedStatus ? checkedStatus.value : 'marie';

    if (requiredDocumentsDiv) {
      const docs = documentSets[status] || documentSets.marie;
      requiredDocumentsDiv.innerHTML = `
        <p class="font-bold mb-3">Pièces requises :</p>
        <ul class="list-disc pl-6 space-y-2">
          ${docs.map(doc => `<li>${doc}</li>`).join('')}
        </ul>
      `;
    }
  }

  if (maritalStatusRadios.length > 0) {
    maritalStatusRadios.forEach(radio => {
      radio.addEventListener('change', updateRequiredDocuments);
    });
    // Initial update
    updateRequiredDocuments();
  }

  // ============================================
  // TRACKING NUMBER AUTO-POPULATION (if available)
  // ============================================

  const trackingNumberInput = document.getElementById('trackingNumber');
  if (trackingNumberInput && !trackingNumberInput.value) {
    // Could populate with data attribute if provided by backend
    const data = trackingNumberInput.dataset.prefill;
    if (data) {
      trackingNumberInput.value = data;
    }
  }

  // ============================================
  // AGE-BASED DELAY WARNING (already in duplicata.js but adding here for emphasis)
  // ============================================

  const childBirthDateInput = document.getElementById('childBirthDate');
  const delayAlert = document.getElementById('delayAlert');
  const delayMessage = document.getElementById('delayMessage');

  if (childBirthDateInput && delayAlert) {
    const showDelayAlert = () => {
      const birthDate = new Date(childBirthDateInput.value);
      const today = new Date();
      const ageInDays = Math.floor((today - birthDate) / (1000 * 60 * 60 * 24));

      delayAlert.style.display = 'none';

      if (ageInDays < 365) {
        delayAlert.style.display = 'block';
        delayMessage.textContent = 'Acte récent : délai standard de 5 jours ouvrables.';
      } else if (ageInDays < 30 * 365) {
        delayAlert.style.display = 'block';
        delayMessage.textContent = 'Acte courant : traitement en 3 à 5 jours ouvrables.';
      } else if (ageInDays >= 30 * 365) {
        delayAlert.style.display = 'block';
        delayMessage.textContent = 'Acte ancien : traitement en 7 à 10 jours ouvrables selon la disponibilité des registres.';
      }
    };

    childBirthDateInput.addEventListener('change', showDelayAlert);

    // Trigger on page load
    if (childBirthDateInput.value) {
      showDelayAlert();
    }
  }

  // ============================================
  // FORM VALIDATION (Optional client-side pre-check)
  // ============================================

  const birthRequestForm = document.getElementById('birthRequestForm');
  if (birthRequestForm) {
    birthRequestForm.addEventListener('submit', function(e) {
      // Validate that at least child info and one parent is filled
      const childLastName = document.querySelector('input[name="child_last_name"]');
      const childFirstName = document.querySelector('input[name="child_first_name"]');
      const motherLastName = document.querySelector('input[name="mother_last_name"]');

      if (!childLastName?.value || !childFirstName?.value || !motherLastName?.value) {
        // Let server-side validation handle it; just show visual feedback
        document.querySelectorAll('.required').forEach(field => {
          if (!field.value) {
            field.style.borderColor = '#ef4444';
            field.style.boxShadow = '0 0 0 4px rgba(239, 68, 68, 0.1)';
          }
        });
      }
    });
  }

  // ============================================
  // PRINT-FRIENDLY SECTIONS (if print button added later)
  // ============================================

  // Placeholder for print functionality

});
