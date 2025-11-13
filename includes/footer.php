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
<footer class="mt-5" style="padding: 3rem 0 1rem;">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5 class="mb-3">
                    <i class="fas fa-store me-2"></i>Taste of Africa
                </h5>
                <p>Discover authentic African flavors and products. From traditional spices to modern essentials, we bring Africa to your doorstep.</p>
            </div>
            <div class="col-md-2 mb-4">
                <h6 class="mb-3">Quick Links</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="<?php echo $base_path; ?>index.php" style="color: white; text-decoration: none;">Home</a></li>
                    <li class="mb-2"><a href="<?php echo $base_path; ?>pages/all_product.php" style="color: white; text-decoration: none;">All Products</a></li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="mb-2"><a href="<?php echo $base_path; ?>pages/cart.php" style="color: white; text-decoration: none;">My Cart</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="col-md-3 mb-4">
                <h6 class="mb-3">Account</h6>
                <ul class="list-unstyled">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="mb-2"><a href="<?php echo $base_path; ?>login/logout.php" style="color: white; text-decoration: none;">Logout</a></li>
                    <?php else: ?>
                        <li class="mb-2"><a href="<?php echo $base_path; ?>login/login.php" style="color: white; text-decoration: none;">Login</a></li>
                        <li class="mb-2"><a href="<?php echo $base_path; ?>login/register.php" style="color: white; text-decoration: none;">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="col-md-3 mb-4">
                <h6 class="mb-3">Contact</h6>
                <p class="mb-2"><i class="fas fa-envelope me-2"></i>info@tasteofafrica.com</p>
                <p class="mb-2"><i class="fas fa-phone me-2"></i>+233 24 123 4567</p>
                <p class="mb-2"><i class="fas fa-map-marker-alt me-2"></i>Accra, Ghana</p>
                <div class="mt-3">
                    <a href="#" class="me-3" style="color: white; font-size: 1.5rem; transition: all 0.3s ease;"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="me-3" style="color: white; font-size: 1.5rem; transition: all 0.3s ease;"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="me-3" style="color: white; font-size: 1.5rem; transition: all 0.3s ease;"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
        <hr style="border-color: rgba(255,255,255,0.3);">
        <div class="row">
            <div class="col-12 text-center">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> Taste of Africa. All rights reserved.</p>
            </div>
        </div>
    </div>
</footer>

