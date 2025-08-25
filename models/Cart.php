<?php
require_once __DIR__ . '/../config/database.php';

class Cart {
    private $db;
      public function __construct() {
        try {
            $this->db = new Database();
        } catch (Exception $e) {
            error_log("Cart model initialization failed: " . $e->getMessage());
            throw $e;
        }
    }
    
    public function addToCart($userId, $bookId, $quantity = 1) {
        try {
            // Check if book exists and has stock
            $book = $this->db->fetch("SELECT * FROM books WHERE id = ?", [$bookId]);
            if (!$book) {
                return ['success' => false, 'message' => 'Book not found'];
            }
            
            if ($book['stock_quantity'] < $quantity) {
                return ['success' => false, 'message' => 'Insufficient stock'];
            }
            
            // Check if item already in cart
            $existingItem = $this->db->fetch(
                "SELECT * FROM cart WHERE user_id = ? AND book_id = ?", 
                [$userId, $bookId]
            );
            
            if ($existingItem) {
                $newQuantity = $existingItem['quantity'] + $quantity;
                if ($book['stock_quantity'] < $newQuantity) {
                    return ['success' => false, 'message' => 'Not enough stock available'];
                }
                
                $sql = "UPDATE cart SET quantity = ? WHERE user_id = ? AND book_id = ?";
                $this->db->execute($sql, [$newQuantity, $userId, $bookId]);
            } else {
                $sql = "INSERT INTO cart (user_id, book_id, quantity) VALUES (?, ?, ?)";
                $this->db->execute($sql, [$userId, $bookId, $quantity]);
            }
            
            return ['success' => true, 'message' => 'Item added to cart'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Failed to add item to cart: ' . $e->getMessage()];
        }
    }
    
    public function removeFromCart($userId, $bookId) {
        try {
            $sql = "DELETE FROM cart WHERE user_id = ? AND book_id = ?";
            $this->db->execute($sql, [$userId, $bookId]);
            return ['success' => true, 'message' => 'Item removed from cart'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Failed to remove item: ' . $e->getMessage()];
        }
    }
    
    public function updateQuantity($userId, $bookId, $quantity) {
        try {
            if ($quantity <= 0) {
                return $this->removeFromCart($userId, $bookId);
            }
            
            // Check stock availability
            $book = $this->db->fetch("SELECT stock_quantity FROM books WHERE id = ?", [$bookId]);
            if (!$book || $book['stock_quantity'] < $quantity) {
                return ['success' => false, 'message' => 'Insufficient stock'];
            }
            
            $sql = "UPDATE cart SET quantity = ? WHERE user_id = ? AND book_id = ?";
            $this->db->execute($sql, [$quantity, $userId, $bookId]);
            return ['success' => true, 'message' => 'Quantity updated'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Failed to update quantity: ' . $e->getMessage()];
        }
    }
    
    public function getCartItems($userId) {
        try {
            $sql = "SELECT c.*, b.title, b.author, b.price, b.image, b.stock_quantity 
                    FROM cart c 
                    JOIN books b ON c.book_id = b.id 
                    WHERE c.user_id = ? 
                    ORDER BY c.created_at DESC";
            return $this->db->fetchAll($sql, [$userId]);
        } catch (Exception $e) {
            return [];
        }
    }
    
    public function getCartCount($userId) {
        try {
            $sql = "SELECT SUM(quantity) as count FROM cart WHERE user_id = ?";
            $result = $this->db->fetch($sql, [$userId]);
            return $result['count'] ?? 0;
        } catch (Exception $e) {
            return 0;
        }
    }
    
    public function getCartTotal($userId) {
        try {
            $sql = "SELECT SUM(c.quantity * b.price) as total 
                    FROM cart c 
                    JOIN books b ON c.book_id = b.id 
                    WHERE c.user_id = ?";
            $result = $this->db->fetch($sql, [$userId]);
            return $result['total'] ?? 0;
        } catch (Exception $e) {
            return 0;
        }
    }
    
    public function clearCart($userId) {
        try {
            $sql = "DELETE FROM cart WHERE user_id = ?";
            $this->db->execute($sql, [$userId]);
            return ['success' => true, 'message' => 'Cart cleared'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Failed to clear cart: ' . $e->getMessage()];
        }
    }
    
    public function validateCart($userId) {
        $cartItems = $this->getCartItems($userId);
        $issues = [];
        
        foreach ($cartItems as $item) {
            if ($item['stock_quantity'] < $item['quantity']) {
                $issues[] = [
                    'book_id' => $item['book_id'],
                    'title' => $item['title'],
                    'requested' => $item['quantity'],
                    'available' => $item['stock_quantity']
                ];
            }
        }
        
        return $issues;
    }
}
?>
