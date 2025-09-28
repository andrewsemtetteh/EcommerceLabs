// Settings/core.php
<?php
session_start();


//for header redirection
ob_start();

//function to check for login
if (!is_logged_in()) {
    header("Location: ../login/login.php");
    exit;
}


//function to get user ID
function get_user_id() {
    return isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
}

//function to check for role (admin, customer, etc)
function is_admin() {
    // Check if user is logged in and has admin role
    // Assuming role 1 = admin, role 0 = customer (adjust based on your role system)
    return isset($_SESSION['user_id']) && isset($_SESSION['user_role']) && $_SESSION['user_role'] == 1;
}

//function to check if user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

//function to get user role
function get_user_role() {
    return isset($_SESSION['user_role']) ? $_SESSION['user_role'] : null;
}

//function to get user name
function get_user_name() {
    return isset($_SESSION['user_name']) ? $_SESSION['user_name'] : null;
}

//function to get user email
function get_user_email() {
    return isset($_SESSION['user_email']) ? $_SESSION['user_email'] : null;
}

//function to require admin privileges (redirects if not admin)
function require_admin() {
    if (!is_admin()) {
        header("Location: ../index.php");
        exit;
    }
}

//function to require login (redirects if not logged in)
function require_login() {
    if (!is_logged_in()) {
        header("Location: ../login/login.php");
        exit;
    }
}



?>