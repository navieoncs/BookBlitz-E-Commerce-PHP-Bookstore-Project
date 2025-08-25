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

// Handle signup form submission before any output
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitizeInput($_POST['username']);
    $email = sanitizeInput($_POST['email']);
    $fullName = sanitizeInput($_POST['full_name']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];
    
    // Validation
    if (empty($username) || empty($email) || empty($fullName) || empty($password) || empty($confirmPassword)) {
        $_SESSION['signup_error'] = 'Please fill in all fields';
        header('Location: signup.php');
        exit();
    } elseif ($password !== $confirmPassword) {
        $_SESSION['signup_error'] = 'Passwords do not match';
        header('Location: signup.php');
        exit();
    } else {
        $result = $auth->register($username, $email, $password, $fullName);
        
        if ($result['success']) {
            logActivity('User registration', "Username: $username, Email: $email");
            redirectWithMessage('login.php', $result['message'] . ' You can now log in.', 'success');
        } else {
            $_SESSION['signup_error'] = $result['message'];
            header('Location: signup.php');
            exit();
        }
    }
}

// Now include header for page display
$pageTitle = 'Sign Up';
require_once 'includes/header.php';

// Get any error from session
$error = '';
$success = '';
if (isset($_SESSION['signup_error'])) {
    $error = $_SESSION['signup_error'];
    unset($_SESSION['signup_error']);
}
?>

<section class="signup">
    <div class="signup-container">
        <h1>Create Your Account</h1>
        <p>Join BookBlitz to explore thousands of books and enjoy exclusive benefits.</p>
        
        <?php if (!empty($error)): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if (!empty($success)): ?>
            <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <form class="signup-form" method="POST" action="signup.php">
            <input type="text" name="full_name" placeholder="Full Name" required 
                   value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>">
            <input type="text" name="username" placeholder="Username" required 
                   value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
            <input type="email" name="email" placeholder="Email Address" required 
                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
            <button type="submit" class="btn">Create Account</button>
        </form>
        
        <div class="login-link">
            Already have an account? <a href="login.php">Sign in here</a>
        </div>
    </div>
</section>

<style>
.signup {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 80vh;
    padding: 60px 0;
    background-color: var(--light-bg);
}

.signup-container {
    background-color: var(--white);
    border-radius: 8px;
    box-shadow: var(--shadow);
    padding: 40px;
    max-width: 400px;
    width: 100%;
    text-align: center;
}

.signup-container h1 {
    font-size: 2rem;
    color: var(--primary-color);
    margin-bottom: 20px;
}

.signup-container p {
    font-size: 0.9rem;
    color: #777;
    margin-bottom: 30px;
}

.signup-form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.signup-form input {
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
}

.signup-form input:focus {
    outline: none;
    border-color: var(--secondary-color);
}

.signup-form button {
    width: 100%;
    padding: 12px;
    font-size: 1rem;
}

.login-link {
    font-size: 0.9rem;
    margin-top: 20px;
}

.login-link a {
    color: var(--secondary-color);
    font-weight: bold;
}

.login-link a:hover {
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

.success-message {
    background-color: #d4edda;
    color: #155724;
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 20px;
    border: 1px solid #c3e6cb;
    font-size: 0.9rem;
}

@media (max-width: 768px) {
    .signup-container {
        margin: 0 20px;
        padding: 30px;
    }

    .signup-container h1 {
        font-size: 1.8rem;
    }
}

@media (max-width: 480px) {
    .signup-container {
        margin: 0 10px;
        padding: 25px;
    }

    .signup-container h1 {
        font-size: 1.6rem;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>
