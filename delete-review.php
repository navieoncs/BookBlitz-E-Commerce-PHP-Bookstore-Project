<?php
// Handle authentication and deletion BEFORE any output
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Enable error display for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'includes/auth.php';
require_once 'includes/functions.php';
require_once 'models/Review.php';

$auth = new Auth();
requireLogin();

// Get current user info
$currentUser = $auth->getCurrentUser();

// Debug output (will be visible if there's an error)
if (!$currentUser) {
    die("Error: Current user not found");
}

echo "<!-- Debug: User ID: " . $currentUser['id'] . ", Role: " . $currentUser['role'] . " -->";

$review = new Review();

// Get review ID
$reviewId = isset($_GET['id']) ? intval($_GET['id']) : 0;
echo "<!-- Debug: Review ID: $reviewId -->";

$reviewData = $review->getReviewById($reviewId);

if (!$reviewData) {
    redirectWithMessage('reviews.php', 'Review not found', 'error');
}

echo "<!-- Debug: Review Owner: " . $reviewData['user_id'] . " -->";

// Check if user owns this review or is admin
if ($reviewData['user_id'] != $currentUser['id'] && $currentUser['role'] !== 'admin') {
    echo "<!-- Debug: Permission denied - User " . $currentUser['id'] . " role " . $currentUser['role'] . " trying to delete review owned by " . $reviewData['user_id'] . " -->";
    redirectWithMessage('reviews.php', 'You can only delete your own reviews', 'error');
}

echo "<!-- Debug: Permission granted -->";

// Handle deletion
$result = $review->deleteReview($reviewId);
redirectWithMessage('reviews.php', $result['message'], $result['success'] ? 'success' : 'error');
?>
