document.addEventListener('DOMContentLoaded', function() {
    // Mobile Menu Toggle
    const mobileToggle = document.querySelector('.mobile-toggle');
    const mobileNav = document.getElementById('mobileNav');
    
    if (mobileToggle && mobileNav) {
        mobileToggle.addEventListener('click', () => {
            mobileNav.classList.toggle('active');
        });
    }

    // Mega Menu on Mobile
    const megaItem = document.querySelector('.nav-item.has-megamenu');
    const megaMenu = document.querySelector('.megamenu');
    
    if (megaItem && megaMenu) {
        const link = megaItem.querySelector('a');
        link.addEventListener('click', (e) => {
            if (window.innerWidth <= 992) {
                e.preventDefault();
                megaItem.classList.toggle('mega-active');
            }
        });
    }

    // Close menus when clicking outside
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.user-menu') && !e.target.closest('.cart-btn')) {
            // Auto-close handled by CSS hover (desktop)
        }
    });
});