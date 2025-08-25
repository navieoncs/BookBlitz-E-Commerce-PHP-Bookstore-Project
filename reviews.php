<?php
// Handle form submission BEFORE any output
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Handle review submission before any output
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    require_once 'includes/auth.php';
    $auth = new Auth();
    requireLogin();
    
    // Get current user info
    $currentUser = $auth->getCurrentUser();
    
    require_once 'models/Review.php';
    $review = new Review();
    
    $title = sanitizeInput($_POST['title']);
    $content = sanitizeInput($_POST['content']);
    $rating = intval($_POST['rating']);
    $bookId = isset($_POST['book_id']) && !empty($_POST['book_id']) ? intval($_POST['book_id']) : null;
    
    $result = $review->createReview($currentUser['id'], $bookId, $title, $content, $rating);
    
    if ($result['success']) {
        redirectWithMessage('reviews.php', $result['message'], 'success');
    } else {
        $_SESSION['review_error'] = $result['message'];
        header("Location: reviews.php");
        exit();
    }
}

// Now include header and continue with page display
$pageTitle = 'Reviews';
require_once 'includes/header.php';
require_once 'models/Review.php';
require_once 'models/Book.php';

$review = new Review();
$book = new Book();

// Get any error from session
$error = '';
if (isset($_SESSION['review_error'])) {
    $error = $_SESSION['review_error'];
    unset($_SESSION['review_error']);
}

// Get reviews with pagination
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$itemsPerPage = 10;
$reviews = $review->getAllReviews($itemsPerPage, ($page - 1) * $itemsPerPage);
$totalReviews = $review->getReviewCount();
$pagination = paginate($page, $totalReviews, $itemsPerPage, 'reviews.php');

// Get books for dropdown
$books = $book->getAllBooks();
?>

<!-- Write a Review Section -->
<?php if ($isLoggedIn): ?>
<section class="write-review">    <div class="container">
        <h2>Share Your Experience</h2>
        <p>Tell us about your experience with BookBlitz and help other book lovers make informed decisions.</p>
        
        <form class="review-form" method="POST" action="reviews.php">
            <div class="form-group">
                <label for="book-id">Book (Optional)</label>
                <select id="book-id" name="book_id">
                    <option value="">General Review</option>
                    <?php foreach ($books as $bookItem): ?>
                        <option value="<?php echo $bookItem['id']; ?>">
                            <?php echo htmlspecialchars($bookItem['title']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="rating">Rating</label>
                <div class="star-rating">
                    <input type="radio" id="star5" name="rating" value="5" required>
                    <label for="star5" title="5 stars">★</label>
                    <input type="radio" id="star4" name="rating" value="4">
                    <label for="star4" title="4 stars">★</label>
                    <input type="radio" id="star3" name="rating" value="3">
                    <label for="star3" title="3 stars">★</label>
                    <input type="radio" id="star2" name="rating" value="2">
                    <label for="star2" title="2 stars">★</label>
                    <input type="radio" id="star1" name="rating" value="1">
                    <label for="star1" title="1 star">★</label>
                </div>
            </div>
            
            <div class="form-group">
                <label for="title">Review Title</label>
                <input type="text" id="title" name="title" placeholder="Give your review a title" required>
            </div>
            
            <div class="form-group">
                <label for="content">Your Review</label>
                <textarea id="content" name="content" rows="6" placeholder="Share your thoughts about our service, book quality, delivery, etc." required></textarea>
            </div>
            
            <button type="submit" name="submit_review" class="btn">Submit Review</button>
        </form>
    </div>
</section>
<?php else: ?>
<section class="write-review">
    <div class="container">
        <h2>Share Your Experience</h2>
        <p>Please <a href="login.php">log in</a> to submit a review.</p>
    </div>
</section>
<?php endif; ?>

<!-- Reviews Section -->
<section class="reviews">
    <div class="container">
        <h1>Customer Reviews</h1>
        
        <?php if (empty($reviews)): ?>
            <div class="no-reviews">
                <h3>No reviews yet</h3>
                <p>Be the first to share your experience!</p>
            </div>
        <?php else: ?>
            <div class="reviews-count">
                <p>Showing <?php echo count($reviews); ?> of <?php echo $totalReviews; ?> reviews</p>
            </div>
            
            <?php foreach ($reviews as $reviewItem): ?>
                <div class="review-card">
                    <div class="review-header">
                        <div class="user-avatar">
                            <?php echo strtoupper(substr($reviewItem['full_name'], 0, 1)); ?>
                        </div>
                        <div class="review-meta">
                            <h3><?php echo htmlspecialchars($reviewItem['full_name']); ?></h3>
                            <div class="rating"><?php echo generateStars($reviewItem['rating']); ?></div>
                            <div class="date">Reviewed on <?php echo formatDate($reviewItem['created_at']); ?></div>
                            <?php if ($reviewItem['book_title']): ?>
                                <div class="book-title">Book: <?php echo htmlspecialchars($reviewItem['book_title']); ?></div>
                            <?php endif; ?>
                        </div>                        <?php if ($isLoggedIn && ($currentUser['id'] == $reviewItem['user_id'] || $currentUser['role'] === 'admin')): ?>
                            <div class="review-actions">
                                <?php if ($currentUser['id'] == $reviewItem['user_id'] || $currentUser['role'] === 'admin'): ?>
                                    <a href="edit-review.php?id=<?php echo $reviewItem['id']; ?>" class="btn btn-small">
                                        Edit<?php if ($currentUser['role'] === 'admin' && $currentUser['id'] != $reviewItem['user_id']): ?> (Admin)<?php endif; ?>
                                    </a>
                                <?php endif; ?>
                                <a href="delete-review.php?id=<?php echo $reviewItem['id']; ?>" 
                                   class="btn btn-danger btn-small" 
                                   onclick="return confirm('Are you sure you want to delete this review?')">
                                   Delete<?php if ($currentUser['role'] === 'admin' && $currentUser['id'] != $reviewItem['user_id']): ?> (Admin)<?php endif; ?>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="review-content">
                        <h4><?php echo htmlspecialchars($reviewItem['title']); ?></h4>
                        <p><?php echo nl2br(htmlspecialchars($reviewItem['content'])); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <!-- Pagination -->
            <?php if ($pagination['total_pages'] > 1): ?>
                <div class="pagination">
                    <?php if ($pagination['has_previous']): ?>
                        <a href="reviews.php?page=<?php echo $pagination['previous_page']; ?>" class="btn">Previous</a>
                    <?php endif; ?>
                    
                    <?php foreach ($pagination['links'] as $link): ?>
                        <a href="<?php echo $link['url']; ?>" 
                           class="btn <?php echo $link['is_current'] ? 'active' : ''; ?>">
                            <?php echo $link['page']; ?>
                        </a>
                    <?php endforeach; ?>
                    
                    <?php if ($pagination['has_next']): ?>
                        <a href="reviews.php?page=<?php echo $pagination['next_page']; ?>" class="btn">Next</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<script>
// Star rating visual feedback
document.addEventListener('DOMContentLoaded', function() {
    const starLabels = document.querySelectorAll('.star-rating label');
    const starInputs = document.querySelectorAll('.star-rating input');
    
    starLabels.forEach((label, index) => {
        label.addEventListener('mouseenter', function() {
            highlightStars(5 - index);
        });
    });
    
    document.querySelector('.star-rating').addEventListener('mouseleave', function() {
        resetStars();
    });
    
    starInputs.forEach(input => {
        input.addEventListener('change', function() {
            resetStars();
            highlightStars(parseInt(this.value));
        });
    });
    
    function highlightStars(count) {
        starLabels.forEach((label, index) => {
            if (5 - index <= count) {
                label.style.color = 'var(--secondary-color)';
            } else {
                label.style.color = '#ddd';
            }
        });
    }
    
    function resetStars() {
        const checkedStar = document.querySelector('.star-rating input:checked');
        if (checkedStar) {
            highlightStars(parseInt(checkedStar.value));
        } else {
            starLabels.forEach(label => {
                label.style.color = '#ddd';
            });
        }
    }
});
</script>

<style>
/* Write Review Section Styles */
.write-review {
    padding: 60px 0;
    background-color: var(--light-bg);
}

.write-review h2 {
    font-size: 2rem;
    color: var(--primary-color);
    text-align: center;
    margin-bottom: 10px;
}

.write-review p {
    text-align: center;
    margin-bottom: 40px;
    color: #666;
}

.review-form {
    max-width: 600px;
    margin: 0 auto;
    background-color: var(--white);
    padding: 30px;
    border-radius: 8px;
    box-shadow: var(--shadow);
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    color: var(--primary-color);
}

.form-group input,
.form-group textarea,
.form-group select {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
}

.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
    outline: none;
    border-color: var(--secondary-color);
}

.form-group textarea {
    resize: vertical;
    min-height: 100px;
}

/* Star Rating Styles */
.star-rating {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-end;
    gap: 5px;
}

.star-rating input {
    display: none;
}

.star-rating label {
    font-size: 2rem;
    color: #ddd;
    cursor: pointer;
    transition: color 0.2s ease;
    width: auto;
    padding: 0;
    border: none;
}

.star-rating label:hover,
.star-rating label:hover ~ label,
.star-rating input:checked ~ label {
    color: var(--secondary-color);
}

.review-form .btn {
    width: 100%;
    margin-top: 10px;
}

/* Reviews Section Styles */
.reviews {
    padding: 60px 0;
}

.reviews h1 {
    font-size: 2.5rem;
    color: var(--primary-color);
    text-align: center;
    margin-bottom: 40px;
}

.reviews-count {
    margin-bottom: 30px;
    color: #666;
    text-align: center;
}

.review-card {
    background-color: var(--white);
    border-radius: 8px;
    box-shadow: var(--shadow);
    padding: 30px;
    margin-bottom: 30px;
    transition: transform 0.3s ease;
}

.review-card:hover {
    transform: translateY(-5px);
}

.review-header {
    display: flex;
    align-items: flex-start;
    margin-bottom: 20px;
    gap: 15px;
}

.user-avatar {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background-color: var(--secondary-color);
    color: var(--white);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    font-weight: bold;
    flex-shrink: 0;
}

.review-meta {
    flex: 1;
}

.review-meta h3 {
    font-size: 1.2rem;
    color: var(--primary-color);
    margin-bottom: 5px;
}

.review-meta .rating {
    color: var(--secondary-color);
    font-size: 1.2rem;
    margin-bottom: 5px;
}

.review-meta .date {
    font-size: 0.9rem;
    color: #777;
    margin-bottom: 5px;
}

.review-meta .book-title {
    font-size: 0.9rem;
    color: var(--primary-color);
    font-weight: bold;
}

.review-actions {
    display: flex;
    gap: 10px;
}

.btn-small {
    padding: 5px 10px;
    font-size: 0.8rem;
}

.review-content h4 {
    font-size: 1.1rem;
    color: var(--primary-color);
    margin-bottom: 10px;
}

.review-content p {
    font-size: 1rem;
    line-height: 1.6;
    color: var(--text-color);
}

.no-reviews {
    text-align: center;
    padding: 60px 20px;
    color: #666;
}

.no-reviews h3 {
    font-size: 1.5rem;
    margin-bottom: 10px;
    color: var(--primary-color);
}

.error-message {
    background-color: #f8d7da;
    color: #721c24;
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 20px;
    border: 1px solid #f5c6cb;
}

.pagination {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-top: 40px;
}

.pagination .btn {
    min-width: 40px;
    text-align: center;
}

@media (max-width: 768px) {
    .review-header {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .review-actions {
        justify-content: center;
        margin-top: 15px;
    }

    .star-rating {
        justify-content: center;
    }

    .reviews h1 {
        font-size: 2rem;
    }
}

@media (max-width: 480px) {
    .write-review h2 {
        font-size: 1.5rem;
    }

    .reviews h1 {
        font-size: 1.8rem;
    }

    .review-form {
        margin: 0 10px;
        padding: 20px;
    }

    .pagination {
        flex-wrap: wrap;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>
