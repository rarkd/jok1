<?php
// includes/functions.php
require_once '../config/database.php';

function getAllCustomers($pdo) {
    $stmt = $pdo->query("
        SELECT ct.id as token_id, ct.token, ct.is_used, ct.expires_at, ct.created_at as token_created,
               ct.max_uses, ct.current_uses,
               c.id as customer_id, c.created_at as customer_created, c.token_value
        FROM customer_tokens ct 
        LEFT JOIN customers c ON ct.id = c.token_id 
        ORDER BY ct.created_at DESC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getAllTasks($pdo) {
    $stmt = $pdo->query("
        SELECT t.*, c.id as customer_id 
        FROM tasks t 
        JOIN customers c ON t.customer_id = c.id 
        ORDER BY t.created_at DESC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getCustomerTasks($pdo, $customerId) {
    $stmt = $pdo->prepare("SELECT * FROM tasks WHERE customer_id = ? ORDER BY created_at DESC");
    $stmt->execute([$customerId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function validateFileUpload($file) {
    // Valid extensions
    $validExtensions = ['doc', 'docx', 'ppt', 'pptx'];
    
    // Max file size (10MB)
    $maxSize = 10 * 1024 * 1024;
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    
    if ($file['size'] > $maxSize) {
        return false;
    }
    
    // Get file extension
    $fileName = $file['name'];
    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    
    // Check if extension is valid
    if (!in_array($fileExtension, $validExtensions)) {
        return false;
    }
    
    return true;
}
?>