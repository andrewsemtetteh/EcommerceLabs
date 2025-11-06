<?php
session_start();
require_once '../controllers/product_controller.php';

// Set content type to JSON
header('Content-Type: application/json');

try {
    // Create controller instance
    $productController = new ProductController();
    
    // Check if specific product ID requested
    if (isset($_GET['product_id'])) {
        $product_id = intval($_GET['product_id']);
        $result = $productController->get_product_ctr($product_id);
    } else {
        // Fetch all products
        $result = $productController->get_products_ctr();
    }
    
    // Return JSON response
    echo json_encode($result);
    
} catch (Exception $e) {
    echo json_encode(array(
        'success' => false,
        'message' => 'An error occurred: ' . $e->getMessage()
    ));
}
?>

