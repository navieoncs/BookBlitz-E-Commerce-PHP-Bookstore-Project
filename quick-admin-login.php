<?php
/**
 * Quick Admin Login - Direct admin access
 */

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once 'includes/auth.php';
require_once 'config/database.php';

$auth = new Auth();
$error = '';
$success = '';

// Check if already logged in as admin
if ($auth->isLoggedIn() && $auth->isAdmin()) {
    echo "<h2>✅ Already logged in as admin!</h2>";
    echo "<p><a href='admin/contacts.php'>Go to Contact Messages</a></p>";
    echo "<p><a href='admin/dashboard.php'>Go to Dashboard</a></p>";
    exit;
}

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if (!empty($username) && !empty($password)) {
        $result = $auth->login($username, $password);
        
        if ($result['success']) {
            // Check if admin
            if ($_SESSION['role'] === 'admin') {
                $success = "Admin login successful! You can now access the admin panel.";
                echo "<script>setTimeout(() => window.location.href = 'admin/contacts.php', 2000);</script>";
            } else {
                $error = "You are logged in but not as an admin. Admin access required.";
                $auth->logout();
            }
        } else {
            $error = $result['message'];
        }
    } else {
        $error = 'Please fill in all fields';
    }
}

// Get default admin credentials
try {
    $db = new Database();
    $conn = $db->getConnection();
    $stmt = $conn->query("SELECT username, email FROM users WHERE role = 'admin' LIMIT 1");
    $adminUser = $stmt->fetch();
} catch (Exception $e) {
    $adminUser = null;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - BookBlitz</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        
        .login-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }
        
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .logo h1 {
            color: #1a4d2e;
            font-size: 2.5rem;
            margin: 0;
        }
        
        .logo span {
            color: #ff9f29;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            box-sizing: border-box;
        }
        
        .form-group input:focus {
            border-color: #1a4d2e;
            outline: none;
        }
        
        .btn {
            width: 100%;
            padding: 12px;
            background: #1a4d2e;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        
        .btn:hover {
            background: #ff9f29;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }
        
        .help {
            background: #e7f3ff;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            border: 1px solid #b3d7ff;
        }
        
        .help h3 {
            margin-top: 0;
            color: #1a4d2e;
        }
        
        .credentials {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
            font-family: monospace;
        }
        
        .links {
            text-align: center;
            margin-top: 20px;
        }
        
        .links a {
            color: #1a4d2e;
            text-decoration: none;
            margin: 0 10px;
        }
        
        .links a:hover {
            color: #ff9f29;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <h1>Book<span>Blitz</span></h1>
            <p>Admin Access</p>
        </div>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="username">Username or Email</label>
                <input type="text" id="username" name="username" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn">Login as Admin</button>
        </form>
        
        <?php if ($adminUser): ?>
            <div class="help">
                <h3>🔑 Default Admin Credentials</h3>
                <p>Try these credentials:</p>
                <div class="credentials">
                    <strong>Username:</strong> <?php echo htmlspecialchars($adminUser['username']); ?><br>
                    <strong>Email:</strong> <?php echo htmlspecialchars($adminUser['email']); ?><br>
                    <strong>Password:</strong> admin123 (or your custom password)
                </div>
            </div>
        <?php endif; ?>
        
        <div class="help">
            <h3>📧 Contact Messages Access</h3>
            <p>After logging in as admin, you can:</p>
            <ul>
                <li>View all contact messages</li>
                <li>Mark messages as read/replied</li>
                <li>Add admin notes</li>
                <li>Filter and search messages</li>
            </ul>
        </div>
        
        <div class="links">
            <a href="debug-contacts.php">🔍 Debug Info</a>
            <a href="view-messages.php">📧 View Messages</a>
            <a href="index.php">🏠 Home</a>
        </div>
    </div>
</body>
</html>
