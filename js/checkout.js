/**
 * Checkout JavaScript
 * Handles checkout process and simulated payment modal
 */

// Show notification message
function showCheckoutNotification(message, type = 'success') {
    // Remove existing notifications
    const existing = document.querySelector('.checkout-notification');
    if (existing) {
        existing.remove();
    }

    // Create notification element
    const notification = document.createElement('div');
    notification.className = `checkout-notification alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show`;
    notification.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

    document.body.appendChild(notification);

    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 5000);
}

// Load checkout summary
function loadCheckout() {
    const container = document.getElementById('checkoutContainer');
    if (!container) return;

    // Show loading state
    container.innerHTML = `
        <div class="text-center py-5">
            <i class="fas fa-spinner fa-spin fa-3x text-muted"></i>
            <p class="mt-3 text-muted">Loading checkout...</p>
        </div>
    `;

    // Fetch cart
    fetch('../actions/get_cart_action.php')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data && data.data.length > 0) {
                displayCheckout(data.data);
            } else {
                displayEmptyCheckout();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            container.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Error loading checkout. Please try again.
                </div>
            `;
        });
}

// Display checkout summary
function displayCheckout(cartItems) {
    const container = document.getElementById('checkoutContainer');
    if (!container) return;

    let html = '<div class="row">';
    html += '<div class="col-md-8">';
    html += '<h4 class="mb-4">Order Summary</h4>';
    html += '<div class="table-responsive"><table class="table table-hover">';
    html += `
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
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
                            `<img src="${escapeHtml(imageUrl)}" alt="${escapeHtml(item.product_title)}" class="me-3" style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px;">` :
                            `<div class="me-3 bg-light d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; border-radius: 5px;">
                                <i class="fas fa-image text-muted"></i>
                            </div>`
                        }
                        <div>
                            <h6 class="mb-0">${escapeHtml(item.product_title)}</h6>
                            <small class="text-muted">${escapeHtml(item.cat_name || 'No Category')}</small>
                        </div>
                    </div>
                </td>
                <td>$${price.toFixed(2)}</td>
                <td>${quantity}</td>
                <td><strong>$${subtotal.toFixed(2)}</strong></td>
            </tr>
        `;
    });

    html += '</tbody></table></div>';
    html += '</div>'; // Close col-md-8

    // Order totals sidebar
    html += '<div class="col-md-4">';
    html += '<div class="card">';
    html += '<div class="card-body">';
    html += '<h5 class="card-title mb-4">Order Totals</h5>';
    html += `<div class="d-flex justify-content-between mb-2">
                <span>Subtotal:</span>
                <span>$${total.toFixed(2)}</span>
            </div>`;
    html += `<div class="d-flex justify-content-between mb-3">
                <strong>Total:</strong>
                <strong>$${total.toFixed(2)}</strong>
            </div>`;
    html += '<hr>';
    html += '<div class="d-grid gap-2">';
    html += '<button class="btn btn-dark btn-lg" onclick="showPaymentModal(' + total + ')">';
    html += '<i class="fas fa-credit-card me-2"></i>Simulate Payment</button>';
    html += '<a href="cart.php" class="btn btn-outline-dark">';
    html += '<i class="fas fa-arrow-left me-2"></i>Back to Cart</a>';
    html += '</div>';
    html += '</div></div></div>'; // Close card-body, card, col-md-4
    html += '</div>'; // Close row

    container.innerHTML = html;
}

// Display empty checkout message
function displayEmptyCheckout() {
    const container = document.getElementById('checkoutContainer');
    if (!container) return;

    container.innerHTML = `
        <div class="text-center py-5">
            <i class="fas fa-shopping-cart fa-5x text-muted mb-4"></i>
            <h3>Your cart is empty</h3>
            <p class="text-muted mb-4">Please add items to your cart before checkout.</p>
            <a href="all_product.php" class="btn btn-dark">
                <i class="fas fa-shopping-bag me-2"></i>Start Shopping
            </a>
        </div>
    `;
}

// Show payment modal
function showPaymentModal(totalAmount) {
    // Check if user is logged in
    fetch('../actions/get_cart_action.php')
        .then(response => response.json())
        .then(data => {
            if (!data.success || !data.data || data.data.length === 0) {
                showCheckoutNotification('Your cart is empty', 'error');
                return;
            }

            // Create modal HTML
            const modalHtml = `
                <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="paymentModalLabel">
                                    <i class="fas fa-credit-card me-2"></i>Simulate Payment
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    This is a simulated payment process. No actual payment will be processed.
                                </div>
                                <div class="mb-3">
                                    <h6>Order Total:</h6>
                                    <h3 class="text-dark">$${totalAmount.toFixed(2)}</h3>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Payment Method</label>
                                    <select class="form-select" id="paymentMethod">
                                        <option value="credit_card">Credit Card</option>
                                        <option value="debit_card">Debit Card</option>
                                        <option value="paypal">PayPal</option>
                                        <option value="bank_transfer">Bank Transfer</option>
                                    </select>
                                </div>
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="confirmPayment" required>
                                    <label class="form-check-label" for="confirmPayment">
                                        I confirm that I have processed the payment
                                    </label>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="btn btn-dark" onclick="processPayment(${totalAmount})">
                                    <i class="fas fa-check me-2"></i>Yes, I've Paid
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            // Remove existing modal if any
            const existingModal = document.getElementById('paymentModal');
            if (existingModal) {
                existingModal.remove();
            }

            // Add modal to body
            document.body.insertAdjacentHTML('beforeend', modalHtml);

            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('paymentModal'));
            modal.show();

            // Clean up modal on hide
            document.getElementById('paymentModal').addEventListener('hidden.bs.modal', function() {
                this.remove();
            });
        })
        .catch(error => {
            console.error('Error:', error);
            showCheckoutNotification('Error loading checkout data', 'error');
        });
}

// Process payment
function processPayment(totalAmount) {
    const confirmCheckbox = document.getElementById('confirmPayment');
    if (!confirmCheckbox || !confirmCheckbox.checked) {
        showCheckoutNotification('Please confirm that you have processed the payment', 'error');
        return;
    }

    // Disable button and show loading
    const btn = event?.target;
    if (btn) {
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
    }

    // Send checkout request
    fetch('../actions/process_checkout_action.php', {
        method: 'POST'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Close modal
            const modalElement = document.getElementById('paymentModal');
            if (modalElement) {
                const modal = bootstrap.Modal.getInstance(modalElement);
                if (modal) {
                    modal.hide();
                }
            }

            // Show success message and redirect
            showCheckoutNotification(
                `Order placed successfully! Order ID: ${data.order_id}, Invoice: ${data.invoice_no}`,
                'success'
            );

            // Display success page
            displayPaymentSuccess(data);
        } else {
            showCheckoutNotification(data.message || 'Payment processing failed', 'error');
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showCheckoutNotification('An error occurred while processing payment', 'error');
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = originalText;
        }
    });
}

// Display payment success
function displayPaymentSuccess(data) {
    const container = document.getElementById('checkoutContainer');
    if (!container) return;

    const html = `
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="fas fa-check-circle fa-5x text-success"></i>
            </div>
            <h2 class="mb-3">Payment Successful!</h2>
            <p class="text-muted mb-4">Thank you for your order. Your payment has been processed successfully.</p>
            
            <div class="card mx-auto" style="max-width: 500px;">
                <div class="card-body">
                    <h5 class="card-title mb-4">Order Details</h5>
                    <div class="text-start">
                        <div class="d-flex justify-content-between mb-2">
                            <strong>Order ID:</strong>
                            <span>${data.order_id}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <strong>Invoice Number:</strong>
                            <span>${data.invoice_no}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <strong>Total Amount:</strong>
                            <span>$${parseFloat(data.total_amount).toFixed(2)} ${data.currency || 'USD'}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <strong>Payment Date:</strong>
                            <span>${new Date().toLocaleDateString()}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <a href="all_product.php" class="btn btn-dark me-2">
                    <i class="fas fa-shopping-bag me-2"></i>Continue Shopping
                </a>
                <a href="../index.php" class="btn btn-outline-dark">
                    <i class="fas fa-home me-2"></i>Go to Home
                </a>
            </div>
        </div>
    `;

    container.innerHTML = html;
}

// Escape HTML to prevent XSS
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Initialize checkout on page load
document.addEventListener('DOMContentLoaded', function() {
    if (window.location.pathname.includes('checkout.php')) {
        loadCheckout();
    }
});
