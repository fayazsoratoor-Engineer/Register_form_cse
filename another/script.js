const form = document.getElementById('registration-form');
const password = document.getElementById('password');
const confirmPassword = document.getElementById('confirm_password');

function validatePasswordConfirmation() {
    if (confirmPassword.value !== password.value) {
        confirmPassword.setCustomValidity('Passwords do not match.');
    } else {
        confirmPassword.setCustomValidity('');
    }
}

password.addEventListener('input', validatePasswordConfirmation);
confirmPassword.addEventListener('input', validatePasswordConfirmation);

form.addEventListener('submit', (event) => {
    validatePasswordConfirmation();
    if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
    }
    form.classList.add('was-validated');
});

form.addEventListener('reset', () => {
    form.classList.remove('was-validated');
    confirmPassword.setCustomValidity('');
});
