const emailInput = document.querySelector('#email');
const passwordInput = document.querySelector('#password');
const passwordToggle = document.querySelector('[data-password-toggle]');

const setPasswordVisibility = (isVisible) => {
    if (!(passwordInput instanceof HTMLInputElement) || !(passwordToggle instanceof HTMLButtonElement)) {
        return;
    }

    passwordInput.type = isVisible ? 'text' : 'password';
    passwordToggle.setAttribute('aria-label', isVisible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    passwordToggle.setAttribute('aria-pressed', String(isVisible));
    passwordToggle.querySelector('[data-password-visible]')?.classList.toggle('hidden', isVisible);
    passwordToggle.querySelector('[data-password-hidden]')?.classList.toggle('hidden', !isVisible);
};

if (passwordToggle instanceof HTMLButtonElement && passwordInput instanceof HTMLInputElement) {
    passwordToggle.addEventListener('click', () => {
        setPasswordVisibility(passwordInput.type === 'password');
    });
}

document.querySelectorAll('[data-login-email]').forEach((button) => {
    button.addEventListener('click', () => {
        if (!(emailInput instanceof HTMLInputElement) || !(passwordInput instanceof HTMLInputElement)) {
            return;
        }

        emailInput.value = button.getAttribute('data-login-email') ?? '';
        passwordInput.value = 'password';
        setPasswordVisibility(false);
    });
});
