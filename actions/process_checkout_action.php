<?php
session_start();
header('Content-Type: application/json');

require_once '../controllers/cart_controller.php';
require_once '../controllers/order_controller.php';
require_once '../controllers/product_controller.php';

try {
    // Check if user is logged in (required for checkout)
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(array(
            'success' => false,
            'message' => 'Please login to proceed with checkout'
        ));
        exit;
    }

    $customer_id = intval($_SESSION['user_id']);

    // Create controller instances
    $cartController = new CartController();
    $orderController = new OrderController();
    $productController = new ProductController();

    // Get user's cart
    $cart_result = $cartController->get_user_cart_ctr($customer_id);
    
    if (!$cart_result['success'] || empty($cart_result['data'])) {
        echo json_encode(array(
            'success' => false,
            'message' => 'Your cart is empty'
        ));
        exit;
    }

    $cart_items = $cart_result['data'];
    $total_amount = 0;

    // Calculate total and validate products
    foreach ($cart_items as $item) {
        $product_result = $productController->get_product_ctr($item['product_id']);
        if (!$product_result['success']) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Product not found: ' . $item['product_title']
            ));
            exit;
        }
        $product = $product_result['data'];
        $total_amount += $product['product_price'] * $item['qty'];
    }

    // Start transaction (simulated - MySQL doesn't support transactions in this setup, but we'll handle errors)
    $errors = array();

    // Step 1: Create order
    $order_result = $orderController->create_order_ctr(array(
        'customer_id' => $customer_id,
        'order_status' => 'pending'
    ));

    if (!$order_result['success']) {
        echo json_encode(array(
            'success' => false,
            'message' => 'Failed to create order: ' . $order_result['message']
        ));
        exit;
    }

    $order_id = $order_result['order_id'];
    $invoice_no = $order_result['invoice_no'];

    // Step 2: Add order details
    foreach ($cart_items as $item) {
        $detail_result = $orderController->add_order_details_ctr(array(
            'order_id' => $order_id,
            'product_id' => $item['product_id'],
            'quantity' => $item['qty']
        ));

        if (!$detail_result['success']) {
            $errors[] = 'Failed to add order detail for ' . $item['product_title'];
        }
    }

    // Step 3: Record payment
    $payment_result = $orderController->record_payment_ctr(array(
        'customer_id' => $customer_id,
        'order_id' => $order_id,
        'amount' => $total_amount,
        'currency' => 'USD'
    ));

    if (!$payment_result['success']) {
        $errors[] = 'Failed to record payment: ' . $payment_result['message'];
    }

    // Step 4: Empty cart
    $empty_cart_result = $cartController->empty_cart_ctr($customer_id);
    
    if (!$empty_cart_result['success']) {
        $errors[] = 'Failed to empty cart: ' . $empty_cart_result['message'];
    }

    // Check if there were any errors
    if (!empty($errors)) {
        echo json_encode(array(
            'success' => false,
            'message' => 'Checkout completed with some errors: ' . implode(', ', $errors),
            'order_id' => $order_id,
            'invoice_no' => $invoice_no
        ));
        exit;
    }

    // Success response
    echo json_encode(array(
        'success' => true,
        'message' => 'Order placed successfully',
        'order_id' => $order_id,
        'invoice_no' => $invoice_no,
        'total_amount' => $total_amount,
        'currency' => 'USD'
    ));
    
} catch (Exception $e) {
    echo json_encode(array(
        'success' => false,
        'message' => 'An error occurred: ' . $e->getMessage()
    ));
}
?>

