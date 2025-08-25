<?php
// Handle authentication and form submission BEFORE any output
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/functions.php';
require_once '../models/Book.php';

requireAdmin();

$book = new Book();
$categories = $book->getCategories();

// Get book ID
$bookId = isset($_GET['id']) ? intval($_GET['id']) : 0;
$bookData = $book->getBookById($bookId);

if (!$bookData) {
    redirectWithMessage('books.php', 'Book not found', 'error');
}

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitizeInput($_POST['title']);
    $author = sanitizeInput($_POST['author']);
    $description = sanitizeInput($_POST['description']);
    $price = floatval($_POST['price']);
    $categoryId = intval($_POST['category_id']);
    $stockQuantity = intval($_POST['stock_quantity']);
    $isbn = sanitizeInput($_POST['isbn']);
    $publishedDate = $_POST['published_date'] ?: null;
    
    // Handle file upload
    $imagePath = $bookData['image']; // Keep existing image by default
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadResult = uploadImage($_FILES['image'], '../uploads/books/');
        if ($uploadResult['success']) {
            // Delete old image
            if ($bookData['image'] && file_exists('../' . $bookData['image'])) {
                unlink('../' . $bookData['image']);
            }
            $imagePath = 'uploads/books/' . $uploadResult['filename'];
        } else {
            $error = $uploadResult['message'];
        }
    }
    
    if (empty($error)) {
        // Validate required fields
        if (empty($title) || empty($author) || $price <= 0 || $categoryId <= 0) {
            $error = 'Please fill in all required fields';
        } else {
            $result = $book->updateBook($bookId, $title, $author, $description, $price, $categoryId, $imagePath, $stockQuantity, $isbn, $publishedDate);
            
            if ($result['success']) {
                logActivity('Book updated', "ID: $bookId, Title: $title");
                redirectWithMessage('books.php', $result['message'], 'success');
            } else {
                $error = $result['message'];
            }
        }
    }
}

// Now include header for page display
$pageTitle = 'Edit Book - Admin';
require_once '../includes/header.php';
?>

<section class="admin-content">
    <div class="container">
        <?php include 'includes/admin-nav.php'; ?>
        
        <div class="admin-header">
            <h1>Edit Book</h1>
            <div class="header-actions">
                <a href="books.php" class="btn btn-secondary">← Back to Books</a>
                <a href="dashboard.php" class="btn btn-secondary">← Dashboard</a>
            </div>
        </div>        <?php if (!empty($error)): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="table-container">
            <form class="admin-form-content" method="POST" action="edit-book.php?id=<?php echo $bookId; ?>" enctype="multipart/form-data">
            <div class="form-grid">
                <div class="form-section">
                    <h3>Basic Information</h3>
                    
                    <div class="form-group">
                        <label for="title">Title *</label>
                        <input type="text" id="title" name="title" required 
                               value="<?php echo htmlspecialchars($bookData['title']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="author">Author *</label>
                        <input type="text" id="author" name="author" required 
                               value="<?php echo htmlspecialchars($bookData['author']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($bookData['description'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="isbn">ISBN</label>
                        <input type="text" id="isbn" name="isbn" 
                               value="<?php echo htmlspecialchars($bookData['isbn'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="published_date">Published Date</label>
                        <input type="date" id="published_date" name="published_date" 
                               value="<?php echo $bookData['published_date'] ? date('Y-m-d', strtotime($bookData['published_date'])) : ''; ?>">
                    </div>
                </div>

                <div class="form-section">
                    <h3>Pricing & Inventory</h3>
                    
                    <div class="form-group">
                        <label for="price">Price (LKR) *</label>
                        <input type="number" id="price" name="price" step="0.01" min="0" required 
                               value="<?php echo $bookData['price']; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="category_id">Category *</label>
                        <select id="category_id" name="category_id" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>" 
                                        <?php echo $bookData['category_id'] == $category['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="stock_quantity">Stock Quantity *</label>
                        <input type="number" id="stock_quantity" name="stock_quantity" min="0" required 
                               value="<?php echo $bookData['stock_quantity']; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="image">Book Cover Image</label>
                        <input type="file" id="image" name="image" accept="image/*">
                        <small>Leave empty to keep current image. Supported formats: JPEG, PNG, GIF. Max size: 5MB</small>
                        <?php if ($bookData['image']): ?>
                            <div class="current-image">
                                <p>Current image:</p>
                                <img src="../<?php echo htmlspecialchars($bookData['image']); ?>" 
                                     alt="Current book cover" class="current-book-image">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Update Book</button>
                <a href="books.php" class="btn btn-secondary">Cancel</a>
            </div>            </form>
        </div>
    </div>
</section>

<style>
.admin-form {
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

.admin-form-content {
    background: var(--white);
    padding: 30px;
    border-radius: 8px;
    box-shadow: var(--shadow);
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    margin-bottom: 30px;
}

.form-section h3 {
    color: var(--primary-color);
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid var(--light-bg);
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
}

.form-group small {
    display: block;
    margin-top: 5px;
    color: #666;
    font-size: 0.9rem;
}

.current-image {
    margin-top: 10px;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    background-color: var(--light-bg);
}

.current-image p {
    margin-bottom: 10px;
    font-weight: bold;
    color: var(--primary-color);
}

.current-book-image {
    max-width: 150px;
    max-height: 200px;
    object-fit: cover;
    border-radius: 4px;
}

.form-actions {
    display: flex;
    gap: 15px;
    justify-content: center;
    padding-top: 20px;
    border-top: 1px solid #eee;
}

.form-actions .btn {
    min-width: 120px;
}

.error-message {
    background-color: #f8d7da;
    color: #721c24;
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
    border: 1px solid #f5c6cb;
}

@media (max-width: 768px) {
    .form-header {
        flex-direction: column;
        gap: 20px;
        text-align: center;
    }

    .form-header h1 {
        font-size: 2rem;
    }

    .form-grid {
        grid-template-columns: 1fr;
        gap: 30px;
    }

    .admin-form-content {
        padding: 20px;
    }

    .form-actions {
        flex-direction: column;
        align-items: center;
    }
}

@media (max-width: 480px) {
    .admin-form {
        padding: 20px 0;
    }

    .form-header h1 {
        font-size: 1.8rem;
    }

    .admin-form-content {
        padding: 15px;
        margin: 0 10px;
    }
}
</style>

<?php require_once '../includes/footer.php'; ?>
