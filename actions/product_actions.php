<?php
session_start();
require_once '../controllers/product_controller.php';

// Set content type to JSON
header('Content-Type: application/json');

try {
    // Get action type from request
    $action = isset($_GET['action']) ? $_GET['action'] : (isset($_POST['action']) ? $_POST['action'] : '');
    
    // Create controller instance
    $productController = new ProductController();
    
    // Handle different actions
    switch ($action) {
        case 'view_all':
            $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
            $per_page = isset($_GET['per_page']) ? intval($_GET['per_page']) : 10;
            
            $result = $productController->view_all_products_ctr(array(
                'page' => $page,
                'per_page' => $per_page
            ));
            break;
            
        case 'search':
            $query = isset($_GET['query']) ? $_GET['query'] : (isset($_POST['query']) ? $_POST['query'] : '');
            $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
            $per_page = isset($_GET['per_page']) ? intval($_GET['per_page']) : 10;
            
            $result = $productController->search_products_ctr(array(
                'query' => $query,
                'page' => $page,
                'per_page' => $per_page
            ));
            break;
            
        case 'filter_category':
            $cat_id = isset($_GET['cat_id']) ? intval($_GET['cat_id']) : 0;
            $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
            $per_page = isset($_GET['per_page']) ? intval($_GET['per_page']) : 10;
            
            $result = $productController->filter_products_by_category_ctr(array(
                'cat_id' => $cat_id,
                'page' => $page,
                'per_page' => $per_page
            ));
            break;
            
        case 'filter_brand':
            $brand_id = isset($_GET['brand_id']) ? intval($_GET['brand_id']) : 0;
            $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
            $per_page = isset($_GET['per_page']) ? intval($_GET['per_page']) : 10;
            
            $result = $productController->filter_products_by_brand_ctr(array(
                'brand_id' => $brand_id,
                'page' => $page,
                'per_page' => $per_page
            ));
            break;
            
        case 'view_single':
            $product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;
            
            $result = $productController->view_single_product_ctr($product_id);
            break;
            
        case 'composite_search':
            $query = isset($_GET['query']) ? $_GET['query'] : (isset($_POST['query']) ? $_POST['query'] : '');
            $cat_id = isset($_GET['cat_id']) ? intval($_GET['cat_id']) : 0;
            $brand_id = isset($_GET['brand_id']) ? intval($_GET['brand_id']) : 0;
            $max_price = isset($_GET['max_price']) ? floatval($_GET['max_price']) : 0;
            $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
            $per_page = isset($_GET['per_page']) ? intval($_GET['per_page']) : 10;
            
            $result = $productController->composite_search_ctr(array(
                'query' => $query,
                'cat_id' => $cat_id,
                'brand_id' => $brand_id,
                'max_price' => $max_price,
                'page' => $page,
                'per_page' => $per_page
            ));
            break;
            
        default:
            $result = array(
                'success' => false,
                'message' => 'Invalid action'
            );
            break;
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

