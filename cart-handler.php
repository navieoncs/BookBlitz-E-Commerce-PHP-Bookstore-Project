<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'includes/auth.php';
require_once 'includes/functions.php';
require_once 'models/Cart.php';

$auth = new Auth();
$cart = new Cart();

// Check if user is logged in
if (!$auth->isLoggedIn()) {
    jsonResponse(['success' => false, 'message' => 'Please log in first'], 401);
}

$userId = $_SESSION['user_id'];

// Handle different actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'add':
            $bookId = intval($_POST['book_id']);
            $quantity = intval($_POST['quantity'] ?? 1);
            $result = $cart->addToCart($userId, $bookId, $quantity);
            jsonResponse($result);
            break;
            
        case 'remove':
            $bookId = intval($_POST['book_id']);
            $result = $cart->removeFromCart($userId, $bookId);
            jsonResponse($result);
            break;
            
        case 'update':
            $bookId = intval($_POST['book_id']);
            $quantity = intval($_POST['quantity']);
            $result = $cart->updateQuantity($userId, $bookId, $quantity);
            jsonResponse($result);
            break;
            
        case 'clear':
            $result = $cart->clearCart($userId);
            jsonResponse($result);
            break;
            
        default:
            jsonResponse(['success' => false, 'message' => 'Invalid action'], 400);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? '';
    
    switch ($action) {
        case 'count':
            $count = $cart->getCartCount($userId);
            jsonResponse(['success' => true, 'count' => $count]);
            break;
            
        case 'total':
            $total = $cart->getCartTotal($userId);
            jsonResponse(['success' => true, 'total' => $total]);
            break;
            
        case 'items':
            $items = $cart->getCartItems($userId);
            jsonResponse(['success' => true, 'items' => $items]);
            break;
            
        default:
            jsonResponse(['success' => false, 'message' => 'Invalid action'], 400);
    }
} else {
    jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}
?>
