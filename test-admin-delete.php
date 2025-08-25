<?php
// Test Admin Review Delete Functionality
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once 'includes/functions.php';
require_once 'models/Review.php';
require_once 'config/database.php';

echo "<!DOCTYPE html>";
echo "<html><head><title>Admin Review Delete Test</title>";
echo "<style>body{font-family:Arial;max-width:800px;margin:20px auto;padding:20px;}table{border-collapse:collapse;width:100%;}th,td{border:1px solid #ddd;padding:8px;text-align:left;}th{background:#f2f2f2;}.btn{background:#007cba;color:white;padding:6px 12px;text-decoration:none;border-radius:3px;margin:2px;}.btn-danger{background:#dc3545;}</style>";
echo "</head><body>";

echo "<h1>🔧 Admin Review Delete Test</h1>";

try {
    // Check if user is admin
    requireAdmin();
    
    $review = new Review();
    $db = new Database();
    
    echo "<p>✅ Admin authentication successful</p>";
    
    // Get all reviews
    $reviews = $review->getAllReviews();
    
    if (empty($reviews)) {
        echo "<p>❌ No reviews found in database</p>";
    } else {
        echo "<h2>Current Reviews in Database</h2>";
        echo "<table>";
        echo "<tr><th>ID</th><th>Title</th><th>User</th><th>Rating</th><th>Actions</th></tr>";
        
        foreach ($reviews as $rev) {
            echo "<tr>";
            echo "<td>" . $rev['id'] . "</td>";
            echo "<td>" . htmlspecialchars(substr($rev['title'], 0, 30)) . "...</td>";
            echo "<td>" . htmlspecialchars($rev['full_name']) . "</td>";
            echo "<td>" . $rev['rating'] . " ⭐</td>";
            echo "<td>";
            echo "<a href='admin/reviews.php?action=delete&id=" . $rev['id'] . "' class='btn btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>";
            echo "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        echo "<h3>Test Delete Function</h3>";
        
        // Test the delete function with the first review (if exists)
        if (isset($_GET['test_delete']) && isset($_GET['review_id'])) {
            $reviewId = intval($_GET['review_id']);
            echo "<h4>Testing delete for review ID: $reviewId</h4>";
            
            $result = $review->deleteReview($reviewId, null, true); // Admin delete
            
            if ($result['success']) {
                echo "<p style='color:green'>✅ " . $result['message'] . "</p>";
                echo "<p><a href='test-admin-delete.php' class='btn'>Refresh to see changes</a></p>";
            } else {
                echo "<p style='color:red'>❌ " . $result['message'] . "</p>";
            }
        } else if (!empty($reviews)) {
            $firstReview = $reviews[0];
            echo "<p>Click to test delete functionality:</p>";
            echo "<a href='test-admin-delete.php?test_delete=1&review_id=" . $firstReview['id'] . "' class='btn btn-danger' onclick='return confirm(\"Test delete review: " . htmlspecialchars($firstReview['title']) . "?\")'>Test Delete First Review</a>";
        }
    }
    
    echo "<hr>";
    echo "<p><a href='admin/reviews.php' class='btn'>Go to Admin Reviews</a></p>";
    echo "<p><a href='reviews.php' class='btn'>View Public Reviews</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color:red'>❌ Error: " . $e->getMessage() . "</p>";
    echo "<p>This usually means you're not logged in as admin.</p>";
    echo "<p><a href='admin/login.php' class='btn'>Admin Login</a></p>";
}

echo "</body></html>";
?>
