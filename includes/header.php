<?php
$base_path = '';
if (strpos($_SERVER['PHP_SELF'], '/pages/') !== false || strpos($_SERVER['PHP_SELF'], '/admin/') !== false || strpos($_SERVER['PHP_SELF'], '/login/') !== false) {
    $base_path = '../';
} elseif (strpos($_SERVER['PHP_SELF'], '/includes/') !== false) {
    $base_path = '../';
} else {
    $base_path = '';
}
?>
<nav class="navbar navbar-expand-lg navbar-light bg-white">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?php echo $base_path; ?>index.php" style="color: var(--primary-color); font-size: 1.5rem;">
            <i class="fas fa-store me-2" style="color: var(--accent-color);"></i>Taste of Africa
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $base_path; ?>index.php" style="color: var(--text-dark);">
                        <i class="fas fa-home me-1"></i>Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $base_path; ?>pages/all_product.php" style="color: var(--text-dark);">
                        <i class="fas fa-shopping-bag me-1"></i>All Products
                    </a>
                </li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 1): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" 
                               data-bs-toggle="dropdown" aria-expanded="false" style="color: var(--accent-color);">
                                <i class="fas fa-cog me-1"></i>Admin
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="adminDropdown">
                                <li><a class="dropdown-item" href="<?php echo $base_path; ?>admin/category.php">
                                    <i class="fas fa-tags me-2"></i>Categories
                                </a></li>
                                <li><a class="dropdown-item" href="<?php echo $base_path; ?>admin/brand.php">
                                    <i class="fas fa-certificate me-2"></i>Brands
                                </a></li>
                                <li><a class="dropdown-item" href="<?php echo $base_path; ?>admin/product.php">
                                    <i class="fas fa-box me-2"></i>Products
                                </a></li>
                            </ul>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
            
            <div class="d-flex align-items-center gap-3">
                <form class="d-none d-md-flex search-container" action="<?php echo $base_path; ?>pages/product_search_result.php" method="GET" style="min-width: 300px;">
                    <input type="text" class="form-control search-input" name="query" placeholder="Search products...">
                    <button class="search-btn" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="<?php echo $base_path; ?>pages/cart.php" class="btn btn-outline-dark position-relative" style="border-color: var(--border-color);">
                        <i class="fas fa-shopping-cart"></i>
                        <span id="cartCountBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill" 
                              style="background-color: var(--accent-color); display: none;">0</span>
                    </a>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="dropdown">
                        <a class="btn btn-outline-dark dropdown-toggle" href="#" role="button" 
                           id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false" 
                           style="border-color: var(--border-color);">
                            <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($_SESSION['user_name']); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><h6 class="dropdown-header">
                                <i class="fas fa-user-circle me-1"></i><?php echo htmlspecialchars($_SESSION['user_name']); ?>
                            </h6></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?php echo $base_path; ?>pages/cart.php">
                                <i class="fas fa-shopping-cart me-2"></i>My Cart
                            </a></li>
                            <li><a class="dropdown-item logout-btn" href="<?php echo $base_path; ?>login/logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <div class="auth-buttons-container">
                        <a href="<?php echo $base_path; ?>login/login.php" class="auth-btn-login">Login</a>
                        <a href="<?php echo $base_path; ?>login/register.php" class="auth-btn-register">Register</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>


