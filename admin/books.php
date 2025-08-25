<?php
// Handle authentication and actions BEFORE any output
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/functions.php';
require_once '../models/Book.php';

requireAdmin();

$book = new Book();

// Handle delete action
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $result = $book->deleteBook($_GET['id']);
    redirectWithMessage('books.php', $result['message'], $result['success'] ? 'success' : 'error');
}

// Now include header for page display
$pageTitle = 'Manage Books - Admin';
require_once '../includes/header.php';

// Get filter parameters
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$category = isset($_GET['category']) ? sanitizeInput($_GET['category']) : '';
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$itemsPerPage = 15;

// Get books and categories
$books = $book->getAllBooks($search, $category, $itemsPerPage, ($page - 1) * $itemsPerPage);
$categories = $book->getCategories();
$totalBooks = $book->getBookCount($search, $category);

// Pagination
$pagination = paginate($page, $totalBooks, $itemsPerPage, 'books.php?' . http_build_query(['search' => $search, 'category' => $category]));
?>

<section class="admin-content">
    <div class="container">
        <?php include 'includes/admin-nav.php'; ?>
        
        <div class="admin-header">
            <h1>Manage Books</h1>
            <div class="header-actions">
                <a href="add-book.php" class="btn">Add New Book</a>
                <a href="dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
            </div>
        </div>

        <!-- Filters -->
        <div class="filters">
            <form method="GET" action="books.php" class="filter-form">
                <div class="filter-group">
                    <input type="text" name="search" placeholder="Search books..." 
                           value="<?php echo htmlspecialchars($search); ?>">
                </div>
                </div>
                <div class="filter-group">
                    <select name="category">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat['name']); ?>" 
                                    <?php echo $category === $cat['name'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn">Filter</button>
                <a href="books.php" class="btn btn-secondary">Clear</a>
            </form>
        </div>

        <!-- Results Info -->
        <div class="results-info">
            <p>Showing <?php echo count($books); ?> of <?php echo $totalBooks; ?> books</p>
        </div>        <!-- Books Table -->
        <div class="table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($books)): ?>
                        <tr>
                            <td colspan="8" class="no-data">No books found</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($books as $bookItem): ?>
                            <tr>                                <td>
                                    <img src="../<?php echo htmlspecialchars($bookItem['image']); ?>" 
                                         alt="<?php echo htmlspecialchars($bookItem['title']); ?>" 
                                         class="book-image">
                                </td>
                                <td>
                                    <div class="book-title">
                                        <?php echo htmlspecialchars($bookItem['title']); ?>
                                    </div>
                                    <?php if ($bookItem['isbn']): ?>
                                        <div class="book-isbn">ISBN: <?php echo htmlspecialchars($bookItem['isbn']); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($bookItem['author']); ?></td>
                                <td><?php echo htmlspecialchars($bookItem['category_name'] ?? 'Uncategorized'); ?></td>
                                <td><?php echo formatPrice($bookItem['price']); ?></td>
                                <td>
                                    <span class="stock-badge <?php echo $bookItem['stock_quantity'] > 0 ? 'in-stock' : 'out-of-stock'; ?>">
                                        <?php echo $bookItem['stock_quantity']; ?>
                                    </span>
                                </td>
                                <td><?php echo formatDate($bookItem['created_at']); ?></td>                                <td class="actions">
                                    <a href="edit-book.php?id=<?php echo $bookItem['id']; ?>" 
                                       class="btn btn-small">Edit</a>
                                    <a href="books.php?action=delete&id=<?php echo $bookItem['id']; ?>" 
                                       class="btn btn-small"
                                       style="background: #dc3545; color: white;"
                                       onclick="return confirm('Are you sure you want to delete this book?')">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($pagination['total_pages'] > 1): ?>
            <div class="pagination">
                <?php if ($pagination['has_previous']): ?>
                    <a href="books.php?page=<?php echo $pagination['previous_page']; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>" 
                       class="btn">Previous</a>
                <?php endif; ?>
                
                <?php foreach ($pagination['links'] as $link): ?>
                    <a href="<?php echo $link['url']; ?>" 
                       class="btn <?php echo $link['is_current'] ? 'active' : ''; ?>">
                        <?php echo $link['page']; ?>
                    </a>
                <?php endforeach; ?>
                
                <?php if ($pagination['has_next']): ?>
                    <a href="books.php?page=<?php echo $pagination['next_page']; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>" 
                       class="btn">Next</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
.admin-books {
    padding: 40px 0;
    min-height: 80vh;
}

.admin-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.admin-header h1 {
    font-size: 2.5rem;
    color: var(--primary-color);
}

.admin-filters {
    background: var(--white);
    padding: 20px;
    border-radius: 8px;
    box-shadow: var(--shadow);
    margin-bottom: 20px;
}

.filter-form {
    display: flex;
    gap: 15px;
    align-items: end;
    flex-wrap: wrap;
}

.filter-group {
    display: flex;
    flex-direction: column;
    gap: 5px;
    min-width: 200px;
}

.filter-group input,
.filter-group select {
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 0.9rem;
}

.btn-secondary {
    background-color: #6c757d;
}

.btn-secondary:hover {
    background-color: #545b62;
}

.results-info {
    margin-bottom: 20px;
    color: #666;
}

.admin-table-wrapper {
    background: var(--white);
    border-radius: 8px;
    box-shadow: var(--shadow);
    overflow-x: auto;
    margin-bottom: 30px;
}

.admin-table {
    width: 100%;
    border-collapse: collapse;
}

.admin-table th,
.admin-table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

.admin-table th {
    background-color: var(--light-bg);
    font-weight: bold;
    color: var(--primary-color);
}

.admin-table tr:hover {
    background-color: #f8f9fa;
}

.book-thumbnail {
    width: 50px;
    height: 75px;
    object-fit: cover;
    border-radius: 4px;
}

.book-title {
    font-weight: bold;
    color: var(--primary-color);
    margin-bottom: 2px;
}

.book-isbn {
    font-size: 0.8rem;
    color: #666;
}

.stock-badge {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 0.8rem;
    font-weight: bold;
}

.stock-badge.in-stock {
    background-color: #d4edda;
    color: #155724;
}

.stock-badge.out-of-stock {
    background-color: #f8d7da;
    color: #721c24;
}

.action-buttons {
    display: flex;
    gap: 5px;
}

.btn-small {
    padding: 5px 10px;
    font-size: 0.8rem;
}

.no-data {
    text-align: center;
    padding: 40px;
    color: #666;
    font-style: italic;
}

.pagination {
    display: flex;
    justify-content: center;
    gap: 10px;
}

.pagination .btn {
    min-width: 40px;
    text-align: center;
}

@media (max-width: 768px) {
    .admin-header {
        flex-direction: column;
        gap: 20px;
        text-align: center;
    }

    .admin-header h1 {
        font-size: 2rem;
    }

    .filter-form {
        flex-direction: column;
        align-items: stretch;
    }

    .filter-group {
        min-width: auto;
    }

    .admin-table-wrapper {
        font-size: 0.8rem;
    }

    .action-buttons {
        flex-direction: column;
    }
}

@media (max-width: 480px) {
    .admin-books {
        padding: 20px 0;
    }

    .admin-header h1 {
        font-size: 1.8rem;
    }

    .admin-table th,
    .admin-table td {
        padding: 8px 4px;
    }

    .book-thumbnail {
        width: 40px;
        height: 60px;
    }
}
</style>

<?php require_once '../includes/footer.php'; ?>
