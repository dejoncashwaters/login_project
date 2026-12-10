// script.js - lets the user show or hide the password they are typing.
const passwordInput = document.getElementById('password');
const showPassword = document.getElementById('show-password');

showPassword.addEventListener('change', function () {
    passwordInput.type = showPassword.checked ? 'text' : 'password';
});
