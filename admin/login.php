<?php
// Admin login page - handles authentication specifically for admin area
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/auth.php';
require_once '../includes/functions.php';

$auth = new Auth();
$isLoggedIn = $auth->isLoggedIn();

// If already logged in, check if admin and redirect accordingly
if ($isLoggedIn) {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        header('Location: dashboard.php');
        exit();
    } else {
        // Logged in but not admin, show error and logout
        $auth->logout();
        $_SESSION['admin_login_error'] = 'Admin access required. Please login with admin credentials.';
    }
}

// Handle login form submission before any output
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitizeInput($_POST['username']);
    $password = $_POST['password'];
    
    if (!empty($username) && !empty($password)) {
        $result = $auth->login($username, $password);
        
        if ($result['success']) {
            // Check if user is admin
            if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
                logActivity('Admin login', "Username: $username");
                header('Location: dashboard.php');
                exit();
            } else {
                // Valid user but not admin
                $auth->logout();
                $_SESSION['admin_login_error'] = 'Admin access required. Only administrators can access this area.';
                header('Location: login.php');
                exit();
            }
        } else {
            $_SESSION['admin_login_error'] = $result['message'];
            header('Location: login.php');
            exit();
        }
    } else {
        $_SESSION['admin_login_error'] = 'Please fill in all fields';
        header('Location: login.php');
        exit();
    }
}

// Get any error from session
$error = '';
if (isset($_SESSION['admin_login_error'])) {
    $error = $_SESSION['admin_login_error'];
    unset($_SESSION['admin_login_error']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - BookBlitz</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        :root {
            --primary-color: #1a4d2e;
            --secondary-color: #ff9f29;
            --white: #ffffff;
            --light-bg: #f8f9fa;
            --shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, var(--primary-color), #2d5a3d);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .admin-login-container {
            background-color: var(--white);
            border-radius: 12px;
            box-shadow: var(--shadow);
            padding: 40px;
            max-width: 400px;
            width: 100%;
            text-align: center;
            position: relative;
        }

        .admin-badge {
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--secondary-color);
            color: var(--white);
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .admin-login-container h1 {
            font-size: 2.2rem;
            color: var(--primary-color);
            margin: 30px 0 10px 0;
        }

        .admin-login-container p {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 30px;
        }

        .admin-login-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .admin-login-form input {
            padding: 15px;
            border: 2px solid #e1e1e1;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        .admin-login-form input:focus {
            outline: none;
            border-color: var(--primary-color);
        }

        .admin-login-form button {
            width: 100%;
            padding: 15px;
            font-size: 1rem;
            background: var(--primary-color);
            color: var(--white);
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .admin-login-form button:hover {
            background: #0f3319;
        }

        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
            font-size: 0.9rem;
        }

        .back-link {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e1e1e1;
        }

        .back-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-size: 0.9rem;
        }

        .back-link a:hover {
            text-decoration: underline;
        }

        .admin-info {
            background: #e8f5e8;
            border: 1px solid #c3e6c3;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            font-size: 0.85rem;
            color: #2d5a3d;
        }

        @media (max-width: 768px) {
            .admin-login-container {
                margin: 0 20px;
                padding: 30px;
            }

            .admin-login-container h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="admin-login-container">
        <div class="admin-badge">Admin Area</div>
        
        <h1>Admin Login</h1>
        <p>Enter your administrator credentials to access the admin dashboard</p>
        
        <?php if (!empty($error)): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="admin-info">
            <strong>ℹ️ Admin Access Only</strong><br>
            This area is restricted to administrators. Regular user accounts cannot access admin features.
        </div>
        
        <form class="admin-login-form" method="POST" action="login.php">
            <input type="text" name="username" placeholder="Admin Username" required 
                   value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
            <input type="password" name="password" placeholder="Admin Password" required>
            <button type="submit">Access Admin Dashboard</button>
        </form>
        
        <div class="back-link">
            <a href="../index.php">← Back to Main Site</a>
        </div>
    </div>
</body>
</html>
