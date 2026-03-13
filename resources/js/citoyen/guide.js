/**
 * guide.js
 * Interactions pour la page de fiche judiciaire
 */

document.addEventListener('DOMContentLoaded', function() {
  // ============================================
  // PDF DOWNLOAD HANDLER
  // ============================================

  const downloadLinks = document.querySelectorAll('a[href*="judiciaire.pdf"]');
  const spinner = document.getElementById('loadingSpinner');

  downloadLinks.forEach(link => {
    link.addEventListener('click', function(e) {
      // Show spinner when PDF is being downloaded
      if (spinner) {
        spinner.classList.remove('hidden');

        // Hide spinner after 3 seconds (download usually completes)
        setTimeout(() => {
          spinner.classList.add('hidden');
        }, 3000);
      }

      // Allow default behavior (download continues)
    });
  });

  // ============================================
  // STEP BOX ANIMATIONS
  // ============================================

  const stepBoxes = document.querySelectorAll('.p-5.rounded-2xl');
  stepBoxes.forEach((box, index) => {
    box.style.animation = `slideInUp 0.3s ease ${index * 0.1}s backwards`;
  });

  // ============================================
  // NUMBERED STEPS DISPLAY
  // ============================================

  stepBoxes.forEach((box, index) => {
    const title = box.querySelector('.font-black');
    if (title) {
      const stepNum = index + 1;
      title.setAttribute('data-step', stepNum);
      title.insertAdjacentHTML('afterbegin', `<span style="display: inline-block; min-width: 2rem; padding: 0.25rem 0.5rem; background: #2563eb; color: white; border-radius: 0.5rem; font-size: 0.875rem; text-align: center; margin-right: 0.5rem;">${stepNum}</span>`);
    }
  });

  // ============================================
  // SMOOTH SCROLL
  // ============================================

  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      const href = this.getAttribute('href');
      if (href === '#') return;

      const target = document.querySelector(href);
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth' });
      }
    });
  });

  // ============================================
  // KEYBOARD ACCESSIBILITY
  // ============================================

  document.querySelectorAll('a, button').forEach(element => {
    element.addEventListener('keydown', function(e) {
      if (e.key === 'Enter' && this.tagName === 'A') {
        this.click();
      }
    });
  });

  // ============================================
  // PRINT FUNCTIONALITY
  // ============================================

  const printButton = document.querySelector('a[href*="judiciaire.pdf"]');
  if (printButton) {
    // Add keyboard shortcut for print (Ctrl+P)
    document.addEventListener('keydown', function(e) {
      if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
        e.preventDefault();
        // Could trigger PDF download instead
        printButton.click();
      }
    });
  }

  // ============================================
  // ADD ANIMATION KEYFRAMES
  // ============================================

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

    .btn-active-scale {
      transition: transform 0.12s ease, box-shadow 0.12s ease;
    }

    .btn-active-scale:active {
      transform: translateY(1px) scale(0.99);
    }
  `;
  document.head.appendChild(style);

  // ============================================
  // HOVER EFFECTS FOR STEP BOXES
  // ============================================

  const boxes = document.querySelectorAll('.p-5.rounded-2xl.border');
  boxes.forEach(box => {
    box.addEventListener('mouseenter', function() {
      this.style.boxShadow = '0 8px 16px rgba(37, 99, 235, 0.15)';
    });

    box.addEventListener('mouseleave', function() {
      this.style.boxShadow = '0 0 0 rgba(37, 99, 235, 0)';
    });
  });

  // ============================================
  // TRACK PDF DOWNLOADS
  // ============================================

  if (typeof gtag !== 'undefined') {
    downloadLinks.forEach(link => {
      link.addEventListener('click', function() {
        gtag('event', 'file_download', {
          file_name: 'judiciaire.pdf',
          file_format: 'pdf'
        });
      });
    });
  }
});
