<?php
require_once __DIR__ . '/../config/database.php';

class Book {
    private $db;
      public function __construct() {
        try {
            $this->db = new Database();
        } catch (Exception $e) {
            error_log("Book model initialization failed: " . $e->getMessage());
            throw $e;
        }
    }
    
    public function getAllBooks($search = '', $category = '', $limit = null, $offset = 0) {
        $sql = "SELECT b.*, c.name as category_name 
                FROM books b 
                LEFT JOIN categories c ON b.category_id = c.id 
                WHERE 1=1";
        $params = [];
        
        if (!empty($search)) {
            $sql .= " AND (b.title LIKE ? OR b.author LIKE ? OR b.description LIKE ?)";
            $searchTerm = "%$search%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        if (!empty($category) && $category !== 'All') {
            $sql .= " AND c.name = ?";
            $params[] = $category;
        }
        
        $sql .= " ORDER BY b.created_at DESC";
        
        if ($limit) {
            $sql .= " LIMIT ? OFFSET ?";
            $params[] = $limit;
            $params[] = $offset;
        }
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function getBookById($id) {
        $sql = "SELECT b.*, c.name as category_name 
                FROM books b 
                LEFT JOIN categories c ON b.category_id = c.id 
                WHERE b.id = ?";
        return $this->db->fetch($sql, [$id]);
    }
    
    public function createBook($title, $author, $description, $price, $categoryId, $image, $stockQuantity, $isbn, $publishedDate) {
        try {
            $sql = "INSERT INTO books (title, author, description, price, category_id, image, stock_quantity, isbn, published_date) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $this->db->execute($sql, [$title, $author, $description, $price, $categoryId, $image, $stockQuantity, $isbn, $publishedDate]);
            return ['success' => true, 'message' => 'Book created successfully', 'id' => $this->db->lastInsertId()];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Failed to create book: ' . $e->getMessage()];
        }
    }
    
    public function updateBook($id, $title, $author, $description, $price, $categoryId, $image, $stockQuantity, $isbn, $publishedDate) {
        try {
            $sql = "UPDATE books SET title = ?, author = ?, description = ?, price = ?, category_id = ?, 
                    image = ?, stock_quantity = ?, isbn = ?, published_date = ? WHERE id = ?";
            $this->db->execute($sql, [$title, $author, $description, $price, $categoryId, $image, $stockQuantity, $isbn, $publishedDate, $id]);
            return ['success' => true, 'message' => 'Book updated successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Failed to update book: ' . $e->getMessage()];
        }
    }
    
    public function deleteBook($id) {
        try {
            $sql = "DELETE FROM books WHERE id = ?";
            $this->db->execute($sql, [$id]);
            return ['success' => true, 'message' => 'Book deleted successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Failed to delete book: ' . $e->getMessage()];
        }
    }
    
    public function getCategories() {
        $sql = "SELECT * FROM categories ORDER BY name";
        return $this->db->fetchAll($sql);
    }
    
    public function getCategoryByName($name) {
        $sql = "SELECT * FROM categories WHERE name = ?";
        return $this->db->fetch($sql, [$name]);
    }
    
    public function searchBooks($query, $limit = 10) {
        $sql = "SELECT b.*, c.name as category_name 
                FROM books b 
                LEFT JOIN categories c ON b.category_id = c.id 
                WHERE b.title LIKE ? OR b.author LIKE ? OR b.description LIKE ?
                ORDER BY b.title
                LIMIT ?";
        $searchTerm = "%$query%";
        return $this->db->fetchAll($sql, [$searchTerm, $searchTerm, $searchTerm, $limit]);
    }
    
    public function getFeaturedBooks($limit = 6) {
        $sql = "SELECT b.*, c.name as category_name 
                FROM books b 
                LEFT JOIN categories c ON b.category_id = c.id 
                WHERE b.stock_quantity > 0 
                ORDER BY b.created_at DESC 
                LIMIT ?";
        return $this->db->fetchAll($sql, [$limit]);
    }
    
    public function updateStock($bookId, $quantity) {
        try {
            $sql = "UPDATE books SET stock_quantity = stock_quantity - ? WHERE id = ? AND stock_quantity >= ?";
            $affected = $this->db->execute($sql, [$quantity, $bookId, $quantity]);
            
            if ($affected > 0) {
                return ['success' => true, 'message' => 'Stock updated successfully'];
            } else {
                return ['success' => false, 'message' => 'Insufficient stock'];
            }
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Failed to update stock: ' . $e->getMessage()];
        }
    }
    
    public function getBookCount($search = '', $category = '') {
        $sql = "SELECT COUNT(*) as count 
                FROM books b 
                LEFT JOIN categories c ON b.category_id = c.id 
                WHERE 1=1";
        $params = [];
        
        if (!empty($search)) {
            $sql .= " AND (b.title LIKE ? OR b.author LIKE ? OR b.description LIKE ?)";
            $searchTerm = "%$search%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        if (!empty($category) && $category !== 'All') {
            $sql .= " AND c.name = ?";
            $params[] = $category;
        }
        
        $result = $this->db->fetch($sql, $params);
        return $result['count'];
    }
    
    public function getRelatedBooks($categoryId, $excludeBookId, $limit = 4) {
        $sql = "SELECT b.*, c.name as category_name 
                FROM books b 
                LEFT JOIN categories c ON b.category_id = c.id 
                WHERE b.category_id = ? AND b.id != ? 
                ORDER BY RAND() 
                LIMIT ?";
        return $this->db->fetchAll($sql, [$categoryId, $excludeBookId, $limit]);
    }
}
?>
