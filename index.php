<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Home</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
	<link href="css/main.css" rel="stylesheet">
	<style>
		.product-image {
			width: 100%;
			height: 200px;
			object-fit: cover;
		}
		.product-placeholder {
			width: 100%;
			height: 200px;
			background: #f5f5f5;
			display: flex;
			align-items: center;
			justify-content: center;
			color: #666666;
		}
	</style>
</head>
<body>

<?php include 'includes/header.php'; ?>

	<!-- Hero Section -->
	<div class="hero-section" style="margin-top: 0;">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-6">
					<h1 class="display-4 mb-4">Welcome to Taste of Africa</h1>
					<p class="lead mb-4">Discover authentic African flavors and products. From traditional spices to modern essentials, we bring Africa to your doorstep.</p>
					<div class="d-flex gap-3">
						<a href="pages/all_product.php" class="btn btn-light btn-lg">
							<i class="fas fa-shopping-bag me-2"></i>Shop Now
						</a>
						<a href="#featured" class="btn btn-outline-light btn-lg">
							<i class="fas fa-arrow-down me-2"></i>Explore
						</a>
					</div>
				</div>
				<div class="col-lg-6 text-center mt-4 mt-lg-0">
					<i class="fas fa-store fa-10x" style="opacity: 0.3;"></i>
				</div>
			</div>
		</div>
	</div>

	<div class="container" style="padding-top: 40px;">
		<?php if (isset($_SESSION['user_id'])): ?>
			<div class="alert alert-info mb-4">
				<h5 class="mb-2"><i class="fas fa-user-circle me-2"></i>Hello, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h5>
				<p class="mb-0">Welcome back! Continue shopping and explore our latest products.</p>
			</div>
		<?php endif; ?>

		<!-- Search and Filter Section -->
		<div class="row justify-content-center mb-5">
			<div class="col-md-10">
				<div class="card search-browse-card">
					<div class="card-header">
						<h5 class="mb-0"><i class="fas fa-search me-2"></i>Search & Browse Products</h5>
					</div>
					<div class="card-body">
						<!-- Search Box -->
						<form id="productSearchForm" class="mb-4">
							<div class="input-group input-group-lg">
								<input type="text" class="form-control" id="productSearch" name="query" 
									   placeholder="Search products by title or keywords..." required>
								<button class="btn btn-dark" type="submit">
									<i class="fas fa-search me-1"></i>Search
								</button>
							</div>
						</form>

						<!-- Quick Links -->
						<div class="mb-4">
							<a href="pages/all_product.php" class="btn btn-outline-dark me-2">
								<i class="fas fa-list me-1"></i>All Products
							</a>
							<?php if (isset($_SESSION['user_id'])): ?>
								<a href="pages/cart.php" class="btn btn-outline-dark me-2">
									<i class="fas fa-shopping-cart me-1"></i>View Cart
								</a>
							<?php endif; ?>
						</div>

						<!-- Filters -->
						<div class="row">
							<div class="col-md-6 mb-3">
								<label for="filterCategory" class="form-label"><i class="fas fa-tag me-1"></i>Filter by Category</label>
								<select class="form-select" id="filterCategory" onchange="handleCategoryFilter(this.value)">
									<option value="0">All Categories</option>
									<!-- Categories will be loaded via JavaScript -->
								</select>
							</div>
							<div class="col-md-6 mb-3">
								<label for="filterBrand" class="form-label"><i class="fas fa-certificate me-1"></i>Filter by Brand</label>
								<select class="form-select" id="filterBrand" onchange="handleBrandFilter(this.value)">
									<option value="0">All Brands</option>
									<!-- Brands will be loaded via JavaScript -->
								</select>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Featured Products Section -->
		<div id="featured" class="mb-5">
			<div class="section-header">
				<h2 class="mb-2"><i class="fas fa-star me-2" style="color: var(--warning-color);"></i>Featured Products</h2>
				<p class="text-muted mb-0">Discover our most popular items</p>
			</div>
			<div id="featuredProducts" class="row">
				<div class="col-12 text-center py-5">
					<i class="fas fa-spinner fa-spin fa-3x text-muted"></i>
					<p class="mt-3 text-muted">Loading featured products...</p>
				</div>
			</div>
		</div>

		<!-- Categories Section -->
		<div class="mb-5">
			<div class="section-header">
				<h2 class="mb-2"><i class="fas fa-th-large me-2" style="color: var(--accent-color);"></i>Shop by Category</h2>
				<p class="text-muted mb-0">Browse our product categories</p>
			</div>
			<div id="categoriesSection" class="row">
				<div class="col-12 text-center py-5">
					<i class="fas fa-spinner fa-spin fa-3x text-muted"></i>
					<p class="mt-3 text-muted">Loading categories...</p>
				</div>
			</div>
		</div>
	</div>

<?php include 'includes/footer.php'; ?>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
	<script src="js/product_display.js"></script>
	<script src="js/cart.js"></script>
	<script>
		// Load categories and brands for filters
		document.addEventListener('DOMContentLoaded', function() {
			loadCategories();
			loadBrands();
			loadFeaturedProducts();
			loadCategoriesSection();
		});

		function loadFeaturedProducts() {
			fetch('actions/product_actions.php?action=view_all&page=1&per_page=8')
				.then(response => response.json())
				.then(data => {
					if (data.success && data.data && data.data.length > 0) {
						displayFeaturedProducts(data.data);
					} else {
						document.getElementById('featuredProducts').innerHTML = 
							'<div class="col-12"><div class="alert alert-info">No featured products available at the moment.</div></div>';
					}
				})
				.catch(error => {
					console.error('Error:', error);
					document.getElementById('featuredProducts').innerHTML = 
						'<div class="col-12"><div class="alert alert-danger">Error loading featured products.</div></div>';
				});
		}

		function displayFeaturedProducts(products) {
			const container = document.getElementById('featuredProducts');
			let html = '';
			
			products.slice(0, 8).forEach(product => {
				const imageUrl = product.product_image ? product.product_image : '';
				html += `
					<div class="col-md-3 col-sm-6 mb-4">
						<div class="card product-card h-100">
							${imageUrl ? 
								`<img src="${escapeHtml(imageUrl)}" class="product-image" alt="${escapeHtml(product.product_title)}" style="height: 200px; object-fit: cover;">` :
								`<div class="product-placeholder" style="height: 200px;"><i class="fas fa-image fa-3x"></i></div>`
							}
							<div class="card-body d-flex flex-column">
								<h6 class="card-title">${escapeHtml(product.product_title)}</h6>
								<div class="mb-2">
									<span class="badge-category me-1">
										<i class="fas fa-tag me-1"></i>${escapeHtml(product.cat_name || 'No Category')}
									</span>
									${product.brand_name ? `<span class="badge-brand">
										<i class="fas fa-certificate me-1"></i>${escapeHtml(product.brand_name)}
									</span>` : ''}
								</div>
								<p class="card-text small flex-grow-1">${escapeHtml(product.product_desc ? (product.product_desc.length > 60 ? product.product_desc.substring(0, 60) + '...' : product.product_desc) : '')}</p>
								<div class="d-flex justify-content-between align-items-center mb-3">
									<span class="h5 mb-0 price-display">$${parseFloat(product.product_price).toFixed(2)}</span>
								</div>
								<div class="d-grid gap-2">
									<a href="pages/single_product.php?id=${product.product_id}" class="btn btn-outline-dark btn-sm">
										<i class="fas fa-eye me-1"></i>View Details
									</a>
									<button class="btn btn-dark btn-sm" onclick="addToCart(${product.product_id})">
										<i class="fas fa-cart-plus me-1"></i>Add to Cart
									</button>
								</div>
							</div>
						</div>
					</div>
				`;
			});
			
			container.innerHTML = html;
		}

		function loadCategoriesSection() {
			fetch('actions/fetch_category_action.php')
				.then(response => response.json())
				.then(data => {
					if (data.success && data.data && data.data.length > 0) {
						displayCategoriesSection(data.data);
					} else {
						document.getElementById('categoriesSection').innerHTML = 
							'<div class="col-12"><div class="alert alert-info">No categories available.</div></div>';
					}
				})
				.catch(error => {
					console.error('Error:', error);
				});
		}

		function displayCategoriesSection(categories) {
			const container = document.getElementById('categoriesSection');
			let html = '';
			
			categories.forEach((category, index) => {
				const colors = ['var(--accent-color)', 'var(--success-color)', 'var(--warning-color)', 'var(--secondary-color)'];
				const color = colors[index % colors.length];
				html += `
					<div class="col-md-3 col-sm-6 mb-4">
						<div class="card text-center h-100">
							<div class="card-body">
								<div class="mb-3" style="width: 80px; height: 80px; margin: 0 auto; background: ${color}; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
									<i class="fas fa-tag fa-2x" style="color: white;"></i>
								</div>
								<h5 class="card-title">${escapeHtml(category.cat_name)}</h5>
								<a href="pages/all_product.php?cat_id=${category.cat_id}" class="btn btn-outline-dark btn-sm">
									View Products <i class="fas fa-arrow-right ms-1"></i>
								</a>
							</div>
						</div>
					</div>
				`;
			});
			
			container.innerHTML = html;
		}

		function escapeHtml(text) {
			const div = document.createElement('div');
			div.textContent = text;
			return div.innerHTML;
		}

		function loadCategories() {
			fetch('actions/fetch_category_action.php')
				.then(response => response.json())
				.then(data => {
					if (data.success) {
						const select = document.getElementById('filterCategory');
						data.data.forEach(cat => {
							const option = document.createElement('option');
							option.value = cat.cat_id;
							option.textContent = cat.cat_name;
							select.appendChild(option);
						});
					}
				})
				.catch(error => console.error('Error loading categories:', error));
		}

		function loadBrands() {
			fetch('actions/fetch_brand_action.php')
				.then(response => response.json())
				.then(data => {
					if (data.success) {
						const select = document.getElementById('filterBrand');
						data.data.forEach(brand => {
							const option = document.createElement('option');
							option.value = brand.brand_id;
							option.textContent = brand.brand_name;
							select.appendChild(option);
						});
					}
				})
				.catch(error => console.error('Error loading brands:', error));
		}
	</script>
</body>
</html>
