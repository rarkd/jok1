<?php
// includes/auth.php
session_start();

function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

function isCustomerLoggedIn() {
    return isset($_SESSION['customer_id']);
}

function requireAdminAuth() {
    if (!isAdminLoggedIn()) {
        header('Location: ../admin/login.php');
        exit();
    }
}

function requireCustomerAuth() {
    if (!isCustomerLoggedIn()) {
        header('Location: ../customer/login.php');
        exit();
    }
}

function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}
?>