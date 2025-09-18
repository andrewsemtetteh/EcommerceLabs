<?php

header('Content-Type: application/json');

session_start();

$response = array();

// TODO: Check if the user is already logged in and redirect to the dashboard
if (isset($_SESSION['user_id'])) {
    $response['status'] = 'error';
    $response['message'] = 'You are already logged in';
    echo json_encode($response);
    exit();
}

require_once '../controllers/user_controller.php';

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$country = isset($_POST['country']) ? $_POST['country'] : null;
$city = isset($_POST['city']) ? $_POST['city'] : null;
$phone_number = $_POST['phone_number'];
// Default role to Customer (2) when not provided
$role = isset($_POST['role']) && $_POST['role'] !== '' ? (int)$_POST['role'] : 2;

// Note: country and city collected here for future server-side validation/storage alignment
$user_id = register_user_ctr($name, $email, $password, $phone_number, $role);

if ($user_id) {
    $response['status'] = 'success';
    $response['message'] = 'Registered successfully';
    $response['user_id'] = $user_id;
} else {
    $response['status'] = 'error';
    $response['message'] = 'Failed to register';
}

echo json_encode($response);