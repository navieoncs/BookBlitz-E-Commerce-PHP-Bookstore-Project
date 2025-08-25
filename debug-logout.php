<?php
// Debug logout script to help identify issues
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h2>Logout Debug Information</h2>";

if (session_status() == PHP_SESSION_NONE) {
    session_start();
    echo "<p>✅ Session started</p>";
} else {
    echo "<p>ℹ️ Session already active</p>";
}

echo "<p>Session ID: " . session_id() . "</p>";
echo "<p>Session Status: " . session_status() . "</p>";

// Check if user is logged in
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    echo "<p>✅ User is logged in</p>";
    echo "<p>Username: " . ($_SESSION['username'] ?? 'N/A') . "</p>";
    echo "<p>User ID: " . ($_SESSION['user_id'] ?? 'N/A') . "</p>";
    echo "<p>Role: " . ($_SESSION['role'] ?? 'N/A') . "</p>";
} else {
    echo "<p>❌ User is not logged in</p>";
}

// Test includes
try {
    require_once 'includes/auth.php';
    echo "<p>✅ auth.php included successfully</p>";
} catch (Exception $e) {
    echo "<p>❌ Error including auth.php: " . $e->getMessage() . "</p>";
}

try {
    require_once 'includes/functions.php';
    echo "<p>✅ functions.php included successfully</p>";
} catch (Exception $e) {
    echo "<p>❌ Error including functions.php: " . $e->getMessage() . "</p>";
}

// Test Auth class
try {
    $auth = new Auth();
    echo "<p>✅ Auth class instantiated successfully</p>";
    
    if ($auth->isLoggedIn()) {
        echo "<p>✅ Auth confirms user is logged in</p>";
    } else {
        echo "<p>ℹ️ Auth confirms user is not logged in</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Error with Auth class: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='index.php'>← Back to Home</a></p>";
echo "<p><a href='logout.php'>Try Normal Logout</a></p>";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout Debug - BookBlitz</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        h2 {
            color: #1a4d2e;
        }
        p {
            background: white;
            padding: 10px;
            border-radius: 5px;
            margin: 5px 0;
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
