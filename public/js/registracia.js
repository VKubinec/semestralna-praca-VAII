document.addEventListener('DOMContentLoaded', () => {
    const password = document.getElementById('register-heslo');
    const confirmation = document.getElementById('register-heslo-potvrdenie');
    if (!password || !confirmation) return;
    const validate = () => {
        password.setCustomValidity(new TextEncoder().encode(password.value).length > 72
            ? 'Heslo môže mať najviac 72 bajtov.' : '');
        confirmation.setCustomValidity(password.value !== confirmation.value
            ? 'Heslá sa nezhodujú.' : '');
    };
    password.addEventListener('input', validate);
    confirmation.addEventListener('input', validate);
});
