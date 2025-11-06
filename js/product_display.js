/**
 * Product Display and Search JavaScript
 */

// Global variables for search and filtering
let searchTimeout;

/**
 * Initialize search functionality on index page
 */
function initProductSearch() {
    const searchForm = document.getElementById('productSearchForm');
    const searchInput = document.getElementById('productSearch');
    
    if (searchForm) {
        searchForm.addEventListener('submit', handleSearchSubmit);
    }
    
    // Real-time search suggestions (optional enhancement)
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            // Could add search suggestions here
        });
    }
}

/**
 * Handle search form submission
 */
function handleSearchSubmit(event) {
    event.preventDefault();
    
    const searchInput = document.getElementById('productSearch');
    const query = searchInput ? searchInput.value.trim() : '';
    
    if (query) {
        window.location.href = 'pages/product_search_result.php?query=' + encodeURIComponent(query);
    } else {
        alert('Please enter a search term');
    }
}

/**
 * Handle category filter change
 */
function handleCategoryFilter(catId) {
    if (catId > 0) {
        window.location.href = 'pages/all_product.php?cat_id=' + catId;
    } else {
        window.location.href = 'pages/all_product.php';
    }
}

/**
 * Handle brand filter change
 */
function handleBrandFilter(brandId) {
    if (brandId > 0) {
        window.location.href = 'pages/all_product.php?brand_id=' + brandId;
    } else {
        window.location.href = 'pages/all_product.php';
    }
}

/**
 * Composite search with multiple filters
 */
function performCompositeSearch(query, catId, brandId, maxPrice) {
    let url = 'pages/product_search_result.php?';
    const params = [];
    
    if (query) {
        params.push('query=' + encodeURIComponent(query));
    }
    
    if (catId > 0) {
        params.push('cat_id=' + catId);
    }
    
    if (brandId > 0) {
        params.push('brand_id=' + brandId);
    }
    
    if (maxPrice > 0) {
        params.push('max_price=' + maxPrice);
    }
    
    if (params.length > 0) {
        window.location.href = url + params.join('&');
    } else {
        window.location.href = 'pages/all_product.php';
    }
}

// Initialize on DOM load
document.addEventListener('DOMContentLoaded', function() {
    initProductSearch();
});

