<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php';

class Auth {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    public function register($username, $email, $password, $full_name) {
        // Check if user already exists
        if ($this->userExists($username, $email)) {
            return ['success' => false, 'message' => 'Username or email already exists'];
        }
        
        // Validate input
        if (strlen($password) < 6) {
            return ['success' => false, 'message' => 'Password must be at least 6 characters long'];
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Invalid email format'];
        }
        
        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        try {
            $sql = "INSERT INTO users (username, email, password, full_name) VALUES (?, ?, ?, ?)";
            $this->db->execute($sql, [$username, $email, $hashedPassword, $full_name]);
            return ['success' => true, 'message' => 'Registration successful'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()];
        }
    }
    
    public function login($username, $password) {
        try {
            $sql = "SELECT * FROM users WHERE username = ? OR email = ?";
            $user = $this->db->fetch($sql, [$username, $username]);
            
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['logged_in'] = true;
                
                return ['success' => true, 'message' => 'Login successful'];
            } else {
                return ['success' => false, 'message' => 'Invalid username/email or password'];
            }
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Login failed: ' . $e->getMessage()];
        }
    }
      public function logout() {
        // Clear all session variables
        $_SESSION = array();
        
        // If session cookie exists, delete it
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        // Finally destroy the session
        session_destroy();
        
        return ['success' => true, 'message' => 'Logged out successfully'];
    }
    
    public function isLoggedIn() {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }
    
    public function isAdmin() {
        return $this->isLoggedIn() && $_SESSION['role'] === 'admin';
    }
    
    public function getCurrentUser() {
        if ($this->isLoggedIn()) {
            return [
                'id' => $_SESSION['user_id'],
                'username' => $_SESSION['username'],
                'full_name' => $_SESSION['full_name'],
                'role' => $_SESSION['role']
            ];
        }
        return null;
    }
    
    public function requireLogin() {
        if (!$this->isLoggedIn()) {
            header('Location: login.php');
            exit();
        }
    }
    
    public function requireAdmin() {
        if (!$this->isAdmin()) {
            header('Location: index.php');
            exit();
        }
    }
    
    private function userExists($username, $email) {
        $sql = "SELECT id FROM users WHERE username = ? OR email = ?";
        $user = $this->db->fetch($sql, [$username, $email]);
        return $user !== false;
    }
    
    public function updateProfile($userId, $email, $fullName, $currentPassword = null, $newPassword = null) {
        try {
            // If changing password, verify current password first
            if ($newPassword) {
                if (!$currentPassword) {
                    return ['success' => false, 'message' => 'Current password is required'];
                }
                
                $sql = "SELECT password FROM users WHERE id = ?";
                $user = $this->db->fetch($sql, [$userId]);
                
                if (!password_verify($currentPassword, $user['password'])) {
                    return ['success' => false, 'message' => 'Current password is incorrect'];
                }
                
                if (strlen($newPassword) < 6) {
                    return ['success' => false, 'message' => 'New password must be at least 6 characters long'];
                }
                
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                $sql = "UPDATE users SET email = ?, full_name = ?, password = ? WHERE id = ?";
                $this->db->execute($sql, [$email, $fullName, $hashedPassword, $userId]);
            } else {
                $sql = "UPDATE users SET email = ?, full_name = ? WHERE id = ?";
                $this->db->execute($sql, [$email, $fullName, $userId]);
            }
            
            // Update session data
            $_SESSION['full_name'] = $fullName;
            
            return ['success' => true, 'message' => 'Profile updated successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Update failed: ' . $e->getMessage()];
        }
    }
}
?>
