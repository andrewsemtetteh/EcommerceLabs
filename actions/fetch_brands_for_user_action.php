<?php
session_start();
require_once '../controllers/brand_controller.php';

// Set content type to JSON
header('Content-Type: application/json');

try {
    // Create controller instance
    $brandController = new BrandController();
    
    // Fetch all brands
    $result = $brandController->get_brands_ctr();
    
    // Return JSON response
    echo json_encode($result);
    
} catch (Exception $e) {
    echo json_encode(array(
        'success' => false,
        'message' => 'An error occurred: ' . $e->getMessage()
    ));
}
?>
