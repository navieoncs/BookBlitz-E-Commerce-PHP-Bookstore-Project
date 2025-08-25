<?php
$pageTitle = 'Shopping Cart';
require_once 'includes/header.php';
require_once 'models/Cart.php';

requireLogin();

$cart = new Cart();
$cartItems = $cart->getCartItems($currentUser['id']);
$cartTotal = $cart->getCartTotal($currentUser['id']);
$cartIssues = $cart->validateCart($currentUser['id']);
?>

<section class="cart">
    <div class="container">
        <h1>Your Shopping Cart</h1>
        
        <?php if (!empty($cartIssues)): ?>
            <div class="cart-issues">
                <h3>⚠️ Stock Issues</h3>
                <p>Some items in your cart have limited stock:</p>
                <ul>
                    <?php foreach ($cartIssues as $issue): ?>
                        <li>
                            <strong><?php echo htmlspecialchars($issue['title']); ?></strong>: 
                            You requested <?php echo $issue['requested']; ?>, but only <?php echo $issue['available']; ?> available
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <?php if (empty($cartItems)): ?>
            <div class="empty-cart">
                <h2>Your cart is empty</h2>
                <p>Start shopping and add some books to your cart!</p>
                <a href="store.php" class="btn">Browse Books</a>
            </div>
        <?php else: ?>
            <div class="cart-container">
                <div class="cart-items">
                    <?php foreach ($cartItems as $item): ?>
                        <div class="cart-item" data-book-id="<?php echo $item['book_id']; ?>">
                            <img src="<?php echo htmlspecialchars($item['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($item['title']); ?>" 
                                 class="cart-item-image">
                            <div class="cart-item-info">
                                <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                                <p class="author">by <?php echo htmlspecialchars($item['author']); ?></p>
                                <div class="price"><?php echo formatPrice($item['price']); ?></div>
                                <div class="stock-info">
                                    <?php if ($item['stock_quantity'] >= $item['quantity']): ?>
                                        <span class="in-stock">✓ In Stock</span>
                                    <?php else: ?>
                                        <span class="out-of-stock">⚠️ Limited Stock (<?php echo $item['stock_quantity']; ?> available)</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="cart-item-actions">
                                <div class="quantity-controls">
                                    <button onclick="updateQuantity(<?php echo $item['book_id']; ?>, -1)" class="qty-btn">-</button>
                                    <input type="number" value="<?php echo $item['quantity']; ?>" 
                                           min="1" max="<?php echo $item['stock_quantity']; ?>"
                                           onchange="setQuantity(<?php echo $item['book_id']; ?>, this.value)"
                                           class="quantity-input">
                                    <button onclick="updateQuantity(<?php echo $item['book_id']; ?>, 1)" class="qty-btn">+</button>
                                </div>
                                <div class="item-total">
                                    Subtotal: <?php echo formatPrice($item['price'] * $item['quantity']); ?>
                                </div>
                                <button onclick="removeFromCart(<?php echo $item['book_id']; ?>)" 
                                        class="btn btn-danger btn-small">Remove</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="cart-summary">
                    <h2>Order Summary</h2>
                    <div class="summary-line">
                        <span>Subtotal:</span>
                        <span id="cart-subtotal"><?php echo formatPrice($cartTotal); ?></span>
                    </div>
                    <div class="summary-line">
                        <span>Shipping:</span>
                        <span>FREE</span>
                    </div>
                    <div class="summary-line total">
                        <span>Total:</span>
                        <span id="cart-total"><?php echo formatPrice($cartTotal); ?></span>
                    </div>
                    
                    <?php if (empty($cartIssues)): ?>
                        <button onclick="proceedToCheckout()" class="btn checkout-btn">Proceed to Checkout</button>
                    <?php else: ?>
                        <p class="checkout-disabled">Please resolve stock issues before checkout</p>
                    <?php endif; ?>
                    
                    <a href="store.php" class="continue-shopping">← Continue Shopping</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<script>
function updateQuantity(bookId, change) {
    const input = document.querySelector(`[data-book-id="${bookId}"] .quantity-input`);
    const currentQty = parseInt(input.value);
    const newQty = currentQty + change;
    
    if (newQty >= 1 && newQty <= parseInt(input.max)) {
        setQuantity(bookId, newQty);
    }
}

function setQuantity(bookId, quantity) {
    fetch('cart-handler.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=update&book_id=${bookId}&quantity=${quantity}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload(); // Reload to update totals and stock checks
        } else {
            alert(data.message || 'Failed to update quantity');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred');
    });
}

function removeFromCart(bookId) {
    if (confirm('Are you sure you want to remove this item from your cart?')) {
        fetch('cart-handler.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=remove&book_id=${bookId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'Failed to remove item');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred');
        });
    }
}

function proceedToCheckout() {
    // For now, just show an alert
    alert('Checkout functionality would be implemented here. This would typically redirect to a payment page.');
}

// Update cart count in header
function updateCartCount() {
    fetch('cart-handler.php?action=count')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.querySelector('.cart-count').textContent = data.count;
            }
        });
}

// Update cart count on page load
document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
});
</script>

<style>
.cart {
    padding: 60px 0;
    min-height: 70vh;
}

.cart h1 {
    font-size: 2.5rem;
    color: var(--primary-color);
    text-align: center;
    margin-bottom: 40px;
}

.cart-issues {
    background-color: #fff3cd;
    border: 1px solid #ffeaa7;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 30px;
}

.cart-issues h3 {
    color: #856404;
    margin-bottom: 10px;
}

.cart-issues ul {
    margin-left: 20px;
    color: #856404;
}

.empty-cart {
    text-align: center;
    padding: 60px 20px;
    background: var(--white);
    border-radius: 8px;
    box-shadow: var(--shadow);
}

.empty-cart h2 {
    color: var(--primary-color);
    margin-bottom: 15px;
}

.empty-cart p {
    color: #666;
    margin-bottom: 30px;
}

.cart-container {
    display: flex;
    gap: 40px;
    align-items: flex-start;
}

.cart-items {
    flex: 2;
}

.cart-item {
    display: flex;
    align-items: center;
    background-color: var(--white);
    border-radius: 8px;
    box-shadow: var(--shadow);
    padding: 20px;
    margin-bottom: 20px;
    gap: 20px;
}

.cart-item-image {
    width: 100px;
    height: 150px;
    object-fit: cover;
    border-radius: 8px;
    flex-shrink: 0;
}

.cart-item-info {
    flex: 1;
}

.cart-item-info h3 {
    font-size: 1.2rem;
    color: var(--primary-color);
    margin-bottom: 5px;
}

.cart-item-info .author {
    color: #666;
    font-style: italic;
    margin-bottom: 10px;
}

.cart-item-info .price {
    font-size: 1.1rem;
    color: var(--secondary-color);
    font-weight: bold;
    margin-bottom: 10px;
}

.stock-info {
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

.cart-item-actions {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 15px;
}

.quantity-controls {
    display: flex;
    align-items: center;
    gap: 5px;
}

.qty-btn {
    width: 30px;
    height: 30px;
    border: 1px solid #ddd;
    background: var(--white);
    border-radius: 4px;
    cursor: pointer;
    font-weight: bold;
}

.qty-btn:hover {
    background: var(--light-bg);
}

.quantity-input {
    width: 60px;
    padding: 5px;
    text-align: center;
    border: 1px solid #ddd;
    border-radius: 4px;
}

.item-total {
    font-size: 0.9rem;
    color: var(--primary-color);
    font-weight: bold;
}

.cart-summary {
    flex: 1;
    background-color: var(--white);
    border-radius: 8px;
    box-shadow: var(--shadow);
    padding: 30px;
    height: fit-content;
    position: sticky;
    top: 20px;
}

.cart-summary h2 {
    font-size: 1.5rem;
    color: var(--primary-color);
    margin-bottom: 20px;
}

.summary-line {
    display: flex;
    justify-content: space-between;
    margin-bottom: 15px;
    padding-bottom: 10px;
}

.summary-line.total {
    border-top: 2px solid var(--light-bg);
    padding-top: 15px;
    font-size: 1.2rem;
    font-weight: bold;
    color: var(--primary-color);
}

.checkout-btn {
    width: 100%;
    text-align: center;
    margin: 20px 0;
    padding: 15px;
    font-size: 1.1rem;
}

.checkout-disabled {
    background: #f8d7da;
    color: #721c24;
    padding: 15px;
    border-radius: 5px;
    text-align: center;
    margin: 20px 0;
    border: 1px solid #f5c6cb;
}

.continue-shopping {
    display: block;
    text-align: center;
    color: var(--secondary-color);
    text-decoration: none;
    font-weight: bold;
}

.continue-shopping:hover {
    text-decoration: underline;
}

@media (max-width: 768px) {
    .cart-container {
        flex-direction: column;
    }

    .cart-item {
        flex-direction: column;
        text-align: center;
        gap: 15px;
    }

    .cart-item-actions {
        flex-direction: row;
        justify-content: space-between;
        width: 100%;
    }

    .cart-summary {
        position: static;
    }
}

@media (max-width: 480px) {
    .cart h1 {
        font-size: 2rem;
    }

    .cart-item {
        padding: 15px;
    }

    .cart-item-image {
        width: 80px;
        height: 120px;
    }

    .cart-summary {
        padding: 20px;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>
