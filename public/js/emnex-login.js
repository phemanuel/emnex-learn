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

