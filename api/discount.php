<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['ok' => false, 'message' => 'Method not allowed'], 405);
}

$code = trim((string)($_POST['code'] ?? ''));
$_SESSION['discount_code'] = $code !== '' ? $code : null;

jsonResponse([
    'ok' => true,
    'cart_count' => getCartCount(),
    'subtotal' => formatPrice(getCartSubtotal()),
    'discount' => formatPrice(getDiscountDetails()['discount_amount'] ?? 0),
    'total' => formatPrice(getCartTotal()),
]);

