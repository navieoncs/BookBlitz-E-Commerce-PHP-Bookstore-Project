<?php
$pageTitle = 'Order History';
require_once 'includes/header.php';

requireLogin();
?>

<section class="orders">
    <div class="container">
        <h1>Order History</h1>
        
        <div class="coming-soon">
            <div class="feature-icon">📦</div>
            <h2>Order History Coming Soon!</h2>
            <p>We're working hard to implement order tracking and history features. This section will allow you to:</p>
            <ul>
                <li>View all your previous orders</li>
                <li>Track current order status</li>
                <li>Download invoices and receipts</li>
                <li>Reorder favorite books</li>
                <li>Leave reviews for purchased books</li>
            </ul>
            <p>In the meantime, you can continue shopping and adding books to your cart!</p>
            <div class="action-buttons">
                <a href="store.php" class="btn">Browse Books</a>
                <a href="cart.php" class="btn btn-secondary">View Cart</a>
            </div>
        </div>
    </div>
</section>

<style>
.orders {
    padding: 60px 0;
    min-height: 60vh;
}

.coming-soon {
    text-align: center;
    background: var(--white);
    border-radius: 8px;
    box-shadow: var(--shadow);
    padding: 60px 40px;
    max-width: 600px;
    margin: 0 auto;
}

.feature-icon {
    font-size: 4rem;
    margin-bottom: 20px;
}

.coming-soon h2 {
    color: var(--primary-color);
    margin-bottom: 20px;
    font-size: 2rem;
}

.coming-soon p {
    font-size: 1.1rem;
    color: #666;
    margin-bottom: 20px;
    line-height: 1.6;
}

.coming-soon ul {
    text-align: left;
    max-width: 400px;
    margin: 30px auto;
    background: var(--light-bg);
    padding: 20px;
    border-radius: 5px;
}

.coming-soon li {
    margin-bottom: 10px;
    padding-left: 10px;
    position: relative;
}

.coming-soon li:before {
    content: "✓";
    color: var(--secondary-color);
    font-weight: bold;
    position: absolute;
    left: -10px;
}

.action-buttons {
    margin-top: 30px;
    display: flex;
    gap: 15px;
    justify-content: center;
}

.btn-secondary {
    background: #6c757d;
}

.btn-secondary:hover {
    background: #5a6268;
}

@media (max-width: 768px) {
    .coming-soon {
        padding: 40px 20px;
    }
    
    .action-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .action-buttons .btn {
        width: 200px;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>
