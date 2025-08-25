<?php
// Check admin user data in database
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h2>Admin User Database Check</h2>";

try {
    require_once 'config/database.php';
    $db = new Database();
    
    // Get all users with admin role
    $adminUsers = $db->fetchAll("SELECT * FROM users WHERE role = 'admin'");
    
    echo "<p><strong>Admin Users in Database:</strong></p>";
    if (empty($adminUsers)) {
        echo "<p>❌ No admin users found in database!</p>";
    } else {
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>ID</th><th>Username</th><th>Full Name</th><th>Role</th><th>Created</th></tr>";
        foreach ($adminUsers as $admin) {
            echo "<tr>";
            echo "<td>" . $admin['id'] . "</td>";
            echo "<td>" . htmlspecialchars($admin['username']) . "</td>";
            echo "<td>" . htmlspecialchars($admin['full_name']) . "</td>";
            echo "<td><strong>" . htmlspecialchars($admin['role']) . "</strong></td>";
            echo "<td>" . $admin['created_at'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // Check current session
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    echo "<p><strong>Current Session Data:</strong></p>";
    if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']) {
        echo "<ul>";
        echo "<li>User ID: " . ($_SESSION['user_id'] ?? 'N/A') . "</li>";
        echo "<li>Username: " . ($_SESSION['username'] ?? 'N/A') . "</li>";
        echo "<li>Role: " . ($_SESSION['role'] ?? 'N/A') . "</li>";
        echo "<li>Full Name: " . ($_SESSION['full_name'] ?? 'N/A') . "</li>";
        echo "</ul>";
        
        // Check if current user is in admin list
        $currentUserId = $_SESSION['user_id'] ?? 0;
        $foundAdmin = false;
        foreach ($adminUsers as $admin) {
            if ($admin['id'] == $currentUserId) {
                $foundAdmin = true;
                break;
            }
        }
        
        if ($foundAdmin) {
            echo "<p>✅ Current user is confirmed admin in database</p>";
        } else {
            echo "<p>❌ Current user is NOT found in admin list</p>";
        }
        
    } else {
        echo "<p>❌ No user currently logged in</p>";
    }
    
    // Get some sample reviews
    echo "<p><strong>Sample Reviews:</strong></p>";
    $reviews = $db->fetchAll("SELECT r.*, u.username, u.full_name FROM reviews r JOIN users u ON r.user_id = u.id LIMIT 5");
    if (!empty($reviews)) {
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>Review ID</th><th>Title</th><th>Author</th><th>Author ID</th></tr>";
        foreach ($reviews as $review) {
            echo "<tr>";
            echo "<td>" . $review['id'] . "</td>";
            echo "<td>" . htmlspecialchars($review['title']) . "</td>";
            echo "<td>" . htmlspecialchars($review['full_name']) . "</td>";
            echo "<td>" . $review['user_id'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='reviews.php'>← Back to Reviews</a></p>";
echo "<p><a href='login.php'>Login Page</a></p>";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Check - BookBlitz</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        h2 {
            color: #1a4d2e;
        }
        table {
            background: white;
            border-collapse: collapse;
            width: 100%;
            margin: 10px 0;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #1a4d2e;
            color: white;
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
