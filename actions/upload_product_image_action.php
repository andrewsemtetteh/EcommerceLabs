<?php
session_start();
require_once '../settings/core.php';

// Set content type to JSON
header('Content-Type: application/json');

try {
    // Check if user is logged in
    if (!is_logged_in()) {
        echo json_encode(array(
            'success' => false,
            'message' => 'User not logged in'
        ));
        exit;
    }

    // Check if request method is POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(array(
            'success' => false,
            'message' => 'Invalid request method'
        ));
        exit;
    }

    // Get user ID and product ID
    $user_id = get_user_id();
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;

    // Validate product ID (0 for new products, >0 for existing)
    if ($product_id < 0) {
        echo json_encode(array(
            'success' => false,
            'message' => 'Invalid product ID'
        ));
        exit;
    }

    // Check if file was uploaded
    if (!isset($_FILES['product_image']) || $_FILES['product_image']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(array(
            'success' => false,
            'message' => 'No file uploaded or upload error occurred'
        ));
        exit;
    }

    $file = $_FILES['product_image'];
    
    // Validate file type
    $allowed_types = array('image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp');
    $file_type = mime_content_type($file['tmp_name']);
    
    if (!in_array($file_type, $allowed_types)) {
        echo json_encode(array(
            'success' => false,
            'message' => 'Invalid file type. Only JPEG, PNG, GIF, and WebP images are allowed.'
        ));
        exit;
    }

    // Validate file size (max 5MB)
    $max_size = 5 * 1024 * 1024; // 5MB
    if ($file['size'] > $max_size) {
        echo json_encode(array(
            'success' => false,
            'message' => 'File size exceeds maximum allowed size of 5MB'
        ));
        exit;
    }

    // Define base uploads directory
    $uploads_base = __DIR__ . '/../uploads/';
    
    // Verify uploads directory exists and is writable
    if (!is_dir($uploads_base) || !is_writable($uploads_base)) {
        echo json_encode(array(
            'success' => false,
            'message' => 'Uploads directory is not accessible'
        ));
        exit;
    }

    // Resolve the real path to ensure we're in uploads/ directory
    $real_uploads_base = realpath($uploads_base);
    if ($real_uploads_base === false) {
        echo json_encode(array(
            'success' => false,
            'message' => 'Cannot resolve uploads directory path'
        ));
        exit;
    }

    // Create user directory: uploads/u{user_id}/
    $user_dir = $real_uploads_base . '/u' . $user_id;
    if (!is_dir($user_dir)) {
        if (!mkdir($user_dir, 0755, true)) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Failed to create user directory'
            ));
            exit;
        }
    }

    // If product_id is 0, we need to determine the product ID after creation
    // For now, use a temporary name or require product_id
    if ($product_id == 0) {
        // For new products, we'll use 'new' as placeholder
        $product_dir = $user_dir . '/p0';
    } else {
        // Create product directory: uploads/u{user_id}/p{product_id}/
        $product_dir = $user_dir . '/p' . $product_id;
        if (!is_dir($product_dir)) {
            if (!mkdir($product_dir, 0755, true)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Failed to create product directory'
                ));
                exit;
            }
        }
    }

    // Verify we're still in the uploads directory (security check)
    $real_product_dir = realpath($product_dir);
    if ($real_product_dir === false || strpos($real_product_dir, $real_uploads_base) !== 0) {
        echo json_encode(array(
            'success' => false,
            'message' => 'Invalid upload path detected'
        ));
        exit;
    }

    // Generate unique filename
    $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $file_extension = strtolower($file_extension);
    $unique_filename = 'image_' . time() . '_' . uniqid() . '.' . $file_extension;
    $target_path = $real_product_dir . '/' . $unique_filename;

    // Move uploaded file
    if (!move_uploaded_file($file['tmp_name'], $target_path)) {
        echo json_encode(array(
            'success' => false,
            'message' => 'Failed to move uploaded file'
        ));
        exit;
    }

    // Generate relative path for database storage
    // Format: uploads/u{user_id}/p{product_id}/image_name.png
    $relative_path = 'uploads/u' . $user_id . '/p' . ($product_id == 0 ? '0' : $product_id) . '/' . $unique_filename;

    echo json_encode(array(
        'success' => true,
        'message' => 'Image uploaded successfully',
        'image_path' => $relative_path,
        'product_id' => $product_id
    ));

} catch (Exception $e) {
    echo json_encode(array(
        'success' => false,
        'message' => 'An error occurred: ' . $e->getMessage()
    ));
}
?>

