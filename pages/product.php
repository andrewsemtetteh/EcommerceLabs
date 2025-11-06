<?php
session_start();
require_once '../settings/core.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Products - E-commerce Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 0;
            margin-bottom: 30px;
        }
        .product-card {
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            transition: transform 0.2s;
            height: 100%;
        }
        .product-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 10px 10px 0 0;
        }
        .product-placeholder {
            width: 100%;
            height: 250px;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px 10px 0 0;
            color: #6c757d;
        }
        .category-header {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            font-weight: 600;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-shopping-bag me-2"></i>Our Products</h1>
                    <p class="mb-0">Browse our amazing collection</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="../index.php" class="btn btn-light">
                        <i class="fas fa-home me-1"></i>Home
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div id="productsContainer">
            <div class="text-center">
                <i class="fas fa-spinner fa-spin fa-3x text-muted"></i>
                <p class="mt-3 text-muted">Loading products...</p>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Load products on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadProducts();
        });

        function loadProducts() {
            fetch('../actions/fetch_product_action.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        displayProducts(data.data);
                    } else {
                        document.getElementById('productsContainer').innerHTML = 
                            '<div class="alert alert-warning">No products available at this time.</div>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('productsContainer').innerHTML = 
                        '<div class="alert alert-danger">Error loading products.</div>';
                });
        }

        function displayProducts(products) {
            const container = document.getElementById('productsContainer');
            
            if (!products || products.length === 0) {
                container.innerHTML = '<div class="alert alert-info">No products found.</div>';
                return;
            }
            
            // Group products by category
            const productsByCategory = {};
            products.forEach(product => {
                const catName = product.cat_name || 'Uncategorized';
                if (!productsByCategory[catName]) {
                    productsByCategory[catName] = [];
                }
                productsByCategory[catName].push(product);
            });
            
            let html = '';
            Object.keys(productsByCategory).sort().forEach(catName => {
                html += `
                    <div class="category-header">
                        <i class="fas fa-tag me-2"></i>${escapeHtml(catName)}
                    </div>
                    <div class="row mb-5">
                `;
                
                productsByCategory[catName].forEach(product => {
                    const imageUrl = product.product_image ? (product.product_image.startsWith('uploads/') ? product.product_image : 'uploads/' + product.product_image) : '';
                    html += `
                        <div class="col-md-3 mb-4">
                            <div class="card product-card">
                                ${imageUrl ? 
                                    `<img src="../${escapeHtml(imageUrl)}" class="product-image" alt="${escapeHtml(product.product_title)}">` :
                                    `<div class="product-placeholder"><i class="fas fa-image fa-3x"></i></div>`
                                }
                                <div class="card-body">
                                    <h5 class="card-title">${escapeHtml(product.product_title)}</h5>
                                    <p class="text-muted mb-2">
                                        <small><i class="fas fa-certificate me-1"></i>${escapeHtml(product.brand_name || 'No Brand')}</small>
                                    </p>
                                    <p class="card-text">${escapeHtml(product.product_desc ? (product.product_desc.length > 100 ? product.product_desc.substring(0, 100) + '...' : product.product_desc) : '')}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="h5 text-primary mb-0">$${parseFloat(product.product_price).toFixed(2)}</span>
                                    </div>
                                    ${product.product_keywords ? 
                                        `<small class="text-muted d-block mt-2"><i class="fas fa-tags me-1"></i>${escapeHtml(product.product_keywords)}</small>` : 
                                        ''
                                    }
                                </div>
                            </div>
                        </div>
                    `;
                });
                
                html += `</div>`;
            });
            
            container.innerHTML = html;
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    </script>
</body>
</html>

