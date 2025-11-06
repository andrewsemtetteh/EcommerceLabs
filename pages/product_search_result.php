<?php
session_start();
require_once '../settings/core.php';

// Get search query and filters from URL
$query = isset($_GET['query']) ? trim($_GET['query']) : '';
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$cat_id = isset($_GET['cat_id']) ? intval($_GET['cat_id']) : 0;
$brand_id = isset($_GET['brand_id']) ? intval($_GET['brand_id']) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Search Results<?php echo $query ? ' - ' . htmlspecialchars($query) : ''; ?> - E-commerce Platform</title>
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
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 12px rgba(0, 0, 0, 0.15);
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
        .filter-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .search-info {
            background: #e9ecef;
            border-radius: 10px;
            padding: 15px;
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
                    <h1><i class="fas fa-search me-2"></i>Search Results</h1>
                    <?php if ($query): ?>
                        <p class="mb-0">Searching for: "<strong><?php echo htmlspecialchars($query); ?></strong>"</p>
                    <?php endif; ?>
                </div>
                <div class="col-md-4 text-end">
                    <a href="all_product.php" class="btn btn-light me-2">
                        <i class="fas fa-list me-1"></i>All Products
                    </a>
                    <a href="../index.php" class="btn btn-outline-light">
                        <i class="fas fa-home me-1"></i>Home
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Narrow Search Filters -->
        <div class="filter-card">
            <h5 class="mb-3"><i class="fas fa-filter me-2"></i>Narrow Your Search</h5>
            <form id="filterForm" method="GET" action="">
                <input type="hidden" name="query" value="<?php echo htmlspecialchars($query); ?>">
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="filter_cat" class="form-label">Category</label>
                            <select class="form-select" id="filter_cat" name="cat_id">
                                <option value="0">All Categories</option>
                                <!-- Categories will be loaded via JavaScript -->
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="filter_brand" class="form-label">Brand</label>
                            <select class="form-select" id="filter_brand" name="brand_id">
                                <option value="0">All Brands</option>
                                <!-- Brands will be loaded via JavaScript -->
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search me-1"></i>Apply Filters
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Search Info -->
        <div id="searchInfo" class="search-info"></div>

        <!-- Products Display -->
        <div id="productsContainer">
            <div class="text-center">
                <i class="fas fa-spinner fa-spin fa-3x text-muted"></i>
                <p class="mt-3 text-muted">Loading search results...</p>
            </div>
        </div>

        <!-- Pagination -->
        <div id="paginationContainer" class="text-center"></div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            loadCategoriesForFilter();
            loadBrandsForFilter();
            loadSearchResults();
        });

        function loadSearchResults() {
            const urlParams = new URLSearchParams(window.location.search);
            const query = urlParams.get('query') || '';
            const page = urlParams.get('page') || 1;
            const catId = urlParams.get('cat_id') || 0;
            const brandId = urlParams.get('brand_id') || 0;
            
            // Set filter values
            if (catId > 0) document.getElementById('filter_cat').value = catId;
            if (brandId > 0) document.getElementById('filter_brand').value = brandId;
            
            if (!query) {
                document.getElementById('productsContainer').innerHTML = 
                    '<div class="alert alert-warning">Please enter a search query.</div>';
                return;
            }
            
            // Use composite search for filtered results
            let url = '../actions/product_actions.php?action=composite_search&query=' + encodeURIComponent(query) + '&page=' + page;
            if (catId > 0) url += '&cat_id=' + catId;
            if (brandId > 0) url += '&brand_id=' + brandId;
            
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        displaySearchInfo(data);
                        displayProducts(data.data);
                        displayPagination(data);
                    } else {
                        document.getElementById('productsContainer').innerHTML = 
                            '<div class="alert alert-warning">No products found matching your search.</div>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('productsContainer').innerHTML = 
                        '<div class="alert alert-danger">Error loading search results.</div>';
                });
        }

        function displaySearchInfo(data) {
            const container = document.getElementById('searchInfo');
            const urlParams = new URLSearchParams(window.location.search);
            const query = urlParams.get('query') || '';
            
            let info = `<strong>Found ${data.total || 0} result(s)</strong>`;
            if (query) {
                info += ` for "<strong>${escapeHtml(query)}</strong>"`;
            }
            if (data.total_pages > 1) {
                info += ` - Page ${data.page} of ${data.total_pages}`;
            }
            
            container.innerHTML = info;
        }

        function displayProducts(products) {
            const container = document.getElementById('productsContainer');
            
            if (!products || products.length === 0) {
                container.innerHTML = '<div class="alert alert-info">No products found matching your search criteria.</div>';
                return;
            }
            
            let html = '<div class="row">';
            
            products.forEach(product => {
                const imageUrl = product.product_image ? '../' + product.product_image : '';
                html += `
                    <div class="col-md-3 mb-4">
                        <div class="card product-card">
                            ${imageUrl ? 
                                `<img src="${escapeHtml(imageUrl)}" class="product-image" alt="${escapeHtml(product.product_title)}">` :
                                `<div class="product-placeholder"><i class="fas fa-image fa-3x"></i></div>`
                            }
                            <div class="card-body">
                                <h5 class="card-title">${escapeHtml(product.product_title)}</h5>
                                <p class="text-muted mb-2">
                                    <small><i class="fas fa-tag me-1"></i>${escapeHtml(product.cat_name || 'No Category')}</small><br>
                                    <small><i class="fas fa-certificate me-1"></i>${escapeHtml(product.brand_name || 'No Brand')}</small>
                                </p>
                                <p class="card-text">${escapeHtml(product.product_desc ? (product.product_desc.length > 80 ? product.product_desc.substring(0, 80) + '...' : product.product_desc) : '')}</p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="h5 text-primary mb-0">$${parseFloat(product.product_price).toFixed(2)}</span>
                                </div>
                                <div class="d-grid gap-2">
                                    <a href="single_product.php?id=${product.product_id}" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-eye me-1"></i>View Details
                                    </a>
                                    <button class="btn btn-primary btn-sm" onclick="addToCart(${product.product_id})">
                                        <i class="fas fa-cart-plus me-1"></i>Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });
            
            html += '</div>';
            container.innerHTML = html;
        }

        function displayPagination(data) {
            const container = document.getElementById('paginationContainer');
            if (!data || data.total_pages <= 1) {
                container.innerHTML = '';
                return;
            }
            
            const urlParams = new URLSearchParams(window.location.search);
            const query = urlParams.get('query') || '';
            const catId = urlParams.get('cat_id') || 0;
            const brandId = urlParams.get('brand_id') || 0;
            
            let html = '<nav><ul class="pagination justify-content-center">';
            
            // Previous button
            if (data.page > 1) {
                html += `<li class="page-item"><a class="page-link" href="?query=${encodeURIComponent(query)}&page=${data.page - 1}&cat_id=${catId}&brand_id=${brandId}">Previous</a></li>`;
            } else {
                html += '<li class="page-item disabled"><span class="page-link">Previous</span></li>';
            }
            
            // Page numbers
            for (let i = 1; i <= data.total_pages; i++) {
                if (i == data.page) {
                    html += `<li class="page-item active"><span class="page-link">${i}</span></li>`;
                } else {
                    html += `<li class="page-item"><a class="page-link" href="?query=${encodeURIComponent(query)}&page=${i}&cat_id=${catId}&brand_id=${brandId}">${i}</a></li>`;
                }
            }
            
            // Next button
            if (data.page < data.total_pages) {
                html += `<li class="page-item"><a class="page-link" href="?query=${encodeURIComponent(query)}&page=${data.page + 1}&cat_id=${catId}&brand_id=${brandId}">Next</a></li>`;
            } else {
                html += '<li class="page-item disabled"><span class="page-link">Next</span></li>';
            }
            
            html += '</ul></nav>';
            container.innerHTML = html;
        }

        function loadCategoriesForFilter() {
            fetch('../actions/fetch_category_action.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const select = document.getElementById('filter_cat');
                        data.data.forEach(cat => {
                            const option = document.createElement('option');
                            option.value = cat.cat_id;
                            option.textContent = cat.cat_name;
                            select.appendChild(option);
                        });
                    }
                });
        }

        function loadBrandsForFilter() {
            fetch('../actions/fetch_brand_action.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const select = document.getElementById('filter_brand');
                        data.data.forEach(brand => {
                            const option = document.createElement('option');
                            option.value = brand.brand_id;
                            option.textContent = brand.brand_name;
                            select.appendChild(option);
                        });
                    }
                });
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

