<?php
// admin/tasks.php
require_once '../includes/auth.php';
require_once '../includes/functions.php';
require_once '../config/database.php';
requireAdminAuth();

$message = '';
$error = '';

// Handle task status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $taskId = $_POST['task_id'];
    $status = $_POST['status'];
    
    try {
        $stmt = $pdo->prepare("UPDATE tasks SET status = ? WHERE id = ?");
        $stmt->execute([$status, $taskId]);
        $message = 'Task status updated successfully!';
    } catch (PDOException $e) {
        $error = 'Error updating task: ' . $e->getMessage();
    }
}

// Handle result file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_result'])) {
    $taskId = $_POST['task_id'];
    $resultFile = $_FILES['result_file'];
    
    if ($resultFile['error'] === UPLOAD_ERR_OK) {
        $fileName = uniqid() . '_' . basename($resultFile['name']);
        $targetPath = '../uploads/results/' . $fileName;
        
        if (move_uploaded_file($resultFile['tmp_name'], $targetPath)) {
            try {
                $stmt = $pdo->prepare("UPDATE tasks SET result_file = ?, status = 'Completed' WHERE id = ?");
                $stmt->execute([$fileName, $taskId]);
                $message = 'Result file uploaded successfully!';
            } catch (PDOException $e) {
                $error = 'Error saving file info: ' . $e->getMessage();
                // Delete uploaded file if database update fails
                unlink($targetPath);
            }
        } else {
            $error = 'Failed to move uploaded file';
        }
    } else {
        $error = 'File upload error';
    }
}

// Handle preview link generation/update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['set_preview_link'])) {
    $taskId = $_POST['task_id'];
    $previewLink = trim($_POST['preview_link']);
    
    try {
        $stmt = $pdo->prepare("UPDATE tasks SET preview_link = ? WHERE id = ?");
        $stmt->execute([$previewLink, $taskId]);
        $message = 'Preview link updated successfully!';
    } catch (PDOException $e) {
        $error = 'Error updating preview link: ' . $e->getMessage();
    }
}

// Fetch all tasks
$tasks = getAllTasks($pdo);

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
    <title>Manage Tasks - Joki Tugas</title>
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
        .priority-high {
            background-color: #fee2e2;
            color: #991b1b;
        }
        .priority-medium {
            background-color: #fef3c7;
            color: #92400e;
        }
        .priority-low {
            background-color: #dcfce7;
            color: #166534;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-blue-50 min-h-screen font-['Inter']">
    <!-- Background Elements -->
    <div class="absolute inset-0 overflow-hidden -z-10">
        <div class="absolute top-0 right-0 w-1/3 h-full bg-gradient-to-l from-purple-500/5 to-transparent"></div>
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
                        <a href="customers.php" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
                            <i class="fas fa-users mr-2"></i>Customers
                        </a>
                        <a href="#" class="border-b-2 border-blue-600 text-gray-900 inline-flex items-center px-1 pt-1 text-sm font-medium">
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
                    <h1 class="text-3xl font-bold text-gray-900">Manage Tasks</h1>
                    <p class="text-gray-600 mt-2">View and manage all submitted tasks</p>
                </div>
                <div class="mt-4 md:mt-0 flex space-x-3">
                    <div class="relative">
                        <input 
                            type="text" 
                            placeholder="Search tasks..." 
                            class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                    <button class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-50 transition-all">
                        <i class="fas fa-filter"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Success/Error Messages -->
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
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift stat-card border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Total Tasks</p>
                        <h3 class="text-2xl font-bold text-gray-900 mt-1"><?php echo $totalTasks; ?></h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center">
                        <i class="fas fa-tasks text-blue-600 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift stat-card border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Pending</p>
                        <h3 class="text-2xl font-bold text-gray-900 mt-1"><?php echo count($pendingTasks); ?></h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-yellow-100 flex items-center justify-center">
                        <i class="fas fa-clock text-yellow-600 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift stat-card border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">In Progress</p>
                        <h3 class="text-2xl font-bold text-gray-900 mt-1"><?php echo count($inProgressTasks); ?></h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center">
                        <i class="fas fa-spinner text-blue-600 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift stat-card border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Completed</p>
                        <h3 class="text-2xl font-bold text-gray-900 mt-1"><?php echo count($completedTasks); ?></h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center">
                        <i class="fas fa-check-circle text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tasks Table -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover-lift border border-gray-100">
            <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                    <h2 class="text-xl font-bold text-gray-900">All Tasks</h2>
                    <div class="mt-2 md:mt-0 flex items-center space-x-2">
                        <span class="text-sm text-gray-500">
                            Showing <?php echo count($tasks); ?> tasks
                        </span>
                    </div>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Task</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deadline</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Preview</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($tasks as $task): ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars(substr($task['title'], 0, 30)); ?>...</div>
                                <div class="text-sm text-gray-500 mt-1 line-clamp-1">
                                    <?php echo htmlspecialchars(substr($task['description'], 0, 50)); ?>...
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 text-xs font-bold mr-2">
                                        C#
                                    </div>
                                    Customer #<?php echo $task['customer_id']; ?>
                                </div>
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
                                <?php if (!empty($task['preview_link'])): ?>
                                    <a href="<?php echo htmlspecialchars($task['preview_link']); ?>" target="_blank" 
                                       class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 px-3 py-1 rounded-lg text-sm transition-all">
                                        <i class="fas fa-external-link-alt mr-1"></i>View
                                    </a>
                                <?php else: ?>
                                    <span class="text-xs bg-gray-100 text-gray-800 px-2 py-1 rounded-full">
                                        Not Set
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <button 
                                        onclick="openTaskModal(<?php echo $task['id']; ?>, '<?php echo htmlspecialchars($task['title']); ?>', '<?php echo htmlspecialchars($task['preview_link'] ?? ''); ?>')"
                                        class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 p-2 rounded-lg transition-all"
                                        title="Manage task">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <?php if ($task['file_upload']): ?>
                                        <a href="../uploads/tasks/<?php echo htmlspecialchars($task['file_upload']); ?>" 
                                           target="_blank" 
                                           class="text-green-600 hover:text-green-900 bg-green-50 hover:bg-green-100 p-2 rounded-lg transition-all"
                                           title="Download original file">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    <?php endif; ?>
                                    <?php if ($task['result_file']): ?>
                                        <a href="../uploads/results/<?php echo htmlspecialchars($task['result_file']); ?>" 
                                           target="_blank" 
                                           class="text-purple-600 hover:text-purple-900 bg-purple-50 hover:bg-purple-100 p-2 rounded-lg transition-all"
                                           title="Download result">
                                            <i class="fas fa-file-download"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($tasks)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-tasks text-4xl text-gray-300 mb-4"></i>
                                    <h3 class="text-lg font-medium text-gray-900 mb-1">No tasks found</h3>
                                    <p class="text-gray-500">There are currently no tasks to display.</p>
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
                        Showing <span class="font-medium">1</span> to <span class="font-medium"><?php echo min(10, count($tasks)); ?></span> of <span class="font-medium"><?php echo count($tasks); ?></span> tasks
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

    <!-- Task Management Modal -->
    <div id="taskModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md">
            <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white rounded-t-2xl">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-800">Manage Task</h3>
                    <button 
                        type="button" 
                        onclick="document.getElementById('taskModal').classList.add('hidden')"
                        class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <p id="modalTaskTitle" class="text-gray-600 text-sm mt-1"></p>
            </div>
            <form method="POST" enctype="multipart/form-data" class="p-6">
                <input type="hidden" id="taskIdInput" name="task_id">
                
                <div class="mb-5">
                    <label for="status" class="block text-gray-700 font-medium mb-2">Update Status</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-sync-alt text-gray-400"></i>
                        </div>
                        <select 
                            id="status" 
                            name="status" 
                            class="w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white/80 backdrop-blur-sm">
                            <option value="Pending">Pending</option>
                            <option value="In Progress">In Progress</option>
                            <option value="Completed">Completed</option>
                        </select>
                    </div>
                </div>
                
                <div class="mb-5">
                    <label for="preview_link" class="block text-gray-700 font-medium mb-2">Preview Link</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-link text-gray-400"></i>
                        </div>
                        <input 
                            type="url" 
                            id="preview_link" 
                            name="preview_link" 
                            placeholder="https://example.com/preview"
                            class="w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white/80 backdrop-blur-sm">
                    </div>
                    <p class="text-gray-500 text-sm mt-1 flex items-center">
                        <i class="fas fa-info-circle mr-2"></i>Enter external preview link
                    </p>
                </div>
                
                <div class="mb-6">
                    <label for="result_file" class="block text-gray-700 font-medium mb-2">Upload Result File</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-file-upload text-gray-400"></i>
                        </div>
                        <input 
                            type="file" 
                            id="result_file" 
                            name="result_file" 
                            accept=".doc,.docx,.ppt,.pptx"
                            class="w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white/80 backdrop-blur-sm">
                    </div>
                    <p class="text-gray-500 text-sm mt-1 flex items-center">
                        <i class="fas fa-file-word text-blue-500 mr-2"></i>
                        Supported formats: DOC, DOCX, PPT, PPTX
                    </p>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button 
                        type="button" 
                        onclick="document.getElementById('taskModal').classList.add('hidden')"
                        class="px-5 py-2.5 text-gray-700 hover:bg-gray-100 rounded-lg transition font-medium border border-gray-300">
                        Cancel
                    </button>
                    <button 
                        type="submit" 
                        name="update_status"
                        class="px-5 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium shadow-md hover:shadow-lg">
                        <i class="fas fa-sync-alt mr-2"></i>Update Status
                    </button>
                    <button 
                        type="submit" 
                        name="set_preview_link"
                        class="px-5 py-2.5 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition font-medium shadow-md hover:shadow-lg">
                        <i class="fas fa-link mr-2"></i>Set Preview
                    </button>
                    <button 
                        type="submit" 
                        name="upload_result"
                        class="px-5 py-2.5 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-medium shadow-md hover:shadow-lg">
                        <i class="fas fa-upload mr-2"></i>Upload & Complete
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openTaskModal(taskId, taskTitle, previewLink) {
            document.getElementById('taskIdInput').value = taskId;
            document.getElementById('modalTaskTitle').textContent = taskTitle;
            document.getElementById('preview_link').value = previewLink;
            document.getElementById('taskModal').classList.remove('hidden');
        }
        
        // Close modal when clicking outside
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('taskModal');
            if (modal) {
                modal.addEventListener('click', function(e) {
                    if (e.target === modal) {
                        modal.classList.add('hidden');
                    }
                });
            }
            
            // Auto hide alerts after 5 seconds
            setTimeout(function() {
                const alerts = document.querySelectorAll('.bg-green-50, .bg-red-50');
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