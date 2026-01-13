<?php
// preview.php
require_once 'config/database.php';

$token = $_GET['token'] ?? '';

if (empty($token)) {
    die('Invalid preview link');
}

try {
    // Get task with preview link
    $stmt = $pdo->prepare("
        SELECT t.*, c.id as customer_id 
        FROM tasks t 
        JOIN customers c ON t.customer_id = c.id 
        WHERE t.preview_link = ? AND t.preview_status = 'Ready'
    ");
    $stmt->execute([$token]);
    $task = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$task) {
        die('Preview not found or not ready');
    }
} catch (PDOException $e) {
    die('Database error: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview - <?php echo htmlspecialchars($task['title']); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 py-8">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="bg-blue-600 p-6">
                <h1 class="text-2xl font-bold text-white">Task Preview</h1>
                <p class="text-blue-100">Review your work before final delivery</p>
            </div>
            
            <div class="p-6">
                <div class="mb-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-2"><?php echo htmlspecialchars($task['title']); ?></h2>
                    <p class="text-gray-600"><?php echo nl2br(htmlspecialchars($task['description'])); ?></p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-bold text-gray-700 mb-2">Original File</h3>
                        <?php if ($task['file_upload']): ?>
                            <a href="uploads/tasks/<?php echo htmlspecialchars($task['file_upload']); ?>" 
                               target="_blank" 
                               class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-file-word text-blue-500 mr-2"></i>
                                <?php echo htmlspecialchars($task['file_upload']); ?>
                            </a>
                        <?php else: ?>
                            <p class="text-gray-500">No original file uploaded</p>
                        <?php endif; ?>
                    </div>
                    
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-bold text-gray-700 mb-2">Deadline</h3>
                        <p><?php echo date('F j, Y \a\t g:i A', strtotime($task['deadline'])); ?></p>
                    </div>
                </div>
                
                <div class="border-t border-gray-200 pt-6">
                    <h3 class="font-bold text-gray-700 mb-4">Preview Status</h3>
                    <div class="flex items-center">
                        <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">
                            <i class="fas fa-check-circle mr-1"></i> Ready for Review
                        </span>
                        <p class="ml-4 text-gray-600">Your task is ready for preview. Please review and provide feedback.</p>
                    </div>
                </div>
                
                <div class="mt-8 flex justify-end space-x-4">
                    <button onclick="window.print()" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition">
                        <i class="fas fa-print mr-2"></i>Print Preview
                    </button>
                    <a href="customer/" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
        
        <div class="mt-6 text-center text-gray-500 text-sm">
            <p>This preview link is valid for this specific task only.</p>
        </div>
    </div>
</body>
</html>