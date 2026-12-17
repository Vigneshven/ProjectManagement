const passwordInput = document.getElementById('password');
const toggleBtn = document.getElementById('toggle-password');
const iconEye = document.getElementById('icon-eye');
const iconEyeSlash = document.getElementById('icon-eye-slash');

toggleBtn.addEventListener('click', function () {
    const isPassword = passwordInput.type === 'password';
        
    passwordInput.type = isPassword ? 'text' : 'password';

    iconEye.classList.toggle('hidden');
    iconEyeSlash.classList.toggle('hidden');
});

// confirm password
const confirmPasswordInput = document.getElementById('password_confirmation');
const toggleConfirmBtn = document.getElementById('toggle-confirm-password');
const confirmIconEye = document.getElementById('confirm-icon-eye');
const confirmIconEyeSlash = document.getElementById('confirm-icon-eye-slash');

toggleConfirmBtn.addEventListener('click', function () {
    const isPassword = confirmPasswordInput.type === 'password';
    confirmPasswordInput.type = isPassword ? 'text' : 'password';

    confirmIconEye.classList.toggle('hidden');
    confirmIconEyeSlash.classList.toggle('hidden');
});
