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
	<style>
		.menu-tray {
			position: fixed;
			top: 16px;
			right: 16px;
			background: rgba(255,255,255,0.95);
			border: 1px solid #e6e6e6;
			border-radius: 8px;
			padding: 6px 10px;
			box-shadow: 0 4px 10px rgba(0,0,0,0.06);
			z-index: 1000;
		}
		.menu-tray a { margin-left: 8px; }
		.welcome-message {
			background: linear-gradient(135deg, #D19C97, #b77a7a);
			color: white;
			padding: 20px;
			border-radius: 10px;
			margin-bottom: 20px;
		}
	</style>
</head>
<body>

	<div class="menu-tray">
		<span class="me-2">Menu:</span>
		<?php if (isset($_SESSION['user_id'])): ?>
			<span class="me-2">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</span>
			<?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 1): ?>
				<a href="admin/category.php" class="btn btn-sm btn-outline-primary me-2">Category</a>
				<a href="admin/brand.php" class="btn btn-sm btn-outline-primary me-2">Brand</a>
				<a href="admin/product.php" class="btn btn-sm btn-outline-primary me-2">Add Product</a>
			<?php endif; ?>
			<a href="pages/all_product.php" class="btn btn-sm btn-outline-info me-2">All Products</a>
			<a href="login/logout.php" class="btn btn-sm btn-outline-danger">Logout</a>
		<?php else: ?>
			<a href="login/register.php" class="btn btn-sm btn-outline-primary">Register</a>
			<a href="login/login.php" class="btn btn-sm btn-outline-secondary">Login</a>
		<?php endif; ?>
	</div>

	<div class="container" style="padding-top:120px;">
		<div class="text-center mb-5">
			<h1>Welcome to Taste of Africa</h1>
			<?php if (isset($_SESSION['user_id'])): ?>
				<div class="welcome-message">
					<h3>Hello, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h3>
					<p>You are successfully logged in. Welcome to our platform!</p>
					<small>Email: <?php echo htmlspecialchars($_SESSION['user_email']); ?></small>
				</div>
			<?php else: ?>
				<p class="text-muted">Use the menu in the top-right to Register or Login.</p>
			<?php endif; ?>
		</div>

		<!-- Search and Filter Section -->
		<div class="row justify-content-center mb-4">
			<div class="col-md-10">
				<div class="card shadow-sm">
					<div class="card-body">
						<h5 class="card-title mb-4"><i class="fas fa-search me-2"></i>Search & Browse Products</h5>
						
						<!-- Search Box -->
						<form id="productSearchForm" class="mb-4">
							<div class="input-group input-group-lg">
								<input type="text" class="form-control" id="productSearch" name="query" 
									   placeholder="Search products by title or keywords..." required>
								<button class="btn btn-primary" type="submit">
									<i class="fas fa-search me-1"></i>Search
								</button>
							</div>
						</form>

						<!-- Quick Links -->
						<div class="mb-4">
							<a href="pages/all_product.php" class="btn btn-outline-primary me-2">
								<i class="fas fa-list me-1"></i>All Products
							</a>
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
	</div>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
	<script src="js/product_display.js"></script>
	<script>
		// Load categories and brands for filters
		document.addEventListener('DOMContentLoaded', function() {
			loadCategories();
			loadBrands();
		});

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
