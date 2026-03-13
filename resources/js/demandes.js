/**
 * JS – Mes demandes (suivi)
 * - Filtres (chips) : navigation via query params
 */
document.addEventListener('DOMContentLoaded', () => {
  const searchInput = document.getElementById('demandeSearchInput');
  const searchForm = document.getElementById('demandeSearchForm');

  if (searchInput && searchForm) {
    searchInput.addEventListener('keydown', (e) => {
      if (e.key === 'Enter') {
        e.preventDefault();
        searchForm.submit();
      }
    });
  }

  document.querySelectorAll('[data-status-chip]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const url = btn.getAttribute('data-url');
      if (url) window.location.href = url;
    });
  });
});
