<?php

declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function formatPrice(float $price): string
{
    return number_format($price, 2, ',', ' ') . ' zł';
}

function baseUrl(): string
{
    $scriptName = (string)($_SERVER['SCRIPT_NAME'] ?? '');
    $dir = str_replace('\\', '/', dirname($scriptName));
    if ($dir === '/' || $dir === '\\' || $dir === '.') {
        return '';
    }
    return rtrim($dir, '/');
}

function url(string $path = ''): string
{
    $base = baseUrl();
    $path = trim($path);
    if ($path === '' || $path === '/') {
        return $base === '' ? '/' : $base . '/';
    }
    return $base . '/' . ltrim($path, '/');
}

function assetUrl(string $path): string
{
    $path = ltrim($path, '/');
    if ($path === '') {
        return url();
    }

    $abs = __DIR__ . '/../' . $path;
    if (is_file($abs)) {
        return url($path);
    }

    $base = basename($path);
    if ($base !== '' && is_file(__DIR__ . '/../' . $base)) {
        return url($base);
    }

    return url($path);
}

function getCategories(): array
{
    return db()->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
}

function getPlatforms(): array
{
    return db()->query('SELECT id, name FROM platforms ORDER BY name')->fetchAll();
}

function getProducts(array $filters = []): array
{
    $sql = '
        SELECT p.*, c.name AS category_name, pl.name AS platform_name
        FROM products p
        JOIN categories c ON c.id = p.category_id
        JOIN platforms pl ON pl.id = p.platform_id
        WHERE p.is_active = 1
    ';
    $params = [];

    if (!empty($filters['category_id'])) {
        $sql .= ' AND p.category_id = :category_id';
        $params['category_id'] = (int) $filters['category_id'];
    }

    if (!empty($filters['platform_id'])) {
        $sql .= ' AND p.platform_id = :platform_id';
        $params['platform_id'] = (int) $filters['platform_id'];
    }

    if (!empty($filters['search'])) {
        $sql .= ' AND p.title LIKE :search';
        $params['search'] = '%' . $filters['search'] . '%';
    }

    if (isset($filters['price_min']) && $filters['price_min'] !== '') {
        $sql .= ' AND p.price >= :price_min';
        $params['price_min'] = (float) $filters['price_min'];
    }

    if (isset($filters['price_max']) && $filters['price_max'] !== '') {
        $sql .= ' AND p.price <= :price_max';
        $params['price_max'] = (float) $filters['price_max'];
    }

    $sort = $filters['sort'] ?? 'popular';
    $sql .= match ($sort) {
        'price_asc' => ' ORDER BY p.price ASC',
        'price_desc' => ' ORDER BY p.price DESC',
        'name_asc' => ' ORDER BY p.title ASC',
        default => ' ORDER BY p.created_at DESC, p.id DESC',
    };

    $stmt = db()->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll();
}

/** @return array{items: array, total: int, page: int, per_page: int, total_pages: int} */
function paginateArray(array $items, int $perPage, int $page): array
{
    $total = count($items);
    $perPage = max(1, $perPage);
    $totalPages = max(1, (int) ceil($total / $perPage));
    $page = max(1, min($page, $totalPages));
    $offset = ($page - 1) * $perPage;

    return [
        'items' => array_slice($items, $offset, $perPage),
        'total' => $total,
        'page' => $page,
        'per_page' => $perPage,
        'total_pages' => $totalPages,
    ];
}

function productsListUrl(array $filters, int $page = 1): string
{
    $params = [];
    foreach (['category_id', 'platform_id', 'price_min', 'price_max', 'sort', 'search'] as $field) {
        $value = $filters[$field] ?? '';
        if ($value === '' || $value === null) {
            continue;
        }
        $params[$field] = (string) $value;
    }
    if ($page > 1) {
        $params['page'] = (string) $page;
    }

    $query = http_build_query($params);

    return url('products') . ($query !== '' ? '?' . $query : '');
}

function getProductById(int $id): ?array
{
    $stmt = db()->prepare('
        SELECT p.*, c.name AS category_name, pl.name AS platform_name
        FROM products p
        JOIN categories c ON c.id = p.category_id
        JOIN platforms pl ON pl.id = p.platform_id
        WHERE p.id = :id AND p.is_active = 1
    ');
    $stmt->execute(['id' => $id]);
    $product = $stmt->fetch();

    return $product ?: null;
}

function getCartItems(): array
{
    $items = [];
    $cart = $_SESSION['cart'] ?? [];

    foreach ($cart as $productId => $quantity) {
        $product = getProductById((int) $productId);
        if ($product) {
            $product['quantity'] = (int) $quantity;
            $product['line_total'] = $product['quantity'] * (float) $product['price'];
            $items[] = $product;
        }
    }

    return $items;
}

function getCartCount(): int
{
    return array_sum($_SESSION['cart'] ?? []);
}

function getCartSubtotal(): float
{
    $total = 0.0;
    foreach (getCartItems() as $item) {
        $total += $item['line_total'];
    }

    return $total;
}

function getDiscountDetails(): ?array
{
    $code = $_SESSION['discount_code'] ?? null;
    if (!$code) {
        return null;
    }

    $stmt = db()->prepare('
        SELECT * FROM discount_codes
        WHERE code = :code AND is_active = 1
        AND (valid_from IS NULL OR valid_from <= NOW())
        AND (valid_to IS NULL OR valid_to >= NOW())
    ');
    $stmt->execute(['code' => $code]);
    $discount = $stmt->fetch();

    if (!$discount) {
        $_SESSION['discount_code'] = null;
        return null;
    }

    $subtotal = getCartSubtotal();
    $amount = $discount['discount_type'] === 'percent'
        ? round($subtotal * ((float) $discount['discount_value'] / 100), 2)
        : min((float) $discount['discount_value'], $subtotal);

    return [
        'code' => $discount['code'],
        'discount_type' => $discount['discount_type'],
        'discount_value' => (float) $discount['discount_value'],
        'discount_amount' => $amount,
        'id' => (int) $discount['id'],
    ];
}

function getCartTotal(): float
{
    $subtotal = getCartSubtotal();
    $discount = getDiscountDetails();

    if ($discount) {
        return max(0, $subtotal - $discount['discount_amount']);
    }

    return $subtotal;
}

function addToCart(int $productId, int $quantity = 1): void
{
    if (!isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId] = 0;
    }
    $_SESSION['cart'][$productId] += max(1, $quantity);
}

function updateCartQuantity(int $productId, int $quantity): void
{
    if ($quantity <= 0) {
        unset($_SESSION['cart'][$productId]);
        return;
    }
    $_SESSION['cart'][$productId] = $quantity;
}

function removeFromCart(int $productId): void
{
    unset($_SESSION['cart'][$productId]);
}

function clearCart(): void
{
    $_SESSION['cart'] = [];
    $_SESSION['discount_code'] = null;
}

function platformIcon(string $platform): string
{
    return match ($platform) {
        'PC' => '<svg class="platform-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M4 6h16v10H4V6zm0-2a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2H4zm2 14h12v2H6v-2z"/></svg>',
        'PS5' => '<svg class="platform-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M7.5 4.5c-2.5 1-4 2.8-4 5.2 0 2.8 2.2 4.5 5.5 5.8 1.5.3 2.5.8 2.5 1.5 0 .8-.9 1.2-2.2 1.2-1.4 0-2.8-.5-4-1.3l-1 3.5c1.5.8 3.3 1.3 5.1 1.3 3.5 0 5.8-1.8 5.8-4.5 0-2.5-1.8-4-5-4.8-1.8-.4-2.8-.9-2.8-1.6 0-.7.8-1.1 2-1.1 1.2 0 2.4.4 3.5 1.1l1-3.3c-1.2-.7-2.7-1.1-4.3-1.1-3 0-5.1 1.5-5.1 3.8zM18 8.5V6h-2.5v2.5H13V11h2.5v2.5H18V11h2.5V8.5H18z"/></svg>',
        'Xbox Series X' => '<svg class="platform-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M4.5 12c0-4.1 3.4-7.5 7.5-7.5 1.5 0 2.9.4 4.1 1.2C14.2 3.5 11.2 2 8 2 3.6 2 0 5.6 0 10c0 3.2 1.5 6.2 4.2 8.1C3.4 16.3 3 14.7 3 13c0-.3 0-.7.1-1h1.4zm15 0c0 4.1-3.4 7.5-7.5 7.5-1.5 0-2.9-.4-4.1-1.2 1.9 2.2 4.9 3.7 8.1 3.7 4.4 0 8-3.6 8-8 0-3.2-1.5-6.2-4.2-8.1.8 1.8 1.2 3.4 1.2 5.1 0 .3 0 .7-.1 1h-1.4zM12 6.5c-3 0-5.5 2.5-5.5 5.5s2.5 5.5 5.5 5.5 5.5-2.5 5.5-5.5-2.5-5.5-5.5-5.5z"/></svg>',
        default => '<svg class="platform-icon" viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="12" r="8"/></svg>',
    };
}

function renderProductCard(array $product, bool $detailedMeta = false): string
{
    ob_start();
    ?>
    <article class="product-card">
        <div class="product-card__image">
            <img src="<?= e(assetUrl((string)$product['image'])) ?>" alt="<?= e($product['title']) ?>" loading="lazy">
        </div>
        <div class="product-card__body">
            <h3 class="product-card__title"><?= e($product['title']) ?></h3>
            <?php if ($detailedMeta): ?>
            <div class="product-card__meta product-card__meta--detailed">
                <div class="product-card__meta-row">
                    <span class="product-card__meta-label">Platforma</span>
                    <span class="product-card__meta-value">
                        <?= platformIcon($product['platform_name']) ?>
                        <?= e($product['platform_name']) ?>
                    </span>
                </div>
                <div class="product-card__meta-row">
                    <span class="product-card__meta-label">Gatunek</span>
                    <span class="product-card__meta-value"><?= e($product['category_name']) ?></span>
                </div>
            </div>
            <?php else: ?>
            <div class="product-card__meta">
                <span class="product-card__platform">
                    <?= platformIcon($product['platform_name']) ?>
                    <?= e($product['platform_name']) ?>
                </span>
                <span class="product-card__genre"><?= e($product['category_name']) ?></span>
            </div>
            <?php endif; ?>
            <div class="product-card__footer">
                <span class="product-card__price"><?= formatPrice((float) $product['price']) ?></span>
                <button type="button" class="btn-add-cart" data-product-id="<?= (int) $product['id'] ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6h15l-1.5 9H7.5L6 6z"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
                    Dodaj do koszyka
                </button>
            </div>
        </div>
    </article>
    <?php
    return ob_get_clean();
}

function jsonResponse(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
