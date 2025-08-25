<?php
session_start();

// Test script to isolate admin review deletion issues
echo "<h1>Admin Review Delete Test</h1>";

// Set up error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>1. Including Dependencies</h2>";
try {
    require_once __DIR__ . '/config/database.php';
    echo "✅ Database config loaded<br>";
    
    require_once __DIR__ . '/models/Review.php';
    echo "✅ Review model loaded<br>";
    
    require_once __DIR__ . '/models/User.php';
    echo "✅ User model loaded<br>";
    
    require_once __DIR__ . '/includes/auth.php';
    echo "✅ Auth functions loaded<br>";
    
} catch (Exception $e) {
    echo "❌ Error loading dependencies: " . $e->getMessage() . "<br>";
    exit;
}

echo "<h2>2. Testing Database Connection</h2>";
try {
    $db = new Database();
    $pdo = $db->getConnection();
    echo "✅ Database connection successful<br>";
} catch (Exception $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "<br>";
    exit;
}

echo "<h2>3. Testing Review Model</h2>";
try {
    $reviewModel = new Review($pdo);
    echo "✅ Review model instantiated<br>";
    
    $reviews = $reviewModel->getAllReviews();
    echo "✅ Can fetch reviews: " . count($reviews) . " found<br>";
} catch (Exception $e) {
    echo "❌ Review model error: " . $e->getMessage() . "<br>";
    exit;
}

echo "<h2>4. Testing User Model and Admin Check</h2>";
try {
    $userModel = new User($pdo);
    echo "✅ User model instantiated<br>";
    
    $auth = new Auth();
    echo "✅ Auth class instantiated<br>";
    
    // Get current user
    $currentUser = $auth->getCurrentUser();
    if ($currentUser) {
        echo "✅ Current user: " . $currentUser['username'] . "<br>";
        echo "✅ User role: " . $currentUser['role'] . "<br>";
        echo "✅ Is admin: " . ($auth->isAdmin() ? 'YES' : 'NO') . "<br>";
    } else {
        echo "⚠️ No user logged in<br>";
    }
} catch (Exception $e) {
    echo "❌ User model error: " . $e->getMessage() . "<br>";
    exit;
}

echo "<h2>5. Testing Review Operations</h2>";
if (!empty($reviews)) {
    $testReview = $reviews[0];
    echo "Testing with review ID: " . $testReview['id'] . "<br>";
    
    try {
        // Test fetching single review
        $singleReview = $reviewModel->getReviewById($testReview['id']);
        if ($singleReview) {
            echo "✅ Can fetch single review<br>";
        } else {
            echo "❌ Cannot fetch single review<br>";
        }
          // Test admin permissions (don't actually delete)
        if ($auth->isAdmin()) {
            echo "✅ Admin can theoretically delete any review<br>";
        } else {
            echo "⚠️ Not admin - limited delete permissions<br>";
        }
        
    } catch (Exception $e) {
        echo "❌ Review operation error: " . $e->getMessage() . "<br>";
    }
}

echo "<h2>6. Simulating Delete Process (Without Actually Deleting)</h2>";
if (!empty($reviews) && $auth->isAdmin()) {
    $testReview = $reviews[0];
    try {
        // Simulate the delete process without actually deleting
        echo "Simulating delete for review ID: " . $testReview['id'] . "<br>";
        echo "Review belongs to user ID: " . $testReview['user_id'] . "<br>";
        echo "Current user ID: " . ($currentUser ? $currentUser['id'] : 'N/A') . "<br>";
        echo "Admin override: " . ($auth->isAdmin() ? 'YES' : 'NO') . "<br>";
        echo "✅ Delete simulation successful<br>";
    } catch (Exception $e) {
        echo "❌ Delete simulation error: " . $e->getMessage() . "<br>";
    }
}

echo "<h2>Test Complete</h2>";
echo "<p><a href='index.php'>← Back to Home</a></p>";
echo "<p><a href='admin/reviews.php'>← Back to Admin Reviews</a></p>";
?>
