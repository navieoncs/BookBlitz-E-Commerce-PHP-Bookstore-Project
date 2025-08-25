<?php
// Debug script to check admin permissions for review deletion
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

echo "<h2>Admin Review Deletion Debug</h2>";

try {
    require_once 'includes/auth.php';
    require_once 'includes/functions.php';
    require_once 'models/Review.php';
    
    $auth = new Auth();
    echo "<p>✅ Auth class loaded</p>";
    
    if ($auth->isLoggedIn()) {
        echo "<p>✅ User is logged in</p>";
        
        $currentUser = $auth->getCurrentUser();
        echo "<p><strong>Current User Details:</strong></p>";
        echo "<ul>";
        echo "<li>ID: " . ($currentUser['id'] ?? 'N/A') . "</li>";
        echo "<li>Username: " . ($currentUser['username'] ?? 'N/A') . "</li>";
        echo "<li>Role: " . ($currentUser['role'] ?? 'N/A') . "</li>";
        echo "<li>Full Name: " . ($currentUser['full_name'] ?? 'N/A') . "</li>";
        echo "</ul>";
        
        if ($currentUser['role'] === 'admin') {
            echo "<p>✅ User has admin role</p>";
        } else {
            echo "<p>❌ User does NOT have admin role</p>";
        }
        
        // Test with a sample review ID (you can change this)
        $testReviewId = isset($_GET['id']) ? intval($_GET['id']) : 1;
        echo "<p><strong>Testing with Review ID: $testReviewId</strong></p>";
        
        $review = new Review();
        $reviewData = $review->getReviewById($testReviewId);
        
        if ($reviewData) {
            echo "<p>✅ Review found</p>";
            echo "<ul>";
            echo "<li>Review ID: " . $reviewData['id'] . "</li>";
            echo "<li>Review Author ID: " . $reviewData['user_id'] . "</li>";
            echo "<li>Review Author: " . $reviewData['full_name'] . "</li>";
            echo "<li>Review Title: " . $reviewData['title'] . "</li>";
            echo "</ul>";
            
            echo "<p><strong>Permission Check:</strong></p>";
            if ($reviewData['user_id'] == $currentUser['id']) {
                echo "<p>✅ User owns this review</p>";
            } else {
                echo "<p>ℹ️ User does NOT own this review</p>";
            }
            
            if ($currentUser['role'] === 'admin') {
                echo "<p>✅ User is admin, should be able to delete</p>";
            } else {
                echo "<p>❌ User is not admin</p>";
            }
            
            // Final permission check
            if ($reviewData['user_id'] == $currentUser['id'] || $currentUser['role'] === 'admin') {
                echo "<p>✅ <strong>PERMISSION GRANTED</strong> - User can delete this review</p>";
            } else {
                echo "<p>❌ <strong>PERMISSION DENIED</strong> - User cannot delete this review</p>";
            }
            
        } else {
            echo "<p>❌ Review not found with ID: $testReviewId</p>";
        }
        
    } else {
        echo "<p>❌ User is not logged in</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
    echo "<p>Stack trace: " . $e->getTraceAsString() . "</p>";
}

echo "<hr>";
echo "<p><strong>Session Data:</strong></p>";
echo "<pre>" . print_r($_SESSION, true) . "</pre>";

echo "<hr>";
echo "<p><a href='reviews.php'>← Back to Reviews</a></p>";
echo "<p><a href='debug-review-delete.php?id=1'>Test with Review ID 1</a></p>";
echo "<p><a href='debug-review-delete.php?id=2'>Test with Review ID 2</a></p>";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Deletion Debug - BookBlitz</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        h2 {
            color: #1a4d2e;
        }
        p, li {
            background: white;
            padding: 8px;
            border-radius: 5px;
            margin: 5px 0;
        }
        ul {
            background: white;
            padding: 15px;
            border-radius: 5px;
        }
        pre {
            background: #f8f8f8;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
        }
        a {
            color: #1a4d2e;
            text-decoration: none;
            font-weight: bold;
        }
        a:hover {
            color: #ff9f29;
        }
    </style>
</head>
<body>
</body>
</html>
