<?php
// Handle logout before any output
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include dependencies with error handling
try {
    require_once 'includes/auth.php';
    require_once 'includes/functions.php';
} catch (Exception $e) {
    // If includes fail, do basic logout
    session_destroy();
    header('Location: index.php');
    exit();
}

try {
    $auth = new Auth();
    
    if ($auth->isLoggedIn()) {
        $username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Unknown';
        $auth->logout();
        
        // Log activity if function exists
        if (function_exists('logActivity')) {
            logActivity('User logout', "Username: $username");
        }
        
        redirectWithMessage('index.php', 'You have been logged out successfully', 'success');
    } else {
        redirectWithMessage('index.php', 'You are not logged in', 'error');
    }
} catch (Exception $e) {
    // Fallback logout on any error
    session_destroy();
    header('Location: index.php');
    exit();
}
?>
