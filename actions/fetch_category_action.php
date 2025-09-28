<?php
session_start();
require_once '../controllers/category_controller.php';

// Set content type to JSON
header('Content-Type: application/json');

try {
    // Create controller instance
    $categoryController = new CategoryController();
    
    // Fetch all categories
    $result = $categoryController->get_categories_ctr();
    
    // Return JSON response
    echo json_encode($result);
    
} catch (Exception $e) {
    echo json_encode(array(
        'success' => false,
        'message' => 'An error occurred: ' . $e->getMessage()
    ));
}
?>
