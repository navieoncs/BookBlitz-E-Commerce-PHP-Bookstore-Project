<?php
// Handle authentication and actions BEFORE any output
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/functions.php';
require_once '../models/Review.php';

requireAdmin();

$review = new Review();

// Handle bulk delete action
if (isset($_POST['bulk_delete']) && isset($_POST['review_ids']) && is_array($_POST['review_ids'])) {
    $deleteCount = 0;
    $errorCount = 0;
    
    foreach ($_POST['review_ids'] as $reviewId) {
        $result = $review->deleteReview($reviewId, null, true);
        if ($result['success']) {
            $deleteCount++;
        } else {
            $errorCount++;
        }
    }
    
    if ($deleteCount > 0 && $errorCount == 0) {
        redirectWithMessage('reviews.php', "Successfully deleted $deleteCount review(s)", 'success');
    } else if ($deleteCount > 0 && $errorCount > 0) {
        redirectWithMessage('reviews.php', "Deleted $deleteCount review(s), failed to delete $errorCount review(s)", 'warning');
    } else {
        redirectWithMessage('reviews.php', "Failed to delete any reviews", 'error');
    }
}

// Handle delete action
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $result = $review->deleteReview($_GET['id'], null, true); // isAdmin = true
    redirectWithMessage('reviews.php', $result['message'], $result['success'] ? 'success' : 'error');
}

// Now include header for page display
$pageTitle = 'Manage Reviews - Admin';
require_once '../includes/header.php';

// Get filter parameters
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$itemsPerPage = 15;

// Get reviews
$reviews = $review->getAllReviews($itemsPerPage, ($page - 1) * $itemsPerPage);
$totalReviews = $review->getReviewCount();

// Pagination
$pagination = paginate($page, $totalReviews, $itemsPerPage, 'reviews.php?' . http_build_query(['search' => $search]));
?>

<section class="admin-content">
    <div class="container">
        <?php include 'includes/admin-nav.php'; ?>
        
        <div class="admin-header">
            <h1>Manage Reviews</h1>
            <div class="header-actions">
                <a href="dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
            </div>
        </div>

        <!-- Search -->
        <div class="filters">
            <form method="GET" action="reviews.php" class="filter-form">
                <div class="filter-group">
                    <input type="text" name="search" placeholder="Search reviews..." 
                           value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <button type="submit" class="btn">Search</button>
                <a href="reviews.php" class="btn btn-secondary">Clear</a>
            </form>
        </div>        <!-- Reviews Table -->
        <form method="POST" action="reviews.php" id="reviewsForm">
            <div class="bulk-actions">
                <button type="button" id="selectAll" class="btn btn-secondary btn-small">Select All</button>
                <button type="button" id="selectNone" class="btn btn-secondary btn-small">Select None</button>
                <button type="submit" name="bulk_delete" class="btn btn-danger btn-small" 
                        onclick="return confirmBulkDelete()" disabled id="bulkDeleteBtn">
                    🗑️ Delete Selected
                </button>
                <span id="selectedCount" class="selected-count">0 selected</span>
            </div>
            
            <div class="table-container">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="masterCheckbox"></th>
                            <th>Title</th>
                            <th>Reviewer</th>
                            <th>Book</th>
                            <th>Rating</th>
                            <th>Content</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($reviews)): ?>
                            <tr>
                                <td colspan="8" class="no-data">No reviews found</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($reviews as $reviewItem): ?>
                                <tr>
                                    <td>
                                        <input type="checkbox" name="review_ids[]" value="<?php echo $reviewItem['id']; ?>" class="review-checkbox">
                                    </td>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($reviewItem['title']); ?></strong>
                                </td>
                                <td>
                                    <div class="reviewer-info">
                                        <strong><?php echo htmlspecialchars($reviewItem['full_name']); ?></strong>
                                        <div class="username">@<?php echo htmlspecialchars($reviewItem['username']); ?></div>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($reviewItem['book_title']): ?>
                                        <?php echo htmlspecialchars($reviewItem['book_title']); ?>
                                    <?php else: ?>
                                        <em>General Review</em>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="rating-display">
                                        <?php echo generateStars($reviewItem['rating']); ?>
                                        <span class="rating-number">(<?php echo $reviewItem['rating']; ?>)</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="review-content">
                                        <?php echo truncateText($reviewItem['content'], 100); ?>
                                    </div>
                                </td>                                <td><?php echo formatDate($reviewItem['created_at']); ?></td>                                <td class="actions">
                                    <a href="../edit-review.php?id=<?php echo $reviewItem['id']; ?>" 
                                       class="btn btn-small btn-edit" title="Edit Review">✏️ Edit</a>
                                    <a href="reviews.php?action=delete&id=<?php echo $reviewItem['id']; ?>" 
                                       class="btn btn-small btn-delete"
                                       title="Delete Review"
                                       onclick="return confirm('⚠️ Are you sure you want to permanently delete this review by <?php echo htmlspecialchars($reviewItem['full_name']); ?>?\n\nTitle: <?php echo htmlspecialchars($reviewItem['title']); ?>\n\nThis action cannot be undone.')">🗑️ Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        </form>

        <!-- Pagination -->
        <?php if ($pagination['total_pages'] > 1): ?>
            <div class="pagination">
                <?php if ($pagination['has_previous']): ?>
                    <a href="reviews.php?page=<?php echo $pagination['previous_page']; ?>&search=<?php echo urlencode($search); ?>" 
                       class="pagination-btn">Previous</a>
                <?php endif; ?>

                <?php for ($i = max(1, $pagination['current_page'] - 2); $i <= min($pagination['total_pages'], $pagination['current_page'] + 2); $i++): ?>
                    <?php if ($i == $pagination['current_page']): ?>
                        <span class="pagination-current"><?php echo $i; ?></span>
                    <?php else: ?>
                        <a href="reviews.php?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>" 
                           class="pagination-btn"><?php echo $i; ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($pagination['has_next']): ?>
                    <a href="reviews.php?page=<?php echo $pagination['next_page']; ?>&search=<?php echo urlencode($search); ?>" 
                       class="pagination-btn">Next</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
.admin-reviews {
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
    margin-bottom: 30px;
}

.filter-form {
    display: flex;
    gap: 15px;
    align-items: center;
}

.filter-group {
    flex: 1;
}

.filter-group input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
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

.reviewer-info .username {
    font-size: 0.8rem;
    color: #666;
}

.rating-display {
    display: flex;
    align-items: center;
    gap: 5px;
}

.rating-number {
    font-size: 0.9rem;
    color: #666;
}

.review-content {
    max-width: 200px;
    line-height: 1.4;
}

.actions {
    display: flex;
    gap: 8px;
    justify-content: flex-start;
    align-items: center;
    min-width: 140px;
}

.btn-small {
    padding: 6px 12px;
    font-size: 0.9rem;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.btn-edit {
    background-color: #007bff;
    border-color: #007bff;
    color: white;
}

.btn-edit:hover {
    background-color: #0056b3;
    border-color: #0056b3;
}

.btn-delete {
    background-color: #dc3545;
    border-color: #dc3545;
    color: white;
}

.btn-delete:hover {
    background-color: #c82333;
    border-color: #bd2130;
    transform: scale(1.05);
}

.text-center {
    text-align: center;
}

.pagination {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-top: 30px;
}

.pagination-btn {
    padding: 8px 16px;
    background: var(--white);
    border: 1px solid #ddd;
    border-radius: 5px;
    color: var(--primary-color);
    transition: all 0.3s ease;
}

.pagination-btn:hover {
    background: var(--primary-color);
    color: var(--white);
}

.pagination-current {
    padding: 8px 16px;
    background: var(--primary-color);
    color: var(--white);
    border-radius: 5px;
}

.bulk-actions {
    background: var(--white);
    padding: 15px;
    border-radius: 8px;
    box-shadow: var(--shadow);
    margin-bottom: 20px;
    display: flex;
    gap: 10px;
    align-items: center;
}

.selected-count {
    color: #666;
    font-size: 0.9rem;
    margin-left: auto;
}

.review-checkbox, #masterCheckbox {
    transform: scale(1.2);
    margin: 0;
}

@media (max-width: 768px) {
    .admin-table-wrapper {
        overflow-x: scroll;
    }
    
    .admin-table {
        min-width: 900px;
    }
    
    .filter-form {
        flex-direction: column;
        gap: 10px;
    }
    
    .filter-group {
        width: 100%;
    }
    
    .bulk-actions {
        flex-wrap: wrap;
        gap: 8px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const masterCheckbox = document.getElementById('masterCheckbox');
    const reviewCheckboxes = document.querySelectorAll('.review-checkbox');
    const selectAllBtn = document.getElementById('selectAll');
    const selectNoneBtn = document.getElementById('selectNone');
    const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
    const selectedCount = document.getElementById('selectedCount');
    
    function updateUI() {
        const checkedBoxes = document.querySelectorAll('.review-checkbox:checked');
        const count = checkedBoxes.length;
        
        selectedCount.textContent = count + ' selected';
        bulkDeleteBtn.disabled = count === 0;
        
        if (count === 0) {
            masterCheckbox.indeterminate = false;
            masterCheckbox.checked = false;
        } else if (count === reviewCheckboxes.length) {
            masterCheckbox.indeterminate = false;
            masterCheckbox.checked = true;
        } else {
            masterCheckbox.indeterminate = true;
        }
    }
    
    masterCheckbox.addEventListener('change', function() {
        reviewCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateUI();
    });
    
    reviewCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateUI);
    });
    
    selectAllBtn.addEventListener('click', function() {
        reviewCheckboxes.forEach(checkbox => {
            checkbox.checked = true;
        });
        updateUI();
    });
    
    selectNoneBtn.addEventListener('click', function() {
        reviewCheckboxes.forEach(checkbox => {
            checkbox.checked = false;
        });
        updateUI();
    });
    
    // Initial update
    updateUI();
});

function confirmBulkDelete() {
    const checkedBoxes = document.querySelectorAll('.review-checkbox:checked');
    const count = checkedBoxes.length;
    
    if (count === 0) {
        alert('Please select at least one review to delete.');
        return false;
    }
    
    return confirm(`⚠️ Are you sure you want to permanently delete ${count} review(s)?\n\nThis action cannot be undone.`);
}
</script>

<?php require_once '../includes/footer.php'; ?>
