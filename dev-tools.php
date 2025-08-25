<?php
/**
 * BookBlitz Development Tools Index
 * Central hub for all development and debugging tools
 */
$pageTitle = 'Development Tools';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookBlitz - Development Tools</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background: linear-gradient(135deg, #1a4d2e, #2d5a3d);
            color: white;
            min-height: 100vh;
        }
        .header {
            text-align: center;
            margin-bottom: 40px;
            background: rgba(255,255,255,0.1);
            padding: 30px;
            border-radius: 10px;
        }
        .tools-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        .tool-section {
            background: rgba(255,255,255,0.1);
            padding: 20px;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.2);
        }
        .tool-section h3 {
            color: #ff9f29;
            margin-top: 0;
            border-bottom: 2px solid #ff9f29;
            padding-bottom: 10px;
        }
        .tool-links {
            list-style: none;
            padding: 0;
        }
        .tool-links li {
            margin-bottom: 10px;
        }
        .tool-links a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 8px 12px;
            background: rgba(255,255,255,0.1);
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        .tool-links a:hover {
            background: #ff9f29;
            transform: translateX(5px);
        }
        .status {
            text-align: center;
            background: rgba(255,255,255,0.1);
            padding: 20px;
            border-radius: 10px;
        }
        .main-site-btn {
            display: inline-block;
            background: #ff9f29;
            color: #1a4d2e;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            font-size: 1.1rem;
            margin: 10px;
            transition: all 0.3s ease;
        }
        .main-site-btn:hover {
            background: white;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📚 BookBlitz Development Tools</h1>
        <p>Central hub for development, debugging, and system management</p>
        <a href="index.php" class="main-site-btn">🏠 Visit Main Site</a>
        <a href="admin/login.php" class="main-site-btn">👤 Admin Login</a>
    </div>

    <div class="tools-grid">
        <div class="tool-section">
            <h3>🏥 System Health & Diagnostics</h3>
            <ul class="tool-links">
                <li><a href="system-health-check.php">Complete System Health Check</a></li>
                <li><a href="final-system-hardening.php">System Hardening & Fixes</a></li>
                <li><a href="include-path-verification.php">Include Path Verification</a></li>
                <li><a href="comprehensive-debug.php">Comprehensive Debug Info</a></li>
                <li><a href="health-check.php">Basic Health Check</a></li>
            </ul>
        </div>

        <div class="tool-section">
            <h3>🔧 Database & Setup Tools</h3>
            <ul class="tool-links">
                <li><a href="setup-database.php">Database Setup</a></li>
                <li><a href="fix-admin-password.php">Fix Admin Password</a></li>
                <li><a href="generate-passwords.php">Password Hash Generator</a></li>
                <li><a href="check-admin.php">Check Admin Status</a></li>
            </ul>
        </div>

        <div class="tool-section">
            <h3>🐛 Debugging Tools</h3>
            <ul class="tool-links">
                <li><a href="debug-login.php">Login Debug</a></li>
                <li><a href="debug-logout.php">Logout Debug</a></li>
                <li><a href="debug-review-delete.php">Review Delete Debug</a></li>
                <li><a href="admin-review-delete-fix.php">Admin Review Delete Fix</a></li>
                <li><a href="debug-delete-single.php">Single Review Delete Test</a></li>
            </ul>
        </div>

        <div class="tool-section">
            <h3>📄 Main Application Pages</h3>
            <ul class="tool-links">
                <li><a href="index.php">Homepage</a></li>
                <li><a href="store.php">Book Store</a></li>
                <li><a href="reviews.php">Reviews</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="login.php">User Login</a></li>
                <li><a href="signup.php">User Signup</a></li>
            </ul>
        </div>

        <div class="tool-section">
            <h3>👤 User Features</h3>
            <ul class="tool-links">
                <li><a href="profile.php">User Profile</a></li>
                <li><a href="my-reviews.php">My Reviews</a></li>
                <li><a href="cart.php">Shopping Cart</a></li>
                <li><a href="orders.php">Order History</a></li>
            </ul>
        </div>

        <div class="tool-section">
            <h3>⚙️ Admin Panel</h3>
            <ul class="tool-links">
                <li><a href="admin/login.php">Admin Login</a></li>
                <li><a href="admin/dashboard.php">Admin Dashboard</a></li>
                <li><a href="admin/books.php">Manage Books</a></li>
                <li><a href="admin/reviews.php">Manage Reviews</a></li>
                <li><a href="admin/users.php">Manage Users</a></li>
                <li><a href="admin/add-book.php">Add New Book</a></li>
            </ul>
        </div>
    </div>

    <div class="status">
        <h3>📊 Quick Status</h3>
        <p><strong>Last Updated:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>
        <p><strong>PHP Version:</strong> <?php echo phpversion(); ?></p>
        <p><strong>Server:</strong> <?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?></p>
        
        <?php
        // Quick database check
        try {
            require_once 'config/database.php';
            $db = new Database();
            echo "<p style='color: #4CAF50;'><strong>✅ Database:</strong> Connected</p>";
            
            $userCount = $db->fetch("SELECT COUNT(*) as count FROM users")['count'];
            $bookCount = $db->fetch("SELECT COUNT(*) as count FROM books")['count'];
            $reviewCount = $db->fetch("SELECT COUNT(*) as count FROM reviews")['count'];
            
            echo "<p><strong>Data:</strong> $userCount users, $bookCount books, $reviewCount reviews</p>";
        } catch (Exception $e) {
            echo "<p style='color: #f44336;'><strong>❌ Database:</strong> Error - " . htmlspecialchars($e->getMessage()) . "</p>";
        }
        
        // Quick session check
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']) {
            echo "<p style='color: #4CAF50;'><strong>✅ Session:</strong> User logged in as " . ($_SESSION['username'] ?? 'Unknown') . " (" . ($_SESSION['role'] ?? 'user') . ")</p>";
        } else {
            echo "<p><strong>ℹ️ Session:</strong> No user logged in</p>";
        }
        ?>
    </div>

    <div style="text-align: center; margin-top: 40px; font-size: 0.9rem; opacity: 0.8;">
        <p>BookBlitz Development Environment - All tools in one place</p>
        <p>For production deployment, remove all debug and development files</p>
    </div>
</body>
</html>
