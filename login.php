<?php
// Handle authentication and form submission BEFORE any output
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$auth = new Auth();
$isLoggedIn = $auth->isLoggedIn();

// Redirect if already logged in
if ($isLoggedIn) {
    header('Location: index.php');
    exit();
}

// Handle login form submission before any output
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitizeInput($_POST['username']);
    $password = $_POST['password'];
    
    if (!empty($username) && !empty($password)) {
        $result = $auth->login($username, $password);
        
        if ($result['success']) {
            logActivity('User login', "Username: $username");
            header('Location: index.php');
            exit();
        } else {
            $_SESSION['login_error'] = $result['message'];
            header('Location: login.php');
            exit();
        }
    } else {
        $_SESSION['login_error'] = 'Please fill in all fields';
        header('Location: login.php');
        exit();
    }
}

// Now include header for page display
$pageTitle = 'Login';
require_once 'includes/header.php';

// Get any error from session
$error = '';
if (isset($_SESSION['login_error'])) {
    $error = $_SESSION['login_error'];
    unset($_SESSION['login_error']);
}
?>

<section class="login">
    <div class="login-container">
        <h1>Welcome Back!</h1>
        <p>Sign in to access your account and continue your reading journey.</p>
        
        <?php if (!empty($error)): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form class="login-form" method="POST" action="login.php">
            <input type="text" name="username" placeholder="Username or Email" required value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" class="btn">Sign In</button>
            <a href="#" class="forgot-password">Forgot your password?</a>
        </form>
        
        <div class="signup-link">
            Don't have an account? <a href="signup.php">Sign up here</a>
        </div>
    </div>
</section>

<style>
.login {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 80vh;
    padding: 60px 0;
    background-color: var(--light-bg);
}

.login-container {
    background-color: var(--white);
    border-radius: 8px;
    box-shadow: var(--shadow);
    padding: 40px;
    max-width: 400px;
    width: 100%;
    text-align: center;
}

.login-container h1 {
    font-size: 2rem;
    color: var(--primary-color);
    margin-bottom: 20px;
}

.login-container p {
    font-size: 0.9rem;
    color: #777;
    margin-bottom: 30px;
}

.login-form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.login-form input {
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
}

.login-form input:focus {
    outline: none;
    border-color: var(--secondary-color);
}

.login-form button {
    width: 100%;
    padding: 12px;
    font-size: 1rem;
}

.forgot-password {
    font-size: 0.9rem;
    color: var(--secondary-color);
    text-align: right;
    margin-top: 10px;
    display: block;
}

.forgot-password:hover {
    text-decoration: underline;
}

.signup-link {
    font-size: 0.9rem;
    margin-top: 20px;
}

.signup-link a {
    color: var(--secondary-color);
    font-weight: bold;
}

.signup-link a:hover {
    text-decoration: underline;
}

.error-message {
    background-color: #f8d7da;
    color: #721c24;
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 20px;
    border: 1px solid #f5c6cb;
    font-size: 0.9rem;
}

@media (max-width: 768px) {
    .login-container {
        margin: 0 20px;
        padding: 30px;
    }

    .login-container h1 {
        font-size: 1.8rem;
    }
}

@media (max-width: 480px) {
    .login-container {
        margin: 0 10px;
        padding: 25px;
    }

    .login-container h1 {
        font-size: 1.6rem;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>
