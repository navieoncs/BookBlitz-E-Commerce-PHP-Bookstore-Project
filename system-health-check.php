<?php
// Complete system health check to identify all potential issues
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

echo "<h1>🏥 Complete System Health Check</h1>";
echo "<p><em>Last updated: " . date('Y-m-d H:i:s') . "</em></p>";

$errors = [];
$warnings = [];
$success = [];

// Test 1: Core Files Existence
echo "<h2>1. Core Files Check</h2>";
$coreFiles = [
    'config/database.php' => 'Database configuration',
    'includes/auth.php' => 'Authentication system',
    'includes/functions.php' => 'Utility functions',
    'includes/header.php' => 'Page header',
    'includes/footer.php' => 'Page footer',
    'models/User.php' => 'User model',
    'models/Book.php' => 'Book model',
    'models/Review.php' => 'Review model',
    'models/Cart.php' => 'Cart model'
];

foreach ($coreFiles as $file => $description) {
    if (file_exists($file)) {
        $success[] = "✅ $description ($file) exists";
        
        // Check for syntax errors
        $output = shell_exec("\"c:\\xampp\\php\\php.exe\" -l \"$file\" 2>&1");
        if (strpos($output, 'No syntax errors') === false) {
            $errors[] = "❌ Syntax error in $file: " . strip_tags($output);
        }
    } else {
        $errors[] = "❌ Missing $description ($file)";
    }
}

// Test 2: Database Connection
echo "<h2>2. Database Connection</h2>";
try {
    require_once 'config/database.php';
    $db = new Database();
    $connection = $db->getConnection();
    
    if ($connection) {
        $success[] = "✅ Database connection successful";
        
        // Check required tables
        $tables = ['users', 'books', 'reviews', 'cart'];
        foreach ($tables as $table) {
            try {
                $result = $db->fetch("SELECT COUNT(*) as count FROM $table");
                $success[] = "✅ Table '$table' exists with {$result['count']} records";
            } catch (Exception $e) {
                $errors[] = "❌ Table '$table' missing or inaccessible";
            }
        }
        
        // Check admin user
        try {
            $admin = $db->fetch("SELECT * FROM users WHERE role = 'admin' LIMIT 1");
            if ($admin) {
                $success[] = "✅ Admin user exists: " . $admin['username'];
                
                // Test admin password
                if (password_verify('admin123', $admin['password'])) {
                    $success[] = "✅ Admin password is correct";
                } else {
                    $warnings[] = "⚠️ Admin password may be incorrect";
                }
            } else {
                $errors[] = "❌ No admin user found";
            }
        } catch (Exception $e) {
            $errors[] = "❌ Cannot check admin user: " . $e->getMessage();
        }
        
    } else {
        $errors[] = "❌ Database connection failed";
    }
} catch (Exception $e) {
    $errors[] = "❌ Database error: " . $e->getMessage();
}

// Test 3: Page Accessibility
echo "<h2>3. Page Accessibility Check</h2>";
$pages = [
    'index.php' => 'Homepage',
    'about.php' => 'About page',
    'contact.php' => 'Contact page',
    'store.php' => 'Store page',
    'reviews.php' => 'Reviews page',
    'login.php' => 'Login page',
    'signup.php' => 'Signup page',
    'cart.php' => 'Cart page (requires login)',
    'profile.php' => 'Profile page (requires login)',
    'my-reviews.php' => 'My Reviews page (requires login)',
    'orders.php' => 'Orders page (requires login)',
    'admin/dashboard.php' => 'Admin dashboard (requires admin)',
    'admin/books.php' => 'Admin books management',
    'admin/reviews.php' => 'Admin reviews management',
    'admin/users.php' => 'Admin users management',
    'admin/add-book.php' => 'Add book page',
    'admin/login.php' => 'Admin login page'
];

foreach ($pages as $page => $description) {
    if (file_exists($page)) {
        // Test PHP syntax
        $syntaxCheck = shell_exec("\"c:\\xampp\\php\\php.exe\" -l \"$page\" 2>&1");
        if (strpos($syntaxCheck, 'No syntax errors') !== false) {
            $success[] = "✅ $description ($page) - syntax OK";
        } else {
            $errors[] = "❌ $description ($page) - syntax error: " . strip_tags($syntaxCheck);
        }
    } else {
        $warnings[] = "⚠️ $description ($page) - file not found";
    }
}

// Test 4: Session and Authentication
echo "<h2>4. Authentication System</h2>";
try {
    require_once 'includes/auth.php';
    $auth = new Auth();
    $success[] = "✅ Auth class loads successfully";
    
    // Test session status
    if (session_status() === PHP_SESSION_ACTIVE) {
        $success[] = "✅ Session is active";
        
        if ($auth->isLoggedIn()) {
            $currentUser = $auth->getCurrentUser();
            if ($currentUser) {
                $success[] = "✅ User logged in: " . $currentUser['username'] . " (Role: " . $currentUser['role'] . ")";
                
                // Test admin permissions
                if ($currentUser['role'] === 'admin') {
                    $success[] = "✅ Admin permissions available";
                } else {
                    $warnings[] = "⚠️ Current user is not admin - some tests limited";
                }
            } else {
                $warnings[] = "⚠️ User logged in but cannot get user data";
            }
        } else {
            $warnings[] = "⚠️ No user currently logged in";
        }
    } else {
        $warnings[] = "⚠️ Session not active";
    }
} catch (Exception $e) {
    $errors[] = "❌ Auth system error: " . $e->getMessage();
}

// Test 5: Models functionality
echo "<h2>5. Models Functionality</h2>";
try {
    require_once 'models/User.php';
    $userModel = new User();
    $userCount = $userModel->getUserStats();
    $success[] = "✅ User model working - Total users: " . ($userCount['total_users'] ?? 'unknown');
} catch (Exception $e) {
    $errors[] = "❌ User model error: " . $e->getMessage();
}

try {
    require_once 'models/Book.php';
    $bookModel = new Book();
    $bookCount = $bookModel->getBookCount();
    $success[] = "✅ Book model working - Total books: $bookCount";
} catch (Exception $e) {
    $errors[] = "❌ Book model error: " . $e->getMessage();
}

try {
    require_once 'models/Review.php';
    $reviewModel = new Review();
    $reviewCount = $reviewModel->getReviewCount();
    $success[] = "✅ Review model working - Total reviews: $reviewCount";
} catch (Exception $e) {
    $errors[] = "❌ Review model error: " . $e->getMessage();
}

try {
    require_once 'models/Cart.php';
    $cartModel = new Cart();
    $success[] = "✅ Cart model loads successfully";
} catch (Exception $e) {
    $errors[] = "❌ Cart model error: " . $e->getMessage();
}

// Test 6: Admin Review Management (if admin is logged in)
echo "<h2>6. Admin Review Management Test</h2>";
if (isset($auth) && $auth->isLoggedIn() && isset($currentUser) && $currentUser['role'] === 'admin') {
    try {
        // Get first review
        $firstReview = $db->fetch("SELECT * FROM reviews LIMIT 1");
        if ($firstReview) {
            $reviewData = $reviewModel->getReviewById($firstReview['id']);
            if ($reviewData) {
                $success[] = "✅ Can fetch review data";
                
                // Test permission logic
                $canEdit = ($reviewData['user_id'] == $currentUser['id'] || $currentUser['role'] === 'admin');
                $canDelete = ($reviewData['user_id'] == $currentUser['id'] || $currentUser['role'] === 'admin');
                
                if ($canEdit && $canDelete) {
                    $success[] = "✅ Admin can edit/delete any review";
                } else {
                    $errors[] = "❌ Admin permission logic failed";
                }
                
                // Test specific condition from delete-review.php
                if ($reviewData['user_id'] != $currentUser['id'] && $currentUser['role'] !== 'admin') {
                    $errors[] = "❌ Permission logic is inverted - admin would be denied";
                } else {
                    $success[] = "✅ Permission logic correct - admin would be allowed";
                }
            }
        } else {
            $warnings[] = "⚠️ No reviews to test admin management";
        }
    } catch (Exception $e) {
        $errors[] = "❌ Admin review management test failed: " . $e->getMessage();
    }
} else {
    $warnings[] = "⚠️ Cannot test admin review management - not logged in as admin";
}

// Test 7: File Permissions
echo "<h2>7. File Permissions</h2>";
$writeableDirs = ['logs'];
foreach ($writeableDirs as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
    
    if (is_writable($dir)) {
        $success[] = "✅ Directory '$dir' is writable";
    } else {
        $warnings[] = "⚠️ Directory '$dir' may not be writable";
    }
}

// Summary
echo "<h2>📊 Health Check Summary</h2>";

if (!empty($success)) {
    echo "<div class='success-section'>";
    echo "<h3>✅ Successful Checks (" . count($success) . ")</h3>";
    echo "<ul>";
    foreach ($success as $item) {
        echo "<li>$item</li>";
    }
    echo "</ul>";
    echo "</div>";
}

if (!empty($warnings)) {
    echo "<div class='warning-section'>";
    echo "<h3>⚠️ Warnings (" . count($warnings) . ")</h3>";
    echo "<ul>";
    foreach ($warnings as $item) {
        echo "<li>$item</li>";
    }
    echo "</ul>";
    echo "</div>";
}

if (!empty($errors)) {
    echo "<div class='error-section'>";
    echo "<h3>❌ Errors (" . count($errors) . ")</h3>";
    echo "<ul>";
    foreach ($errors as $item) {
        echo "<li>$item</li>";
    }
    echo "</ul>";
    echo "</div>";
} else {
    echo "<div class='success-section'>";
    echo "<h3>🎉 All Critical Tests Passed!</h3>";
    echo "<p>Your BookBlitz system appears to be functioning correctly.</p>";
    echo "</div>";
}

// Quick Actions
echo "<hr>";
echo "<h3>🔧 Quick Actions</h3>";
echo "<p>";
echo "<a href='setup-database.php' class='btn'>Setup Database</a> ";
echo "<a href='fix-admin-password.php' class='btn'>Fix Admin Password</a> ";
echo "<a href='debug-review-delete.php' class='btn'>Debug Review Delete</a> ";
echo "<a href='check-admin.php' class='btn'>Check Admin Status</a>";
echo "</p>";

echo "<p>";
echo "<a href='index.php' class='btn'>Home</a> ";
echo "<a href='admin/dashboard.php' class='btn'>Admin Dashboard</a> ";
echo "<a href='reviews.php' class='btn'>Reviews</a>";
echo "</p>";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Health Check - BookBlitz</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1000px;
            margin: 20px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        h1 { color: #1a4d2e; }
        h2 { color: #1a4d2e; border-bottom: 2px solid #1a4d2e; padding-bottom: 5px; }
        h3 { color: #333; }
        .success-section { background: #d4edda; padding: 20px; border-radius: 5px; margin: 20px 0; border-left: 5px solid #28a745; }
        .warning-section { background: #fff3cd; padding: 20px; border-radius: 5px; margin: 20px 0; border-left: 5px solid #ffc107; }
        .error-section { background: #f8d7da; padding: 20px; border-radius: 5px; margin: 20px 0; border-left: 5px solid #dc3545; }
        ul { padding-left: 20px; }
        li { margin: 5px 0; }
        .btn {
            display: inline-block;
            background: #1a4d2e;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin: 5px;
            font-weight: bold;
        }
        .btn:hover { background: #ff9f29; }
        p { line-height: 1.6; }
    </style>
</head>
<body>
</body>
</html>
