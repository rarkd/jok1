<?php
// customer/index.php
require_once '../includes/auth.php';
require_once '../includes/functions.php';
requireCustomerAuth();

$customerId = $_SESSION['customer_id'];

// Fetch customer tasks
$tasks = getCustomerTasks($pdo, $customerId);

// Count task statistics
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
    <title>Customer Dashboard - Joki Tugas</title>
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
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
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
                        <a href="#" class="border-b-2 border-blue-600 text-gray-900 inline-flex items-center px-1 pt-1 text-sm font-medium">
                            <i class="fas fa-home mr-2"></i>Dashboard
                        </a>
                        <a href="submit_task.php" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
                            <i class="fas fa-plus-circle mr-2"></i>Submit Task
                        </a>
                        <a href="view_tasks.php" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
                            <i class="fas fa-list mr-2"></i>My Tasks
                        </a>
                    </div>
                </div>
                <div class="flex items-center">
                    <div class="ml-3 relative flex items-center space-x-4">
                        <div class="flex items-center">
                            <span class="pulse-dot mr-2"></span>
                            <span class="text-gray-700 font-medium">Customer #<?php echo $customerId; ?></span>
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
                    <h1 class="text-3xl font-bold text-gray-900">Welcome to Your Dashboard</h1>
                    <p class="text-gray-600 mt-2">Submit your assignments and track their progress here</p>
                </div>
                <div class="mt-4 md:mt-0">
                    <a href="submit_task.php" class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-3 rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all font-medium shadow-lg hover:shadow-xl flex items-center">
                        <i class="fas fa-plus-circle mr-2"></i>New Task
                    </a>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift stat-card border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Total Tasks</p>
                        <h3 class="text-3xl font-bold text-gray-900 mt-2"><?php echo $totalTasks; ?></h3>
                        <p class="text-blue-600 text-sm mt-1 flex items-center">
                            <i class="fas fa-chart-line mr-1"></i> <?php echo $totalTasks > 0 ? round((count($completedTasks)/max($totalTasks,1))*100) : 0; ?>% completed
                        </p>
                    </div>
                    <div class="w-14 h-14 rounded-xl bg-blue-100 flex items-center justify-center">
                        <i class="fas fa-tasks text-blue-600 text-2xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift stat-card border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Pending</p>
                        <h3 class="text-3xl font-bold text-gray-900 mt-2"><?php echo count($pendingTasks); ?></h3>
                        <p class="text-yellow-600 text-sm mt-1 flex items-center">
                            <i class="fas fa-clock mr-1"></i> Awaiting review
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
                        <p class="text-gray-500 text-sm font-medium">In Progress</p>
                        <h3 class="text-3xl font-bold text-gray-900 mt-2"><?php echo count($inProgressTasks); ?></h3>
                        <p class="text-blue-600 text-sm mt-1 flex items-center">
                            <i class="fas fa-spinner mr-1"></i> Being processed
                        </p>
                    </div>
                    <div class="w-14 h-14 rounded-xl bg-blue-100 flex items-center justify-center">
                        <i class="fas fa-cogs text-blue-600 text-2xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift stat-card border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Completed</p>
                        <h3 class="text-3xl font-bold text-gray-900 mt-2"><?php echo count($completedTasks); ?></h3>
                        <p class="text-green-600 text-sm mt-1 flex items-center">
                            <i class="fas fa-check-circle mr-1"></i> Ready for download
                        </p>
                    </div>
                    <div class="w-14 h-14 rounded-xl bg-green-100 flex items-center justify-center">
                        <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Tasks -->
        <div class="bg-white rounded-2xl shadow-lg hover-lift border border-gray-100">
            <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                    <h2 class="text-xl font-bold text-gray-900">Your Recent Tasks</h2>
                    <div class="mt-2 md:mt-0 flex items-center">
                        <div class="relative">
                            <input 
                                type="text" 
                                placeholder="Search tasks..." 
                                class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm"
                            >
                            <i class="fas fa-search absolute left-3 top-2.5 text-gray-400"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Task</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deadline</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Preview</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach (array_slice($tasks, 0, 5) as $task): ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars(substr($task['title'], 0, 30)); ?>...</div>
                                <div class="text-sm text-gray-500 mt-1">
                                    <?php echo date('M d, Y', strtotime($task['created_at'])); ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if ($task['status'] === 'Pending'): ?>
                                    <span class="status-badge bg-yellow-100 text-yellow-800">
                                        <i class="fas fa-clock mr-1"></i>Pending
                                    </span>
                                <?php elseif ($task['status'] === 'In Progress'): ?>
                                    <span class="status-badge bg-blue-100 text-blue-800">
                                        <i class="fas fa-spinner mr-1"></i>In Progress
                                    </span>
                                <?php else: ?>
                                    <span class="status-badge bg-green-100 text-green-800">
                                        <i class="fas fa-check mr-1"></i>Completed
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    <?php echo date('M d, Y', strtotime($task['deadline'])); ?>
                                </div>
                                <div class="text-xs text-gray-500">
                                    <?php 
                                    $deadline = new DateTime($task['deadline']);
                                    $now = new DateTime();
                                    $interval = $now->diff($deadline);
                                    if ($deadline < $now) {
                                        echo "Overdue";
                                    } else {
                                        echo $interval->days . " days left";
                                    }
                                    ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if (!empty($task['preview_link'])): ?>
                                    <a href="<?php echo htmlspecialchars($task['preview_link']); ?>" target="_blank" 
                                       class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 px-3 py-1 rounded-lg text-sm transition-all">
                                        <i class="fas fa-eye mr-1"></i>Preview
                                    </a>
                                <?php else: ?>
                                    <span class="text-xs bg-gray-100 text-gray-800 px-2 py-1 rounded-full">
                                        Not Available
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <?php if ($task['status'] === 'Completed' && $task['result_file']): ?>
                                    <a href="../uploads/results/<?php echo htmlspecialchars($task['result_file']); ?>" 
                                       target="_blank" 
                                       class="text-green-600 hover:text-green-900 bg-green-50 hover:bg-green-100 px-3 py-2 rounded-lg transition-all flex items-center">
                                        <i class="fas fa-download mr-1"></i>Download
                                    </a>
                                <?php elseif (!empty($task['preview_link'])): ?>
                                    <a href="<?php echo htmlspecialchars($task['preview_link']); ?>" 
                                       target="_blank" 
                                       class="text-purple-600 hover:text-purple-900 bg-purple-50 hover:bg-purple-100 px-3 py-2 rounded-lg transition-all flex items-center">
                                        <i class="fas fa-eye mr-1"></i>Preview
                                    </a>
                                <?php else: ?>
                                    <span class="text-gray-400 text-sm flex items-center">
                                        <i class="fas fa-clock mr-1"></i>Waiting
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($tasks)): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-tasks text-4xl text-gray-300 mb-4"></i>
                                    <h3 class="text-lg font-medium text-gray-900 mb-2">No tasks found</h3>
                                    <p class="text-gray-500 mb-4">You haven't submitted any tasks yet.</p>
                                    <a href="submit_task.php" class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-5 py-2.5 rounded-lg hover:from-blue-700 hover:to-indigo-700 transition-all font-medium shadow-md hover:shadow-lg flex items-center">
                                        <i class="fas fa-plus-circle mr-2"></i>Submit your first task
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 text-right">
                <a href="view_tasks.php" class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center justify-end">
                    View all tasks <i class="fas fa-arrow-right ml-2 text-xs"></i>
                </a>
            </div>
        </div>

        <!-- How It Works -->
        <div class="mt-8 bg-gradient-to-r from-white to-blue-50 rounded-2xl shadow-lg p-6 border border-gray-100">
            <h2 class="text-xl font-bold text-gray-900 mb-6">How to Use This Service</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 hover-lift">
                    <div class="w-12 h-12 rounded-xl gradient-bg flex items-center justify-center mb-4">
                        <i class="fas fa-upload text-white text-xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 text-lg mb-2">1. Submit Your Task</h3>
                    <p class="text-gray-600 text-sm">Upload your document with clear instructions and requirements. Include all necessary details for accurate processing.</p>
                </div>
                <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 hover-lift">
                    <div class="w-12 h-12 rounded-xl gradient-bg flex items-center justify-center mb-4">
                        <i class="fas fa-sync-alt text-white text-xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 text-lg mb-2">2. Track Progress</h3>
                    <p class="text-gray-600 text-sm">Monitor your task status through your dashboard. You'll receive updates as your assignment progresses.</p>
                </div>
                <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 hover-lift">
                    <div class="w-12 h-12 rounded-xl gradient-bg flex items-center justify-center mb-4">
                        <i class="fas fa-download text-white text-xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 text-lg mb-2">3. Download Results</h3>
                    <p class="text-gray-600 text-sm">Get your completed assignment delivered to your dashboard. Download and review your finished work.</p>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="mt-8 bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl shadow-lg p-6 text-white">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-center">
                <div>
                    <div class="text-2xl font-bold"><?php echo $totalTasks; ?></div>
                    <div class="text-blue-100 text-sm">Tasks Submitted</div>
                </div>
                <div>
                    <div class="text-2xl font-bold"><?php echo count($completedTasks); ?></div>
                    <div class="text-blue-100 text-sm">Tasks Completed</div>
                </div>
                <div>
                    <div class="text-2xl font-bold"><?php echo $totalTasks > 0 ? round((count($completedTasks)/max($totalTasks,1))*100) : 0; ?>%</div>
                    <div class="text-blue-100 text-sm">Success Rate</div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>