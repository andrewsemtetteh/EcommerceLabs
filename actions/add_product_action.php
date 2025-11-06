<?php
session_start();
require_once '../controllers/product_controller.php';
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

    // Check if user is admin
    if (!is_admin()) {
        echo json_encode(array(
            'success' => false,
            'message' => 'Admin access required'
        ));
        exit;
    }

    // Get POST data
    $product_cat = isset($_POST['product_cat']) ? $_POST['product_cat'] : null;
    $product_brand = isset($_POST['product_brand']) ? $_POST['product_brand'] : null;
    $product_title = isset($_POST['product_title']) ? trim($_POST['product_title']) : '';
    $product_price = isset($_POST['product_price']) ? $_POST['product_price'] : null;
    $product_desc = isset($_POST['product_desc']) ? trim($_POST['product_desc']) : null;
    $product_image = isset($_POST['product_image']) ? $_POST['product_image'] : null;
    $product_keywords = isset($_POST['product_keywords']) ? trim($_POST['product_keywords']) : null;

    // Create controller instance
    $productController = new ProductController();
    
    // Prepare data for controller
    $kwargs = array(
        'product_cat' => $product_cat,
        'product_brand' => $product_brand,
        'product_title' => $product_title,
        'product_price' => $product_price,
        'product_desc' => $product_desc,
        'product_image' => $product_image,
        'product_keywords' => $product_keywords
    );
    
    // Add product
    $result = $productController->add_product_ctr($kwargs);
    
    // If product was added successfully and product_id is available, update image path if needed
    if ($result['success'] && isset($result['product_id']) && $product_image && strpos($product_image, 'p0') !== false) {
        // Update path from p0 to actual product_id
        $new_image_path = str_replace('p0', 'p' . $result['product_id'], $product_image);
        
        // Update the database with correct path
        require_once '../classes/product_class.php';
        $product = new Product();
        $update_result = $product->update(array(
            'product_id' => $result['product_id'],
            'product_cat' => $product_cat,
            'product_brand' => $product_brand,
            'product_title' => $product_title,
            'product_price' => $product_price,
            'product_desc' => $product_desc,
            'product_image' => $new_image_path,
            'product_keywords' => $product_keywords
        ));
        
        // Move file to correct directory if needed
        $old_path = __DIR__ . '/../' . $product_image;
        $new_path = __DIR__ . '/../' . $new_image_path;
        
        if (file_exists($old_path)) {
            $new_dir = dirname($new_path);
            if (!is_dir($new_dir)) {
                mkdir($new_dir, 0755, true);
            }
            rename($old_path, $new_path);
            // Update result
            $result['image_path'] = $new_image_path;
        }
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

