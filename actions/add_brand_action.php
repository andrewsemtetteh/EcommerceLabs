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
    $brand_name = isset($_POST['brand_name']) ? trim($_POST['brand_name']) : '';

    // Create controller instance
    $brandController = new BrandController();
    
    // Prepare data for controller
    $kwargs = array(
        'brand_name' => $brand_name
    );
    
    // Add brand
    $result = $brandController->add_brand_ctr($kwargs);
    
    // Return JSON response
    echo json_encode($result);
    
} catch (Exception $e) {
    echo json_encode(array(
        'success' => false,
        'message' => 'An error occurred: ' . $e->getMessage()
    ));
}
?>
