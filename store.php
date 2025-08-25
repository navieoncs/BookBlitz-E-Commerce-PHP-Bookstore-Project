<?php
$pageTitle = 'Store';
require_once 'includes/header.php';
require_once 'models/Book.php';

$book = new Book();

// Get filter parameters
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$category = isset($_GET['category']) ? sanitizeInput($_GET['category']) : '';
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$itemsPerPage = 12;

// Get books and categories
$books = $book->getAllBooks($search, $category, $itemsPerPage, ($page - 1) * $itemsPerPage);
$categories = $book->getCategories();
$totalBooks = $book->getBookCount($search, $category);

// Pagination
$pagination = paginate($page, $totalBooks, $itemsPerPage, 'store.php?' . http_build_query(['search' => $search, 'category' => $category]));
?>

<section class="store">
    <div class="container">
        <div class="store-header">
            <h1>Our Book Collection</h1>
            <div class="search-bar">
                <form method="GET" action="store.php">
                    <input type="hidden" name="category" value="<?php echo htmlspecialchars($category); ?>">
                    <input type="text" name="search" placeholder="Search for books..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn">Search</button>
                </form>
            </div>
        </div>

        <!-- Filters -->
        <div class="filters">
            <h2>Filter by Category</h2>
            <div class="filter-buttons">
                <a href="store.php?search=<?php echo urlencode($search); ?>" 
                   class="btn <?php echo empty($category) ? 'active' : ''; ?>">All</a>
                <?php foreach ($categories as $cat): ?>
                    <a href="store.php?search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($cat['name']); ?>" 
                       class="btn <?php echo $category === $cat['name'] ? 'active' : ''; ?>">
                        <?php echo htmlspecialchars($cat['name']); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if (empty($books)): ?>
            <div class="no-results">
                <h3>No books found</h3>
                <p>Try adjusting your search criteria or browse our categories.</p>
            </div>
        <?php else: ?>
            <!-- Results count -->
            <div class="results-info">
                <p>Showing <?php echo count($books); ?> of <?php echo $totalBooks; ?> books</p>
            </div>

            <!-- Books grid -->
            <div class="products-container">
                <?php foreach ($books as $bookItem): ?>
                    <div class="product-card">
                        <img src="<?php echo htmlspecialchars($bookItem['image']); ?>" 
                             alt="<?php echo htmlspecialchars($bookItem['title']); ?>" 
                             class="product-img">
                        <div class="product-info">
                            <div class="product-category"><?php echo htmlspecialchars($bookItem['category_name'] ?? 'Uncategorized'); ?></div>
                            <h3 class="product-title"><?php echo htmlspecialchars($bookItem['title']); ?></h3>
                            <p class="product-author">by <?php echo htmlspecialchars($bookItem['author']); ?></p>
                            <div class="product-price"><?php echo formatPrice($bookItem['price']); ?></div>
                            <div class="product-stock">
                                <?php if ($bookItem['stock_quantity'] > 0): ?>
                                    <span class="in-stock">In Stock (<?php echo $bookItem['stock_quantity']; ?>)</span>
                                <?php else: ?>
                                    <span class="out-of-stock">Out of Stock</span>
                                <?php endif; ?>
                            </div>                            <div class="product-actions">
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

            <!-- Pagination -->
            <?php if ($pagination['total_pages'] > 1): ?>
                <div class="pagination">
                    <?php if ($pagination['has_previous']): ?>
                        <a href="<?php echo $pagination['links'][0]['url']; ?>" class="btn">Previous</a>
                    <?php endif; ?>
                    
                    <?php foreach ($pagination['links'] as $link): ?>
                        <a href="<?php echo $link['url']; ?>" 
                           class="btn <?php echo $link['is_current'] ? 'active' : ''; ?>">
                            <?php echo $link['page']; ?>
                        </a>
                    <?php endforeach; ?>
                    
                    <?php if ($pagination['has_next']): ?>
                        <a href="<?php echo end($pagination['links'])['url']; ?>" class="btn">Next</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<script>
        // Add to cart functionality
        async function addToCart(bookId, quantity = 1) {
            <?php if (!$isLoggedIn): ?>
                alert('Please log in to add items to your cart');
                window.location.href = 'login.php';
                return;
            <?php endif; ?>
            
            try {
                const response = await fetch('cart-handler.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `action=add&book_id=${bookId}&quantity=${quantity}`
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('Book added to cart successfully!');
                    updateCartCount();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                alert('Error adding to cart. Please try again.');
                console.error('Error:', error);
            }
        }
        
        // Update cart count
        async function updateCartCount() {
            <?php if ($isLoggedIn): ?>
            try {
                const response = await fetch('cart-handler.php?action=count');
                const result = await response.json();
                
                if (result.success) {
                    const cartCountElements = document.querySelectorAll('.cart-count');
                    cartCountElements.forEach(element => {
                        element.textContent = result.count;
                    });
                }
            } catch (error) {
                console.error('Error updating cart count:', error);
            }
            <?php endif; ?>
        }
        
        // Update cart count on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateCartCount();
        });
    </script>

<style>
/* Store-specific styles */
.store {
    padding: 60px 0;
}

.store-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 40px;
}

.store-header h1 {
    font-size: 2.5rem;
    color: var(--primary-color);
}

.search-bar {
    display: flex;
    align-items: center;
    gap: 10px;
}

.search-bar form {
    display: flex;
    gap: 10px;
}

.search-bar input {
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
    width: 250px;
}

.filters {
    margin-bottom: 40px;
}

.filters h2 {
    font-size: 1.5rem;
    color: var(--primary-color);
    margin-bottom: 20px;
}

.filter-buttons {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.filter-buttons .btn {
    background-color: var(--light-bg);
    color: var(--text-color);
    border: 1px solid #ddd;
    text-decoration: none;
}

.filter-buttons .btn.active {
    background-color: var(--secondary-color);
    color: var(--white);
}

.results-info {
    margin-bottom: 20px;
    color: #666;
}

.products-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 30px;
    margin-bottom: 40px;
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
    margin-bottom: 10px;
}

.product-stock {
    margin-bottom: 15px;
    font-size: 0.9rem;
}

.in-stock {
    color: #28a745;
    font-weight: bold;
}

.out-of-stock {
    color: #dc3545;
    font-weight: bold;
}

.product-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.product-actions .btn {
    flex: 1;
    min-width: 120px;
    text-align: center;
    font-size: 0.9rem;
    padding: 8px 12px;
}

.btn-view {
    background-color: var(--primary-color);
}

.btn-view:hover {
    background-color: #155d3a;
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

.no-results {
    text-align: center;
    padding: 60px 20px;
    color: #666;
}

.no-results h3 {
    font-size: 1.5rem;
    margin-bottom: 10px;
    color: var(--primary-color);
}

@media (max-width: 768px) {
    .store-header {
        flex-direction: column;
        gap: 20px;
        text-align: center;
    }

    .search-bar input {
        width: 200px;
    }

    .products-container {
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 20px;
    }

    .product-actions {
        flex-direction: column;
    }

    .pagination {
        flex-wrap: wrap;
    }
}

@media (max-width: 480px) {
    .store-header h1 {
        font-size: 2rem;
    }

    .search-bar {
        flex-direction: column;
        width: 100%;
    }

    .search-bar input {
        width: 100%;
    }

    .filter-buttons {
        justify-content: center;
    }

    .products-container {
        grid-template-columns: 1fr;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>
