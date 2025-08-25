<?php
$pageTitle = 'My Reviews';
require_once 'includes/header.php';
require_once 'models/Review.php';

requireLogin();

$review = new Review();
$userReviews = $review->getUserReviews($currentUser['id']);
?>

<section class="my-reviews">
    <div class="container">
        <h1>My Reviews</h1>
        
        <?php if (empty($userReviews)): ?>
            <div class="no-reviews">
                <p>You haven't written any reviews yet.</p>
                <a href="store.php" class="btn">Browse Books to Review</a>
            </div>
        <?php else: ?>
            <div class="reviews-grid">
                <?php foreach ($userReviews as $review): ?>
                    <div class="review-card">
                        <div class="review-header">
                            <h3><?php echo htmlspecialchars($review['title']); ?></h3>
                            <div class="review-rating">
                                <?php echo generateStars($review['rating']); ?>
                            </div>
                        </div>
                        
                        <div class="review-content">
                            <p><strong>Book:</strong> <?php echo htmlspecialchars($review['book_title'] ?? 'Unknown'); ?></p>
                            <p class="review-text"><?php echo htmlspecialchars($review['content']); ?></p>
                            <p class="review-date">Posted: <?php echo formatDateTime($review['created_at']); ?></p>
                        </div>
                        
                        <div class="review-actions">
                            <a href="edit-review.php?id=<?php echo $review['id']; ?>" class="btn btn-sm">Edit</a>
                            <a href="delete-review.php?id=<?php echo $review['id']; ?>" 
                               onclick="return confirm('Are you sure you want to delete this review?')" 
                               class="btn btn-danger btn-sm">Delete</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
.my-reviews {
    padding: 60px 0;
    min-height: 60vh;
}

.no-reviews {
    text-align: center;
    padding: 60px 20px;
    background: var(--white);
    border-radius: 8px;
    box-shadow: var(--shadow);
}

.reviews-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 20px;
}

.review-card {
    background: var(--white);
    border-radius: 8px;
    box-shadow: var(--shadow);
    padding: 20px;
    transition: transform 0.3s ease;
}

.review-card:hover {
    transform: translateY(-5px);
}

.review-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 15px;
}

.review-header h3 {
    color: var(--primary-color);
    margin: 0;
    flex: 1;
}

.review-rating {
    color: var(--secondary-color);
    font-size: 1.2rem;
}

.review-content p {
    margin-bottom: 10px;
}

.review-text {
    font-style: italic;
    color: #666;
}

.review-date {
    font-size: 0.9rem;
    color: #888;
}

.review-actions {
    margin-top: 15px;
    display: flex;
    gap: 10px;
}

.btn-sm {
    padding: 8px 15px;
    font-size: 0.9rem;
}

@media (max-width: 768px) {
    .reviews-grid {
        grid-template-columns: 1fr;
    }
    
    .review-header {
        flex-direction: column;
        gap: 10px;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>
