<?php
session_start();
require_once '../settings/core.php';

// Get product ID from URL
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Product Details - E-commerce Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 0;
            margin-bottom: 30px;
        }
        .product-image-large {
            width: 100%;
            max-height: 600px;
            object-fit: cover;
            border-radius: 10px;
        }
        .product-placeholder-large {
            width: 100%;
            height: 600px;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            color: #6c757d;
        }
        .product-info-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
        }
        .price-display {
            font-size: 2.5rem;
            font-weight: bold;
            color: #28a745;
        }
    </style>
</head>
<body>
    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-box me-2"></i>Product Details</h1>
                </div>
                <div class="col-md-4 text-end">
                    <a href="all_product.php" class="btn btn-light me-2">
                        <i class="fas fa-arrow-left me-1"></i>Back to Products
                    </a>
                    <a href="../index.php" class="btn btn-outline-light">
                        <i class="fas fa-home me-1"></i>Home
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div id="productContainer">
            <div class="text-center">
                <i class="fas fa-spinner fa-spin fa-3x text-muted"></i>
                <p class="mt-3 text-muted">Loading product details...</p>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Load product on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadProduct();
        });

        function loadProduct() {
            const urlParams = new URLSearchParams(window.location.search);
            const productId = urlParams.get('id') || <?php echo $product_id; ?>;
            
            if (!productId || productId <= 0) {
                document.getElementById('productContainer').innerHTML = 
                    '<div class="alert alert-danger">Invalid product ID.</div>';
                return;
            }
            
            fetch('../actions/product_actions.php?action=view_single&product_id=' + productId)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        displayProduct(data.data);
                    } else {
                        document.getElementById('productContainer').innerHTML = 
                            '<div class="alert alert-warning">Product not found.</div>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('productContainer').innerHTML = 
                        '<div class="alert alert-danger">Error loading product.</div>';
                });
        }

        function displayProduct(product) {
            const container = document.getElementById('productContainer');
            const imageUrl = product.product_image ? '../' + product.product_image : '';
            
            let html = `
                <div class="row">
                    <div class="col-md-6 mb-4">
                        ${imageUrl ? 
                            `<img src="${escapeHtml(imageUrl)}" class="product-image-large" alt="${escapeHtml(product.product_title)}">` :
                            `<div class="product-placeholder-large"><i class="fas fa-image fa-5x"></i></div>`
                        }
                    </div>
                    <div class="col-md-6">
                        <div class="product-info-card">
                            <h2 class="mb-3">${escapeHtml(product.product_title)}</h2>
                            <div class="mb-3">
                                <span class="badge bg-secondary me-2">
                                    <i class="fas fa-tag me-1"></i>${escapeHtml(product.cat_name || 'No Category')}
                                </span>
                                <span class="badge bg-info">
                                    <i class="fas fa-certificate me-1"></i>${escapeHtml(product.brand_name || 'No Brand')}
                                </span>
                            </div>
                            <div class="price-display mb-4">
                                $${parseFloat(product.product_price).toFixed(2)}
                            </div>
                            <div class="mb-4">
                                <h5>Description</h5>
                                <p>${escapeHtml(product.product_desc || 'No description available.')}</p>
                            </div>
                            ${product.product_keywords ? 
                                `<div class="mb-4">
                                    <h5>Keywords</h5>
                                    <p><small>${escapeHtml(product.product_keywords)}</small></p>
                                </div>` : 
                                ''
                            }
                            <div class="mb-3">
                                <small class="text-muted">Product ID: ${product.product_id}</small>
                            </div>
                            <div class="d-grid gap-2">
                                <button class="btn btn-primary btn-lg" onclick="addToCart(${product.product_id})">
                                    <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                </button>
                                <a href="all_product.php" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-1"></i>Continue Shopping
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            container.innerHTML = html;
        }

        function addToCart(productId) {
            // Placeholder for cart functionality
            alert('Add to cart functionality will be implemented in future labs. Product ID: ' + productId);
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    </script>
</body>
</html>

