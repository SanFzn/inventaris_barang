document.addEventListener('DOMContentLoaded', () => {
    const passwordInput = document.getElementById('password');
    const togglePasswordButton = document.getElementById('togglePassword');
    const toggleIcon = document.getElementById('toggleIcon');

    if (passwordInput && togglePasswordButton) {
        togglePasswordButton.addEventListener('click', () => {
            const isPasswordVisible = passwordInput.type === 'text';
            passwordInput.type = isPasswordVisible ? 'password' : 'text';
            togglePasswordButton.setAttribute('aria-pressed', String(!isPasswordVisible));
            togglePasswordButton.setAttribute(
                'aria-label',
                isPasswordVisible ? 'Tampilkan password' : 'Sembunyikan password'
            );
            if (toggleIcon) {
                toggleIcon.className = isPasswordVisible ? 'bi bi-eye' : 'bi bi-eye-slash';
            }
        });
    }

    const logoutToast = document.querySelector('.logout-toast');
    if (logoutToast) {
        setTimeout(() => {
            logoutToast.classList.remove('show');
            setTimeout(() => {
                if (logoutToast.parentNode) logoutToast.parentNode.removeChild(logoutToast);
            }, 300);
        }, 3500);
    }
});
