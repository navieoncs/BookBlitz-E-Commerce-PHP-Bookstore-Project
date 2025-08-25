<?php
// Comprehensive debug script to identify all issues
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

echo "<h1>🔍 Comprehensive System Debug</h1>";

// Test 1: Database Connection
echo "<h2>1. Database Connection Test</h2>";
try {
    require_once 'config/database.php';
    $db = new Database();
    echo "<p>✅ Database connection successful</p>";
    
    // Test admin user exists
    $admin = $db->fetch("SELECT * FROM users WHERE role = 'admin' LIMIT 1");
    if ($admin) {
        echo "<p>✅ Admin user found: " . $admin['username'] . "</p>";
    } else {
        echo "<p>❌ No admin user found</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Database error: " . $e->getMessage() . "</p>";
}

// Test 2: Session Status
echo "<h2>2. Session Status</h2>";
echo "<p>Session ID: " . session_id() . "</p>";
echo "<p>Session Status: " . session_status() . "</p>";
echo "<pre>Session Data:\n" . print_r($_SESSION, true) . "</pre>";

// Test 3: Auth Class
echo "<h2>3. Auth Class Test</h2>";
try {
    require_once 'includes/auth.php';
    $auth = new Auth();
    echo "<p>✅ Auth class loaded</p>";
    
    if ($auth->isLoggedIn()) {
        echo "<p>✅ User is logged in</p>";
        $currentUser = $auth->getCurrentUser();
        if ($currentUser) {
            echo "<p>✅ Current user data retrieved</p>";
            echo "<ul>";
            foreach ($currentUser as $key => $value) {
                echo "<li><strong>$key:</strong> " . htmlspecialchars($value) . "</li>";
            }
            echo "</ul>";
        } else {
            echo "<p>❌ Current user data is null</p>";
        }
    } else {
        echo "<p>❌ User is not logged in</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Auth error: " . $e->getMessage() . "</p>";
}

// Test 4: Review Model
echo "<h2>4. Review Model Test</h2>";
try {
    require_once 'models/Review.php';
    $review = new Review();
    echo "<p>✅ Review model loaded</p>";
    
    // Get first review for testing
    $firstReview = $db->fetch("SELECT * FROM reviews LIMIT 1");
    if ($firstReview) {
        echo "<p>✅ Found test review ID: " . $firstReview['id'] . "</p>";
        echo "<p>Review owner ID: " . $firstReview['user_id'] . "</p>";
        
        $reviewData = $review->getReviewById($firstReview['id']);
        if ($reviewData) {
            echo "<p>✅ Review model can fetch review data</p>";
        } else {
            echo "<p>❌ Review model failed to fetch review data</p>";
        }
    } else {
        echo "<p>❌ No reviews found in database</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Review model error: " . $e->getMessage() . "</p>";
}

// Test 5: File Permissions and Include Paths
echo "<h2>5. File System Test</h2>";
$files = [
    'includes/auth.php',
    'includes/functions.php',
    'models/Review.php',
    'models/User.php',
    'config/database.php'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        echo "<p>✅ $file exists and is readable</p>";
    } else {
        echo "<p>❌ $file not found or not readable</p>";
    }
}

// Test 6: PHP Configuration
echo "<h2>6. PHP Configuration</h2>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>Display Errors: " . (ini_get('display_errors') ? 'On' : 'Off') . "</p>";
echo "<p>Error Reporting: " . error_reporting() . "</p>";
echo "<p>Session Save Path: " . session_save_path() . "</p>";

// Test 7: Specific Admin Review Delete Test
echo "<h2>7. Admin Review Delete Simulation</h2>";
if (isset($auth) && $auth->isLoggedIn() && $currentUser) {
    echo "<p><strong>Testing admin review delete permissions...</strong></p>";
    
    if ($currentUser['role'] === 'admin') {
        echo "<p>✅ User has admin role</p>";
        
        if (isset($firstReview)) {
            $canDelete = ($firstReview['user_id'] == $currentUser['id'] || $currentUser['role'] === 'admin');
            echo "<p>Review owner: " . $firstReview['user_id'] . "</p>";
            echo "<p>Current user: " . $currentUser['id'] . "</p>";
            echo "<p>User role: " . $currentUser['role'] . "</p>";
            echo "<p>Can delete: " . ($canDelete ? "✅ YES" : "❌ NO") . "</p>";
            
            // Test the exact condition from delete-review.php
            if ($firstReview['user_id'] != $currentUser['id'] && $currentUser['role'] !== 'admin') {
                echo "<p>❌ Permission would be denied (this is the bug)</p>";
            } else {
                echo "<p>✅ Permission would be granted</p>";
            }
        }
    } else {
        echo "<p>❌ User is not admin</p>";
    }
} else {
    echo "<p>ℹ️ Cannot test - user not logged in or no user data</p>";
}

echo "<hr>";
echo "<p><a href='admin/dashboard.php'>Admin Dashboard</a> | ";
echo "<a href='reviews.php'>Reviews</a> | ";
echo "<a href='login.php'>Login</a></p>";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprehensive Debug - BookBlitz</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1000px;
            margin: 20px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        h1, h2 {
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
            font-size: 12px;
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
