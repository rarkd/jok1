<?php
// customer/submit_task.php
require_once '../includes/auth.php';
require_once '../includes/functions.php';
require_once '../config/database.php';
requireCustomerAuth();

$customerId = $_SESSION['customer_id'];
$error = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $deadline = $_POST['deadline'];
    $file = $_FILES['file_upload'];
    
    // Validate inputs
    if (empty($title) || empty($description) || empty($deadline)) {
        $error = 'Please fill in all required fields';
    } elseif (strtotime($deadline) <= time()) {
        $error = 'Deadline must be in the future';
    } elseif (!validateFileUpload($file)) {
        $error = 'Invalid file. Please upload a Word (.doc, .docx) or PowerPoint (.ppt, .pptx) document (max 10MB)';
    } else {
        // Process file upload
        $fileName = uniqid() . '_' . basename($file['name']);
        $targetPath = '../uploads/tasks/' . $fileName;
        
        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            try {
                // Save task to database
                $stmt = $pdo->prepare("
                    INSERT INTO tasks (customer_id, title, description, deadline, file_upload) 
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([$customerId, $title, $description, $deadline, $fileName]);
                $message = 'Task submitted successfully!';
            } catch (PDOException $e) {
                $error = 'Database error: ' . $e->getMessage();
                // Delete uploaded file if database insert fails
                unlink($targetPath);
            }
        } else {
            $error = 'Failed to upload file. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Task - Joki Tugas</title>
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
        .dropzone {
            transition: all 0.3s ease;
            border-style: dashed;
        }
        .dropzone.drag-over {
            border-color: #3b82f6;
            background-color: #dbeafe;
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
                            <i class="fas fa-plus-circle mr-2"></i>Submit Task
                        </a>
                        <a href="view_tasks.php" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
                            <i class="fas fa-list mr-2"></i>My Tasks
                        </a>
                    </div>
                </div>
                <div class="flex items-center">
                    <div class="ml-3 relative flex items-center space-x-4">
                        <span class="text-gray-700 font-medium">Customer #<?php echo $customerId; ?></span>
                        <a href="logout.php" class="bg-red-50 hover:bg-red-100 text-red-600 px-4 py-2 rounded-lg font-medium flex items-center transition-all">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold text-gray-900">Submit New Task</h1>
            <p class="text-gray-600 mt-2">Fill out the form below to submit your assignment</p>
        </div>

        <!-- Success/Error Messages -->
        <?php if ($error): ?>
            <div class="bg-red-50 border border-red-200 text-red-800 p-5 rounded-2xl mb-8 flex items-center shadow-sm">
                <i class="fas fa-exclamation-circle text-red-600 text-xl mr-4"></i>
                <div><?php echo htmlspecialchars($error); ?></div>
            </div>
        <?php endif; ?>

        <?php if ($message): ?>
            <div class="bg-green-50 border border-green-200 text-green-800 p-5 rounded-2xl mb-8 flex items-center shadow-sm">
                <i class="fas fa-check-circle text-green-600 text-xl mr-4"></i>
                <div>
                    <strong><?php echo htmlspecialchars($message); ?></strong>
                    <p class="mt-1 text-sm">Your task has been received and will be processed shortly.</p>
                </div>
            </div>
        <?php endif; ?>

        <!-- Submission Form -->
        <div class="bg-white rounded-2xl shadow-lg p-8 hover-lift border border-gray-100">
            <form method="POST" enctype="multipart/form-data" id="taskForm">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Left Column -->
                    <div>
                        <div class="mb-6">
                            <label for="title" class="block text-gray-700 font-medium mb-3">
                                <i class="fas fa-heading text-blue-600 mr-2"></i>Task Title *
                            </label>
                            <input 
                                type="text" 
                                id="title" 
                                name="title" 
                                required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all bg-white/80 backdrop-blur-sm"
                                placeholder="Enter a descriptive title for your task">
                        </div>
                        
                        <div class="mb-6">
                            <label for="description" class="block text-gray-700 font-medium mb-3">
                                <i class="fas fa-align-left text-blue-600 mr-2"></i>Description *
                            </label>
                            <textarea 
                                id="description" 
                                name="description" 
                                rows="6" 
                                required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all bg-white/80 backdrop-blur-sm"
                                placeholder="Describe your requirements in detail..."></textarea>
                            <p class="text-gray-500 text-sm mt-2">Include specific instructions, formatting requirements, and any special notes.</p>
                        </div>
                    </div>
                    
                    <!-- Right Column -->
                    <div>
                        <div class="mb-6">
                            <label for="deadline" class="block text-gray-700 font-medium mb-3">
                                <i class="fas fa-calendar-alt text-blue-600 mr-2"></i>Deadline *
                            </label>
                            <input 
                                type="datetime-local" 
                                id="deadline" 
                                name="deadline" 
                                required
                                min="<?php echo date('Y-m-d\TH:i'); ?>"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all bg-white/80 backdrop-blur-sm">
                            <p class="text-gray-500 text-sm mt-2">Set a realistic deadline for your task.</p>
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-gray-700 font-medium mb-3">
                                <i class="fas fa-file-upload text-blue-600 mr-2"></i>Upload File *
                            </label>
                            <div id="dropZone" class="dropzone flex flex-col items-center justify-center w-full h-48 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-gray-100 transition-all p-6">
                                <div class="text-center">
                                    <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-3"></i>
                                    <p class="text-lg font-medium text-gray-700 mb-1">Drag & drop files here</p>
                                    <p class="text-gray-500 text-sm mb-3">or</p>
                                    <button type="button" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-all">
                                        <i class="fas fa-folder-open mr-2"></i>Browse Files
                                    </button>
                                    <p class="text-gray-500 text-xs mt-3">DOC, DOCX, PPT, PPTX (MAX. 10MB)</p>
                                </div>
                                <input id="file_upload" name="file_upload" type="file" class="hidden" 
                                       accept=".doc,.docx,.ppt,.pptx,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation" 
                                       required />
                            </div>
                            <div id="fileInfo" class="mt-3 text-sm text-gray-600 hidden">
                                <i class="fas fa-file mr-2"></i>Selected file: <span id="fileName" class="font-medium"></span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end pt-4">
                    <button 
                        type="submit" 
                        class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-8 py-3 rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all font-medium shadow-lg hover:shadow-xl pulse-animation flex items-center">
                        <i class="fas fa-paper-plane mr-3"></i>Submit Task
                    </button>
                </div>
            </form>
        </div>

        <!-- Guidelines Section -->
        <div class="mt-8 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl shadow-lg p-6 border border-blue-100">
            <h3 class="font-bold text-blue-800 text-lg mb-4 flex items-center">
                <i class="fas fa-info-circle mr-3"></i>Submission Guidelines
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex items-start">
                    <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 mr-3 flex-shrink-0">
                        <i class="fas fa-check text-sm"></i>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-800">Detailed Instructions</h4>
                        <p class="text-gray-600 text-sm mt-1">Provide clear and comprehensive requirements for better results.</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 mr-3 flex-shrink-0">
                        <i class="fas fa-clock text-sm"></i>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-800">Realistic Deadlines</h4>
                        <p class="text-gray-600 text-sm mt-1">Set achievable deadlines to ensure quality work.</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 mr-3 flex-shrink-0">
                        <i class="fas fa-file-contract text-sm"></i>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-800">File Size Limit</h4>
                        <p class="text-gray-600 text-sm mt-1">Keep files under 10MB for faster uploading.</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 mr-3 flex-shrink-0">
                        <i class="fas fa-file-word text-sm"></i>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-800">Supported Formats</h4>
                        <p class="text-gray-600 text-sm mt-1">Only Word (.doc, .docx) and PowerPoint (.ppt, .pptx) files.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tips Section -->
        <div class="mt-6 bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
            <h3 class="font-bold text-gray-800 text-lg mb-4">Pro Tips for Better Results</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-green-50 p-4 rounded-lg border border-green-100">
                    <div class="flex items-center">
                        <i class="fas fa-lightbulb text-green-600 mr-2"></i>
                        <h4 class="font-medium text-green-800">Be Specific</h4>
                    </div>
                    <p class="text-green-700 text-sm mt-2">Include examples or references to guide the expert.</p>
                </div>
                <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-100">
                    <div class="flex items-center">
                        <i class="fas fa-stopwatch text-yellow-600 mr-2"></i>
                        <h4 class="font-medium text-yellow-800">Plan Ahead</h4>
                    </div>
                    <p class="text-yellow-700 text-sm mt-2">Submit tasks early to allow for revisions if needed.</p>
                </div>
                <div class="bg-purple-50 p-4 rounded-lg border border-purple-100">
                    <div class="flex items-center">
                        <i class="fas fa-comments text-purple-600 mr-2"></i>
                        <h4 class="font-medium text-purple-800">Communicate</h4>
                    </div>
                    <p class="text-purple-700 text-sm mt-2">Add comments about preferred style or formatting.</p>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Set minimum datetime to current time + 1 hour
        const now = new Date();
        now.setHours(now.getHours() + 1);
        const formattedDate = now.toISOString().slice(0, 16);
        document.getElementById('deadline').min = formattedDate;
        
        // Drag and drop functionality
        document.addEventListener('DOMContentLoaded', function() {
            const dropZone = document.getElementById('dropZone');
            const fileInput = document.getElementById('file_upload');
            const fileInfo = document.getElementById('fileInfo');
            const fileName = document.getElementById('fileName');
            const browseButton = dropZone.querySelector('button');
            
            // Prevent default drag behaviors
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                dropZone.addEventListener(eventName, preventDefaults, false);
                document.body.addEventListener(eventName, preventDefaults, false);
            });
            
            // Highlight drop area when item is dragged over it
            ['dragenter', 'dragover'].forEach(eventName => {
                dropZone.addEventListener(eventName, highlight, false);
            });
            
            ['dragleave', 'drop'].forEach(eventName => {
                dropZone.addEventListener(eventName, unhighlight, false);
            });
            
            // Handle dropped files
            dropZone.addEventListener('drop', handleDrop, false);
            
            // Handle browse button click
            browseButton.addEventListener('click', function(e) {
                e.preventDefault();
                fileInput.click();
            });
            
            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }
            
            function highlight(e) {
                dropZone.classList.add('drag-over');
            }
            
            function unhighlight(e) {
                dropZone.classList.remove('drag-over');
            }
            
            function handleDrop(e) {
                const dt = e.dataTransfer;
                const files = dt.files;
                
                if (files.length) {
                    fileInput.files = files;
                    showFileInfo(files[0]);
                    validateSelectedFile(files[0]);
                }
            }
            
            // Handle file selection via click
            fileInput.addEventListener('change', function() {
                if (this.files.length) {
                    showFileInfo(this.files[0]);
                    validateSelectedFile(this.files[0]);
                }
            });
            
            function showFileInfo(file) {
                fileName.textContent = file.name + ' (' + formatFileSize(file.size) + ')';
                fileInfo.classList.remove('hidden');
            }
            
            function validateSelectedFile(file) {
                // Valid extensions
                const validExtensions = ['doc', 'docx', 'ppt', 'pptx'];
                const fileName = file.name.toLowerCase();
                const fileExtension = fileName.split('.').pop();
                const maxSize = 10 * 1024 * 1024; // 10MB
                
                // Check file size
                if (file.size > maxSize) {
                    alert('File size exceeds maximum limit of 10MB');
                    fileInput.value = '';
                    fileInfo.classList.add('hidden');
                    return false;
                }
                
                // Check file extension
                if (!validExtensions.includes(fileExtension)) {
                    alert('Invalid file type. Please upload Word (.doc, .docx) or PowerPoint (.ppt, .pptx) files only.');
                    fileInput.value = '';
                    fileInfo.classList.add('hidden');
                    return false;
                }
                
                return true;
            }
            
            function formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }
        });
    </script>
</body>
</html>