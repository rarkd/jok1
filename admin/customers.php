<?php
// admin/customers.php
require_once '../includes/auth.php';
require_once '../includes/functions.php';
require_once '../config/database.php';
requireAdminAuth();
$message = '';
$error = '';
// Handle form submission for creating tokens
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_token'])) {
    $expiresAt = $_POST['expires_at'];
    $maxUses = intval($_POST['max_uses']) ?: 1;
    
    if (empty($expiresAt)) {
        $error = 'Please select an expiration date';
    } else {
        try {
            $token = bin2hex(random_bytes(32));
            $stmt = $pdo->prepare("INSERT INTO customer_tokens (token, expires_at, max_uses) VALUES (?, ?, ?)");
            $stmt->execute([$token, $expiresAt, $maxUses]);
            $message = 'Token created successfully!';
            $_SESSION['newly_created_token'] = $token;
        } catch (PDOException $e) {
            $error = 'Error creating token: ' . $e->getMessage();
        }
    }
    
    // Redirect to avoid resubmission on refresh
    if ($message) {
        $_SESSION['success_message'] = $message;
    }
    if ($error) {
        $_SESSION['error_message'] = $error;
    }
    header('Location: customers.php');
    exit();
}
// Handle token deletion (admin bisa menghapus token kapan saja)
if (isset($_GET['delete_token'])) {
    $tokenId = $_GET['delete_token'];
    try {
        // Mulai transaction
        $pdo->beginTransaction();
        
        // Hapus dulu semua customer yang menggunakan token ini
        $stmt = $pdo->prepare("DELETE FROM customers WHERE token_id = ?");
        $stmt->execute([$tokenId]);
        
        // Baru hapus token
        $stmt = $pdo->prepare("DELETE FROM customer_tokens WHERE id = ?");
        $stmt->execute([$tokenId]);
        
        $pdo->commit();
        $_SESSION['success_message'] = 'Token and associated customers deleted successfully!';
    } catch (PDOException $e) {
        $pdo->rollback();
        $_SESSION['error_message'] = 'Error deleting token: ' . $e->getMessage();
    }
    header('Location: customers.php');
    exit();
}
// Handle messages from session
$newlyCreatedToken = '';
if (isset($_SESSION['newly_created_token'])) {
    $newlyCreatedToken = $_SESSION['newly_created_token'];
    unset($_SESSION['newly_created_token']);
}
if (isset($_SESSION['success_message'])) {
    $message = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}
if (isset($_SESSION['error_message'])) {
    $error = $_SESSION['error_message'];
    unset($_SESSION['error_message']);
}
// Fetch all customers and tokens
$customers = getAllCustomers($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Customers - Joki Tugas</title>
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
        .stat-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
        .pulse-animation {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(59, 130, 246, 0); }
            100% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0); }
        }
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-blue-50 min-h-screen font-['Inter']">
    <!-- Background Elements -->
    <div class="absolute inset-0 overflow-hidden -z-10">
        <div class="absolute top-0 right-0 w-1/3 h-full bg-gradient-to-l from-blue-500/5 to-transparent"></div>
        <div class="absolute bottom-0 left-0 w-1/3 h-1/2 bg-gradient-to-r from-indigo-500/5 to-transparent rounded-r-full"></div>
    </div>
    <!-- Navbar -->
    <nav class="bg-white/90 backdrop-blur-sm shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0 flex items-center">
                        <div class="w-10 h-10 rounded-xl gradient-bg flex items-center justify-center">
                            <i class="fas fa-file-alt text-white"></i>
                        </div>
                        <span class="ml-3 text-xl font-bold text-gray-800">Joki<span class="text-blue-600">Tugas</span></span>
                    </div>
                    <div class="hidden md:ml-10 md:flex md:space-x-8">
                        <a href="index.php" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
                            <i class="fas fa-home mr-2"></i>Dashboard
                        </a>
                        <a href="#" class="border-b-2 border-blue-600 text-gray-900 inline-flex items-center px-1 pt-1 text-sm font-medium">
                            <i class="fas fa-users mr-2"></i>Customers
                        </a>
                        <a href="tasks.php" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
                            <i class="fas fa-tasks mr-2"></i>Tasks
                        </a>
                    </div>
                </div>
                <div class="flex items-center">
                    <div class="ml-3 relative flex items-center space-x-4">
                        <a href="logout.php" class="bg-red-50 hover:bg-red-100 text-red-600 px-4 py-2 rounded-lg font-medium flex items-center transition-all">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Manage Customers</h1>
                    <p class="text-gray-600 mt-2">Create access tokens and manage customer accounts</p>
                </div>
                <div class="mt-4 md:mt-0">
                    <button 
                        onclick="document.getElementById('createTokenModal').classList.remove('hidden')"
                        class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-3 rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all font-medium shadow-lg hover:shadow-xl flex items-center pulse-animation">
                        <i class="fas fa-plus-circle mr-2"></i>Create New Token
                    </button>
                </div>
            </div>
        </div>
        <!-- Success/Error Messages -->
        <?php if ($newlyCreatedToken): ?>
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 text-blue-800 p-5 rounded-2xl mb-6 shadow-sm">
                <div class="flex justify-between items-center">
                    <div class="flex items-center">
                        <i class="fas fa-key text-blue-600 text-xl mr-3"></i>
                        <div>
                            <strong class="font-bold">New Token Created!</strong>
                            <div class="mt-1 font-mono bg-white px-3 py-2 rounded-lg border border-blue-200 text-sm">
                                <?php echo htmlspecialchars($newlyCreatedToken); ?>
                            </div>
                        </div>
                    </div>
                    <button 
                        onclick="copyToken('<?php echo $newlyCreatedToken; ?>')" 
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-all flex items-center">
                        <i class="fas fa-copy mr-2"></i>Copy Token
                    </button>
                </div>
            </div>
        <?php endif; ?>
        <?php if ($message): ?>
            <div class="bg-green-50 border border-green-200 text-green-800 p-4 rounded-2xl mb-6 flex items-center shadow-sm">
                <i class="fas fa-check-circle text-green-600 text-xl mr-3"></i>
                <div><?php echo htmlspecialchars($message); ?></div>
            </div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="bg-red-50 border border-red-200 text-red-800 p-4 rounded-2xl mb-6 flex items-center shadow-sm">
                <i class="fas fa-exclamation-circle text-red-600 text-xl mr-3"></i>
                <div><?php echo htmlspecialchars($error); ?></div>
            </div>
        <?php endif; ?>
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift stat-card border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Total Tokens</p>
                        <h3 class="text-2xl font-bold text-gray-900 mt-1"><?php echo count($customers); ?></h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center">
                        <i class="fas fa-key text-blue-600 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift stat-card border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Active Tokens</p>
                        <h3 class="text-2xl font-bold text-gray-900 mt-1">
                            <?php 
                            $activeTokens = 0;
                            foreach ($customers as $customer) {
                                $isExpired = (strtotime($customer['expires_at']) < time());
                                $isMaxedOut = ($customer['current_uses'] >= $customer['max_uses']);
                                if (!$isExpired && !$isMaxedOut) {
                                    $activeTokens++;
                                }
                            }
                            echo $activeTokens;
                            ?>
                        </h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center">
                        <i class="fas fa-check-circle text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift stat-card border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Total Usage</p>
                        <h3 class="text-2xl font-bold text-gray-900 mt-1">
                            <?php 
                            $totalUsage = 0;
                            foreach ($customers as $customer) {
                                $totalUsage += $customer['current_uses'];
                            }
                            echo $totalUsage;
                            ?>
                        </h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-purple-100 flex items-center justify-center">
                        <i class="fas fa-chart-line text-purple-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- Tokens Table -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover-lift border border-gray-100">
            <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                    <h2 class="text-xl font-bold text-gray-900">Access Tokens</h2>
                    <div class="mt-2 md:mt-0 flex items-center">
                        <div class="relative">
                            <input 
                                type="text" 
                                placeholder="Search tokens..." 
                                class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm"
                            >
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Token</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Usage</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Expires At</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created At</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($customers as $customer): ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="font-mono text-sm bg-gray-100 px-2 py-1 rounded text-gray-800 truncate max-w-xs">
                                        <?php echo substr(htmlspecialchars($customer['token']), 0, 25); ?>...
                                    </div>
                                    <button 
                                        onclick="copyToken('<?php echo $customer['token']; ?>')" 
                                        class="ml-2 text-blue-600 hover:text-blue-800"
                                        title="Copy token">
                                        <i class="fas fa-copy text-sm"></i>
                                    </button>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-24 bg-gray-200 rounded-full h-2 mr-2">
                                        <div 
                                            class="bg-<?php echo ($customer['current_uses'] >= $customer['max_uses']) ? 'red' : 'blue'; ?>-600 h-2 rounded-full" 
                                            style="width: <?php echo min(100, ($customer['current_uses'] / max(1, $customer['max_uses'])) * 100); ?>%">
                                        </div>
                                    </div>
                                    <span class="text-sm font-medium text-gray-700">
                                        <?php echo $customer['current_uses']; ?>/<?php echo $customer['max_uses']; ?>
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php 
                                // Cek apakah token expired berdasarkan tanggal
                                $isExpired = (strtotime($customer['expires_at']) < time());
                                $isMaxedOut = ($customer['current_uses'] >= $customer['max_uses']);
                                
                                if ($isMaxedOut): ?>
                                    <span class="status-badge bg-red-100 text-red-800">
                                        <i class="fas fa-times-circle mr-1"></i>Expired (Max Used)
                                    </span>
                                <?php elseif ($isExpired): ?>
                                    <span class="status-badge bg-gray-100 text-gray-800">
                                        <i class="fas fa-clock mr-1"></i>Expired
                                    </span>
                                <?php else: ?>
                                    <span class="status-badge bg-green-100 text-green-800">
                                        <i class="fas fa-check-circle mr-1"></i>Active
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?php echo date('M d, Y H:i', strtotime($customer['expires_at'])); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?php echo date('M d, Y H:i', strtotime($customer['token_created'])); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <a href="?delete_token=<?php echo $customer['token_id']; ?>" 
                                       class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 p-2 rounded-lg transition-all"
                                       onclick="return confirm('Are you sure you want to delete this token? This will permanently remove the token and all associated customer records.')"
                                       title="Delete token">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($customers)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-key text-4xl text-gray-300 mb-4"></i>
                                    <h3 class="text-lg font-medium text-gray-900 mb-1">No tokens found</h3>
                                    <p class="text-gray-500">Create your first token using the button above.</p>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                    <p class="text-sm text-gray-700">
                        Showing <span class="font-medium"><?php echo count($customers); ?></span> tokens
                    </p>
                    <div class="mt-4 md:mt-0">
                        <nav class="flex items-center space-x-2">
                            <button class="px-3 py-1 rounded-lg bg-blue-600 text-white text-sm">1</button>
                            <button class="px-3 py-1 rounded-lg bg-gray-100 text-gray-700 text-sm hover:bg-gray-200">2</button>
                            <button class="px-3 py-1 rounded-lg bg-gray-100 text-gray-700 text-sm hover:bg-gray-200">3</button>
                            <span class="text-gray-500 mx-2">...</span>
                            <button class="px-3 py-1 rounded-lg bg-gray-100 text-gray-700 text-sm hover:bg-gray-200">Next</button>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- Create Token Modal -->
    <div id="createTokenModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md">
            <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white rounded-t-2xl">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-800">Create New Access Token</h3>
                    <button 
                        type="button" 
                        onclick="document.getElementById('createTokenModal').classList.add('hidden')"
                        class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <form method="POST" class="p-6">
                <div class="mb-5">
                    <label for="expires_at" class="block text-gray-700 font-medium mb-2">Expiration Date & Time</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-calendar-alt text-gray-400"></i>
                        </div>
                        <input 
                            type="datetime-local" 
                            id="expires_at" 
                            name="expires_at" 
                            required
                            class="w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white/80 backdrop-blur-sm">
                    </div>
                </div>
                <div class="mb-6">
                    <label for="max_uses" class="block text-gray-700 font-medium mb-2">Maximum Uses</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-sync-alt text-gray-400"></i>
                        </div>
                        <input 
                            type="number" 
                            id="max_uses" 
                            name="max_uses" 
                            min="1" 
                            max="100" 
                            value="1"
                            class="w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white/80 backdrop-blur-sm">
                    </div>
                    <p class="text-gray-500 text-sm mt-2 flex items-center">
                        <i class="fas fa-info-circle mr-2"></i>
                        Number of times this token can be used (1-100)
                    </p>
                </div>
                <div class="flex justify-end space-x-3">
                    <button 
                        type="button" 
                        onclick="document.getElementById('createTokenModal').classList.add('hidden')"
                        class="px-5 py-2.5 text-gray-700 hover:bg-gray-100 rounded-lg transition font-medium border border-gray-300">
                        Cancel
                    </button>
                    <button 
                        type="submit" 
                        name="create_token"
                        class="px-5 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-lg hover:from-blue-700 hover:to-indigo-700 transition font-medium shadow-md hover:shadow-lg">
                        <i class="fas fa-key mr-2"></i>Create Token
                    </button>
                </div>
            </form>
        </div>
    </div>
    <script>
        // Set minimum datetime to current time + 1 hour
        const now = new Date();
        now.setHours(now.getHours() + 1);
        const formattedDate = now.toISOString().slice(0, 16);
        document.getElementById('expires_at').min = formattedDate;
        
        // Function to copy token to clipboard
        function copyToken(token) {
            navigator.clipboard.writeText(token).then(function() {
                // Show success message
                showMessage('Token copied to clipboard!', 'success');
            }).catch(function(err) {
                // Fallback for older browsers
                const textArea = document.createElement('textarea');
                textArea.value = token;
                document.body.appendChild(textArea);
                textArea.select();
                try {
                    document.execCommand('copy');
                    showMessage('Token copied to clipboard!', 'success');
                } catch (err) {
                    showMessage('Failed to copy token', 'error');
                }
                document.body.removeChild(textArea);
            });
        }
        
        // Function to show temporary message
        function showMessage(text, type) {
            // Remove existing message if any
            const existingMessage = document.getElementById('copy-message');
            if (existingMessage) {
                existingMessage.remove();
            }
            
            // Create message element
            const messageDiv = document.createElement('div');
            messageDiv.id = 'copy-message';
            messageDiv.className = `fixed top-4 right-4 px-6 py-3 rounded-xl shadow-lg z-50 flex items-center ${
                type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'
            }`;
            messageDiv.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-2"></i>${text}`;
            
            // Add to body
            document.body.appendChild(messageDiv);
            
            // Remove after 3 seconds
            setTimeout(function() {
                messageDiv.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                messageDiv.style.opacity = '0';
                messageDiv.style.transform = 'translateX(100%)';
                setTimeout(function() {
                    messageDiv.remove();
                }, 500);
            }, 3000);
        }
        
        // Close modal when clicking outside
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('createTokenModal');
            if (modal) {
                modal.addEventListener('click', function(e) {
                    if (e.target === modal) {
                        modal.classList.add('hidden');
                    }
                });
            }
            
            // Auto hide alerts after 5 seconds
            setTimeout(function() {
                const alerts = document.querySelectorAll('.bg-green-50, .bg-red-50, .bg-blue-50');
                alerts.forEach(function(alert) {
                    alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateY(-20px)';
                    setTimeout(function() {
                        alert.remove();
                    }, 500);
                });
            }, 5000);
        });
    </script>
</body>
</html>