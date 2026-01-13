<?php
// customer/login.php
session_start();
require_once '../config/database.php';

$error = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'];
    
    if (empty($token)) {
        $error = 'Please enter your access token';
    } else {
        try {
            // Check if token exists and is valid
            $stmt = $pdo->prepare("
                SELECT ct.id, ct.token as token_value, ct.current_uses, ct.max_uses, ct.expires_at 
                FROM customer_tokens ct 
                WHERE ct.token = ? AND ct.expires_at > NOW()
            ");
            $stmt->execute([$token]);
            $tokenData = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$tokenData) {
                $error = 'Invalid or expired token';
            } elseif ($tokenData['current_uses'] >= $tokenData['max_uses']) {
                $error = 'This token has reached its maximum usage limit';
            } else {
                // Cek apakah sudah ada customer dengan token ini
                $stmt = $pdo->prepare("SELECT id FROM customers WHERE token_value = ?");
                $stmt->execute([$tokenData['token_value']]);
                $existingCustomer = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($existingCustomer) {
                    // Gunakan customer yang sudah ada
                    $customerId = $existingCustomer['id'];
                    
                    // Update usage count jika ini adalah penggunaan pertama
                    if ($tokenData['current_uses'] == 0) {
                        $newUses = $tokenData['current_uses'] + 1;
                        $stmt = $pdo->prepare("UPDATE customer_tokens SET current_uses = ? WHERE id = ?");
                        $stmt->execute([$newUses, $tokenData['id']]);
                    }
                } else {
                    // Buat customer baru dengan token value
                    $newUses = $tokenData['current_uses'] + 1;
                    $stmt = $pdo->prepare("UPDATE customer_tokens SET current_uses = ? WHERE id = ?");
                    $stmt->execute([$newUses, $tokenData['id']]);
                    
                    // Create customer record dengan token_value
                    $stmt = $pdo->prepare("INSERT INTO customers (token_id, token_value) VALUES (?, ?)");
                    $stmt->execute([$tokenData['id'], $tokenData['token_value']]);
                    $customerId = $pdo->lastInsertId();
                }
                
                // Set session
                $_SESSION['customer_id'] = $customerId;
                header('Location: index.php');
                exit();
            }
        } catch (PDOException $e) {
            $error = 'Database error occurred: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Login - Joki Tugas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3b82f6',
                        secondary: '#10b981',
                        accent: '#8b5cf6',
                        dark: '#1e293b',
                        light: '#f8fafc'
                    }
                }
            }
        }
    </script>
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 50%, #10b981 100%);
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .pulse-animation {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(59, 130, 246, 0); }
            100% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0); }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 min-h-screen flex items-center justify-center p-4 font-['Inter']">
    <!-- Background Elements -->
    <div class="absolute inset-0 overflow-hidden -z-10">
        <div class="absolute top-0 right-0 w-1/3 h-full bg-gradient-to-l from-blue-500/5 to-transparent"></div>
        <div class="absolute bottom-0 left-0 w-1/3 h-1/2 bg-gradient-to-r from-indigo-500/5 to-transparent rounded-r-full"></div>
        <div class="absolute top-1/4 left-1/4 w-64 h-64 rounded-full bg-blue-500/10 blur-3xl"></div>
        <div class="absolute bottom-1/4 right-1/4 w-64 h-64 rounded-full bg-purple-500/10 blur-3xl"></div>
    </div>

    <div class="w-full max-w-md">
        <!-- Logo/Header Section -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl gradient-bg mb-4">
                <i class="fas fa-file-alt text-white text-2xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-900">Joki<span class="text-blue-600">Tugas</span></h1>
            <p class="text-gray-600 mt-2">Professional Assignment Service</p>
        </div>

        <!-- Login Card -->
        <div class="glass-effect rounded-2xl shadow-xl overflow-hidden hover-lift">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 p-6 text-center">
                <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-key text-white text-2xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-white">Customer Access</h2>
                <p class="text-blue-100 mt-2">Enter your access token to continue</p>
            </div>
            
            <form method="POST" class="p-6">
                <?php if ($error): ?>
                    <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-lg mb-6 flex items-center">
                        <i class="fas fa-exclamation-circle text-red-500 text-xl mr-3"></i>
                        <div><?php echo htmlspecialchars($error); ?></div>
                    </div>
                <?php endif; ?>
                
                <?php if ($message): ?>
                    <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-lg mb-6 flex items-center">
                        <i class="fas fa-check-circle text-green-500 text-xl mr-3"></i>
                        <div><?php echo htmlspecialchars($message); ?></div>
                    </div>
                <?php endif; ?>
                
                <div class="mb-6">
                    <label for="token" class="block text-gray-700 font-medium mb-3">Access Token</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-key text-gray-400"></i>
                        </div>
                        <input 
                            type="text" 
                            id="token" 
                            name="token" 
                            required
                            class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all bg-white/80 backdrop-blur-sm"
                            placeholder="Enter your access token">
                    </div>
                    <p class="text-gray-500 text-sm mt-3 flex items-center">
                        <i class="fas fa-info-circle mr-2"></i>
                        Same token = same customer profile
                    </p>
                </div>
                
                <button 
                    type="submit" 
                    class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-3 px-4 rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 font-medium shadow-lg hover:shadow-xl pulse-animation flex items-center justify-center">
                    <i class="fas fa-sign-in-alt mr-3"></i> Access Dashboard
                </button>
                
                <div class="mt-6 text-center">
                    <a href="../index.php" class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center justify-center">
                        <i class="fas fa-arrow-left mr-2"></i> Back to Home
                    </a>
                </div>
            </form>
        </div>

        <!-- Additional Info Cards -->
        <div class="grid grid-cols-2 gap-4 mt-6">
            <div class="bg-white/70 backdrop-blur-sm rounded-xl p-4 text-center border border-gray-100">
                <i class="fas fa-user-circle text-blue-600 text-xl mb-2"></i>
                <p class="text-xs text-gray-600">Same Profile</p>
            </div>
            <div class="bg-white/70 backdrop-blur-sm rounded-xl p-4 text-center border border-gray-100">
                <i class="fas fa-history text-green-600 text-xl mb-2"></i>
                <p class="text-xs text-gray-600">Task History</p>
            </div>
        </div>
    </div>

    <!-- Floating Elements -->
    <div class="absolute top-10 left-10 w-16 h-16 rounded-full bg-blue-500/10 blur-xl animate-pulse"></div>
    <div class="absolute bottom-10 right-10 w-24 h-24 rounded-full bg-purple-500/10 blur-xl animate-pulse delay-1000"></div>
</body>
</html>