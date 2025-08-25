<?php
// Admin Review Delete Fix Script
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

echo "<h1>🔧 Admin Review Delete Fix</h1>";

try {
    require_once 'includes/auth.php';
    require_once 'includes/functions.php';
    require_once 'models/Review.php';
    require_once 'config/database.php';
    
    $db = new Database();
    $auth = new Auth();
    $review = new Review();
    
    echo "<h2>Current Session Status</h2>";
    if ($auth->isLoggedIn()) {
        $currentUser = $auth->getCurrentUser();
        echo "<p>✅ Logged in as: <strong>" . $currentUser['username'] . "</strong></p>";
        echo "<p>Role: <strong>" . $currentUser['role'] . "</strong></p>";
        
        if ($currentUser['role'] === 'admin') {
            echo "<p>✅ User has admin privileges</p>";
            
            echo "<h2>Testing Admin Review Delete Logic</h2>";
            
            // Get all reviews to test with
            $reviews = $db->fetchAll("SELECT r.*, u.username, u.full_name FROM reviews r JOIN users u ON r.user_id = u.id ORDER BY r.id");
            
            if (!empty($reviews)) {
                echo "<h3>Available Reviews for Testing:</h3>";
                echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%; background: white;'>";
                echo "<tr style='background: #f0f0f0;'>";
                echo "<th>Review ID</th><th>Title</th><th>Author</th><th>Author ID</th><th>Admin Can Delete?</th><th>Action</th>";
                echo "</tr>";
                
                foreach ($reviews as $rev) {
                    echo "<tr>";
                    echo "<td>" . $rev['id'] . "</td>";
                    echo "<td>" . htmlspecialchars(substr($rev['title'], 0, 30)) . "...</td>";
                    echo "<td>" . htmlspecialchars($rev['full_name']) . "</td>";
                    echo "<td>" . $rev['user_id'] . "</td>";
                    
                    // Test the logic from delete-review.php
                    $isOwner = ($rev['user_id'] == $currentUser['id']);
                    $isAdmin = ($currentUser['role'] === 'admin');
                    
                    // The problematic condition: if NOT owner AND NOT admin, deny
                    $wouldDeny = ($rev['user_id'] != $currentUser['id'] && $currentUser['role'] !== 'admin');
                    
                    if ($wouldDeny) {
                        echo "<td style='color: red;'>❌ DENIED</td>";
                        echo "<td><em>Logic error detected</em></td>";
                    } else {
                        echo "<td style='color: green;'>✅ ALLOWED</td>";
                        echo "<td><a href='debug-delete-single.php?id=" . $rev['id'] . "'>Test Delete</a></td>";
                    }
                    echo "</tr>";
                }
                echo "</table>";
                
                echo "<h3>Logic Analysis</h3>";
                echo "<p><strong>Current condition in delete-review.php:</strong></p>";
                echo "<code>if (\$reviewData['user_id'] != \$currentUser['id'] && \$currentUser['role'] !== 'admin')</code>";
                echo "<p>This condition says: \"If user is NOT the owner AND user is NOT admin, then deny\"</p>";
                echo "<p><strong>Problem:</strong> The condition is correct! Admin users should be allowed.</p>";
                
                echo "<h3>Debugging Admin User</h3>";
                echo "<p>Current user role from session: '" . $_SESSION['role'] . "'</p>";
                echo "<p>Current user role from getCurrentUser(): '" . $currentUser['role'] . "'</p>";
                echo "<p>Role comparison test: " . ($currentUser['role'] === 'admin' ? 'TRUE' : 'FALSE') . "</p>";
                echo "<p>String length: " . strlen($currentUser['role']) . "</p>";
                echo "<p>Role bytes: " . bin2hex($currentUser['role']) . "</p>";
                
                // Check actual admin user in database
                $adminUser = $db->fetch("SELECT * FROM users WHERE username = ?", [$currentUser['username']]);
                echo "<p>Role from database: '" . $adminUser['role'] . "'</p>";
                echo "<p>Database role bytes: " . bin2hex($adminUser['role']) . "</p>";
                
                if (trim($currentUser['role']) !== 'admin') {
                    echo "<p style='color: red;'>❌ <strong>ISSUE FOUND:</strong> Role contains extra characters or spaces!</p>";
                    
                    echo "<h3>Fixing Admin Role</h3>";
                    try {
                        $db->execute("UPDATE users SET role = 'admin' WHERE id = ?", [$currentUser['id']]);
                        echo "<p>✅ Admin role updated in database</p>";
                        
                        // Update session
                        $_SESSION['role'] = 'admin';
                        echo "<p>✅ Session role updated</p>";
                        echo "<p><a href='admin-review-delete-fix.php' class='btn'>Refresh Page</a></p>";
                    } catch (Exception $e) {
                        echo "<p style='color: red;'>❌ Error updating role: " . $e->getMessage() . "</p>";
                    }
                } else {
                    echo "<p style='color: green;'>✅ Admin role is correct</p>";
                }
                
            } else {
                echo "<p>No reviews found to test with</p>";
            }
            
        } else {
            echo "<p>❌ User is not admin. Please log in as admin first.</p>";
        }
        
    } else {
        echo "<p>❌ Not logged in. Please log in as admin first.</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='admin/login.php' class='btn'>Admin Login</a> ";
echo "<a href='reviews.php' class='btn'>View Reviews</a> ";
echo "<a href='debug-review-delete.php' class='btn'>Debug Script</a></p>";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Review Delete Fix - BookBlitz</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1000px;
            margin: 20px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        h1, h2, h3 { color: #1a4d2e; }
        table { background: white; border-collapse: collapse; width: 100%; margin: 20px 0; }
        th, td { padding: 10px; text-align: left; border: 1px solid #ddd; }
        th { background-color: #f0f0f0; }
        code {
            background: #f4f4f4;
            padding: 2px 5px;
            border-radius: 3px;
            font-family: monospace;
        }
        .btn {
            display: inline-block;
            background: #1a4d2e;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin: 5px;
        }
        .btn:hover { background: #ff9f29; }
        p { background: white; padding: 10px; border-radius: 5px; margin: 10px 0; }
    </style>
</head>
<body>
</body>
</html>
