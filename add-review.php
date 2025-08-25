<?php
// Handle authentication and form submission BEFORE any output
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'includes/auth.php';
require_once 'includes/functions.php';
require_once 'models/Review.php';
require_once 'models/Book.php';

$auth = new Auth();
requireLogin();

$review = new Review();
$book = new Book();

$bookId = isset($_GET['book_id']) ? intval($_GET['book_id']) : 0;

if ($bookId === 0) {
    redirectWithMessage('store.php', 'Invalid book ID', 'error');
}

// Get book details
$bookData = $book->getBookById($bookId);
if (!$bookData) {
    redirectWithMessage('store.php', 'Book not found', 'error');
}

$currentUser = $auth->getCurrentUser();
$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitizeInput($_POST['title']);
    $content = sanitizeInput($_POST['content']);
    $rating = intval($_POST['rating']);
    
    // Validation
    if (empty($title) || empty($content) || $rating < 1 || $rating > 5) {
        $error = 'Please fill in all fields and provide a valid rating (1-5 stars)';
    } else {
        // Check if user already reviewed this book
        $existingReview = $review->getUserBookReview($currentUser['id'], $bookId);
        if ($existingReview) {
            $error = 'You have already reviewed this book. You can edit your existing review instead.';
        } else {
            // Add the review
            $result = $review->addReview($currentUser['id'], $bookId, $title, $content, $rating);
            if ($result['success']) {
                logActivity('Review added', "Book: {$bookData['title']}, Rating: $rating");
                redirectWithMessage("book-details.php?id=$bookId", $result['message'], 'success');
            } else {
                $error = $result['message'];
            }
        }
    }
}

// Now include header for page display
$pageTitle = 'Write a Review - ' . $bookData['title'];
require_once 'includes/header.php';
?>

<section class="add-review">
    <div class="container">
        <!-- Breadcrumb -->
        <nav class="breadcrumb">
            <a href="index.php">Home</a> >
            <a href="store.php">Store</a> >
            <a href="book-details.php?id=<?php echo $bookId; ?>"><?php echo htmlspecialchars($bookData['title']); ?></a> >
            <span>Write Review</span>
        </nav>

        <div class="review-form-container">
            <div class="book-info-header">
                <img src="<?php echo htmlspecialchars($bookData['image']); ?>" 
                     alt="<?php echo htmlspecialchars($bookData['title']); ?>" 
                     class="book-thumbnail">
                <div class="book-details">
                    <h2><?php echo htmlspecialchars($bookData['title']); ?></h2>
                    <p class="book-author">by <?php echo htmlspecialchars($bookData['author']); ?></p>
                    <p class="book-category"><?php echo htmlspecialchars($bookData['category_name'] ?? 'Uncategorized'); ?></p>
                </div>
            </div>

            <div class="review-form">
                <h1>Write Your Review</h1>
                
                <?php if (!empty($error)): ?>
                    <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <?php if (!empty($success)): ?>
                    <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                
                <form method="POST" action="add-review.php?book_id=<?php echo $bookId; ?>">
                    <div class="form-group">
                        <label for="rating">Rating *</label>
                        <div class="rating-input">
                            <?php for ($i = 5; $i >= 1; $i--): ?>
                                <input type="radio" id="star<?php echo $i; ?>" name="rating" value="<?php echo $i; ?>" 
                                       <?php echo (isset($_POST['rating']) && $_POST['rating'] == $i) ? 'checked' : ''; ?> required>
                                <label for="star<?php echo $i; ?>" class="star">⭐</label>
                            <?php endfor; ?>
                        </div>
                        <small>Click to rate from 1 to 5 stars</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="title">Review Title *</label>
                        <input type="text" id="title" name="title" required maxlength="100"
                               placeholder="Summarize your review in a few words"
                               value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="content">Your Review *</label>
                        <textarea id="content" name="content" rows="6" required maxlength="1000"
                                  placeholder="Share your thoughts about this book. What did you like? What didn't you like? Would you recommend it to others?"><?php echo isset($_POST['content']) ? htmlspecialchars($_POST['content']) : ''; ?></textarea>
                        <small>Maximum 1000 characters</small>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Submit Review</button>
                        <a href="book-details.php?id=<?php echo $bookId; ?>" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<style>
.add-review {
    padding: 40px 0;
    min-height: 60vh;
}

.breadcrumb {
    margin-bottom: 30px;
    font-size: 0.9rem;
}

.breadcrumb a {
    color: var(--primary-color);
    text-decoration: none;
}

.breadcrumb a:hover {
    text-decoration: underline;
}

.breadcrumb span {
    color: #666;
}

.review-form-container {
    max-width: 800px;
    margin: 0 auto;
    background: var(--white);
    border-radius: 8px;
    box-shadow: var(--shadow);
    overflow: hidden;
}

.book-info-header {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 30px;
    background: var(--light-bg);
    border-bottom: 1px solid #eee;
}

.book-thumbnail {
    width: 80px;
    height: 120px;
    object-fit: cover;
    border-radius: 5px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.book-details h2 {
    color: var(--primary-color);
    margin-bottom: 5px;
    font-size: 1.5rem;
}

.book-author {
    color: #666;
    margin-bottom: 5px;
    font-size: 1.1rem;
}

.book-category {
    color: var(--secondary-color);
    font-weight: bold;
    font-size: 0.9rem;
    text-transform: uppercase;
}

.review-form {
    padding: 30px;
}

.review-form h1 {
    color: var(--primary-color);
    margin-bottom: 30px;
    text-align: center;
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

.form-group input[type="text"],
.form-group textarea {
    width: 100%;
    padding: 12px;
    border: 2px solid #e1e1e1;
    border-radius: 5px;
    font-size: 1rem;
    transition: border-color 0.3s;
}

.form-group input[type="text"]:focus,
.form-group textarea:focus {
    outline: none;
    border-color: var(--primary-color);
}

.rating-input {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-end;
    gap: 5px;
    margin-bottom: 10px;
}

.rating-input input[type="radio"] {
    display: none;
}

.rating-input label.star {
    font-size: 2rem;
    color: #ddd;
    cursor: pointer;
    transition: color 0.3s;
}

.rating-input input[type="radio"]:checked ~ label.star,
.rating-input label.star:hover,
.rating-input label.star:hover ~ label.star {
    color: var(--secondary-color);
}

.form-group small {
    color: #666;
    font-size: 0.9rem;
}

.form-actions {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin-top: 30px;
}

.btn {
    padding: 12px 30px;
    border: none;
    border-radius: 5px;
    font-size: 1rem;
    font-weight: bold;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s ease;
}

.btn-primary {
    background: var(--secondary-color);
    color: var(--white);
}

.btn-primary:hover {
    background: #e88c13;
    transform: translateY(-2px);
}

.btn-secondary {
    background: #6c757d;
    color: var(--white);
}

.btn-secondary:hover {
    background: #5a6268;
}

.error-message {
    background-color: #f8d7da;
    color: #721c24;
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
    border: 1px solid #f5c6cb;
}

.success-message {
    background-color: #d4edda;
    color: #155724;
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
    border: 1px solid #c3e6cb;
}

@media (max-width: 768px) {
    .book-info-header {
        flex-direction: column;
        text-align: center;
    }
    
    .review-form {
        padding: 20px;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>
