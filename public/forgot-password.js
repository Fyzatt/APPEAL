const form = document.getElementById('forgotForm');
const emailInput = document.getElementById('email');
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
    const email = emailInput.value.trim();
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!regex.test(email)) {
        e.preventDefault();
        showToast('Format email tidak valid', 'error');
        emailInput.focus();
    }
});