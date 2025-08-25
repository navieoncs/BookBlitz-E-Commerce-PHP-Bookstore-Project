<?php
// Health check script to diagnose issues
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h1>BookBlitz System Health Check</h1>\n";

// Check PHP version
echo "<h2>1. PHP Environment</h2>\n";
echo "<p>✅ PHP Version: " . PHP_VERSION . "</p>\n";

// Check required extensions
$required_extensions = ['pdo', 'pdo_mysql', 'mbstring'];
echo "<h3>Required Extensions:</h3>\n";
foreach ($required_extensions as $ext) {
    $status = extension_loaded($ext) ? "✅" : "❌";
    echo "<p>{$status} {$ext}</p>\n";
}

// Check file permissions
echo "<h2>2. File System</h2>\n";
$files_to_check = [
    'config/database.php',
    'includes/auth.php',
    'models/Book.php',
    'admin/dashboard.php'
];

foreach ($files_to_check as $file) {
    if (file_exists($file)) {
        echo "<p>✅ {$file} - exists</p>\n";
    } else {
        echo "<p>❌ {$file} - missing</p>\n";
    }
}

// Check database connection
echo "<h2>3. Database Connection</h2>\n";
try {
    // Test basic MySQL connection first
    $host = 'localhost';
    $username = 'root';
    $password = '';
    
    $pdo = new PDO("mysql:host=$host", $username, $password);
    echo "<p>✅ MySQL Server Connection: OK</p>\n";
    
    // Test specific database
    $database = 'bookblitz_db';
    try {
        $pdo->exec("USE $database");
        echo "<p>✅ Database '$database': EXISTS</p>\n";
        
        // Test tables
        $tables = ['users', 'books', 'reviews', 'categories'];
        foreach ($tables as $table) {
            try {
                $result = $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
                echo "<p>✅ Table '$table': $result records</p>\n";
            } catch (Exception $e) {
                echo "<p>❌ Table '$table': " . $e->getMessage() . "</p>\n";
            }
        }
        
    } catch (Exception $e) {
        echo "<p>❌ Database '$database': " . $e->getMessage() . "</p>\n";
    }
    
} catch (Exception $e) {
    echo "<p>❌ MySQL Connection: " . $e->getMessage() . "</p>\n";
}

// Test our Database class
echo "<h2>4. Application Database Class</h2>\n";
try {
    require_once __DIR__ . '/config/database.php';
    $db = new Database();
    echo "<p>✅ Database class: OK</p>\n";
} catch (Exception $e) {
    echo "<p>❌ Database class: " . $e->getMessage() . "</p>\n";
}

// Test models
echo "<h2>5. Application Models</h2>\n";
$models = ['Book', 'User', 'Review', 'Cart'];
foreach ($models as $model) {
    try {
        require_once __DIR__ . "/models/{$model}.php";
        $instance = new $model();
        echo "<p>✅ {$model} model: OK</p>\n";
    } catch (Exception $e) {
        echo "<p>❌ {$model} model: " . $e->getMessage() . "</p>\n";
    }
}

echo "<h2>6. Recommendations</h2>\n";
echo "<ul>\n";
echo "<li>If database connection fails: <a href='setup-database.php'>Run Database Setup</a></li>\n";
echo "<li>If models fail: Check database tables exist</li>\n";
echo "<li>If PHP errors: Check XAMPP Apache logs</li>\n";
echo "<li>If everything is OK: <a href='index.php'>Go to Homepage</a></li>\n";
echo "</ul>\n";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookBlitz Health Check</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        h1, h2, h3 {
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
