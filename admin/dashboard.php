<?php
// Handle authentication BEFORE any output
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/functions.php';
require_once '../models/Book.php';
require_once '../models/Review.php';
require_once '../models/User.php';
require_once '../config/database.php';

requireAdmin();

// Now include header for page display
$pageTitle = 'Admin Dashboard';
require_once '../includes/header.php';

$book = new Book();
$review = new Review();
$user = new User();
$db = new Database();

// Get statistics
$totalBooks = $book->getBookCount();
$totalReviews = $review->getReviewCount();
$userStats = $user->getUserStats();

// Get recent data
$recentBooks = $book->getAllBooks('', '', 5);
$recentReviews = $review->getRecentReviews(5);
$recentUsers = $user->getRecentUsers(5);
?>

<section class="admin-dashboard">
    <div class="container">
        <?php include 'includes/admin-nav.php'; ?>
        
        <div class="dashboard-header">
            <h1>Admin Dashboard</h1>
            <p>Welcome back, <?php echo htmlspecialchars($currentUser['full_name']); ?>!</p>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">📚</div>
                <div class="stat-info">
                    <h3><?php echo $totalBooks; ?></h3>
                    <p>Total Books</p>
                </div>
                <a href="books.php" class="stat-link">Manage Books</a>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">⭐</div>
                <div class="stat-info">
                    <h3><?php echo $totalReviews; ?></h3>
                    <p>Total Reviews</p>
                </div>
                <a href="reviews.php" class="stat-link">Manage Reviews</a>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <div class="stat-info">
                    <h3><?php echo $userStats['total_users']; ?></h3>
                    <p>Total Users</p>
                </div>
                <a href="users.php" class="stat-link">Manage Users</a>
            </div>              <div class="stat-card">
                <div class="stat-icon">🆕</div>
                <div class="stat-info">
                    <h3><?php echo $userStats['new_users_month']; ?></h3>
                    <p>New Users (30 days)</p>
                </div>
                <a href="users.php" class="stat-link">View Users</a>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <h2>Quick Actions</h2>
            <div class="actions-grid">
                <a href="add-book.php" class="action-card">
                    <div class="action-icon">➕</div>
                    <h3>Add New Book</h3>
                    <p>Add a new book to the store</p>
                </a>
                
                <a href="books.php" class="action-card">
                    <div class="action-icon">📖</div>
                    <h3>Manage Books</h3>
                    <p>Edit, delete, or view all books</p>
                </a>
                
                <a href="reviews.php" class="action-card">
                    <div class="action-icon">💬</div>
                    <h3>Manage Reviews</h3>
                    <p>Moderate customer reviews</p>
                </a>                  <a href="users.php" class="action-card">
                    <div class="action-icon">👤</div>
                    <h3>Manage Users</h3>
                    <p>View and manage user accounts</p>
                </a>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="recent-activity">
            <div class="activity-section">
                <h2>Recent Books</h2>
                <div class="activity-list">
                    <?php if (empty($recentBooks)): ?>
                        <p>No books found</p>
                    <?php else: ?>
                        <?php foreach ($recentBooks as $bookItem): ?>
                            <div class="activity-item">
                                <img src="../<?php echo htmlspecialchars($bookItem['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($bookItem['title']); ?>" 
                                     class="activity-image">
                                <div class="activity-info">
                                    <h4><?php echo htmlspecialchars($bookItem['title']); ?></h4>
                                    <p>by <?php echo htmlspecialchars($bookItem['author']); ?></p>
                                    <span class="activity-meta"><?php echo formatPrice($bookItem['price']); ?></span>
                                </div>
                                <div class="activity-actions">
                                    <a href="edit-book.php?id=<?php echo $bookItem['id']; ?>" class="btn btn-small">Edit</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <a href="books.php" class="view-all-link">View All Books</a>
            </div>

            <div class="activity-section">
                <h2>Recent Reviews</h2>
                <div class="activity-list">
                    <?php if (empty($recentReviews)): ?>
                        <p>No reviews found</p>
                    <?php else: ?>
                        <?php foreach ($recentReviews as $reviewItem): ?>
                            <div class="activity-item">
                                <div class="review-avatar">
                                    <?php echo strtoupper(substr($reviewItem['full_name'], 0, 1)); ?>
                                </div>
                                <div class="activity-info">
                                    <h4><?php echo htmlspecialchars($reviewItem['title']); ?></h4>
                                    <p>by <?php echo htmlspecialchars($reviewItem['full_name']); ?></p>
                                    <span class="activity-meta">
                                        <?php echo generateStars($reviewItem['rating']); ?>
                                        <?php if ($reviewItem['book_title']): ?>
                                            - <?php echo htmlspecialchars($reviewItem['book_title']); ?>
                                        <?php endif; ?>
                                    </span>
                                </div>
                                <div class="activity-actions">
                                    <a href="reviews.php" class="btn btn-small">View</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <a href="reviews.php" class="view-all-link">View All Reviews</a>
            </div>            <div class="activity-section">
                <h2>Recent Users</h2>
                <div class="activity-list">
                    <?php if (empty($recentUsers)): ?>
                        <p>No users found</p>
                    <?php else: ?>
                        <?php foreach ($recentUsers as $userItem): ?>
                            <div class="activity-item">
                                <div class="user-avatar">
                                    <?php echo strtoupper(substr($userItem['full_name'], 0, 1)); ?>
                                </div>
                                <div class="activity-info">
                                    <h4><?php echo htmlspecialchars($userItem['full_name']); ?></h4>
                                    <p>@<?php echo htmlspecialchars($userItem['username']); ?></p>
                                    <span class="activity-meta">
                                        <?php echo ucfirst($userItem['role']); ?> - 
                                        Joined <?php echo formatDate($userItem['created_at']); ?>
                                    </span>
                                </div>
                                <div class="activity-actions">
                                    <a href="users.php" class="btn btn-small">View</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <a href="users.php" class="view-all-link">View All Users</a>
            </div>
        </div>
    </div>
</section>

<style>
.admin-dashboard {
    padding: 40px 0;
    min-height: 80vh;
}

.dashboard-header {
    text-align: center;
    margin-bottom: 40px;
}

.dashboard-header h1 {
    font-size: 2.5rem;
    color: var(--primary-color);
    margin-bottom: 10px;
}

.dashboard-header p {
    color: #666;
    font-size: 1.1rem;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 50px;
}

.stat-card {
    background: var(--white);
    border-radius: 8px;
    box-shadow: var(--shadow);
    padding: 25px;
    text-align: center;
    transition: transform 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
}

.stat-icon {
    font-size: 3rem;
    margin-bottom: 15px;
}

.stat-info h3 {
    font-size: 2.5rem;
    color: var(--primary-color);
    margin-bottom: 5px;
}

.stat-info p {
    color: #666;
    font-size: 1rem;
    margin-bottom: 15px;
}

.stat-link {
    color: var(--secondary-color);
    font-weight: bold;
    text-decoration: none;
    font-size: 0.9rem;
}

.stat-link:hover {
    text-decoration: underline;
}

.quick-actions {
    margin-bottom: 50px;
}

.quick-actions h2 {
    font-size: 1.8rem;
    color: var(--primary-color);
    margin-bottom: 25px;
    text-align: center;
}

.actions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.action-card {
    background: var(--white);
    border-radius: 8px;
    box-shadow: var(--shadow);
    padding: 25px;
    text-align: center;
    text-decoration: none;
    color: inherit;
    transition: transform 0.3s ease;
}

.action-card:hover {
    transform: translateY(-5px);
}

.action-icon {
    font-size: 2.5rem;
    margin-bottom: 15px;
}

.action-card h3 {
    font-size: 1.2rem;
    color: var(--primary-color);
    margin-bottom: 10px;
}

.action-card p {
    color: #666;
    font-size: 0.9rem;
}

.recent-activity {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
}

.activity-section h2 {
    font-size: 1.5rem;
    color: var(--primary-color);
    margin-bottom: 20px;
}

.activity-list {
    background: var(--white);
    border-radius: 8px;
    box-shadow: var(--shadow);
    overflow: hidden;
}

.activity-item {
    display: flex;
    align-items: center;
    padding: 15px;
    border-bottom: 1px solid #eee;
    gap: 15px;
}

.activity-item:last-child {
    border-bottom: none;
}

.activity-image {
    width: 50px;
    height: 75px;
    object-fit: cover;
    border-radius: 4px;
    flex-shrink: 0;
}

.review-avatar,
.user-avatar {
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

.activity-info {
    flex: 1;
    min-width: 0;
}

.activity-info h4 {
    font-size: 1rem;
    color: var(--primary-color);
    margin-bottom: 2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.activity-info p {
    font-size: 0.9rem;
    color: #666;
    margin-bottom: 2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.activity-meta {
    font-size: 0.8rem;
    color: #999;
}

.activity-actions {
    flex-shrink: 0;
}

.btn-small {
    padding: 5px 10px;
    font-size: 0.8rem;
}

.view-all-link {
    display: block;
    text-align: center;
    padding: 15px;
    background: var(--light-bg);
    color: var(--secondary-color);
    font-weight: bold;
    text-decoration: none;
}

.view-all-link:hover {
    background: #e9ecef;
}

@media (max-width: 768px) {
    .dashboard-header h1 {
        font-size: 2rem;
    }

    .stats-grid {
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    }

    .actions-grid {
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    }

    .recent-activity {
        grid-template-columns: 1fr;
    }

    .activity-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }

    .activity-actions {
        align-self: flex-end;
    }
}
</style>

<?php require_once '../includes/footer.php'; ?>
