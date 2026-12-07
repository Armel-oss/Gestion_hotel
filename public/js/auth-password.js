document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.passwordToggle);

        if (!input) return;

        const showPassword = input.type === 'password';
        input.type = showPassword ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(showPassword));
        button.setAttribute(
            'aria-label',
            showPassword ? 'Masquer le mot de passe' : 'Afficher le mot de passe'
        );
        button.title = showPassword
            ? 'Masquer le mot de passe'
            : 'Afficher le mot de passe';

        button.querySelector('[data-eye-open]').hidden = showPassword;
        button.querySelector('[data-eye-closed]').hidden = !showPassword;
    });
});

// Ce gestionnaire est indépendant du clic sur l'œil.
const loginForm = document.querySelector('#login-form');

if (loginForm) {
    loginForm.addEventListener('submit', (event) => {
        event.preventDefault();

        if (loginForm.dataset.submitting === 'true') return;
        loginForm.dataset.submitting = 'true';

        const submitButton = document.querySelector('#login-submit');
        const label = document.querySelector('#login-submit-label');
        const spinner = document.querySelector('#login-spinner');
        const status = document.querySelector('#login-status');

        submitButton.disabled = true;
        submitButton.setAttribute('aria-busy', 'true');
        label.textContent = 'Connexion en cours…';
        spinner.hidden = false;
        status.textContent = 'Connexion en cours, veuillez patienter.';

        setTimeout(() => {
            HTMLFormElement.prototype.submit.call(loginForm);
        }, 600);
    });
}