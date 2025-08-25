<?php
// Get current page to determine active navigation item
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!-- Admin Navigation -->
<div class="admin-nav">
    <a href="dashboard.php" class="admin-nav-link <?php echo $currentPage === 'dashboard.php' ? 'active' : ''; ?>">📊 Dashboard</a>
    <a href="books.php" class="admin-nav-link <?php echo $currentPage === 'books.php' ? 'active' : ''; ?>">📚 Books</a>
    <a href="users.php" class="admin-nav-link <?php echo $currentPage === 'users.php' ? 'active' : ''; ?>">👥 Users</a>
    <a href="reviews.php" class="admin-nav-link <?php echo $currentPage === 'reviews.php' ? 'active' : ''; ?>">⭐ Reviews</a>
    <a href="contacts.php" class="admin-nav-link <?php echo $currentPage === 'contacts.php' ? 'active' : ''; ?>">📧 Messages</a>
    <a href="add-book.php" class="admin-nav-link <?php echo $currentPage === 'add-book.php' ? 'active' : ''; ?>">➕ Add Book</a>
</div>

<style>
/* Admin Navigation Styles */
.admin-nav {
    display: flex;
    gap: 10px;
    margin-bottom: 30px;
    padding: 15px 0;
    border-bottom: 2px solid var(--light-bg);
    flex-wrap: wrap;
}

.admin-nav-link {
    text-decoration: none;
    padding: 10px 20px;
    border-radius: 6px;
    background: var(--white);
    color: var(--primary-color);
    border: 1px solid #e0e0e0;
    transition: all 0.3s ease;
    font-weight: 500;
    font-size: 0.95rem;
}

.admin-nav-link:hover {
    background: var(--primary-color);
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(26, 77, 46, 0.2);
}

.admin-nav-link.active {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
    box-shadow: 0 2px 8px rgba(26, 77, 46, 0.3);
}

/* Admin Content Styles */
.admin-content {
    padding: 20px 0;
}

.admin-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.admin-header h1 {
    color: var(--primary-color);
    margin: 0;
    font-size: 2.2rem;
}

.header-actions .btn {
    text-decoration: none;
}

/* Filters */
.filters, .admin-filters {
    background: var(--white);
    padding: 20px;
    border-radius: 8px;
    box-shadow: var(--shadow);
    margin-bottom: 20px;
}

.filter-form {
    display: flex;
    gap: 15px;
    align-items: center;
    flex-wrap: wrap;
}

.filter-form select,
.filter-form input {
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 0.95rem;
}

.filter-group {
    display: flex;
    gap: 10px;
    align-items: center;
}

/* Table Styles */
.table-container {
    background: var(--white);
    border-radius: 8px;
    overflow: hidden;
    box-shadow: var(--shadow);
}

.admin-table {
    width: 100%;
    border-collapse: collapse;
}

.admin-table th,
.admin-table td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

.admin-table th {
    background: var(--light-bg);
    font-weight: 600;
    color: var(--primary-color);
}

.admin-table tr:hover {
    background: #f8f9ff;
}

.book-image {
    width: 50px;
    height: 60px;
    object-fit: cover;
    border-radius: 4px;
}

.actions {
    white-space: nowrap;
    position: relative;
}

.btn-small {
    padding: 5px 10px;
    font-size: 0.85rem;
    margin-right: 5px;
    text-decoration: none;
}

.no-data {
    text-align: center;
    padding: 40px;
    color: #666;
    font-style: italic;
}

/* Pagination */
.pagination {
    display: flex;
    justify-content: center;
    gap: 5px;
    margin-top: 20px;
}

.pagination a {
    padding: 8px 12px;
    text-decoration: none;
    border: 1px solid #ddd;
    border-radius: 4px;
    color: var(--primary-color);
    background: white;
}

.pagination a:hover,
.pagination a.active {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
}

/* Success/Error Messages */
.success-message {
    background-color: #d4edda;
    color: #155724;
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
    border: 1px solid #c3e6cb;
}

.error-message {
    background-color: #f8d7da;
    color: #721c24;
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
    border: 1px solid #f5c6cb;
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: var(--white);
    padding: 20px;
    border-radius: 8px;
    box-shadow: var(--shadow);
    display: flex;
    align-items: center;
    gap: 15px;
}

.stat-icon {
    font-size: 2rem;
}

.stat-info h3 {
    font-size: 2rem;
    margin: 0;
    color: var(--primary-color);
}

.stat-info p {
    margin: 5px 0 0 0;
    color: #666;
}

/* Role Badges */
.role-badge {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 0.85rem;
    font-weight: 500;
}

.role-user {
    background: #e0f2fe;
    color: #0277bd;
}

.role-admin {
    background: #f3e5f5;
    color: #7b1fa2;
}

/* Stock Badges */
.stock-badge {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 0.85rem;
    font-weight: 500;
}

.stock-badge.in-stock {
    background: #dcfce7;
    color: #166534;
}

.stock-badge.out-of-stock {
    background: #fef2f2;
    color: #dc2626;
}

/* Form Styles */
.admin-form-content {
    padding: 30px;
    background: white;
    border-radius: 8px;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
}

.form-section {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 6px;
}

.form-section h3 {
    color: var(--primary-color);
    margin-bottom: 20px;
    border-bottom: 2px solid var(--light-bg);
    padding-bottom: 10px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 500;
    color: var(--primary-color);
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 0.95rem;
}

.form-group textarea {
    min-height: 80px;
    resize: vertical;
}

.form-actions {
    grid-column: 1 / -1;
    display: flex;
    gap: 15px;
    justify-content: flex-end;
    padding-top: 20px;
    border-top: 1px solid #eee;
}

.current-image {
    max-width: 150px;
    border-radius: 5px;
    border: 1px solid #ddd;
}

/* Responsive Design */
@media (max-width: 768px) {
    .admin-nav {
        flex-direction: column;
        gap: 8px;
    }
    
    .admin-nav-link {
        text-align: center;
        padding: 12px 15px;
    }
    
    .admin-header {
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }
    
    .filter-form {
        flex-direction: column;
        align-items: stretch;
    }
    
    .admin-table {
        font-size: 0.9rem;
    }
    
    .admin-table th,
    .admin-table td {
        padding: 10px 8px;
    }
    
    .form-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
}
</style>
