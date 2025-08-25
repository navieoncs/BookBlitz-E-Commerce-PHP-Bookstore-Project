<?php
// Database setup script
// Run this file to set up the database for BookBlitz

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Check if running from command line or web browser
$isWeb = isset($_SERVER['HTTP_HOST']);

if ($isWeb) {
    echo "<h2>Setting up BookBlitz Database...</h2>\n";
} else {
    echo "Setting up BookBlitz Database...\n";
}

try {
    // Database configuration
    $host = 'localhost';
    $username = 'root';
    $password = '';
    $database = 'bookblitz_db';
    
    // Create database connection
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $database CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<p>✅ Database '$database' created successfully</p>\n";
    
    // Switch to the database
    $pdo->exec("USE $database");
    
    // Read and execute schema file
    $schemaFile = __DIR__ . '/database/schema.sql';
    
    if (!file_exists($schemaFile)) {
        throw new Exception("Schema file not found: $schemaFile");
    }
    
    $sql = file_get_contents($schemaFile);
    
    // Split SQL commands by semicolon and execute each one
    $commands = array_filter(array_map('trim', explode(';', $sql)));
    
    foreach ($commands as $command) {
        if (!empty($command) && !str_starts_with(trim($command), '--')) {
            try {
                $pdo->exec($command);
            } catch (Exception $e) {
                // Ignore duplicate entry errors and similar
                if (!str_contains($e->getMessage(), 'Duplicate entry')) {
                    echo "<p>⚠️ Warning: " . htmlspecialchars($e->getMessage()) . "</p>\n";
                }
            }
        }
    }
    
    echo "<p>✅ Database schema executed successfully</p>\n";
    
    // Test database connection with the Database class
    require_once 'config/database.php';
    $db = new Database();
    
    // Test query
    $result = $db->fetch("SELECT COUNT(*) as count FROM users");
    echo "<p>✅ Database connection test successful</p>\n";
    echo "<p>📊 Current users in database: " . $result['count'] . "</p>\n";
    
    $result = $db->fetch("SELECT COUNT(*) as count FROM books");
    echo "<p>📚 Current books in database: " . $result['count'] . "</p>\n";
    
    $result = $db->fetch("SELECT COUNT(*) as count FROM reviews");
    echo "<p>⭐ Current reviews in database: " . $result['count'] . "</p>\n";
    
    echo "<h3>🎉 Database setup completed successfully!</h3>\n";
    echo "<p><a href='index.php'>Go to Homepage</a> | <a href='admin/dashboard.php'>Admin Dashboard</a></p>\n";
    
    echo "<h4>Default Admin Account:</h4>\n";
    echo "<p><strong>Username:</strong> admin<br>";
    echo "<strong>Password:</strong> admin123</p>\n";
    
    echo "<h4>Sample User Accounts:</h4>\n";
    echo "<p>All sample users have password: <strong>password123</strong></p>\n";
    
} catch (Exception $e) {
    echo "<h3>❌ Error setting up database:</h3>\n";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>\n";
    echo "<p>Please ensure:</p>\n";
    echo "<ul>\n";
    echo "<li>XAMPP MySQL service is running</li>\n";
    echo "<li>Database credentials are correct in config/database.php</li>\n";
    echo "<li>The database/schema.sql file exists</li>\n";
    echo "</ul>\n";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookBlitz Database Setup</title>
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
        p {
            background: white;
            padding: 10px;
            border-radius: 5px;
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
