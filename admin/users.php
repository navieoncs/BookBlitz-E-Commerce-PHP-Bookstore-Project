<?php
// Handle authentication and actions BEFORE any output
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/functions.php';
require_once '../models/User.php';

requireAdmin();

$user = new User();

// Handle delete action
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $userId = intval($_GET['id']);
    
    // Prevent admin from deleting themselves
    if ($userId == $currentUser['id']) {
        redirectWithMessage('users.php', 'You cannot delete your own account', 'error');
    }
    
    $result = $user->deleteUser($userId);
    redirectWithMessage('users.php', $result['message'], $result['success'] ? 'success' : 'error');
}

// Get filter parameters
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$role = isset($_GET['role']) ? sanitizeInput($_GET['role']) : '';
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$itemsPerPage = 15;

// Get users
$users = $user->getAllUsers($itemsPerPage, ($page - 1) * $itemsPerPage);
$totalUsers = $user->getUserCount();

// Filter users if search is provided
if (!empty($search)) {
    $users = $user->searchUsers($search, $itemsPerPage);
    $totalUsers = count($users);
}

// Pagination
$pagination = paginate($page, $totalUsers, $itemsPerPage, 'users.php?' . http_build_query(['search' => $search, 'role' => $role]));

// Now include header for page display
$pageTitle = 'Manage Users - Admin';
require_once '../includes/header.php';
?>

<section class="admin-content">
    <div class="container">
        <?php include 'includes/admin-nav.php'; ?>
        
        <div class="admin-header">
            <h1>Manage Users</h1>
            <div class="header-actions">
                <a href="dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
            </div>
        </div>        <!-- Search and Filters -->
        <div class="filters">
            <form method="GET" action="users.php" class="filter-form">
                <div class="filter-group">
                    <input type="text" name="search" placeholder="Search users by name, username, or email..." 
                           value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="filter-group">
                    <select name="role">
                        <option value="">All Roles</option>
                        <option value="user" <?php echo $role === 'user' ? 'selected' : ''; ?>>Users</option>
                        <option value="admin" <?php echo $role === 'admin' ? 'selected' : ''; ?>>Admins</option>
                    </select>
                </div>
                <button type="submit" class="btn">Filter</button>
                <a href="users.php" class="btn btn-secondary">Clear</a>
            </form>
        </div>

        <!-- Users Table -->
        <div class="table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="5" class="text-center">No users found</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $userItem): ?>
                            <tr>
                                <td>
                                    <div class="user-info">
                                        <div class="user-avatar">
                                            <?php echo strtoupper(substr($userItem['full_name'], 0, 1)); ?>
                                        </div>
                                        <div class="user-details">
                                            <strong><?php echo htmlspecialchars($userItem['full_name']); ?></strong>
                                            <div class="username">@<?php echo htmlspecialchars($userItem['username']); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($userItem['email']); ?></td>
                                <td>
                                    <span class="role-badge role-<?php echo $userItem['role']; ?>">
                                        <?php echo ucfirst($userItem['role']); ?>
                                    </span>
                                </td>
                                <td><?php echo formatDate($userItem['created_at']); ?></td>                                <td class="actions">
                                    <?php if ($userItem['id'] != $currentUser['id']): ?>
                                        <a href="users.php?action=delete&id=<?php echo $userItem['id']; ?>" 
                                           class="btn btn-small"
                                           style="background: #dc3545; color: white;"
                                           onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">Delete</a>
                                    <?php else: ?>
                                        <span class="text-muted">Current User</span>
                                    <?php endif; ?>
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
                    <a href="users.php?page=<?php echo $pagination['previous_page']; ?>&search=<?php echo urlencode($search); ?>&role=<?php echo urlencode($role); ?>" 
                       class="pagination-btn">Previous</a>
                <?php endif; ?>

                <?php for ($i = max(1, $pagination['current_page'] - 2); $i <= min($pagination['total_pages'], $pagination['current_page'] + 2); $i++): ?>
                    <?php if ($i == $pagination['current_page']): ?>
                        <span class="pagination-current"><?php echo $i; ?></span>
                    <?php else: ?>
                        <a href="users.php?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&role=<?php echo urlencode($role); ?>" 
                           class="pagination-btn"><?php echo $i; ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($pagination['has_next']): ?>
                    <a href="users.php?page=<?php echo $pagination['next_page']; ?>&search=<?php echo urlencode($search); ?>&role=<?php echo urlencode($role); ?>" 
                       class="pagination-btn">Next</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
.admin-users {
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

.filter-group input,
.filter-group select {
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

.user-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.user-avatar {
    width: 40px;
    height: 40px;
    background: var(--primary-color);
    color: var(--white);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}

.user-details .username {
    font-size: 0.8rem;
    color: #666;
}

.role-badge {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 0.8rem;
    font-weight: bold;
}

.role-admin {
    background-color: #28a745;
    color: white;
}

.role-user {
    background-color: #007bff;
    color: white;
}

.action-buttons {
    display: flex;
    gap: 10px;
}

.btn-small {
    padding: 6px 12px;
    font-size: 0.9rem;
}

.btn-danger {
    background-color: #dc3545;
    border-color: #dc3545;
}

.btn-danger:hover {
    background-color: #c82333;
    border-color: #bd2130;
}

.text-center {
    text-align: center;
}

.text-muted {
    color: #666;
    font-style: italic;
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

@media (max-width: 768px) {
    .admin-table-wrapper {
        overflow-x: scroll;
    }
    
    .admin-table {
        min-width: 600px;
    }
    
    .filter-form {
        flex-direction: column;
        gap: 10px;
    }
    
    .filter-group {
        width: 100%;
    }
}
</style>

<?php require_once '../includes/footer.php'; ?>
