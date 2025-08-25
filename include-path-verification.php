<?php
/**
 * Include Path Verification and Fix Script
 * Ensures all include/require statements work properly
 */

ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<h1>🔗 Include Path Verification</h1>";

$files = [];
$errors = [];
$fixes = [];

// Get all PHP files
function getAllPHPFiles($dir) {
    $result = [];
    $files = scandir($dir);
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') continue;
        
        $path = $dir . '/' . $file;
        if (is_dir($path)) {
            $result = array_merge($result, getAllPHPFiles($path));
        } elseif (pathinfo($file, PATHINFO_EXTENSION) === 'php') {
            $result[] = $path;
        }
    }
    return $result;
}

$phpFiles = getAllPHPFiles('.');

echo "<h2>Checking Include Statements</h2>";

foreach ($phpFiles as $file) {
    $content = file_get_contents($file);
    
    // Find all include/require statements
    preg_match_all('/(require_once|require|include_once|include)\s+[\'"]([^\'"]+)[\'"]/', $content, $matches);
    
    for ($i = 0; $i < count($matches[0]); $i++) {
        $statement = $matches[0][$i];
        $path = $matches[2][$i];
        
        // Convert relative paths to absolute
        $basePath = dirname($file);
        $fullPath = $basePath . '/' . $path;
        
        // Normalize path
        $fullPath = str_replace('//', '/', $fullPath);
        $fullPath = str_replace('/./', '/', $fullPath);
        
        // Handle ../ references
        while (strpos($fullPath, '/../') !== false) {
            $fullPath = preg_replace('/[^\/]+\/\.\.\//', '', $fullPath, 1);
        }
        
        if (!file_exists($fullPath)) {
            $errors[] = "❌ $file: Missing include '$path' (resolved to: $fullPath)";
        } else {
            $fixes[] = "✅ $file: Include '$path' exists";
        }
    }
}

echo "<h2>Checking for Missing Required Files</h2>";

// Check if all essential files exist
$essentialFiles = [
    'includes/auth.php',
    'includes/functions.php',
    'includes/header.php',
    'includes/footer.php',
    'config/database.php',
    'models/User.php',
    'models/Book.php',
    'models/Review.php',
    'models/Cart.php'
];

foreach ($essentialFiles as $file) {
    if (file_exists($file)) {
        $fixes[] = "✅ Essential file exists: $file";
    } else {
        $errors[] = "❌ Missing essential file: $file";
    }
}

echo "<h2>Testing Actual Includes</h2>";

// Test actual include operations
$testResults = [];

try {
    require_once 'config/database.php';
    $testResults[] = "✅ Database config loads successfully";
} catch (Exception $e) {
    $testResults[] = "❌ Database config error: " . $e->getMessage();
}

try {
    require_once 'includes/auth.php';
    $testResults[] = "✅ Auth includes loads successfully";
} catch (Exception $e) {
    $testResults[] = "❌ Auth includes error: " . $e->getMessage();
}

try {
    require_once 'includes/functions.php';
    $testResults[] = "✅ Functions includes loads successfully";
} catch (Exception $e) {
    $testResults[] = "❌ Functions includes error: " . $e->getMessage();
}

try {
    require_once 'models/User.php';
    require_once 'models/Book.php';
    require_once 'models/Review.php';
    require_once 'models/Cart.php';
    $testResults[] = "✅ All models load successfully";
} catch (Exception $e) {
    $testResults[] = "❌ Model loading error: " . $e->getMessage();
}

// Display results
echo "<h2>📊 Results Summary</h2>";

if (!empty($fixes)) {
    echo "<div style='background: #d4edda; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h3>✅ Successful Checks (" . count($fixes) . ")</h3>";
    echo "<ul>";
    foreach ($fixes as $fix) {
        echo "<li>$fix</li>";
    }
    echo "</ul>";
    echo "</div>";
}

if (!empty($testResults)) {
    echo "<div style='background: #e2e3e5; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h3>🧪 Include Tests</h3>";
    echo "<ul>";
    foreach ($testResults as $result) {
        echo "<li>$result</li>";
    }
    echo "</ul>";
    echo "</div>";
}

if (!empty($errors)) {
    echo "<div style='background: #f8d7da; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h3>❌ Issues Found (" . count($errors) . ")</h3>";
    echo "<ul>";
    foreach ($errors as $error) {
        echo "<li>$error</li>";
    }
    echo "</ul>";
    echo "</div>";
} else {
    echo "<div style='background: #d4edda; padding: 20px; border-radius: 5px; margin: 20px 0;'>";
    echo "<h3>🎉 All Include Paths Verified!</h3>";
    echo "<p>No missing files or broken include statements found.</p>";
    echo "</div>";
}

echo "<hr>";
echo "<h3>🔧 Additional Checks</h3>";

// Check for common PHP configuration issues
echo "<p><strong>PHP Configuration:</strong></p>";
echo "<ul>";
echo "<li>PHP Version: " . phpversion() . "</li>";
echo "<li>Memory Limit: " . ini_get('memory_limit') . "</li>";
echo "<li>Max Execution Time: " . ini_get('max_execution_time') . " seconds</li>";
echo "<li>Upload Max Size: " . ini_get('upload_max_filesize') . "</li>";
echo "<li>Error Reporting: " . error_reporting() . "</li>";
echo "</ul>";

echo "<p><a href='final-system-hardening.php' style='background: #1a4d2e; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;'>← Back to System Hardening</a></p>";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Include Path Verification - BookBlitz</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1000px;
            margin: 20px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        h1, h2, h3 { color: #1a4d2e; }
        ul { padding-left: 20px; }
        li { margin: 5px 0; padding: 5px; border-radius: 3px; }
        p { line-height: 1.6; }
        code { background: #f4f4f4; padding: 2px 5px; border-radius: 3px; }
    </style>
</head>
<body>
</body>
</html>
