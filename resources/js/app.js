import './bootstrap';

import.meta.glob([
    '../assets/images/**',
    '../assets/fonts/**',
]);

// Logic for toggle password visibility
document.addEventListener('DOMContentLoaded', () => {
    const passwordInput = document.getElementById('password');
    const togglePasswordButton = document.getElementById('toggle_password');

    togglePasswordButton.addEventListener('click', () => {
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            togglePasswordButton.src = 'images/eye-off.png';
        } else {
            passwordInput.type = 'password';
            togglePasswordButton.src = 'images/eye-on.png';
        }
    });
});