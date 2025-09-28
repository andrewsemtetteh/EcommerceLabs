<?php
session_start();
require_once '../controllers/category_controller.php';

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

    // Get POST data
    $cat_id = isset($_POST['cat_id']) ? $_POST['cat_id'] : null;

    // Create controller instance
    $categoryController = new CategoryController();
    
    // Delete category
    $result = $categoryController->delete_category_ctr($cat_id);
    
    // Return JSON response
    echo json_encode($result);
    
} catch (Exception $e) {
    echo json_encode(array(
        'success' => false,
        'message' => 'An error occurred: ' . $e->getMessage()
    ));
}
?>
