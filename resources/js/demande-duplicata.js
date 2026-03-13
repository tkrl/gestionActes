/**
 * JS – Formulaire Demande de Duplicata
 * - Gestion zone de téléversement (nom fichier)
 * - Validation fichier (PDF/JPG/PNG <= 5MB)
 * - Spinner
 */
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('duplicataRequestForm');
  if (!form) return;

  const fileInput = document.getElementById('justificatifFile');
  const fileNameEl = document.getElementById('justificatifFileName');
  const spinner = document.getElementById('loadingSpinner');

  const MAX_SIZE = 5 * 1024 * 1024;
  const ALLOWED = ['application/pdf', 'image/jpeg', 'image/png'];

  function showSpinner(show) {
    if (!spinner) return;
    if (show) spinner.classList.remove('hidden');
    else spinner.classList.add('hidden');
  }

  if (fileInput) {
    fileInput.addEventListener('change', () => {
      const file = fileInput.files?.[0];
      if (fileNameEl) fileNameEl.textContent = file ? file.name : 'Aucun fichier sélectionné';
    });
  }

  form.addEventListener('submit', (e) => {
    const file = fileInput?.files?.[0];
    if (!file) {
      alert("Veuillez joindre un justificatif (pièce d'identité ou certificat de perte).");
      e.preventDefault();
      return;
    }
    const typeOk = ALLOWED.includes(file.type) || file.name.toLowerCase().endsWith('.pdf') || file.name.toLowerCase().endsWith('.jpg') || file.name.toLowerCase().endsWith('.jpeg') || file.name.toLowerCase().endsWith('.png');
    if (!typeOk) {
      alert("Format non supporté. Autorisé: PDF, JPG, PNG.");
      e.preventDefault();
      return;
    }
    if (file.size > MAX_SIZE) {
      alert("Le fichier dépasse 5MB. Veuillez le compresser.");
      e.preventDefault();
      return;
    }

    showSpinner(true);
  });
});
