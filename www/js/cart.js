/**
 * MiniShop AJAX Cart functionality
 */
document.addEventListener('DOMContentLoaded', function() {

    // Add to cart via AJAX
    const addToCartButtons = document.querySelectorAll('.ajax-add-to-cart');
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const url = this.href;

            fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification(data.message, 'success');
                    updateCartCount(data.cartCount);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Error adding product to cart', 'error');
            });
        });
    });

    // Update quantity via AJAX
    const quantityInputs = document.querySelectorAll('.cart-quantity');
    quantityInputs.forEach(input => {
        input.addEventListener('change', function() {
            const productId = this.dataset.productId;
            const quantity = parseInt(this.value);
            const url = `/cart/update-quantity/${productId}/${quantity}`;

            fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification(data.message, 'success');
                    updateItemTotal(productId, data.itemTotal);
                    updateCartTotal(data.total);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Error updating cart', 'error');
            });
        });
    });

    // Remove item via AJAX
    const removeButtons = document.querySelectorAll('.ajax-remove-item');
    removeButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const url = this.href;
            const productId = this.dataset.productId;

            if (confirm('Are you sure you want to remove this item?')) {
                fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification(data.message, 'success');
                        removeCartRow(productId);
                        updateCartCount(data.cartCount);
                        updateCartTotal(data.total);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Error removing item', 'error');
                });
            }
        });
    });

    // Helper functions
    function showNotification(message, type) {
        const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        const alertHtml = `
            <div class="alert ${alertClass} alert-dismissible fade show position-fixed top-0 end-0 m-3"
                 role="alert" style="z-index: 9999;">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        document.body.insertAdjacentHTML('beforeend', alertHtml);

        // Auto-dismiss after 3 seconds
        setTimeout(() => {
            const alert = document.querySelector('.alert');
            if (alert) {
                alert.remove();
            }
        }, 3000);
    }

    function updateCartCount(count) {
        const cartBadge = document.querySelector('.cart-count');
        if (cartBadge) {
            cartBadge.textContent = count;
            if (count > 0) {
                cartBadge.style.display = 'inline';
            } else {
                cartBadge.style.display = 'none';
            }
        }
    }

    function updateItemTotal(productId, total) {
        const itemTotalElement = document.querySelector(`#item-total-${productId}`);
        if (itemTotalElement) {
            itemTotalElement.textContent = '$' + total.toFixed(2);
        }
    }

    function updateCartTotal(total) {
        const cartTotalElement = document.querySelector('#cart-total');
        if (cartTotalElement) {
            cartTotalElement.textContent = '$' + total.toFixed(2);
        }
    }

    function removeCartRow(productId) {
        const row = document.querySelector(`#cart-row-${productId}`);
        if (row) {
            row.remove();
        }

        // Check if cart is empty
        const remainingRows = document.querySelectorAll('[id^="cart-row-"]');
        if (remainingRows.length === 0) {
            const cartTable = document.querySelector('.cart-table');
            if (cartTable) {
                cartTable.innerHTML = '<div class="alert alert-info">Your cart is empty</div>';
            }
        }
    }
});
