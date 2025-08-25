<?php
// Generate correct password hashes for the database
echo "<h2>Password Hash Generator</h2>\n";

// Generate hash for admin123
$adminPassword = 'admin123';
$adminHash = password_hash($adminPassword, PASSWORD_DEFAULT);
echo "<p><strong>Admin password ('admin123'):</strong><br>";
echo "<code>$adminHash</code></p>\n";

// Generate hash for password123
$userPassword = 'password123';
$userHash = password_hash($userPassword, PASSWORD_DEFAULT);
echo "<p><strong>User password ('password123'):</strong><br>";
echo "<code>$userHash</code></p>\n";

// Test verification
echo "<h3>Verification Test:</h3>\n";
echo "<p>Admin password verification: " . (password_verify('admin123', $adminHash) ? 'PASS' : 'FAIL') . "</p>\n";
echo "<p>User password verification: " . (password_verify('password123', $userHash) ? 'PASS' : 'FAIL') . "</p>\n";

echo "<h3>SQL Update Statements:</h3>\n";
echo "<pre>";
echo "UPDATE users SET password = '$adminHash' WHERE username = 'admin';\n";
echo "UPDATE users SET password = '$userHash' WHERE username IN ('dinidu_udesh', 'hiviru_dilneth', 'saman_perera', 'nimal_silva');\n";
echo "</pre>";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Password Hash Generator</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        code { background: #f4f4f4; padding: 5px; border-radius: 3px; }
        pre { background: #f4f4f4; padding: 15px; border-radius: 5px; overflow-x: auto; }
    </style>
</head>
<body>
</body>
</html>
