import './bootstrap';

import.meta.glob([
    '../assets/images/**',
    '../assets/fonts/**',
]);

// Logic for toggle password visibility
document.addEventListener('DOMContentLoaded', () => {
    const passwordInput = document.getElementById('password');
    const togglePasswordOnButton = document.getElementById('toggle_password_on');
    const togglePasswordOffButton = document.getElementById('toggle_password_off');

    togglePasswordOnButton.style.visibility = 'hidden';

    const handleClick = () => {
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            togglePasswordOnButton.style.visibility = 'visible';
            togglePasswordOffButton.style.visibility = 'hidden';
        } else {
            passwordInput.type = 'password';
            togglePasswordOnButton.style.visibility = 'hidden';
            togglePasswordOffButton.style.visibility = 'visible';
        }
    }

    togglePasswordOnButton.addEventListener('click', handleClick);
    togglePasswordOffButton.addEventListener('click', handleClick);
});