<?php
session_start();
header('Content-Type: application/json');

require_once '../controllers/cart_controller.php';

try {
    // Get product ID and quantity from POST
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : null;
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : null;
    
    if (!$product_id || $product_id <= 0) {
        echo json_encode(array(
            'success' => false,
            'message' => 'Product ID is required'
        ));
        exit;
    }

    if (!$quantity || $quantity <= 0) {
        echo json_encode(array(
            'success' => false,
            'message' => 'Valid quantity is required'
        ));
        exit;
    }

    // Get customer ID from session (null if not logged in - guest cart)
    $customer_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : null;

    // Create controller instance
    $cartController = new CartController();
    
    // Update quantity
    $result = $cartController->update_cart_item_ctr($product_id, $customer_id, $quantity);
    
    // Return JSON response
    echo json_encode($result);
    
} catch (Exception $e) {
    echo json_encode(array(
        'success' => false,
        'message' => 'An error occurred: ' . $e->getMessage()
    ));
}
?>

