<?php
// Utility functions for the application

function sanitizeInput($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

function formatPrice($price) {
    return 'LKR ' . number_format($price, 2);
}

function formatDate($date) {
    return date('F j, Y', strtotime($date));
}

function formatDateTime($datetime) {
    return date('F j, Y g:i A', strtotime($datetime));
}

function generateStars($rating) {
    $stars = '';
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= $rating) {
            $stars .= '★';
        } else {
            $stars .= '☆';
        }
    }
    return $stars;
}

function truncateText($text, $length = 100) {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . '...';
}

function redirectWithMessage($url, $message, $type = 'success') {
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type'] = $type;
    
    // Check if headers have already been sent
    if (headers_sent()) {
        // Use JavaScript redirect if headers already sent
        echo "<script>window.location.href = '$url';</script>";
        echo "<noscript><meta http-equiv='refresh' content='0;url=$url'></noscript>";
        exit();
    } else {
        header("Location: $url");
        exit();
    }
}

function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        $type = $_SESSION['flash_type'] ?? 'success';
        unset($_SESSION['flash_message'], $_SESSION['flash_type']);
        return ['message' => $message, 'type' => $type];
    }
    return null;
}

function isValidImage($file) {
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
    $maxSize = 5 * 1024 * 1024; // 5MB
    
    if (!in_array($file['type'], $allowedTypes)) {
        return ['valid' => false, 'message' => 'Only JPEG, PNG, and GIF images are allowed'];
    }
    
    if ($file['size'] > $maxSize) {
        return ['valid' => false, 'message' => 'Image size must be less than 5MB'];
    }
    
    return ['valid' => true];
}

function uploadImage($file, $uploadDir = 'uploads/') {
    $validation = isValidImage($file);
    if (!$validation['valid']) {
        return ['success' => false, 'message' => $validation['message']];
    }
    
    // Create upload directory if it doesn't exist
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '.' . $extension;
    $filepath = $uploadDir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => true, 'filename' => $filename, 'filepath' => $filepath];
    } else {
        return ['success' => false, 'message' => 'Failed to upload image'];
    }
}

function deleteImage($filename, $uploadDir = 'uploads/') {
    $filepath = $uploadDir . $filename;
    if (file_exists($filepath)) {
        return unlink($filepath);
    }
    return true;
}

function paginate($currentPage, $totalItems, $itemsPerPage, $baseUrl) {
    $totalPages = ceil($totalItems / $itemsPerPage);
    
    return [
        'current_page' => $currentPage,
        'total_pages' => $totalPages,
        'total_items' => $totalItems,
        'items_per_page' => $itemsPerPage,
        'has_previous' => $currentPage > 1,
        'has_next' => $currentPage < $totalPages,
        'previous_page' => max(1, $currentPage - 1),
        'next_page' => min($totalPages, $currentPage + 1),
        'base_url' => $baseUrl
    ];
}

function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function logActivity($action, $details = '') {
    // Simple activity logging - you can enhance this to log to database
    $logEntry = date('Y-m-d H:i:s') . " - User: " . ($_SESSION['username'] ?? 'Guest') . " - Action: $action";
    if ($details) {
        $logEntry .= " - Details: $details";
    }
    $logEntry .= "\n";
    
    // Log to file (create logs directory if it doesn't exist)
    $logDir = __DIR__ . '/../logs';
    if (!file_exists($logDir)) {
        mkdir($logDir, 0777, true);
    }
    
    file_put_contents($logDir . '/activity.log', $logEntry, FILE_APPEND | LOCK_EX);
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function generateRandomString($length = 10) {
    return bin2hex(random_bytes($length / 2));
}

function isAjaxRequest() {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit();
}

function getBaseUrl() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $script = $_SERVER['SCRIPT_NAME'];
    $path = dirname($script);
    
    return $protocol . '://' . $host . ($path === '/' ? '' : $path) . '/';
}

function requireLogin() {
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        if (isAjaxRequest()) {
            jsonResponse(['success' => false, 'message' => 'Login required'], 401);
        } else {
            redirectWithMessage('login.php', 'Please log in to continue', 'error');
        }
    }
}

function requireAdmin() {
    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        // Not logged in, redirect to admin login
        $_SESSION['admin_login_error'] = 'Please login with admin credentials to access this area.';
        if (isAjaxRequest()) {
            jsonResponse(['success' => false, 'message' => 'Admin login required'], 401);
        } else {
            // Check if we're already in admin directory
            $adminLoginPath = (strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false) ? 'login.php' : 'admin/login.php';
            header('Location: ' . $adminLoginPath);
            exit();
        }
    }
    
    // Logged in but check if admin
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        if (isAjaxRequest()) {
            jsonResponse(['success' => false, 'message' => 'Admin access required'], 403);
        } else {
            $_SESSION['admin_login_error'] = 'Admin access required. Only administrators can access this area.';
            $adminLoginPath = (strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false) ? 'login.php' : 'admin/login.php';
            header('Location: ' . $adminLoginPath);
            exit();
        }
    }
}
?>
