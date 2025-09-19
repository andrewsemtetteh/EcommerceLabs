<?php

require_once '../classes/user_class.php';

function login_customer_ctr($email, $password)
{
    $user = new User();
    $customer = $user->loginCustomer($email, $password);
    if ($customer) {
        return $customer;
    }
    return false;
}

function get_customer_by_email_ctr($email)
{
    $user = new User();
    return $user->getUserByEmail($email);
}
