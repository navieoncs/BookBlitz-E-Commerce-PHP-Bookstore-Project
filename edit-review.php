<?php
// Handle authentication and form submission BEFORE any output
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$auth = new Auth();
requireLogin();

// Get current user info
$currentUser = $auth->getCurrentUser();

require_once 'models/Review.php';
require_once 'models/Book.php';

$review = new Review();
$book = new Book();

// Get review ID
$reviewId = isset($_GET['id']) ? intval($_GET['id']) : 0;
$reviewData = $review->getReviewById($reviewId);

if (!$reviewData) {
    redirectWithMessage('reviews.php', 'Review not found', 'error');
}

// Check if user owns this review or is admin
if ($reviewData['user_id'] != $currentUser['id'] && $currentUser['role'] !== 'admin') {
    redirectWithMessage('reviews.php', 'You can only edit your own reviews', 'error');
}

// Handle form submission before any output
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitizeInput($_POST['title']);
    $content = sanitizeInput($_POST['content']);
    $rating = intval($_POST['rating']);
    $bookId = isset($_POST['book_id']) && !empty($_POST['book_id']) ? intval($_POST['book_id']) : null;
    
    $result = $review->updateReview($reviewId, $bookId, $title, $content, $rating);
    
    if ($result['success']) {
        redirectWithMessage('reviews.php', $result['message'], 'success');
    } else {
        $_SESSION['edit_error'] = $result['message'];
        header("Location: edit-review.php?id=$reviewId");
        exit();
    }
}

// Now include header for page display
$pageTitle = 'Edit Review';
require_once 'includes/header.php';

// Get any error from session
$error = '';
if (isset($_SESSION['edit_error'])) {
    $error = $_SESSION['edit_error'];
    unset($_SESSION['edit_error']);
}

// Get books for dropdown
$books = $book->getAllBooks();
?>

<section class="edit-review">
    <div class="container">        <div class="form-header">
            <h1>Edit Review</h1>
            <a href="reviews.php" class="btn btn-secondary">Back to Reviews</a>
        </div>

        <?php if ($currentUser['role'] === 'admin' && $reviewData['user_id'] != $currentUser['id']): ?>
            <div class="admin-notice">
                <strong>⚠️ Admin Mode:</strong> You are editing a review by <?php echo htmlspecialchars($reviewData['full_name']); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form class="review-form" method="POST" action="edit-review.php?id=<?php echo $reviewId; ?>">
            <div class="form-group">
                <label for="book-id">Book (Optional)</label>
                <select id="book-id" name="book_id">
                    <option value="">General Review</option>
                    <?php foreach ($books as $bookItem): ?>
                        <option value="<?php echo $bookItem['id']; ?>" 
                                <?php echo $reviewData['book_id'] == $bookItem['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($bookItem['title']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="rating">Rating</label>
                <div class="star-rating">
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                        <input type="radio" id="star<?php echo $i; ?>" name="rating" value="<?php echo $i; ?>" 
                               <?php echo $reviewData['rating'] == $i ? 'checked' : ''; ?> required>
                        <label for="star<?php echo $i; ?>" title="<?php echo $i; ?> stars">★</label>
                    <?php endfor; ?>
                </div>
            </div>
            
            <div class="form-group">
                <label for="review-title">Review Title</label>
                <input type="text" id="review-title" name="title" 
                       placeholder="Give your review a title" required
                       value="<?php echo htmlspecialchars($reviewData['title']); ?>">
            </div>
            
            <div class="form-group">
                <label for="review-content">Your Review</label>
                <textarea id="review-content" name="content" rows="6" 
                          placeholder="Share your thoughts about our service, book quality, delivery, etc." 
                          required><?php echo htmlspecialchars($reviewData['content']); ?></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn">Update Review</button>
                <a href="reviews.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</section>

<style>
.edit-review {
    padding: 40px 0;
    min-height: 80vh;
}

.form-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.form-header h1 {
    font-size: 2.5rem;
    color: var(--primary-color);
}

.review-form {
    background: var(--white);
    padding: 30px;
    border-radius: 8px;
    box-shadow: var(--shadow);
    max-width: 800px;
    margin: 0 auto;
}

.form-group {
    margin-bottom: 25px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
    color: var(--primary-color);
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
    transition: border-color 0.3s ease;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: var(--primary-color);
}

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
    margin-bottom: 0;
}

.star-rating label:hover,
.star-rating label:hover ~ label,
.star-rating input:checked ~ label {
    color: #ffd700;
}

.form-actions {
    display: flex;
    gap: 15px;
    justify-content: flex-end;
    margin-top: 30px;
}

.error-message {
    background-color: #f8d7da;
    color: #721c24;
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;    border: 1px solid #f5c6cb;
}

.admin-notice {
    background-color: #e1f5e1;
    color: #2d5a3d;
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
    border: 1px solid #c3e6c3;
    font-size: 0.9rem;
}

@media (max-width: 768px) {
    .form-header {
        flex-direction: column;
        gap: 20px;
        align-items: flex-start;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .star-rating {
        justify-content: center;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>
