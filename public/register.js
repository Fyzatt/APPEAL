// Get form elements
const signupForm = document.getElementById('signupForm');
const nameInput = document.getElementById('name');
const usernameInput = document.getElementById('username');
const emailInput = document.getElementById('email');
const passwordInput = document.getElementById('password');
const confirmPasswordInput = document.getElementById('password_confirmation');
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

// Validate email format
function validateEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Validate password strength
function validatePassword(password) {
    if (password.length < 8) {
        return {
            valid: false,
            message: 'Password harus minimal 8 karakter'
        };
    }
    return {
        valid: true,
        message: ''
    };
}

// Handle form submission
signupForm.addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Get form values
    const name = nameInput.value.trim();
    const username = usernameInput.value.trim();
    const email = emailInput.value.trim();
    const password = passwordInput.value;
    const confirmPassword = confirmPasswordInput.value;
    
    // Validate inputs
    if (!name) {
        showToast('Nama harus diisi', 'error');
        nameInput.focus();
        return;
    }
    
    if (!username) {
        showToast('Username harus diisi', 'error');
        usernameInput.focus();
        return;
    }
    
    if (!validateEmail(email)) {
        showToast('Format email tidak valid', 'error');
        emailInput.focus();
        return;
    }
    
    const passwordValidation = validatePassword(password);
    if (!passwordValidation.valid) {
        showToast(passwordValidation.message, 'error');
        passwordInput.focus();
        return;
    }
    
    if (password !== confirmPassword) {
        showToast('Password tidak cocok!', 'error');
        confirmPasswordInput.focus();
        return;
    }
    
    // Jika semua validasi lokal pass, submit form ke backend
    // Disable button saat submit untuk mencegah double submit
    const submitButton = signupForm.querySelector('button[type="submit"]');
    submitButton.disabled = true;
    submitButton.textContent = 'Mengirim...';
    
    // Submit form secara normal ke backend
    signupForm.submit();
});

// Real-time password match validation
confirmPasswordInput.addEventListener('input', function() {
    if (confirmPasswordInput.value && passwordInput.value !== confirmPasswordInput.value) {
        confirmPasswordInput.setCustomValidity('Password tidak cocok');
    } else {
        confirmPasswordInput.setCustomValidity('');
    }
});

// Clear custom validity on password change
passwordInput.addEventListener('input', function() {
    if (confirmPasswordInput.value) {
        if (passwordInput.value !== confirmPasswordInput.value) {
            confirmPasswordInput.setCustomValidity('Password tidak cocok');
        } else {
            confirmPasswordInput.setCustomValidity('');
        }
    }
});
