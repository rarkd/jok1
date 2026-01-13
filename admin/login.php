<?php
// admin/login.php
session_start();
require_once '../config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT id, username, password_hash FROM users_admin WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($admin && password_verify($password, $admin['password_hash'])) {
        $_SESSION['admin_id'] = $admin['id'];
        header('Location: index.php');
        exit();
    } else {
        $error = 'Invalid username or password';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Joki Tugas</title>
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
        <div class="absolute top-0 right-0 w-1/3 h-full bg-gradient-to-l from-green-500/5 to-transparent"></div>
        <div class="absolute bottom-0 left-0 w-1/3 h-1/2 bg-gradient-to-r from-teal-500/5 to-transparent rounded-r-full"></div>
        <div class="absolute top-1/4 left-1/4 w-64 h-64 rounded-full bg-green-500/10 blur-3xl"></div>
        <div class="absolute bottom-1/4 right-1/4 w-64 h-64 rounded-full bg-teal-500/10 blur-3xl"></div>
    </div>

    <div class="w-full max-w-md">
        <!-- Logo/Header Section -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl gradient-bg mb-4">
                <i class="fas fa-shield-alt text-white text-2xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-900">Joki<span class="text-blue-600">Tugas</span></h1>
            <p class="text-gray-600 mt-2">Admin Dashboard</p>
        </div>

        <!-- Login Card -->
        <div class="glass-effect rounded-2xl shadow-xl overflow-hidden hover-lift">
            <div class="bg-gradient-to-r from-green-600 to-teal-700 p-6 text-center">
                <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user-shield text-white text-2xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-white">Admin Login</h2>
                <p class="text-green-100 mt-2">Access the admin dashboard</p>
            </div>
            
            <div class="p-6">
                <?php if ($error): ?>
                    <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-lg mb-6 flex items-center">
                        <i class="fas fa-exclamation-circle text-red-500 text-xl mr-3"></i>
                        <div><?php echo htmlspecialchars($error); ?></div>
                    </div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="mb-5">
                        <label for="username" class="block text-gray-700 font-medium mb-3">Username</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-user text-gray-400"></i>
                            </div>
                            <input 
                                type="text" 
                                id="username" 
                                name="username" 
                                required
                                class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all bg-white/80 backdrop-blur-sm"
                                placeholder="Enter your username">
                        </div>
                    </div>
                    
                    <div class="mb-6">
                        <label for="password" class="block text-gray-700 font-medium mb-3">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                required
                                class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all bg-white/80 backdrop-blur-sm"
                                placeholder="Enter your password">
                        </div>
                    </div>
                    
                    <button 
                        type="submit" 
                        class="w-full bg-gradient-to-r from-green-600 to-teal-600 text-white py-3 px-4 rounded-xl hover:from-green-700 hover:to-teal-700 transition-all duration-300 font-medium shadow-lg hover:shadow-xl pulse-animation flex items-center justify-center">
                        <i class="fas fa-sign-in-alt mr-3"></i> Sign In
                    </button>
                    
                    <div class="text-center mt-5">
                        <a href="../index.php" class="text-green-600 hover:text-green-800 text-sm font-medium flex items-center justify-center">
                            <i class="fas fa-arrow-left mr-2"></i> Back to Home
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Security Features -->
        <div class="grid grid-cols-3 gap-3 mt-6">
            <div class="bg-white/70 backdrop-blur-sm rounded-xl p-3 text-center border border-gray-100">
                <i class="fas fa-shield-alt text-green-600 text-lg mb-1"></i>
                <p class="text-xs text-gray-600">Secure</p>
            </div>
            <div class="bg-white/70 backdrop-blur-sm rounded-xl p-3 text-center border border-gray-100">
                <i class="fas fa-lock text-green-600 text-lg mb-1"></i>
                <p class="text-xs text-gray-600">Encrypted</p>
            </div>
            <div class="bg-white/70 backdrop-blur-sm rounded-xl p-3 text-center border border-gray-100">
                <i class="fas fa-user-secret text-green-600 text-lg mb-1"></i>
                <p class="text-xs text-gray-600">Private</p>
            </div>
        </div>
    </div>

    <!-- Floating Elements -->
    <div class="absolute top-10 left-10 w-16 h-16 rounded-full bg-green-500/10 blur-xl animate-pulse"></div>
    <div class="absolute bottom-10 right-10 w-24 h-24 rounded-full bg-teal-500/10 blur-xl animate-pulse delay-1000"></div>
</body>
</html>