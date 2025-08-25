<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$auth = new Auth();
$isLoggedIn = $auth->isLoggedIn();
$currentUser = $auth->getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - BookBlitz' : 'BookBlitz'; ?></title>
    <style>
        :root {
            --primary-color: #1a4d2e;
            --secondary-color: #ff9f29;
            --text-color: #333333;
            --light-bg: #f5f5f5;
            --white: #ffffff;
            --shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-color);
            line-height: 1.6;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        ul {
            list-style: none;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .btn {
            display: inline-block;
            background-color: var(--secondary-color);
            color: var(--white);
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .btn:hover {
            background-color: #e88c13;
            transform: translateY(-2px);
        }

        .btn-danger {
            background-color: #dc3545;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        .btn-success {
            background-color: #28a745;
        }

        .btn-success:hover {
            background-color: #218838;
        }

        /* Header */
        header {
            background-color: var(--white);
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            color: var(--primary-color);
        }

        .logo span {
            color: var(--secondary-color);
        }

        nav ul {
            display: flex;
            align-items: center;
        }

        nav li {
            margin-left: 20px;
        }

        nav a {
            font-weight: 500;
            position: relative;
            padding-bottom: 5px;
        }

        nav a:after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: var(--secondary-color);
            transition: width 0.3s ease;
        }

        nav a:hover:after {
            width: 100%;
        }

        .cart-icon,
        .user-icon {
            position: relative;
            font-size: 1.2rem;
        }

        .cart-count {
            position: absolute;
            top: -10px;
            right: -10px;
            background-color: var(--secondary-color);
            color: var(--white);
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
        }

        .menu-toggle {
            display: none;
            flex-direction: column;
            justify-content: space-between;
            width: 30px;
            height: 21px;
            cursor: pointer;
        }

        .menu-toggle span {
            height: 3px;
            width: 100%;
            background-color: var(--primary-color);
            border-radius: 10px;
        }

        .user-dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            background-color: var(--white);
            min-width: 160px;
            box-shadow: var(--shadow);
            z-index: 1;
            border-radius: 5px;
            padding: 10px 0;
        }

        .dropdown-content a {
            color: var(--text-color);
            padding: 8px 16px;
            text-decoration: none;
            display: block;
            font-size: 0.9rem;
        }

        .dropdown-content a:hover {
            background-color: var(--light-bg);
        }

        .user-dropdown:hover .dropdown-content {
            display: block;
        }

        .flash-message {
            padding: 15px 20px;
            margin: 20px 0;
            border-radius: 5px;
            font-weight: bold;
        }

        .flash-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .flash-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .flash-warning {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }

        @media (max-width: 768px) {
            .menu-toggle {
                display: flex;
            }
            
            nav ul {
                display: none;
                flex-direction: column;
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background-color: var(--white);
                box-shadow: var(--shadow);
            }
            
            nav ul.show {
                display: flex;
            }
            
            nav li {
                margin: 0;
                width: 100%;
            }
            
            nav a {
                display: block;
                padding: 15px 20px;
                border-bottom: 1px solid #eee;
            }
            
            nav a:after {
                display: none;
            }
        }
    </style>
</head>
<body>    <header>
        <div class="container header-container">
            <a href="<?php echo $basePath; ?>index.php" class="logo">Book<span>Blitz</span></a>
            <nav>
                <div class="menu-toggle" id="mobile-menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>                <ul id="nav-menu">
                    <?php 
                    $isAdminPage = (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false);
                    $basePath = $isAdminPage ? '../' : '';
                    ?>
                    <li><a href="<?php echo $basePath; ?>index.php">Home</a></li>
                    <li><a href="<?php echo $basePath; ?>store.php">Books</a></li>
                    <li><a href="<?php echo $basePath; ?>reviews.php">Reviews</a></li>
                    <li><a href="<?php echo $basePath; ?>about.php">About</a></li>
                    <li><a href="<?php echo $basePath; ?>contact.php">Contact</a></li>
                    <?php if ($isLoggedIn): ?>
                        <?php if ($currentUser['role'] === 'admin'): ?>
                            <li><a href="<?php echo $isAdminPage ? 'dashboard.php' : 'admin/dashboard.php'; ?>">Admin</a></li>
                        <?php endif; ?>
                        <li><a href="<?php echo $basePath; ?>cart.php" class="cart-icon">🛒 <span class="cart-count">0</span></a></li><li class="user-dropdown">
                            <a href="#" class="user-icon">👤 <?php echo htmlspecialchars($currentUser['username']); ?></a>                            <div class="dropdown-content">
                                <a href="<?php echo $basePath; ?>profile.php">Profile</a>
                                <a href="<?php echo $basePath; ?>my-reviews.php">My Reviews</a>
                                <a href="<?php echo $basePath; ?>orders.php">Orders</a>
                                <a href="<?php echo $basePath; ?>logout.php">Logout</a>
                            </div>
                        </li>                    <?php else: ?>
                        <li><a href="<?php echo $basePath; ?>login.php" class="user-icon">👤 Login</a></li>
                        <li><a href="<?php echo $basePath; ?>signup.php" class="btn">Sign Up</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <?php
    $flash = getFlashMessage();
    if ($flash):
    ?>
    <div class="container">
        <div class="flash-message flash-<?php echo $flash['type']; ?>">
            <?php echo htmlspecialchars($flash['message']); ?>
        </div>
    </div>
    <?php endif; ?>

    <script>
        // Mobile menu toggle
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenu = document.getElementById('mobile-menu');
            const navMenu = document.getElementById('nav-menu');
            
            if (mobileMenu && navMenu) {
                mobileMenu.addEventListener('click', function() {
                    navMenu.classList.toggle('show');
                });
            }
        });
    </script>
