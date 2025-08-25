<?php
// Admin area index - redirects to appropriate page based on authentication
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/auth.php';
require_once '../includes/functions.php';

$auth = new Auth();
$isLoggedIn = $auth->isLoggedIn();

// Check if user is logged in and is admin
if ($isLoggedIn && isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    // Redirect to dashboard
    header('Location: dashboard.php');
} else {
    // Redirect to admin login
    header('Location: login.php');
}
exit();
?>
