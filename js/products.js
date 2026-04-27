document.addEventListener('DOMContentLoaded', function () {
    // Quick View Modal
    const modal = document.getElementById('quickViewModal');
    const closeBtn = modal.querySelector('.close');
    const quickViewButtons = document.querySelectorAll('.btn-quick-view');

    // Open modal
    quickViewButtons.forEach(button => {
        button.addEventListener('click', function () {
            const productId = this.getAttribute('data-id');
            fetch(`product-quick-view.php?id=${productId}`)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('quickViewContent').innerHTML = html;
                    modal.style.display = 'block';
                    document.body.style.overflow = 'hidden'; // Prevent background scroll
                })
                .catch(() => {
                    document.getElementById('quickViewContent').innerHTML = '<p>Failed to load product.</p>';
                    modal.style.display = 'block';
                });
        });
    });

    // Close modal
    closeBtn.onclick = function () {
        modal.style.display = 'none';
        document.body.style.overflow = '';
    };

    window.onclick = function (event) {
        if (event.target === modal) {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }
    };

    // Optional: Add to Cart with feedback
    const cartButtons = document.querySelectorAll('.btn-cart');
    cartButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            const originalText = this.innerHTML;
            this.innerHTML = '✅ Added!';
            this.disabled = true;
            setTimeout(() => {
                this.innerHTML = originalText;
                this.disabled = false;
            }, 1500);
        });
    });
});