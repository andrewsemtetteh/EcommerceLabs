<?php
session_start();
require_once '../settings/core.php';

// Check if user is logged in (required for checkout)
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checkout - E-commerce Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../css/main.css" rel="stylesheet">
</head>
<body>
<?php include '../includes/header.php'; ?>

    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-credit-card me-2"></i>Checkout</h1>
                    <p class="mb-0">Review your order and complete payment</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="cart.php" class="btn btn-light">
                        <i class="fas fa-arrow-left me-1"></i>Back to Cart
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container" style="padding-top: 20px;">
        <div id="checkoutContainer">
            <div class="text-center py-5">
                <i class="fas fa-spinner fa-spin fa-3x text-muted"></i>
                <p class="mt-3 text-muted">Loading checkout...</p>
            </div>
        </div>
    </div>

<?php include '../includes/footer.php'; ?>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/checkout.js"></script>
</body>
</html>

