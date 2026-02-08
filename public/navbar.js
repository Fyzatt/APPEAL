// Script untuk hide/show navbar saat scroll
document.addEventListener('DOMContentLoaded', function() {
    const navbar = document.querySelector('.navbar');
    let lastScrollTop = 0;
    let scrollDirection = 'down';

    window.addEventListener('scroll', function() {
        let currentScroll = window.pageYOffset || document.documentElement.scrollTop;

        // Tentukan arah scroll
        if (currentScroll > lastScrollTop) {
            scrollDirection = 'down';
        } else {
            scrollDirection = 'up';
        }

        // Jika scroll ke bawah lebih dari 100px, sembunyikan navbar
        if (scrollDirection === 'down' && currentScroll > 100) {
            navbar.classList.add('hidden');
        } else {
            // Jika scroll ke atas, tampilkan navbar
            navbar.classList.remove('hidden');
        }

        lastScrollTop = currentScroll <= 0 ? 0 : currentScroll;
    });
});

// Cart dropdown toggle and outside click handler
document.addEventListener('DOMContentLoaded', function() {
    const cartButton = document.getElementById('cart-button');
    const cartDropdown = document.getElementById('cart-dropdown');

    if (!cartButton || !cartDropdown) return;

    cartButton.addEventListener('click', function(e) {
        e.stopPropagation();
        cartDropdown.classList.toggle('open');
    });

    // close when clicking outside
    document.addEventListener('click', function() {
        cartDropdown.classList.remove('open');
    });
});
