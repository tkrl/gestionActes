// Centre Santé Register JS
// Emplacement: resources/js/centre-sante-register.js

document.addEventListener('DOMContentLoaded', function () {
    // Toggle password visibility
    const toggleBtn = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    if (toggleBtn && passwordInput) {
        toggleBtn.addEventListener('click', function () {
            const type = passwordInput.type === 'password' ? 'text' : 'password';
            passwordInput.type = type;
            this.querySelector('i').classList.toggle('bi-eye');
            this.querySelector('i').classList.toggle('bi-eye-slash');
        });
    }

    // Form validation
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function (e) {
            const password = this.querySelector('[name="password"]').value;
            const confirm = this.querySelector('[name="password_confirmation"]').value;
            const email = this.querySelector('[name="email"]').value;

            if (password.length < 8) {
                e.preventDefault();
                showToast('Le mot de passe doit contenir au moins 8 caractères.', 'danger');
                return false;
            }

            if (password !== confirm) {
                e.preventDefault();
                showToast('Les mots de passe ne correspondent pas.', 'danger');
                return false;
            }

            if (!validateEmail(email)) {
                e.preventDefault();
                showToast('Veuillez entrer une adresse email valide.', 'danger');
                return false;
            }
        });
    }

    function validateEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    function showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `alert alert-${type} position-fixed top-0 end-0 m-3 shadow`;
        toast.style.zIndex = '9999';
        toast.textContent = message;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 4000);
    }
});
