/**
 * Cart Management JavaScript
 * Handles all cart UI interactions
 */

// Show notification message
function showNotification(message, type = 'success') {
    // Remove existing notifications
    const existing = document.querySelector('.cart-notification');
    if (existing) {
        existing.remove();
    }

    // Create notification element
    const notification = document.createElement('div');
    notification.className = `cart-notification alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show`;
    notification.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

    document.body.appendChild(notification);

    // Auto remove after 3 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 3000);
}

// Add product to cart
function addToCart(productId, quantity = 1) {
    // Show loading state
    const btn = event?.target || document.querySelector(`[onclick*="addToCart(${productId})"]`);
    if (btn) {
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Adding...';
    }

    // Prepare form data
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', quantity);

    // Send request
    fetch('../actions/add_to_cart_action.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message || 'Product added to cart successfully', 'success');
            // Update cart count if element exists
            updateCartCount();
            // Reload cart if on cart page
            if (window.location.pathname.includes('cart.php')) {
                loadCart();
            }
        } else {
            showNotification(data.message || 'Failed to add product to cart', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('An error occurred while adding to cart', 'error');
    })
    .finally(() => {
        // Restore button state
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = originalText || '<i class="fas fa-cart-plus me-1"></i>Add to Cart';
        }
    });
}

// Remove product from cart
function removeFromCart(productId) {
    if (!confirm('Are you sure you want to remove this item from your cart?')) {
        return;
    }

    // Show loading state
    const btn = event?.target;
    if (btn) {
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    }

    // Prepare form data
    const formData = new FormData();
    formData.append('product_id', productId);

    // Send request
    fetch('../actions/remove_from_cart_action.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message || 'Product removed from cart', 'success');
            // Reload cart
            loadCart();
            // Update cart count
            updateCartCount();
        } else {
            showNotification(data.message || 'Failed to remove product from cart', 'error');
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('An error occurred while removing from cart', 'error');
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = originalText;
        }
    });
}

// Update quantity
function updateQuantity(productId, quantity) {
    if (quantity <= 0) {
        removeFromCart(productId);
        return;
    }

    // Show loading state
    const input = event?.target;
    if (input) {
        input.disabled = true;
    }

    // Prepare form data
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', quantity);

    // Send request
    fetch('../actions/update_quantity_action.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Reload cart to update totals
            loadCart();
            updateCartCount();
        } else {
            showNotification(data.message || 'Failed to update quantity', 'error');
            // Reload cart to restore correct values
            loadCart();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('An error occurred while updating quantity', 'error');
        loadCart();
    })
    .finally(() => {
        if (input) {
            input.disabled = false;
        }
    });
}

// Empty cart
function emptyCart() {
    if (!confirm('Are you sure you want to empty your cart? This action cannot be undone.')) {
        return;
    }

    // Show loading state
    const btn = event?.target;
    if (btn) {
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Emptying...';
    }

    // Send request
    fetch('../actions/empty_cart_action.php', {
        method: 'POST'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message || 'Cart emptied successfully', 'success');
            // Reload cart
            loadCart();
            // Update cart count
            updateCartCount();
        } else {
            showNotification(data.message || 'Failed to empty cart', 'error');
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('An error occurred while emptying cart', 'error');
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = originalText;
        }
    });
}

// Load cart items
function loadCart() {
    const container = document.getElementById('cartContainer');
    if (!container) return;

    // Show loading state
    container.innerHTML = `
        <div class="text-center py-5">
            <i class="fas fa-spinner fa-spin fa-3x text-muted"></i>
            <p class="mt-3 text-muted">Loading cart...</p>
        </div>
    `;

    // Fetch cart
    fetch('../actions/get_cart_action.php')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data && data.data.length > 0) {
                displayCart(data.data);
            } else {
                displayEmptyCart();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            container.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Error loading cart. Please try again.
                </div>
            `;
        });
}

// Display cart items
function displayCart(cartItems) {
    const container = document.getElementById('cartContainer');
    if (!container) return;

    let html = '<div class="table-responsive"><table class="table table-hover">';
    html += `
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
    `;

    let total = 0;

    cartItems.forEach(item => {
        const price = parseFloat(item.product_price);
        const quantity = parseInt(item.qty);
        const subtotal = price * quantity;
        total += subtotal;

        const imageUrl = item.product_image ? '../' + item.product_image : '';
        
        html += `
            <tr>
                <td>
                    <div class="d-flex align-items-center">
                        ${imageUrl ? 
                            `<img src="${escapeHtml(imageUrl)}" alt="${escapeHtml(item.product_title)}" class="me-3" style="width: 80px; height: 80px; object-fit: cover; border-radius: 5px;">` :
                            `<div class="me-3 bg-light d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; border-radius: 5px;">
                                <i class="fas fa-image text-muted"></i>
                            </div>`
                        }
                        <div>
                            <h6 class="mb-1">${escapeHtml(item.product_title)}</h6>
                            <small class="text-muted">${escapeHtml(item.cat_name || 'No Category')} | ${escapeHtml(item.brand_name || 'No Brand')}</small>
                        </div>
                    </div>
                </td>
                <td>$${price.toFixed(2)}</td>
                <td>
                    <div class="input-group" style="width: 120px;">
                        <button class="btn btn-outline-secondary btn-sm" type="button" onclick="updateQuantity(${item.product_id}, ${quantity - 1})">-</button>
                        <input type="number" class="form-control form-control-sm text-center" 
                               value="${quantity}" min="1" 
                               onchange="updateQuantity(${item.product_id}, parseInt(this.value))">
                        <button class="btn btn-outline-secondary btn-sm" type="button" onclick="updateQuantity(${item.product_id}, ${quantity + 1})">+</button>
                    </div>
                </td>
                <td><strong>$${subtotal.toFixed(2)}</strong></td>
                <td>
                    <button class="btn btn-sm btn-outline-danger" onclick="removeFromCart(${item.product_id})" title="Remove">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });

    html += '</tbody></table></div>';

    // Add totals and actions
    html += `
        <div class="row mt-4">
            <div class="col-md-8"></div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Cart Summary</h5>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span>$${total.toFixed(2)}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total:</strong>
                            <strong>$${total.toFixed(2)}</strong>
                        </div>
                        <div class="d-grid gap-2">
                            <a href="checkout.php" class="btn btn-dark">Proceed to Checkout</a>
                            <button class="btn btn-outline-secondary" onclick="emptyCart()">Empty Cart</button>
                            <a href="all_product.php" class="btn btn-outline-dark">Continue Shopping</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;

    container.innerHTML = html;
}

// Display empty cart message
function displayEmptyCart() {
    const container = document.getElementById('cartContainer');
    if (!container) return;

    container.innerHTML = `
        <div class="text-center py-5">
            <i class="fas fa-shopping-cart fa-5x text-muted mb-4"></i>
            <h3>Your cart is empty</h3>
            <p class="text-muted mb-4">Looks like you haven't added any items to your cart yet.</p>
            <a href="all_product.php" class="btn btn-dark">
                <i class="fas fa-shopping-bag me-2"></i>Start Shopping
            </a>
        </div>
    `;
}

// Update cart count badge (if exists)
function updateCartCount() {
    fetch('../actions/get_cart_action.php')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data) {
                const count = data.data.reduce((sum, item) => sum + parseInt(item.qty), 0);
                const badge = document.getElementById('cartCountBadge');
                if (badge) {
                    badge.textContent = count;
                    badge.style.display = count > 0 ? 'inline' : 'none';
                }
            }
        })
        .catch(error => console.error('Error updating cart count:', error));
}

// Escape HTML to prevent XSS
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Initialize cart on page load
document.addEventListener('DOMContentLoaded', function() {
    if (window.location.pathname.includes('cart.php')) {
        loadCart();
    }
    updateCartCount();
});
