/**
 * JS – Dashboard citoyen
 * - Ouvre la modal "Effectuer une demande"
 * - Rend les cartes "actions rapides" cliquables
 */
document.addEventListener('DOMContentLoaded', () => {
  const modalEl = document.getElementById('requestTypeModal');
  const openBtn = document.getElementById('openRequestTypeModal');

  let modal = null;
  if (modalEl && window.bootstrap) {
    modal = new window.bootstrap.Modal(modalEl);
  }

  if (openBtn && modal) {
    openBtn.addEventListener('click', (e) => {
      e.preventDefault();
      modal.show();
    });
  }

  // Cartes action rapides
  document.querySelectorAll('[data-open-request-modal="1"]').forEach((card) => {
    card.addEventListener('click', () => {
      if (modal) modal.show();
      else {
        // fallback: redirect vers page de choix si modal indisponible
        const fallback = card.getAttribute('data-fallback-url');
        if (fallback) window.location.href = fallback;
      }
    });
  });
});
