<?php
$pageTitle = 'Home';
require_once 'includes/header.php';

// Initialize variables
$featuredBooks = [];
$recentReviews = [];

try {
    require_once 'models/Book.php';
    require_once 'models/Review.php';

    $book = new Book();
    $review = new Review();

    // Get featured books and recent reviews
    $featuredBooks = $book->getFeaturedBooks(6);
    $recentReviews = $review->getRecentReviews(3);
} catch (Exception $e) {
    error_log("Index page error: " . $e->getMessage());
    // Continue with empty arrays - page will still display
}
?>

<!-- Hero Section -->
<section class="hero" id="home">
    <div class="container">
        <h1>Welcome to BookBlitz</h1>
        <p>Discover your next favorite book from our extensive collection of literature. From bestsellers to hidden gems, we have something for every reader.</p>
        <a href="store.php" class="btn">Shop Now</a>
    </div>
</section>

<!-- Features Section -->
<section class="features">
    <div class="container">
        <h2 class="section-title">Why Choose BookBlitz?</h2>
        <div class="features-container">
            <div class="feature">
                <div class="feature-icon">📚</div>
                <h3>Vast Collection</h3>
                <p>Thousands of books across all genres, from classic literature to contemporary bestsellers.</p>
            </div>
            <div class="feature">
                <div class="feature-icon">🚚</div>
                <h3>Fast Delivery</h3>
                <p>Quick and reliable shipping to get your books to you as soon as possible.</p>
            </div>
            <div class="feature">
                <div class="feature-icon">💰</div>
                <h3>Best Prices</h3>
                <p>Competitive pricing with regular discounts and special offers for our customers.</p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="products" id="books">
    <div class="container">
        <h2 class="section-title">Featured Books</h2>
        <?php if (empty($featuredBooks)): ?>
            <p style="text-align: center; color: #666;">No featured books available at the moment.</p>
        <?php else: ?>
            <div class="products-container">
                <?php foreach ($featuredBooks as $bookItem): ?>
                    <div class="product-card">
                        <img src="<?php echo htmlspecialchars($bookItem['image']); ?>" 
                             alt="<?php echo htmlspecialchars($bookItem['title']); ?>" 
                             class="product-img">
                        <div class="product-info">
                            <div class="product-category"><?php echo htmlspecialchars($bookItem['category_name'] ?? 'Uncategorized'); ?></div>
                            <h3 class="product-title"><?php echo htmlspecialchars($bookItem['title']); ?></h3>
                            <p class="product-author">by <?php echo htmlspecialchars($bookItem['author']); ?></p>
                            <div class="product-price"><?php echo formatPrice($bookItem['price']); ?></div>
                            <div class="product-actions">
                                <?php if ($bookItem['stock_quantity'] > 0): ?>
                                    <button onclick="addToCart(<?php echo $bookItem['id']; ?>)" class="btn">Add to Cart</button>
                                <?php else: ?>
                                    <button class="btn" disabled>Out of Stock</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <div style="text-align: center; margin-top: 30px;">
            <a href="store.php" class="btn">View All Books</a>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials">
    <div class="container">
        <h2 class="section-title">What Our Customers Say</h2>
        <?php if (empty($recentReviews)): ?>
            <p style="text-align: center; color: #666;">No reviews available yet.</p>
        <?php else: ?>
            <div class="testimonials-container">
                <?php foreach ($recentReviews as $reviewItem): ?>
                    <div class="testimonial">
                        <div class="quote">
                            <p>"<?php echo htmlspecialchars(truncateText($reviewItem['content'], 150)); ?>"</p>
                        </div>
                        <div class="customer">
                            <div class="customer-avatar">
                                <?php echo strtoupper(substr($reviewItem['full_name'], 0, 1)); ?>
                            </div>
                            <div class="customer-info">
                                <h4><?php echo htmlspecialchars($reviewItem['full_name']); ?></h4>
                                <div class="rating"><?php echo generateStars($reviewItem['rating']); ?></div>
                                <?php if ($reviewItem['book_title']): ?>
                                    <p class="book-reviewed">Reviewed: <?php echo htmlspecialchars($reviewItem['book_title']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <div style="text-align: center; margin-top: 30px;">
            <a href="reviews.php" class="btn">Read All Reviews</a>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="newsletter">
    <div class="container">
        <h2>Stay Updated</h2>
        <p>Subscribe to our newsletter for the latest book releases, exclusive offers, and reading recommendations.</p>
        <form id="newsletter-form">
            <input type="email" placeholder="Enter your email address" required>
            <button type="submit" class="btn">Subscribe</button>
        </form>
    </div>
</section>

<script>
function addToCart(bookId) {
    <?php if ($isLoggedIn): ?>
        fetch('cart-handler.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=add&book_id=' + bookId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Book added to cart!');
                updateCartCount();
            } else {
                alert(data.message || 'Failed to add book to cart');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred');
        });
    <?php else: ?>
        alert('Please log in to add items to cart');
        window.location.href = 'login.php';
    <?php endif; ?>
}

function updateCartCount() {
    <?php if ($isLoggedIn): ?>
        fetch('cart-handler.php?action=count')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.querySelector('.cart-count').textContent = data.count;
                }
            });
    <?php endif; ?>
}

// Newsletter form submission
document.getElementById('newsletter-form').addEventListener('submit', function(e) {
    e.preventDefault();
    alert('Thank you for subscribing! Newsletter functionality would be implemented here.');
    this.reset();
});

// Update cart count on page load
document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
});
</script>

<style>
/* Hero Section */
.hero {
    background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url(homebg.jpg);
    background-size: cover;
    background-position: center;
    color: var(--white);
    text-align: center;
    padding: 100px 0;
}

.hero h1 {
    font-size: 3rem;
    margin-bottom: 20px;
}

.hero p {
    font-size: 1.2rem;
    max-width: 700px;
    margin: 0 auto 30px;
}

/* Features Section */
.features {
    padding: 60px 0;
    background-color: var(--light-bg);
}

.section-title {
    text-align: center;
    font-size: 2rem;
    margin-bottom: 40px;
    color: var(--primary-color);
}

.features-container {
    display: flex;
    justify-content: space-between;
    gap: 30px;
}

.feature {
    background-color: var(--white);
    border-radius: 8px;
    box-shadow: var(--shadow);
    padding: 30px;
    text-align: center;
    flex: 1;
}

.feature-icon {
    font-size: 2.5rem;
    margin-bottom: 20px;
    color: var(--secondary-color);
}

.feature h3 {
    margin-bottom: 15px;
    color: var(--primary-color);
}

/* Products Section */
.products {
    padding: 60px 0;
}

.products-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 30px;
}

.product-card {
    background-color: var(--white);
    border-radius: 8px;
    box-shadow: var(--shadow);
    overflow: hidden;
    transition: transform 0.3s ease;
}

.product-card:hover {
    transform: translateY(-10px);
}

.product-img {
    height: 400px;
    width: 100%;
    object-fit: cover;
    object-position: center;
    border-radius: 8px 8px 0 0;
}

.product-info {
    padding: 20px;
}

.product-category {
    color: #777;
    font-size: 0.9rem;
    margin-bottom: 5px;
}

.product-title {
    font-size: 1.2rem;
    margin-bottom: 5px;
    color: var(--primary-color);
    line-height: 1.3;
}

.product-author {
    color: #666;
    font-size: 0.9rem;
    margin-bottom: 10px;
    font-style: italic;
}

.product-price {
    color: var(--secondary-color);
    font-weight: bold;
    font-size: 1.2rem;
    margin-bottom: 15px;
}

.product-actions {
    display: flex;
    justify-content: center;
}

.product-actions .btn {
    width: 100%;
    text-align: center;
}

/* Testimonials Section */
.testimonials {
    padding: 60px 0;
    background-color: var(--light-bg);
}

.testimonials-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
}

.testimonial {
    background-color: var(--white);
    border-radius: 8px;
    box-shadow: var(--shadow);
    padding: 30px;
}

.quote {
    margin-bottom: 20px;
}

.quote p {
    font-style: italic;
    font-size: 1.1rem;
    line-height: 1.6;
}

.customer {
    display: flex;
    align-items: center;
    gap: 15px;
}

.customer-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background-color: var(--secondary-color);
    color: var(--white);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    flex-shrink: 0;
}

.customer-info h4 {
    margin-bottom: 5px;
    color: var(--primary-color);
}

.customer-info .rating {
    color: var(--secondary-color);
    margin-bottom: 5px;
}

.book-reviewed {
    font-size: 0.9rem;
    color: #666;
}

/* Newsletter Section */
.newsletter {
    padding: 60px 0;
    background-color: var(--primary-color);
    color: var(--white);
    text-align: center;
}

.newsletter h2 {
    font-size: 2rem;
    margin-bottom: 15px;
}

.newsletter p {
    font-size: 1.1rem;
    margin-bottom: 30px;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

form {
    display: flex;
    justify-content: center;
    gap: 15px;
    max-width: 500px;
    margin: 0 auto;
}

input[type="email"] {
    flex: 1;
    padding: 12px;
    border: none;
    border-radius: 5px;
    font-size: 1rem;
}

form .btn {
    background-color: var(--secondary-color);
    border: none;
    padding: 12px 25px;
}

form .btn:hover {
    background-color: #e88c13;
}

/* Responsive Design */
@media (max-width: 992px) {
    .features-container {
        flex-direction: column;
    }
}

@media (max-width: 768px) {
    .hero h1 {
        font-size: 2.5rem;
    }

    .hero p {
        font-size: 1rem;
    }

    .features-container {
        gap: 20px;
    }

    .products-container {
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 20px;
    }

    .testimonials-container {
        grid-template-columns: 1fr;
    }

    form {
        flex-direction: column;
        gap: 10px;
    }

    input[type="email"] {
        width: 100%;
    }

    form .btn {
        width: 100%;
    }
}

@media (max-width: 480px) {
    .hero {
        padding: 60px 0;
    }

    .hero h1 {
        font-size: 2rem;
    }

    .section-title {
        font-size: 1.8rem;
    }

    .feature {
        padding: 20px;
    }

    .product-info {
        padding: 15px;
    }

    .testimonial {
        padding: 20px;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>
