<?php
$pageTitle = 'User Profile';
require_once 'includes/header.php';

requireLogin();
?>

<section class="profile">
    <div class="container">
        <h1>User Profile</h1>
        
        <div class="profile-info">
            <h2>Account Information</h2>
            <p><strong>Name:</strong> <?php echo htmlspecialchars($currentUser['full_name']); ?></p>
            <p><strong>Username:</strong> <?php echo htmlspecialchars($currentUser['username']); ?></p>
            <p><strong>Role:</strong> <?php echo htmlspecialchars($currentUser['role']); ?></p>
        </div>
        
        <div class="profile-actions">
            <h2>Quick Actions</h2>
            <ul>
                <li><a href="my-reviews.php" class="btn">My Reviews</a></li>
                <li><a href="orders.php" class="btn">Order History</a></li>
                <li><a href="cart.php" class="btn">Shopping Cart</a></li>
                <?php if ($currentUser['role'] === 'admin'): ?>
                    <li><a href="admin/dashboard.php" class="btn">Admin Dashboard</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</section>

<style>
.profile {
    padding: 60px 0;
    min-height: 60vh;
}

.profile-info,
.profile-actions {
    background: var(--white);
    padding: 30px;
    border-radius: 8px;
    box-shadow: var(--shadow);
    margin-bottom: 30px;
}

.profile-info h2,
.profile-actions h2 {
    color: var(--primary-color);
    margin-bottom: 20px;
}

.profile-info p {
    margin-bottom: 10px;
    font-size: 1.1rem;
}

.profile-actions ul {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
}

.profile-actions li {
    list-style: none;
}
</style>

<?php require_once 'includes/footer.php'; ?>
