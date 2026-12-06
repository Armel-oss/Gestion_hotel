document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const inputId = button.dataset.passwordToggle;
        const input = document.getElementById(inputId);
        if (!input) {
            return;
        }
        const showPassword = input.type === 'password';
        input.type = showPassword ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(showPassword));
        button.setAttribute(
            'aria-label',
            showPassword ? 'Masquer le mot de passe' : 'Afficher le mot de passe'
        );
        button.title = showPassword ? 'Masquer le mot de passe' : 'Afficher le mot de passe';
        button.querySelector('[data-eye-open]').hidden = showPassword;
        button.querySelector('[data-eye-closed]').hidden = !showPassword;
    });
});
