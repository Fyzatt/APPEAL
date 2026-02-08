const form = document.getElementById('resetForm');
const password = document.getElementById('password');
const confirm = document.getElementById('confirm');
const toast = document.getElementById('toast');

function showToast(message, type = 'success') {
    toast.textContent = message;
    toast.className = `toast ${type}`;
    void toast.offsetWidth;
    toast.classList.add('show');

    setTimeout(() => {
        toast.classList.remove('show');
    }, 3000);
}

form.addEventListener('submit', function (e) {
    if (password.value.length < 6) {
        e.preventDefault();
        showToast('Password minimal 6 karakter', 'error');
        return;
    }

    if (password.value !== confirm.value) {
        e.preventDefault();
        showToast('Konfirmasi password tidak cocok', 'error');
    }
});
