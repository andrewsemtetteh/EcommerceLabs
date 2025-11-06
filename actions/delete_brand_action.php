<?php
session_start();
require_once '../controllers/brand_controller.php';
require_once '../settings/core.php';

// Set content type to JSON
header('Content-Type: application/json');

try {
    // Check if request method is POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(array(
            'success' => false,
            'message' => 'Invalid request method'
        ));
        exit;
    }

    // Check if user is logged in
    if (!is_logged_in()) {
        echo json_encode(array(
            'success' => false,
            'message' => 'User not logged in'
        ));
        exit;
    }

    // Get POST data
    $brand_id = isset($_POST['brand_id']) ? $_POST['brand_id'] : null;

    // Create controller instance
    $brandController = new BrandController();
    
    // Delete brand
    $result = $brandController->delete_brand_ctr($brand_id);
    
    // Return JSON response
    echo json_encode($result);
    
} catch (Exception $e) {
    echo json_encode(array(
        'success' => false,
        'message' => 'An error occurred: ' . $e->getMessage()
    ));
}
?>

