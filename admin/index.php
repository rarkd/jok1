<?php
// admin/index.php
require_once '../includes/auth.php';
require_once '../includes/functions.php';
requireAdminAuth();

// Fetch data for dashboard
$customers = getAllCustomers($pdo);
$tasks = getAllTasks($pdo);

// Count statistics
$totalCustomers = count($customers);
$totalTasks = count($tasks);
$pendingTasks = array_filter($tasks, function($task) { return $task['status'] === 'Pending'; });
$inProgressTasks = array_filter($tasks, function($task) { return $task['status'] === 'In Progress'; });
$completedTasks = array_filter($tasks, function($task) { return $task['status'] === 'Completed'; });
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Joki Tugas</title>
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
            background: rgba(255, 255, 255, 0.85);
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
        .pulse-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #10b981;
            animation: pulse 1.5s infinite;
        }
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { box-shadow: 0 0 0 5px rgba(16, 185, 129, 0); }
            100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-blue-50 min-h-screen font-['Inter']">
    <!-- Background Elements -->
    <div class="absolute inset-0 overflow-hidden -z-10">
        <div class="absolute top-0 right-0 w-1/3 h-full bg-gradient-to-l from-green-500/5 to-transparent"></div>
        <div class="absolute bottom-0 left-0 w-1/3 h-1/2 bg-gradient-to-r from-teal-500/5 to-transparent rounded-r-full"></div>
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
                        <a href="#" class="border-b-2 border-blue-600 text-gray-900 inline-flex items-center px-1 pt-1 text-sm font-medium">
                            <i class="fas fa-home mr-2"></i>Dashboard
                        </a>
                        <a href="customers.php" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
                            <i class="fas fa-users mr-2"></i>Customers
                        </a>
                        <a href="tasks.php" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
                            <i class="fas fa-tasks mr-2"></i>Tasks
                        </a>
                    </div>
                </div>
                <div class="flex items-center">
                    <div class="ml-3 relative flex items-center space-x-4">
                        <div class="flex items-center">
                            <span class="pulse-dot mr-2"></span>
                            <span class="text-gray-700 font-medium">Online</span>
                        </div>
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
        <!-- Welcome Header -->
        <div class="mb-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Dashboard Overview</h1>
                    <p class="text-gray-600 mt-2">Welcome back! Here's what's happening today.</p>
                </div>
                <div class="mt-4 md:mt-0">
                    <div class="flex items-center bg-white rounded-lg px-4 py-2 shadow-sm">
                        <i class="fas fa-calendar-alt text-gray-500 mr-2"></i>
                        <span class="text-gray-700"><?php echo date('l, F j, Y'); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift stat-card border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Total Customers</p>
                        <h3 class="text-3xl font-bold text-gray-900 mt-2"><?php echo $totalCustomers; ?></h3>
                        <p class="text-green-600 text-sm mt-1 flex items-center">
                            <i class="fas fa-arrow-up mr-1"></i> 12% from last month
                        </p>
                    </div>
                    <div class="w-14 h-14 rounded-xl bg-blue-100 flex items-center justify-center">
                        <i class="fas fa-users text-blue-600 text-2xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift stat-card border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Total Tasks</p>
                        <h3 class="text-3xl font-bold text-gray-900 mt-2"><?php echo $totalTasks; ?></h3>
                        <p class="text-green-600 text-sm mt-1 flex items-center">
                            <i class="fas fa-arrow-up mr-1"></i> 8% from last month
                        </p>
                    </div>
                    <div class="w-14 h-14 rounded-xl bg-green-100 flex items-center justify-center">
                        <i class="fas fa-tasks text-green-600 text-2xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift stat-card border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Pending Tasks</p>
                        <h3 class="text-3xl font-bold text-gray-900 mt-2"><?php echo count($pendingTasks); ?></h3>
                        <p class="text-yellow-600 text-sm mt-1 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i> Requires attention
                        </p>
                    </div>
                    <div class="w-14 h-14 rounded-xl bg-yellow-100 flex items-center justify-center">
                        <i class="fas fa-hourglass-half text-yellow-600 text-2xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift stat-card border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Completed Tasks</p>
                        <h3 class="text-3xl font-bold text-gray-900 mt-2"><?php echo count($completedTasks); ?></h3>
                        <p class="text-blue-600 text-sm mt-1 flex items-center">
                            <i class="fas fa-chart-line mr-1"></i> 92% completion rate
                        </p>
                    </div>
                    <div class="w-14 h-14 rounded-xl bg-purple-100 flex items-center justify-center">
                        <i class="fas fa-check-circle text-purple-600 text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold text-gray-900">Task Analytics</h2>
                    <div class="flex space-x-2">
                        <button class="text-sm bg-blue-50 text-blue-600 px-3 py-1 rounded-lg">Week</button>
                        <button class="text-sm bg-gray-100 text-gray-600 px-3 py-1 rounded-lg">Month</button>
                        <button class="text-sm bg-gray-100 text-gray-600 px-3 py-1 rounded-lg">Year</button>
                    </div>
                </div>
                <div class="h-64 flex items-end space-x-2 justify-center">
                    <div class="w-8 bg-blue-500 rounded-t-lg hover-lift" style="height: 60%;"></div>
                    <div class="w-8 bg-green-500 rounded-t-lg hover-lift" style="height: 80%;"></div>
                    <div class="w-8 bg-yellow-500 rounded-t-lg hover-lift" style="height: 40%;"></div>
                    <div class="w-8 bg-purple-500 rounded-t-lg hover-lift" style="height: 90%;"></div>
                    <div class="w-8 bg-red-500 rounded-t-lg hover-lift" style="height: 70%;"></div>
                    <div class="w-8 bg-indigo-500 rounded-t-lg hover-lift" style="height: 85%;"></div>
                    <div class="w-8 bg-pink-500 rounded-t-lg hover-lift" style="height: 65%;"></div>
                </div>
                <div class="flex justify-center space-x-8 mt-4 text-sm text-gray-500">
                    <span>Mon</span>
                    <span>Tue</span>
                    <span>Wed</span>
                    <span>Thu</span>
                    <span>Fri</span>
                    <span>Sat</span>
                    <span>Sun</span>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Task Status Distribution</h2>
                <div class="space-y-4">
                    <div>
                        <div class="flex justify-between mb-1">
                            <span class="text-sm font-medium text-gray-700">Completed</span>
                            <span class="text-sm font-medium text-gray-700"><?php echo round((count($completedTasks)/max($totalTasks,1))*100); ?>%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-green-600 h-2 rounded-full" style="width: <?php echo round((count($completedTasks)/max($totalTasks,1))*100); ?>%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between mb-1">
                            <span class="text-sm font-medium text-gray-700">In Progress</span>
                            <span class="text-sm font-medium text-gray-700"><?php echo round((count($inProgressTasks)/max($totalTasks,1))*100); ?>%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-600 h-2 rounded-full" style="width: <?php echo round((count($inProgressTasks)/max($totalTasks,1))*100); ?>%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between mb-1">
                            <span class="text-sm font-medium text-gray-700">Pending</span>
                            <span class="text-sm font-medium text-gray-700"><?php echo round((count($pendingTasks)/max($totalTasks,1))*100); ?>%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-yellow-500 h-2 rounded-full" style="width: <?php echo round((count($pendingTasks)/max($totalTasks,1))*100); ?>%"></div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-8">
                    <h3 class="font-bold text-gray-900 mb-3">Quick Actions</h3>
                    <div class="space-y-3">
                        <a href="customers.php" class="flex items-center p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition-all">
                            <i class="fas fa-user-plus text-blue-600 mr-3"></i>
                            <span class="text-gray-700">Create New Token</span>
                        </a>
                        <a href="tasks.php" class="flex items-center p-3 bg-green-50 hover:bg-green-100 rounded-lg transition-all">
                            <i class="fas fa-plus-circle text-green-600 mr-3"></i>
                            <span class="text-gray-700">View All Tasks</span>
                        </a>
                        <a href="#" class="flex items-center p-3 bg-purple-50 hover:bg-purple-100 rounded-lg transition-all">
                            <i class="fas fa-chart-bar text-purple-600 mr-3"></i>
                            <span class="text-gray-700">Generate Report</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Customers -->
            <div class="bg-white rounded-2xl shadow-lg hover-lift border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <h2 class="text-lg font-semibold text-gray-800">Recent Customers</h2>
                        <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">
                            <?php echo count($customers); ?> total
                        </span>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Token</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach (array_slice($customers, 0, 5) as $customer): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">
                                        <?php echo substr($customer['token'], 0, 15); ?>...
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php if ($customer['is_used']): ?>
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            <i class="fas fa-check-circle mr-1"></i>Used
                                        </span>
                                    <?php else: ?>
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                            <i class="fas fa-circle mr-1"></i>Active
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?php echo date('M d, Y', strtotime($customer['created_at'])); ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            
                            <?php if (empty($customers)): ?>
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-center text-gray-500 text-sm">
                                    No customers found
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 bg-gray-50 text-right">
                    <a href="customers.php" class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center justify-end">
                        View all customers <i class="fas fa-arrow-right ml-2 text-xs"></i>
                    </a>
                </div>
            </div>

            <!-- Recent Tasks -->
            <div class="bg-white rounded-2xl shadow-lg hover-lift border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <h2 class="text-lg font-semibold text-gray-800">Recent Tasks</h2>
                        <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full">
                            <?php echo $totalTasks; ?> total
                        </span>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deadline</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach (array_slice($tasks, 0, 5) as $task): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900 truncate max-w-xs">
                                        <?php echo htmlspecialchars(substr($task['title'], 0, 25)); ?>...
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php if ($task['status'] === 'Pending'): ?>
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                            <i class="fas fa-clock mr-1"></i>Pending
                                        </span>
                                    <?php elseif ($task['status'] === 'In Progress'): ?>
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                            <i class="fas fa-spinner mr-1"></i>In Progress
                                        </span>
                                    <?php else: ?>
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            <i class="fas fa-check mr-1"></i>Completed
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?php echo date('M d, Y', strtotime($task['deadline'])); ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            
                            <?php if (empty($tasks)): ?>
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-center text-gray-500 text-sm">
                                    No tasks found
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 bg-gray-50 text-right">
                    <a href="tasks.php" class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center justify-end">
                        View all tasks <i class="fas fa-arrow-right ml-2 text-xs"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Footer Stats -->
        <div class="mt-8 bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl shadow-lg p-6 text-white">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-center">
                <div>
                    <div class="text-2xl font-bold"><?php echo $totalCustomers; ?></div>
                    <div class="text-blue-100 text-sm">Active Users</div>
                </div>
                <div>
                    <div class="text-2xl font-bold"><?php echo $totalTasks; ?></div>
                    <div class="text-blue-100 text-sm">Tasks Processed</div>
                </div>
                <div>
                    <div class="text-2xl font-bold"><?php echo count($completedTasks); ?></div>
                    <div class="text-blue-100 text-sm">Tasks Completed</div>
                </div>
                <div>
                    <div class="text-2xl font-bold">98%</div>
                    <div class="text-blue-100 text-sm">Customer Satisfaction</div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>