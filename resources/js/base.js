/**
 * Base JS – chargé sur toutes les pages citoyen
 * - Thème dark/light (via localStorage)
 * - Helpers UI (spinner)
 */

function applyTheme(theme) {
  const root = document.documentElement;
  if (theme === 'dark') {
    root.classList.add('dark');
    root.classList.remove('light');
  } else {
    root.classList.remove('dark');
    root.classList.add('light');
  }
}

document.addEventListener('DOMContentLoaded', () => {
  // Theme: default light
  const saved = localStorage.getItem('monacte_theme') || 'light';
  applyTheme(saved);

  // Optional: any element with data-toggle-theme toggles the theme
  document.querySelectorAll('[data-toggle-theme]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const current = (localStorage.getItem('monacte_theme') || 'light');
      const next = current === 'dark' ? 'light' : 'dark';
      localStorage.setItem('monacte_theme', next);
      applyTheme(next);
    });
  });
});

// Global helpers (simple)
window.MonActeUI = {
  showSpinner(id = 'loadingSpinner') {
    const el = document.getElementById(id);
    if (el) el.classList.remove('hidden');
  },
  hideSpinner(id = 'loadingSpinner') {
    const el = document.getElementById(id);
    if (el) el.classList.add('hidden');
  }
};
