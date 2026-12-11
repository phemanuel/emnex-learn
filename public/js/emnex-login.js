'use strict';
const passwordToggle = document.querySelector('.password-toggle');
const passwordInput = document.getElementById('password');
if (passwordToggle && passwordInput) {
    passwordToggle.hidden = false;
    passwordToggle.addEventListener('click', () => {
        const visible = passwordInput.type === 'password';
        passwordInput.type = visible ? 'text' : 'password';
        passwordToggle.textContent = visible ? 'Hide' : 'Show';
        passwordToggle.setAttribute('aria-pressed', String(visible));
    });
}


const loginForm = document.querySelector('form[data-student-login]');
if (loginForm) {
    const button = loginForm.querySelector('.login-submit');
    const text = button.querySelector('.ev-login-submit-text');
    const spinner = button.querySelector('.ev-login-spinner');
    const original = text.textContent;
    let submitting = false;
    loginForm.addEventListener('submit', event => {
        if (submitting) { event.preventDefault(); return; }
        submitting = true;
        button.disabled = true;
        button.setAttribute('aria-busy', 'true');
        spinner.hidden = false;
        text.textContent = 'Signing in…';
    });
    window.addEventListener('pageshow', () => {
        submitting = false;
        button.disabled = false;
        button.removeAttribute('aria-busy');
        spinner.hidden = true;
        text.textContent = original;
    });
}
