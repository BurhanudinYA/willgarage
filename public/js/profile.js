document.addEventListener('DOMContentLoaded', () => {
    // Auto-hide alert sukses setelah 4 detik
    const successAlert = document.querySelector('[data-profile-alert]');
    if (successAlert) {
        setTimeout(() => {
            successAlert.classList.add('fade');
            setTimeout(() => successAlert.remove(), 300);
        }, 4000);
    }

    // Cegah double submit pada form edit profil
    const editForm = document.querySelector('[data-profile-form]');
    if (editForm) {
        editForm.addEventListener('submit', () => {
            const submitBtn = editForm.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Menyimpan...';
            }
        });
    }
});