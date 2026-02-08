// ===== DASHBOARD JAVASCRIPT =====

// Initialize dashboard
document.addEventListener('DOMContentLoaded', function() {
    initializeNavigation();
    initializeMenuItems();
});

// Initialize navigation active state
function initializeNavigation() {
    const currentPage = window.location.pathname;
    
    // Set active nav link based on current page
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        if (link.getAttribute('href') === currentPage) {
            link.classList.add('active');
        }
    });
}

// Initialize menu item click handlers
function initializeMenuItems() {
    const menuItems = document.querySelectorAll('.menu-item');
    
    menuItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active class from all items
            menuItems.forEach(m => m.classList.remove('active'));
            
            // Add active class to clicked item
            this.classList.add('active');
            
            // Get the target page
            const href = this.getAttribute('href');
            
            // Navigate to the page (in production, this would navigate to actual pages)
            console.log('Navigating to:', href);
            // window.location.href = href;
        });
    });
    
    // Set first menu item as active by default
    if (menuItems.length > 0) {
        menuItems[0].classList.add('active');
    }
}

// Logout button handler
document.addEventListener('DOMContentLoaded', function() {
    const logoutForm = document.querySelector('.logout-form');
    if (logoutForm) {
        logoutForm.addEventListener('submit', function(e) {
            // Optional: Add confirmation dialog
            // if (!confirm('Apakah Anda yakin ingin logout?')) {
            //     e.preventDefault();
            // }
        });
    }
});

// Stat cards animation on scroll
function observeStatCards() {
    const statCards = document.querySelectorAll('.stat-card');
    
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animation = 'slideUp 0.5s ease forwards';
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1
        });
        
        statCards.forEach(card => observer.observe(card));
    }
}

// Call animation observer when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', observeStatCards);
} else {
    observeStatCards();
}

// Add CSS animation styles dynamically
const style = document.createElement('style');
style.textContent = `
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
`;
document.head.appendChild(style);

// Responsive sidebar toggle (untuk mobile)
function initializeMobileMenu() {
    const windowWidth = window.innerWidth;
    
    if (windowWidth <= 768) {
        // Add mobile menu functionality here
        console.log('Mobile menu initialized');
    }
}

// Call on load and resize
window.addEventListener('load', initializeMobileMenu);
window.addEventListener('resize', initializeMobileMenu);

// Console welcome message
console.log('%cSelamat datang di Dashboard!', 'color: #3b82f6; font-size: 16px; font-weight: bold;');
console.log('%cSistem Peminjaman Alat v1.0', 'color: #6b7280; font-size: 12px;');
