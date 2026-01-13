<?php
// admin/process.php
require_once '../includes/auth.php';
require_once '../config/database.php';

// Redirect if not logged in
if (!isAdminLoggedIn()) {
    header('Location: login.php');
    exit();
}

$message = '';
$error = '';

// Handle token creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_token'])) {
    $expiresAt = $_POST['expires_at'];
    
    if (empty($expiresAt)) {
        $error = 'Please select an expiration date';
    } else {
        try {
            $token = bin2hex(random_bytes(32));
            $stmt = $pdo->prepare("INSERT INTO customer_tokens (token, expires_at) VALUES (?, ?)");
            $stmt->execute([$token, $expiresAt]);
            $message = 'Token created successfully!';
        } catch (PDOException $e) {
            $error = 'Error creating token: ' . $e->getMessage();
        }
    }
    
    // Redirect back with message
    if ($message) {
        $_SESSION['success_message'] = $message;
    }
    if ($error) {
        $_SESSION['error_message'] = $error;
    }
    header('Location: customers.php');
    exit();
}

// Handle token deletion
if (isset($_GET['delete_token'])) {
    $tokenId = $_GET['delete_token'];
    try {
        $stmt = $pdo->prepare("DELETE FROM customer_tokens WHERE id = ?");
        $stmt->execute([$tokenId]);
        $_SESSION['success_message'] = 'Token deleted successfully!';
    } catch (PDOException $e) {
        $_SESSION['error_message'] = 'Error deleting token: ' . $e->getMessage();
    }
    header('Location: customers.php');
    exit();
}

// If no action, redirect to dashboard
header('Location: index.php');
exit();
?>