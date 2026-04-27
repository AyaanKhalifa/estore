// Auto-submit quantity change
document.querySelectorAll('.cart-quantity').forEach(input => {
    input.addEventListener('change', function() {
        if (this.value < 1) this.value = 1;
        this.closest('form').submit();
    });
});