<?php

header('Content-Type: application/json');

session_start();

$response = array();

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    $response['status'] = 'error';
    $response['message'] = 'You are already logged in';
    echo json_encode($response);
    exit();
}

require_once '../controllers/customer_controller.php';

$email = $_POST['email'];
$password = $_POST['password'];

// Validate input
if (empty($email) || empty($password)) {
    $response['status'] = 'error';
    $response['message'] = 'Please fill in all fields';
    echo json_encode($response);
    exit();
}

// Attempt to login
$customer = login_customer_ctr($email, $password);

if ($customer) {
    // Set session variables
    $_SESSION['user_id'] = $customer['customer_id'];
    $_SESSION['user_name'] = $customer['customer_name'];
    $_SESSION['user_email'] = $customer['customer_email'];
    $_SESSION['user_role'] = $customer['user_role'];
    $_SESSION['user_phone'] = $customer['customer_contact'];
    
    $response['status'] = 'success';
    $response['message'] = 'Login successful';
    $response['user_id'] = $customer['customer_id'];
    $response['redirect'] = '../index.php';
} else {
    $response['status'] = 'error';
    $response['message'] = 'Invalid email or password';
}

echo json_encode($response);
