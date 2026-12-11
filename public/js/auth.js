document.addEventListener('DOMContentLoaded', function () {
    const toggleButton = document.querySelectorAll('.wg-password-toggle');

    toggleButton.forEach(function (button) {
        button.addEventListener('click', function () {
            const wrapper = button.closest('.wg-password-wrapper');
            if (!wrapper) return;

            const input = wrapper.querySelector('input');
            const icons = button.querySelectorAll('svg');
            if (!input) return;

            const isPassword = input.getAttribute('type') === 'password';
            input.setAttribute('type', isPassword ? 'text' : 'password');

            if (icons.length >= 2) {
                icons[0].classList.toggle('d-none', isPassword);
                icons[1].classList.toggle ('d-none', !isPassword);
            }
        });
    });

    const authForm = document.querySelector('.wg-auth-card form');
    if (authForm) {
        const requiredInputs = Array.from(authForm.querySelectorAll('input[required]'));
        const submitBtn = authForm.querySelector('.wg-auth-submit');

        if (requiredInputs.length > 0 && submitBtn) {
            const validateAuthForm = function() {
                const allFilled = requiredInputs.every(function (input) {
                    return input.value.trim() !== '';
                });
                submitBtn.disabled = !allFilled;
            };

            requiredInputs.forEach(function (input) {
                input.addEventListener('input', validateAuthForm);
                input.addEventListener('change', validateAuthForm);
            });
            validateAuthForm();
        }

        authForm.addEventListener('submit', function() {
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML =
                    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>' +
                        '<span>Memproses...</span>';
            }
        });
    }
});
