// Get form elements
const loginForm = document.getElementById('loginForm');
const usernameInput = document.getElementById('username');
const passwordInput = document.getElementById('password');
const rememberCheckbox = document.getElementById('remember');
const toastElement = document.getElementById('toast');

// Show toast notification
function showToast(message, type = 'success') {
    toastElement.textContent = message;
    toastElement.className = `toast ${type}`;
    
    // Force reflow to restart animation
    void toastElement.offsetWidth;
    
    toastElement.classList.add('show');
    
    setTimeout(() => {
        toastElement.classList.remove('show');
    }, 3000);
}

// Handle form submission
loginForm.addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Get form values
    const username = usernameInput.value.trim();
    const password = passwordInput.value;
    
    // Validate inputs
    if (!username) {
        showToast('Username harus diisi', 'error');
        usernameInput.focus();
        return;
    }
    
    if (password.length < 1) {
        showToast('Password harus diisi', 'error');
        passwordInput.focus();
        return;
    }
    
    // Jika semua validasi lokal pass, submit form ke backend
    // Disable button saat submit untuk mencegah double submit
    const submitButton = loginForm.querySelector('button[type="submit"]');
    submitButton.disabled = true;
    submitButton.textContent = 'Memproses...';
    
    // Submit form secara normal ke backend
    loginForm.submit();
});

// Load remembered email on page load
window.addEventListener('DOMContentLoaded', function() {
    const rememberedEmail = localStorage.getItem('rememberedEmail');
    if (rememberedEmail) {
        usernameInput.value = rememberedEmail;
        rememberCheckbox.checked = true;
    }
});

// Save to localStorage if "Remember Me" is checked
loginForm.addEventListener('submit', function() {
    const rememberMe = rememberCheckbox.checked;
    if (rememberMe) {
        localStorage.setItem('rememberedEmail', usernameInput.value);
    } else {
        localStorage.removeItem('rememberedEmail');
    }
});
