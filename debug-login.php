<?php
// Debug login issue
require_once __DIR__ . '/config/database.php';

echo "<h2>Login Debug Information</h2>\n";

try {
    $db = new Database();
    
    // Check if database connection works
    echo "<p>✅ Database connection: OK</p>\n";
    
    // Check if users table exists and has data
    $result = $db->fetch("SELECT COUNT(*) as count FROM users");
    echo "<p>📊 Total users in database: " . $result['count'] . "</p>\n";
    
    if ($result['count'] == 0) {
        echo "<p>❌ No users found in database. Please run <a href='setup-database.php'>setup-database.php</a> first.</p>\n";
    } else {
        // Check admin user specifically
        $admin = $db->fetch("SELECT * FROM users WHERE username = 'admin'");
        
        if ($admin) {
            echo "<p>✅ Admin user found in database</p>\n";
            echo "<p><strong>Admin user details:</strong><br>";
            echo "ID: " . $admin['id'] . "<br>";
            echo "Username: " . $admin['username'] . "<br>";
            echo "Email: " . $admin['email'] . "<br>";
            echo "Role: " . $admin['role'] . "<br>";
            echo "Password hash length: " . strlen($admin['password']) . " characters</p>\n";
            
            // Test password verification
            $testPassword = 'admin123';
            $passwordVerify = password_verify($testPassword, $admin['password']);
            
            echo "<p><strong>Password verification test:</strong><br>";
            echo "Testing password 'admin123': " . ($passwordVerify ? "✅ PASS" : "❌ FAIL") . "</p>\n";
            
            if (!$passwordVerify) {
                echo "<p>🔧 The password hash is incorrect. Run <a href='fix-admin-password.php'>fix-admin-password.php</a> to fix this.</p>\n";
            }
            
        } else {
            echo "<p>❌ Admin user not found in database</p>\n";
            echo "<p>🔧 Run <a href='fix-admin-password.php'>fix-admin-password.php</a> to create the admin user.</p>\n";
        }
        
        // Show all users
        $users = $db->fetchAll("SELECT username, email, role FROM users ORDER BY role DESC");
        echo "<h3>All Users in Database:</h3>\n";
        echo "<table border='1' style='border-collapse: collapse; width: 100%; background: white;'>\n";
        echo "<tr style='background: #f0f0f0;'><th style='padding: 10px;'>Username</th><th style='padding: 10px;'>Email</th><th style='padding: 10px;'>Role</th></tr>\n";
        foreach ($users as $user) {
            echo "<tr><td style='padding: 10px;'>" . htmlspecialchars($user['username']) . "</td>";
            echo "<td style='padding: 10px;'>" . htmlspecialchars($user['email']) . "</td>";
            echo "<td style='padding: 10px;'>" . htmlspecialchars($user['role']) . "</td></tr>\n";
        }
        echo "</table>\n";
    }
    
    echo "<h3>📋 Recommended Actions:</h3>\n";
    echo "<ol>\n";
    echo "<li>If database is empty: <a href='setup-database.php'>Run Database Setup</a></li>\n";
    echo "<li>If admin password fails: <a href='fix-admin-password.php'>Fix Admin Password</a></li>\n";
    echo "<li>After fixing: <a href='login.php'>Try Login Again</a></li>\n";
    echo "</ol>\n";
    
} catch (Exception $e) {
    echo "<p>❌ Database Error: " . htmlspecialchars($e->getMessage()) . "</p>\n";
    echo "<h4>Common Solutions:</h4>\n";
    echo "<ul>\n";
    echo "<li>Start XAMPP MySQL service</li>\n";
    echo "<li>Check database credentials in config/database.php</li>\n";
    echo "<li>Create database manually in phpMyAdmin if needed</li>\n";
    echo "</ul>\n";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Debug - BookBlitz</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        h2, h3 {
            color: #1a4d2e;
        }
        p, li {
            background: white;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
        }
        ol, ul {
            background: white;
            padding: 20px;
            border-radius: 5px;
        }
        table {
            margin: 10px 0;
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
