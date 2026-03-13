/**
 * demandes.js
 * Interactions pour la page de liste des demandes
 */

document.addEventListener('DOMContentLoaded', function() {
  // ============================================
  // SEARCH FORM
  // ============================================

  const searchForms = document.querySelectorAll('form[action*="citoyen.demandes.index"]');
  const spinner = document.getElementById('loadingSpinner');

  searchForms.forEach(form => {
    form.addEventListener('submit', function() {
      if (spinner) {
        spinner.classList.remove('hidden');
      }
    });
  });

  // ============================================
  // SMOOTH ANIMATIONS ON PAGE LOAD
  // ============================================

  const demandCards = document.querySelectorAll('.bg-white.dark\\:bg-card-dark.border.border-border-light.rounded-2xl');
  demandCards.forEach((card, index) => {
    card.style.animation = `slideInUp 0.3s ease ${index * 0.05}s backwards`;
  });

  // ============================================
  // STATUS BADGE INTERACTIONS
  // ============================================

  const statusBadges = document.querySelectorAll('.px-3.py-1.rounded-full.text-xs.font-bold');
  statusBadges.forEach(badge => {
    badge.style.cursor = 'default';
    badge.title = 'Statut: ' + badge.textContent.trim();
  });

  // ============================================
  // BUTTON INTERACTIONS (hover effects handled by CSS)
  // ============================================

  const buttons = document.querySelectorAll('.btn-flex');
  buttons.forEach(btn => {
    btn.addEventListener('click', function(e) {
      // Add ripple effect
      const ripple = document.createElement('span');
      ripple.classList.add('ripple');
      setTimeout(() => ripple.remove(), 600);
    });
  });

  // ============================================
  // STAT CARDS - Show/hide tooltips
  // ============================================

  const statCards = document.querySelectorAll('.p-3.rounded-lg');
  statCards.forEach(card => {
    const label = card.querySelector('.text-xs')?.textContent;
    const count = card.querySelector('.font-black')?.textContent;

    if (label) {
      card.title = `${label}: ${count}`;
    }
  });

  // ============================================
  // SIDEBAR STICKY POSITION ADJUSTMENT
  // ============================================

  const sidebar = document.querySelector('aside.lg\\:col-span-1');
  if (sidebar) {
    const handleStickyPosition = () => {
      const stickyElement = sidebar.querySelector('.sticky.top-24');
      if (window.innerWidth >= 1024) {
        // On larger screens, ensure sticky behavior
        if (stickyElement) {
          const rect = stickyElement.getBoundingClientRect();
          if (rect.top < 96) {
            sidebar.style.position = 'sticky';
            sidebar.style.top = '5rem';
          }
        }
      }
    };

    window.addEventListener('scroll', handleStickyPosition);
    window.addEventListener('resize', handleStickyPosition);
  }

  // ============================================
  // KEYBOARD NAVIGATION
  // ============================================

  document.querySelectorAll('.btn-flex, a[href], button').forEach(element => {
    element.addEventListener('keydown', function(e) {
      if (e.key === 'Enter' && this.tagName !== 'A') {
        e.preventDefault();
        this.click();
      }
    });
  });

  // ============================================
  // EMPTY STATE ANIMATION
  // ============================================

  const emptyIllustration = document.querySelector('.empty-illustration');
  if (emptyIllustration) {
    emptyIllustration.style.animation = 'slideInUp 0.5s ease';
  }

  // ============================================
  // QUICK FILTER ACTIVE STATE
  // ============================================

  const filterLinks = document.querySelectorAll('.flex.flex-col.gap-2.mt-3 a');
  const currentUrl = window.location.href;

  filterLinks.forEach(link => {
    if (link.href === currentUrl) {
      link.classList.add('bg-primary', 'text-white');
      link.classList.remove('bg-transparent');
    }
  });

  // ============================================
  // SEARCH INPUT FOCUS ENHANCEMENT
  // ============================================

  const searchInputs = document.querySelectorAll('input[placeholder*="Référence"], input[placeholder*="suivi"]');
  searchInputs.forEach(input => {
    input.addEventListener('focus', function() {
      this.parentElement.style.boxShadow = '0 0 0 1px var(--primary)';
    });
    input.addEventListener('blur', function() {
      this.parentElement.style.boxShadow = 'none';
    });
  });

  // ============================================
  // LAZY LOAD IMAGES (if future enhancement)
  // ============================================

  const images = document.querySelectorAll('img[data-src]');
  const imageObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const img = entry.target;
        img.src = img.dataset.src;
        img.removeAttribute('data-src');
        observer.unobserve(img);
      }
    });
  });
  images.forEach(img => imageObserver.observe(img));
});

// Add animation keyframes dynamically if not in CSS
const style = document.createElement('style');
style.textContent = `
  @keyframes slideInUp {
    from {
      opacity: 0;
      transform: translateY(10px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @keyframes slideDown {
    from {
      opacity: 0;
      transform: translateY(-10px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
`;
document.head.appendChild(style);
