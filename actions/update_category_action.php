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
    $cat_name = isset($_POST['cat_name']) ? trim($_POST['cat_name']) : '';

    // Create controller instance
    $categoryController = new CategoryController();
    
    // Prepare data for controller
    $kwargs = array(
        'cat_id' => $cat_id,
        'cat_name' => $cat_name
    );
    
    // Update category
    $result = $categoryController->update_category_ctr($kwargs);
    
    // Return JSON response
    echo json_encode($result);
    
} catch (Exception $e) {
    echo json_encode(array(
        'success' => false,
        'message' => 'An error occurred: ' . $e->getMessage()
    ));
}
?>
