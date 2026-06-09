<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['ok' => false, 'message' => 'Method not allowed'], 405);
}

$required = ['full_name', 'email', 'phone', 'address', 'delivery_method', 'payment_method'];
foreach ($required as $key) {
    if (trim((string)($_POST[$key] ?? '')) === '') {
        jsonResponse(['ok' => false, 'message' => 'Uzupełnij wszystkie pola.'], 422);
    }
}

jsonResponse([
    'ok' => true,
    'message' => 'Zamówienie przyjęte (demo).',
    'cart_count' => getCartCount(),
    'total' => formatPrice(getCartTotal()),
]);

