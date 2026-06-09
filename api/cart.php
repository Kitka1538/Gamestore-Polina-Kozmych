<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['ok' => false, 'message' => 'Method not allowed'], 405);
}

$action = $_POST['action'] ?? '';
$productId = (int)($_POST['product_id'] ?? 0);

if ($action === 'clear') {
    clearCart();
} elseif ($productId > 0) {
    if ($action === 'add') {
        addToCart($productId, 1);
    } elseif ($action === 'remove') {
        removeFromCart($productId);
    } elseif ($action === 'increase' || $action === 'decrease') {
        $current = (int)($_SESSION['cart'][$productId] ?? 0);
        $new = $action === 'increase' ? $current + 1 : $current - 1;
        updateCartQuantity($productId, $new);
    }
}

jsonResponse([
    'ok' => true,
    'cart_count' => getCartCount(),
    'subtotal' => formatPrice(getCartSubtotal()),
    'total' => formatPrice(getCartTotal()),
    'discount' => formatPrice(getDiscountDetails()['discount_amount'] ?? 0),
]);
