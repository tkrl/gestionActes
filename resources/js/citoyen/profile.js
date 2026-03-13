/**
 * Profile Page JavaScript
 * Handles avatar preview and form interactions
 */

(function() {
  'use strict';

  /**
   * Preview Avatar Image
   * Displays selected image before upload
   */
  window.previewAvatar = function(input) {
    if (input.files && input.files[0]) {
      const reader = new FileReader();
      const preview = document.getElementById('avatarPreview');

      reader.onload = function(e) {
        const img = document.createElement('img');
        img.src = e.target.result;
        img.alt = 'Avatar Preview';

        // Clear existing content and add new image
        preview.innerHTML = '';
        preview.appendChild(img);

        // Add animation
        preview.style.animation = 'none';
        setTimeout(() => {
          preview.style.animation = 'slideInUp 0.3s ease-out';
        }, 10);
      };

      reader.readAsDataURL(input.files[0]);

      // Validate file size (max 2MB)
      const fileSize = input.files[0].size / 1024 / 1024;
      if (fileSize > 2) {
        alert('Le fichier est trop volumineux. Taille maximale : 2MB.');
        input.value = '';
        resetAvatarPreview();
      }
    }
  };

  /**
   * Reset Avatar Preview to Initial State
   */
  function resetAvatarPreview() {
    const preview = document.getElementById('avatarPreview');
    if (preview.querySelector('img')) {
      preview.innerHTML = preview.textContent;
    }
  }

  /**
   * Form Submission Handler
   * Add loading spinner on submit
   */
  document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form[action*="profile.update"]');

    if (form) {
      form.addEventListener('submit', function() {
        // Show loading spinner
        const spinner = document.getElementById('loadingSpinner');
        if (spinner) {
          spinner.classList.remove('hidden');
        }
      });
    }

    // Add smooth transition for input focus states
    const inputs = document.querySelectorAll('input[type="text"], input[type="email"], input[type="password"]');
    inputs.forEach(input => {
      input.addEventListener('focus', function() {
        this.parentElement.classList.add('focused');
      });

      input.addEventListener('blur', function() {
        this.parentElement.classList.remove('focused');
      });
    });

    // Avatar input change handler
    const avatarInput = document.getElementById('avatarInput');
    if (avatarInput) {
      avatarInput.addEventListener('change', function() {
        previewAvatar(this);
      });
    }

    // Form validation before submit
    if (form) {
      form.addEventListener('submit', function(e) {
        const password = form.querySelector('input[name="password"]');
        const passwordConfirm = form.querySelector('input[name="password_confirmation"]');

        if (password.value !== passwordConfirm.value) {
          e.preventDefault();
          alert('Les mots de passe ne correspondent pas.');
          return false;
        }

        if (password.value && password.value.length < 8) {
          e.preventDefault();
          alert('Le mot de passe doit contenir au moins 8 caractères.');
          return false;
        }
      });
    }
  });

  /**
   * Keyboard Accessibility
   * Allow Enter key to submit form
   */
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Enter' && e.ctrlKey) {
      const form = document.querySelector('form[action*="profile.update"]');
      if (form) {
        form.submit();
      }
    }
  });

  /**
   * Tab Navigation Highlight
   * Highlight focused field
   */
  document.addEventListener('focus', function(e) {
    if (e.target.matches('input[type="text"], input[type="email"], input[type="password"]')) {
      e.target.classList.add('focused');
    }
  }, true);

  document.addEventListener('blur', function(e) {
    if (e.target.matches('input[type="text"], input[type="email"], input[type="password"]')) {
      e.target.classList.remove('focused');
    }
  }, true);

})();

// Add slideInUp animation definition if not already in base CSS
const style = document.createElement('style');
style.innerHTML = `
  @keyframes slideInUp {
    from {
      opacity: 0;
      transform: translateY(20px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .btn-active-scale:active {
    transform: scale(0.98);
  }

  .btn-active-scale {
    transition: transform 0.2s ease;
  }
`;
document.head.appendChild(style);
