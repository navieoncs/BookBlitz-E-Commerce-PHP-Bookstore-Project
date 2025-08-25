<?php
require_once __DIR__ . '/../config/database.php';

class Review {
    private $db;
      public function __construct() {
        try {
            $this->db = new Database();
        } catch (Exception $e) {
            error_log("Review model initialization failed: " . $e->getMessage());
            throw $e;
        }
    }
    
    public function getAllReviews($limit = null, $offset = 0) {
        $sql = "SELECT r.*, u.username, u.full_name, b.title as book_title 
                FROM reviews r 
                JOIN users u ON r.user_id = u.id 
                LEFT JOIN books b ON r.book_id = b.id 
                ORDER BY r.created_at DESC";
        
        if ($limit) {
            $sql .= " LIMIT ? OFFSET ?";
            return $this->db->fetchAll($sql, [$limit, $offset]);
        }
        
        return $this->db->fetchAll($sql);
    }
    
    public function getReviewById($id) {
        $sql = "SELECT r.*, u.username, u.full_name, b.title as book_title 
                FROM reviews r 
                JOIN users u ON r.user_id = u.id 
                LEFT JOIN books b ON r.book_id = b.id 
                WHERE r.id = ?";
        return $this->db->fetch($sql, [$id]);
    }
    
    public function getReviewsByUser($userId) {
        $sql = "SELECT r.*, b.title as book_title 
                FROM reviews r 
                LEFT JOIN books b ON r.book_id = b.id 
                WHERE r.user_id = ? 
                ORDER BY r.created_at DESC";
        return $this->db->fetchAll($sql, [$userId]);
    }
    
    // Alias for compatibility
    public function getUserReviews($userId) {
        return $this->getReviewsByUser($userId);
    }
    
    public function getUserBookReview($userId, $bookId) {
        $sql = "SELECT * FROM reviews WHERE user_id = ? AND book_id = ? LIMIT 1";
        return $this->db->fetch($sql, [$userId, $bookId]);
    }
    
    public function createReview($userId, $bookId, $title, $content, $rating) {
        try {
            // Validate rating
            if ($rating < 1 || $rating > 5) {
                return ['success' => false, 'message' => 'Rating must be between 1 and 5'];
            }
            
            // Check if user already reviewed this book
            if ($bookId && $this->getUserBookReview($userId, $bookId)) {
                return ['success' => false, 'message' => 'You have already reviewed this book'];
            }
            
            $sql = "INSERT INTO reviews (user_id, book_id, title, content, rating, created_at, updated_at) 
                    VALUES (?, ?, ?, ?, ?, NOW(), NOW())";
            
            $this->db->execute($sql, [$userId, $bookId, $title, $content, $rating]);
            return ['success' => true, 'message' => 'Review added successfully'];
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Failed to add review: ' . $e->getMessage()];
        }
    }
    
    public function updateReview($id, $bookId, $title, $content, $rating) {
        try {
            // Validate rating
            if ($rating < 1 || $rating > 5) {
                return ['success' => false, 'message' => 'Rating must be between 1 and 5'];
            }
            
            $sql = "UPDATE reviews SET book_id = ?, title = ?, content = ?, rating = ? WHERE id = ?";
            $this->db->execute($sql, [$bookId, $title, $content, $rating, $id]);
            
            return ['success' => true, 'message' => 'Review updated successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Failed to update review: ' . $e->getMessage()];
        }
    }
    
    public function deleteReview($id, $userId = null, $isAdmin = false) {
        try {
            if (!$isAdmin) {
                // Check if user owns this review
                $review = $this->getReviewById($id);
                if (!$review || $review['user_id'] != $userId) {
                    return ['success' => false, 'message' => 'You can only delete your own reviews'];
                }
                
                $sql = "DELETE FROM reviews WHERE id = ? AND user_id = ?";
                $this->db->execute($sql, [$id, $userId]);
            } else {
                // Admin can delete any review
                $sql = "DELETE FROM reviews WHERE id = ?";
                $this->db->execute($sql, [$id]);
            }
            
            return ['success' => true, 'message' => 'Review deleted successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Failed to delete review: ' . $e->getMessage()];
        }
    }
    
    public function getAverageRating($bookId) {
        $sql = "SELECT AVG(rating) as avg_rating, COUNT(*) as review_count 
                FROM reviews 
                WHERE book_id = ?";
        $result = $this->db->fetch($sql, [$bookId]);
        
        return [
            'average' => $result['avg_rating'] ? round($result['avg_rating'], 1) : 0,
            'count' => $result['review_count']
        ];
    }
    
    public function getRecentReviews($limit = 5) {
        $sql = "SELECT r.*, u.username, u.full_name, b.title as book_title 
                FROM reviews r 
                JOIN users u ON r.user_id = u.id 
                LEFT JOIN books b ON r.book_id = b.id 
                ORDER BY r.created_at DESC 
                LIMIT ?";
        return $this->db->fetchAll($sql, [$limit]);
    }
    
    public function getReviewCount() {
        $sql = "SELECT COUNT(*) as count FROM reviews";
        $result = $this->db->fetch($sql);
        return $result['count'];
    }
    
    public function searchReviews($query, $limit = 10) {
        $sql = "SELECT r.*, u.username, u.full_name, b.title as book_title 
                FROM reviews r 
                JOIN users u ON r.user_id = u.id 
                LEFT JOIN books b ON r.book_id = b.id 
                WHERE r.title LIKE ? OR r.content LIKE ? OR u.full_name LIKE ?
                ORDER BY r.created_at DESC
                LIMIT ?";
        $searchTerm = "%$query%";
        return $this->db->fetchAll($sql, [$searchTerm, $searchTerm, $searchTerm, $limit]);
    }
}
?>
