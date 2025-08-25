<?php
// Fix admin password in database
require_once __DIR__ . '/config/database.php';

try {
    $db = new Database();
    
    echo "<h2>Fixing Admin Password Issue</h2>\n";
    
    // Generate correct password hashes
    $adminPassword = 'admin123';
    $userPassword = 'password123';
    
    $adminHash = password_hash($adminPassword, PASSWORD_DEFAULT);
    $userHash = password_hash($userPassword, PASSWORD_DEFAULT);
    
    echo "<p>Generated new password hashes...</p>\n";
    
    // Update admin password
    $sql = "UPDATE users SET password = ? WHERE username = 'admin'";
    $result = $db->execute($sql, [$adminHash]);
    
    if ($result > 0) {
        echo "<p>✅ Admin password updated successfully</p>\n";
    } else {
        // Admin user doesn't exist, create it
        $sql = "INSERT INTO users (username, email, password, full_name, role) VALUES (?, ?, ?, ?, ?)";
        $db->execute($sql, ['admin', 'admin@bookblitz.com', $adminHash, 'BookBlitz Administrator', 'admin']);
        echo "<p>✅ Admin user created successfully</p>\n";
    }
    
    // Update sample user passwords
    $sql = "UPDATE users SET password = ? WHERE role = 'user'";
    $result = $db->execute($sql, [$userHash]);
    echo "<p>✅ Updated {$result} user passwords</p>\n";
    
    // Test admin login
    $sql = "SELECT * FROM users WHERE username = ? OR email = ?";
    $user = $db->fetch($sql, ['admin', 'admin']);
    
    if ($user && password_verify($adminPassword, $user['password'])) {
        echo "<p>✅ Admin login test: PASSED</p>\n";
        echo "<p><strong>Admin credentials:</strong><br>";
        echo "Username: admin<br>";
        echo "Password: admin123</p>\n";
    } else {
        echo "<p>❌ Admin login test: FAILED</p>\n";
    }
    
    // Show all users
    $users = $db->fetchAll("SELECT username, email, role FROM users");
    echo "<h3>Current Users in Database:</h3>\n";
    echo "<ul>\n";
    foreach ($users as $user) {
        echo "<li><strong>{$user['username']}</strong> ({$user['email']}) - Role: {$user['role']}</li>\n";
    }
    echo "</ul>\n";
    
    echo "<h3>🎉 Password fix completed!</h3>\n";
    echo "<p><a href='login.php'>Try logging in now</a> | <a href='admin/dashboard.php'>Admin Dashboard</a></p>\n";
    
} catch (Exception $e) {
    echo "<h3>❌ Error:</h3>\n";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>\n";
    
    echo "<h4>Troubleshooting:</h4>\n";
    echo "<ul>\n";
    echo "<li>Make sure XAMPP MySQL is running</li>\n";
    echo "<li>Run <a href='setup-database.php'>setup-database.php</a> first</li>\n";
    echo "<li>Check database connection in config/database.php</li>\n";
    echo "</ul>\n";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fix Admin Password - BookBlitz</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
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
        ul {
            background: white;
            padding: 20px;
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
