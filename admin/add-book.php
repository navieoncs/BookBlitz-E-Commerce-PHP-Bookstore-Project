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
    $imagePath = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadResult = uploadImage($_FILES['image'], '../uploads/books/');
        if ($uploadResult['success']) {
            $imagePath = 'uploads/books/' . $uploadResult['filename'];
        } else {
            $error = $uploadResult['message'];
        }
    } else {
        $error = 'Please select an image for the book';
    }
    
    if (empty($error)) {
        // Validate required fields
        if (empty($title) || empty($author) || $price <= 0 || $categoryId <= 0) {
            $error = 'Please fill in all required fields';
        } else {
            $result = $book->createBook($title, $author, $description, $price, $categoryId, $imagePath, $stockQuantity, $isbn, $publishedDate);
            
            if ($result['success']) {
                logActivity('Book added', "Title: $title, Author: $author");
                redirectWithMessage('books.php', $result['message'], 'success');
            } else {
                $error = $result['message'];
            }        }
    }
}

// Now include header for page display
$pageTitle = 'Add Book - Admin';
require_once '../includes/header.php';
?>

<section class="admin-content">
    <div class="container">
        <?php include 'includes/admin-nav.php'; ?>
        
        <div class="admin-header">
            <h1>Add New Book</h1>
            <div class="header-actions">
                <a href="books.php" class="btn btn-secondary">← Back to Books</a>
                <a href="dashboard.php" class="btn btn-secondary">← Dashboard</a>
            </div>
        </div>

        <?php if (!empty($error)): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="table-container">
            <form class="admin-form-content" method="POST" action="add-book.php" enctype="multipart/form-data">
            <div class="form-grid">
                <div class="form-section">
                    <h3>Basic Information</h3>
                    
                    <div class="form-group">
                        <label for="title">Title *</label>
                        <input type="text" id="title" name="title" required 
                               value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="author">Author *</label>
                        <input type="text" id="author" name="author" required 
                               value="<?php echo isset($_POST['author']) ? htmlspecialchars($_POST['author']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="4"><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="isbn">ISBN</label>
                        <input type="text" id="isbn" name="isbn" 
                               value="<?php echo isset($_POST['isbn']) ? htmlspecialchars($_POST['isbn']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="published_date">Published Date</label>
                        <input type="date" id="published_date" name="published_date" 
                               value="<?php echo isset($_POST['published_date']) ? htmlspecialchars($_POST['published_date']) : ''; ?>">
                    </div>
                </div>

                <div class="form-section">
                    <h3>Pricing & Inventory</h3>
                    
                    <div class="form-group">
                        <label for="price">Price (LKR) *</label>
                        <input type="number" id="price" name="price" step="0.01" min="0" required 
                               value="<?php echo isset($_POST['price']) ? htmlspecialchars($_POST['price']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="category_id">Category *</label>
                        <select id="category_id" name="category_id" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>" 
                                        <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="stock_quantity">Stock Quantity *</label>
                        <input type="number" id="stock_quantity" name="stock_quantity" min="0" required 
                               value="<?php echo isset($_POST['stock_quantity']) ? htmlspecialchars($_POST['stock_quantity']) : '0'; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="image">Book Cover Image *</label>
                        <input type="file" id="image" name="image" accept="image/*" required>
                        <small>Supported formats: JPEG, PNG, GIF. Max size: 5MB</small>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Add Book</button>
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
