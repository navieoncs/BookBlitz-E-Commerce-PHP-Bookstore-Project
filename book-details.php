<?php
$pageTitle = 'Book Details';
require_once 'includes/header.php';
require_once 'models/Book.php';
require_once 'models/Review.php';

// Get book ID from URL
$bookId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($bookId === 0) {
    redirectWithMessage('store.php', 'Invalid book ID', 'error');
}

$bookModel = new Book();
$reviewModel = new Review();

// Get book details
$book = $bookModel->getBookById($bookId);

if (!$book) {
    redirectWithMessage('store.php', 'Book not found', 'error');
}

// Get book reviews
$reviews = $reviewModel->getReviewsByBook($bookId);
$averageRating = 0;
$totalReviews = count($reviews);

if ($totalReviews > 0) {
    $totalRating = array_sum(array_column($reviews, 'rating'));
    $averageRating = round($totalRating / $totalReviews, 1);
}
?>

<section class="book-details">
    <div class="container">
        <!-- Breadcrumb -->
        <nav class="breadcrumb">
            <a href="index.php">Home</a> >
            <a href="store.php">Store</a> >
            <?php if (!empty($book['category_name'])): ?>
                <a href="store.php?category=<?php echo urlencode($book['category_name']); ?>"><?php echo htmlspecialchars($book['category_name']); ?></a> >
            <?php endif; ?>
            <span><?php echo htmlspecialchars($book['title']); ?></span>
        </nav>

        <div class="book-details-container">
            <!-- Book Image -->
            <div class="book-image">
                <img src="<?php echo htmlspecialchars($book['image']); ?>" 
                     alt="<?php echo htmlspecialchars($book['title']); ?>" 
                     class="main-book-image">
            </div>

            <!-- Book Information -->
            <div class="book-info">
                <div class="book-category"><?php echo htmlspecialchars($book['category_name'] ?? 'Uncategorized'); ?></div>
                <h1 class="book-title"><?php echo htmlspecialchars($book['title']); ?></h1>
                <p class="book-author">by <strong><?php echo htmlspecialchars($book['author']); ?></strong></p>
                
                <!-- Rating -->
                <div class="book-rating">
                    <div class="stars">
                        <?php echo generateStars($averageRating); ?>
                        <span class="rating-text"><?php echo $averageRating; ?>/5</span>
                        <span class="review-count">(<?php echo $totalReviews; ?> reviews)</span>
                    </div>
                </div>

                <!-- Price -->
                <div class="book-price">
                    <span class="price"><?php echo formatPrice($book['price']); ?></span>
                </div>

                <!-- Stock Status -->
                <div class="book-stock">
                    <?php if ($book['stock_quantity'] > 0): ?>
                        <span class="in-stock">✅ In Stock (<?php echo $book['stock_quantity']; ?> available)</span>
                    <?php else: ?>
                        <span class="out-of-stock">❌ Out of Stock</span>
                    <?php endif; ?>
                </div>

                <!-- Book Details -->
                <div class="book-details-info">
                    <?php if (!empty($book['isbn'])): ?>
                        <p><strong>ISBN:</strong> <?php echo htmlspecialchars($book['isbn']); ?></p>
                    <?php endif; ?>
                    <?php if (!empty($book['published_date'])): ?>
                        <p><strong>Published:</strong> <?php echo formatDate($book['published_date']); ?></p>
                    <?php endif; ?>
                    <?php if (!empty($book['pages'])): ?>
                        <p><strong>Pages:</strong> <?php echo $book['pages']; ?></p>
                    <?php endif; ?>
                </div>

                <!-- Add to Cart -->
                <div class="book-actions">
                    <?php if ($book['stock_quantity'] > 0): ?>
                        <div class="quantity-selector">
                            <label for="quantity">Quantity:</label>
                            <select id="quantity" class="quantity-input">
                                <?php for ($i = 1; $i <= min(10, $book['stock_quantity']); $i++): ?>
                                    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <button onclick="addToCartWithQuantity(<?php echo $book['id']; ?>)" class="btn btn-primary btn-large">
                            🛒 Add to Cart
                        </button>
                    <?php else: ?>
                        <button class="btn btn-large" disabled>Out of Stock</button>
                    <?php endif; ?>
                    <button onclick="addToWishlist(<?php echo $book['id']; ?>)" class="btn btn-secondary btn-large">
                        💖 Add to Wishlist
                    </button>
                </div>
            </div>
        </div>

        <!-- Book Description -->
        <?php if (!empty($book['description'])): ?>
            <div class="book-description">
                <h2>About This Book</h2>
                <div class="description-content">
                    <?php echo nl2br(htmlspecialchars($book['description'])); ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Reviews Section -->
        <div class="reviews-section">
            <div class="reviews-header">
                <h2>Customer Reviews</h2>
                <?php if ($isLoggedIn): ?>
                    <a href="add-review.php?book_id=<?php echo $book['id']; ?>" class="btn btn-secondary">Write a Review</a>
                <?php else: ?>
                    <p><a href="login.php">Login</a> to write a review</p>
                <?php endif; ?>
            </div>

            <?php if (empty($reviews)): ?>
                <div class="no-reviews">
                    <p>No reviews yet. Be the first to review this book!</p>
                </div>
            <?php else: ?>
                <div class="reviews-list">
                    <?php foreach ($reviews as $review): ?>
                        <div class="review-card">
                            <div class="review-header">
                                <div class="reviewer-info">
                                    <strong><?php echo htmlspecialchars($review['full_name']); ?></strong>
                                    <div class="review-rating"><?php echo generateStars($review['rating']); ?></div>
                                </div>
                                <div class="review-date">
                                    <?php echo formatDateTime($review['created_at']); ?>
                                </div>
                            </div>
                            <div class="review-content">
                                <h4><?php echo htmlspecialchars($review['title']); ?></h4>
                                <p><?php echo nl2br(htmlspecialchars($review['content'])); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Related Books -->
        <?php
        $relatedBooks = $bookModel->getRelatedBooks($book['category_id'], $book['id'], 4);
        if (!empty($relatedBooks)):
        ?>
            <div class="related-books">
                <h2>You Might Also Like</h2>
                <div class="related-books-grid">
                    <?php foreach ($relatedBooks as $relatedBook): ?>
                        <div class="related-book-card">
                            <a href="book-details.php?id=<?php echo $relatedBook['id']; ?>">
                                <img src="<?php echo htmlspecialchars($relatedBook['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($relatedBook['title']); ?>">
                                <h4><?php echo htmlspecialchars($relatedBook['title']); ?></h4>
                                <p><?php echo htmlspecialchars($relatedBook['author']); ?></p>
                                <span class="price"><?php echo formatPrice($relatedBook['price']); ?></span>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
/* Book Details Styles */
.book-details {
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

.book-details-container {
    display: grid;
    grid-template-columns: 1fr 2fr;
    gap: 40px;
    margin-bottom: 50px;
}

.book-image {
    text-align: center;
}

.main-book-image {
    max-width: 100%;
    height: auto;
    max-height: 500px;
    border-radius: 8px;
    box-shadow: var(--shadow);
}

.book-info {
    padding: 20px 0;
}

.book-category {
    color: var(--secondary-color);
    font-weight: bold;
    text-transform: uppercase;
    font-size: 0.9rem;
    margin-bottom: 10px;
}

.book-title {
    font-size: 2.5rem;
    color: var(--primary-color);
    margin-bottom: 10px;
    line-height: 1.2;
}

.book-author {
    font-size: 1.2rem;
    color: #666;
    margin-bottom: 20px;
}

.book-rating {
    margin-bottom: 20px;
}

.stars {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 1.2rem;
}

.rating-text {
    font-weight: bold;
    color: var(--secondary-color);
}

.review-count {
    color: #666;
    font-size: 0.9rem;
}

.book-price {
    margin-bottom: 20px;
}

.price {
    font-size: 2rem;
    font-weight: bold;
    color: var(--primary-color);
}

.book-stock {
    margin-bottom: 20px;
}

.in-stock {
    color: #28a745;
    font-weight: bold;
}

.out-of-stock {
    color: #dc3545;
    font-weight: bold;
}

.book-details-info {
    background: var(--light-bg);
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 30px;
}

.book-details-info p {
    margin-bottom: 10px;
}

.book-actions {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.quantity-selector {
    display: flex;
    align-items: center;
    gap: 10px;
}

.quantity-input {
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 4px;
    width: 60px;
}

.btn-large {
    padding: 15px 30px;
    font-size: 1.1rem;
    font-weight: bold;
}

.btn-primary {
    background: var(--secondary-color);
}

.btn-secondary {
    background: #6c757d;
}

.book-description {
    background: var(--white);
    padding: 40px;
    border-radius: 8px;
    box-shadow: var(--shadow);
    margin-bottom: 50px;
}

.book-description h2 {
    color: var(--primary-color);
    margin-bottom: 20px;
}

.description-content {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #444;
}

.reviews-section {
    background: var(--white);
    padding: 40px;
    border-radius: 8px;
    box-shadow: var(--shadow);
    margin-bottom: 50px;
}

.reviews-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.reviews-header h2 {
    color: var(--primary-color);
    margin: 0;
}

.no-reviews {
    text-align: center;
    padding: 40px;
    color: #666;
}

.reviews-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.review-card {
    border: 1px solid #eee;
    border-radius: 8px;
    padding: 20px;
    background: var(--light-bg);
}

.review-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 15px;
}

.reviewer-info {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.review-rating {
    color: var(--secondary-color);
}

.review-date {
    color: #666;
    font-size: 0.9rem;
}

.review-content h4 {
    color: var(--primary-color);
    margin-bottom: 10px;
}

.related-books {
    background: var(--white);
    padding: 40px;
    border-radius: 8px;
    box-shadow: var(--shadow);
}

.related-books h2 {
    color: var(--primary-color);
    margin-bottom: 30px;
    text-align: center;
}

.related-books-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.related-book-card {
    text-align: center;
    padding: 20px;
    border-radius: 8px;
    transition: transform 0.3s ease;
}

.related-book-card:hover {
    transform: translateY(-5px);
}

.related-book-card img {
    width: 100%;
    max-width: 150px;
    height: 200px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 15px;
}

.related-book-card h4 {
    color: var(--primary-color);
    margin-bottom: 5px;
    font-size: 1rem;
}

.related-book-card p {
    color: #666;
    margin-bottom: 10px;
    font-size: 0.9rem;
}

.related-book-card .price {
    color: var(--secondary-color);
    font-weight: bold;
    font-size: 1.1rem;
}

/* Responsive Design */
@media (max-width: 768px) {
    .book-details-container {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .book-title {
        font-size: 2rem;
    }
    
    .reviews-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
    
    .related-books-grid {
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    }
}
</style>

<script>
function addToCartWithQuantity(bookId) {
    const quantity = document.getElementById('quantity').value;
    
    fetch('cart-handler.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=add&book_id=${bookId}&quantity=${quantity}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Book added to cart successfully!');
            updateCartCount();
        } else {
            alert(data.message || 'Failed to add book to cart');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred');
    });
}

function addToWishlist(bookId) {
    // Placeholder for wishlist functionality
    alert('Wishlist functionality coming soon!');
}

// Update cart count in header
function updateCartCount() {
    fetch('cart-handler.php?action=count')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const cartCount = document.querySelector('.cart-count');
                if (cartCount) {
                    cartCount.textContent = data.count;
                }
            }
        })
        .catch(error => console.error('Error updating cart count:', error));
}
</script>

<?php require_once 'includes/footer.php'; ?>
