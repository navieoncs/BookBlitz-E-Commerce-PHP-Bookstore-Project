<?php
// Single review deletion test
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once 'includes/auth.php';
require_once 'includes/functions.php';
require_once 'models/Review.php';

$auth = new Auth();
$review = new Review();

echo "<h1>🧪 Single Review Delete Test</h1>";

if (!$auth->isLoggedIn()) {
    echo "<p>❌ Please log in first</p>";
    echo "<p><a href='admin/login.php'>Admin Login</a></p>";
    exit;
}

$currentUser = $auth->getCurrentUser();
$reviewId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($reviewId === 0) {
    echo "<p>❌ No review ID provided</p>";
    echo "<p><a href='admin-review-delete-fix.php'>← Back</a></p>";
    exit;
}

echo "<h2>Test Parameters</h2>";
echo "<p><strong>User:</strong> " . $currentUser['username'] . " (ID: " . $currentUser['id'] . ")</p>";
echo "<p><strong>Role:</strong> " . $currentUser['role'] . "</p>";
echo "<p><strong>Review ID:</strong> $reviewId</p>";

// Get review data
$reviewData = $review->getReviewById($reviewId);

if (!$reviewData) {
    echo "<p>❌ Review not found</p>";
    echo "<p><a href='admin-review-delete-fix.php'>← Back</a></p>";
    exit;
}

echo "<h2>Review Details</h2>";
echo "<p><strong>Title:</strong> " . htmlspecialchars($reviewData['title']) . "</p>";
echo "<p><strong>Author:</strong> " . htmlspecialchars($reviewData['full_name']) . " (ID: " . $reviewData['user_id'] . ")</p>";
echo "<p><strong>Content:</strong> " . htmlspecialchars(substr($reviewData['content'], 0, 100)) . "...</p>";

echo "<h2>Permission Analysis</h2>";

$isOwner = ($reviewData['user_id'] == $currentUser['id']);
$isAdmin = ($currentUser['role'] === 'admin');
$denyCondition = ($reviewData['user_id'] != $currentUser['id'] && $currentUser['role'] !== 'admin');

echo "<p><strong>Is Owner:</strong> " . ($isOwner ? 'YES' : 'NO') . "</p>";
echo "<p><strong>Is Admin:</strong> " . ($isAdmin ? 'YES' : 'NO') . "</p>";
echo "<p><strong>Deny Condition:</strong> " . ($denyCondition ? 'TRUE (would deny)' : 'FALSE (would allow)') . "</p>";

if ($denyCondition) {
    echo "<div style='background: #f8d7da; padding: 15px; border-radius: 5px; color: #721c24;'>";
    echo "<h3>❌ Access Would Be Denied</h3>";
    echo "<p>The condition <code>(\$reviewData['user_id'] != \$currentUser['id'] && \$currentUser['role'] !== 'admin')</code> evaluates to TRUE</p>";
    echo "<p>This means the user would see: 'You can only delete your own reviews'</p>";
    echo "</div>";
} else {
    echo "<div style='background: #d4edda; padding: 15px; border-radius: 5px; color: #155724;'>";
    echo "<h3>✅ Access Would Be Granted</h3>";
    echo "<p>The condition evaluates to FALSE, so deletion would proceed</p>";
    
    // Show actual delete button if conditions are met
    if (isset($_GET['confirm']) && $_GET['confirm'] === 'yes') {
        echo "<h3>Performing Deletion...</h3>";
        $result = $review->deleteReview($reviewId);
        if ($result['success']) {
            echo "<p style='color: green;'>✅ " . $result['message'] . "</p>";
        } else {
            echo "<p style='color: red;'>❌ " . $result['message'] . "</p>";
        }
    } else {
        echo "<p><a href='debug-delete-single.php?id=$reviewId&confirm=yes' onclick='return confirm(\"Really delete this review?\")' style='background: #dc3545; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;'>🗑️ Actually Delete This Review</a></p>";
    }
    echo "</div>";
}

echo "<h2>Debug Information</h2>";
echo "<pre>";
echo "Session Data:\n";
print_r($_SESSION);
echo "\nCurrent User Data:\n";
print_r($currentUser);
echo "\nReview Data:\n";
print_r($reviewData);
echo "</pre>";

echo "<hr>";
echo "<p><a href='admin-review-delete-fix.php'>← Back to Fix Script</a></p>";
echo "<p><a href='reviews.php'>← Back to Reviews</a></p>";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Single Review Delete Test - BookBlitz</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        h1, h2, h3 { color: #1a4d2e; }
        p {
            background: white;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
        }
        pre {
            background: #f8f8f8;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
            font-size: 12px;
        }
        code {
            background: #f4f4f4;
            padding: 2px 5px;
            border-radius: 3px;
            font-family: monospace;
        }
        a {
            color: #1a4d2e;
            text-decoration: none;
            font-weight: bold;
        }
        a:hover { color: #ff9f29; }
    </style>
</head>
<body>
</body>
</html>
