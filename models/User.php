<?php
require_once __DIR__ . '/../config/database.php';

class User {
    private $db;
      public function __construct() {
        try {
            $this->db = new Database();
        } catch (Exception $e) {
            error_log("User model initialization failed: " . $e->getMessage());
            throw $e;
        }
    }
    
    public function getAllUsers($limit = null, $offset = 0) {
        $sql = "SELECT id, username, email, full_name, role, created_at 
                FROM users 
                ORDER BY created_at DESC";
        
        if ($limit) {
            $sql .= " LIMIT ? OFFSET ?";
            return $this->db->fetchAll($sql, [$limit, $offset]);
        }
        
        return $this->db->fetchAll($sql);
    }
    
    public function getUserById($id) {
        $sql = "SELECT id, username, email, full_name, role, created_at 
                FROM users 
                WHERE id = ?";
        return $this->db->fetch($sql, [$id]);
    }
    
    public function getUserByUsername($username) {
        $sql = "SELECT id, username, email, full_name, role, created_at 
                FROM users 
                WHERE username = ?";
        return $this->db->fetch($sql, [$username]);
    }
    
    public function getUserByEmail($email) {
        $sql = "SELECT id, username, email, full_name, role, created_at 
                FROM users 
                WHERE email = ?";
        return $this->db->fetch($sql, [$email]);
    }
    
    public function updateUser($id, $username, $email, $fullName, $role = null) {
        try {
            // Check if username or email already exists for other users
            $sql = "SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?";
            $existingUser = $this->db->fetch($sql, [$username, $email, $id]);
            
            if ($existingUser) {
                return ['success' => false, 'message' => 'Username or email already exists'];
            }
            
            if ($role) {
                $sql = "UPDATE users SET username = ?, email = ?, full_name = ?, role = ? WHERE id = ?";
                $this->db->execute($sql, [$username, $email, $fullName, $role, $id]);
            } else {
                $sql = "UPDATE users SET username = ?, email = ?, full_name = ? WHERE id = ?";
                $this->db->execute($sql, [$username, $email, $fullName, $id]);
            }
            
            return ['success' => true, 'message' => 'User updated successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Failed to update user: ' . $e->getMessage()];
        }
    }
    
    public function deleteUser($id) {
        try {
            $sql = "DELETE FROM users WHERE id = ?";
            $this->db->execute($sql, [$id]);
            return ['success' => true, 'message' => 'User deleted successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Failed to delete user: ' . $e->getMessage()];
        }
    }
    
    public function changePassword($id, $newPassword) {
        try {
            if (strlen($newPassword) < 6) {
                return ['success' => false, 'message' => 'Password must be at least 6 characters long'];
            }
            
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET password = ? WHERE id = ?";
            $this->db->execute($sql, [$hashedPassword, $id]);
            
            return ['success' => true, 'message' => 'Password changed successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Failed to change password: ' . $e->getMessage()];
        }
    }
    
    public function updateRole($id, $role) {
        try {
            if (!in_array($role, ['user', 'admin'])) {
                return ['success' => false, 'message' => 'Invalid role'];
            }
            
            $sql = "UPDATE users SET role = ? WHERE id = ?";
            $this->db->execute($sql, [$role, $id]);
            
            return ['success' => true, 'message' => 'User role updated successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Failed to update role: ' . $e->getMessage()];
        }
    }
    
    public function getUserCount() {
        $sql = "SELECT COUNT(*) as count FROM users";
        $result = $this->db->fetch($sql);
        return $result['count'];
    }
    
    public function getAdminCount() {
        $sql = "SELECT COUNT(*) as count FROM users WHERE role = 'admin'";
        $result = $this->db->fetch($sql);
        return $result['count'];
    }
    
    public function getRecentUsers($limit = 5) {
        $sql = "SELECT id, username, email, full_name, role, created_at 
                FROM users 
                ORDER BY created_at DESC 
                LIMIT ?";
        return $this->db->fetchAll($sql, [$limit]);
    }
    
    public function searchUsers($query, $limit = 10) {
        $sql = "SELECT id, username, email, full_name, role, created_at 
                FROM users 
                WHERE username LIKE ? OR email LIKE ? OR full_name LIKE ?
                ORDER BY username
                LIMIT ?";
        $searchTerm = "%$query%";
        return $this->db->fetchAll($sql, [$searchTerm, $searchTerm, $searchTerm, $limit]);
    }
    
    public function getUserStats() {
        $sql = "SELECT 
                    COUNT(*) as total_users,
                    SUM(CASE WHEN role = 'admin' THEN 1 ELSE 0 END) as admin_users,
                    SUM(CASE WHEN role = 'user' THEN 1 ELSE 0 END) as regular_users,
                    SUM(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 1 ELSE 0 END) as new_users_month
                FROM users";
        return $this->db->fetch($sql);
    }
}
?>
