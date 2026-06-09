<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/init.php';

$pageTitle = 'Sklep z grami';
$activePage = 'home';
$showHero = true;
$filters = [
    'category_id' => $_GET['category_id'] ?? '',
    'platform_id' => $_GET['platform_id'] ?? '',
    'sort' => $_GET['sort'] ?? 'popular',
    'search' => $_GET['search'] ?? '',
];
$categories = getCategories();
$platforms = getPlatforms();
$products = array_slice(getProducts($filters), 0, 6);
$cartItems = getCartItems();

require __DIR__ . '/includes/header.php';
?>

<section class="container section home-main">
    <div class="layout-home">
        <aside class="panel home-sidebar">
            <h2 class="panel-title">Filtry</h2>
            <form class="home-filter-form" method="get" action="<?= e(url()) ?>">
                <label>Gatunek
                    <select name="category_id">
                        <option value="">Wszystkie gatunki</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= (int)$cat['id'] ?>" <?= (string)$cat['id'] === (string)$filters['category_id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Platforma
                    <select name="platform_id">
                        <option value="">Wszystkie platformy</option>
                        <?php foreach ($platforms as $platform): ?>
                            <option value="<?= (int)$platform['id'] ?>" <?= (string)$platform['id'] === (string)$filters['platform_id'] ? 'selected' : '' ?>><?= e($platform['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Sortowanie
                    <select name="sort">
                        <option value="popular" <?= $filters['sort'] === 'popular' ? 'selected' : '' ?>>Popularność</option>
                        <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>Cena rosnąco</option>
                        <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Cena malejąco</option>
                    </select>
                </label>
                <label>Wyszukiwanie
                    <input type="text" name="search" value="<?= e((string)$filters['search']) ?>" placeholder="Wpisz nazwę gry...">
                </label>
                <button class="game-btn game-btn--blue home-filter-btn" type="submit">Filtruj</button>
            </form>
        </aside>

        <section class="panel home-products">
            <h2 class="panel-title">Lista produktów</h2>
            <div class="products-grid home-products-grid">
                <?php foreach ($products as $product): ?>
                    <?= renderProductCard($product, true) ?>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</section>

<section class="container section home-cart-section">
    <div class="panel home-cart-panel">
        <h2 class="panel-title">Koszyk</h2>
        <?php if (!$cartItems): ?>
            <p class="home-cart-empty">Twój koszyk jest pusty. Dodaj gry z listy produktów.</p>
        <?php else: ?>
            <div class="home-cart-table-wrap">
                <table class="home-cart-table">
                    <thead>
                        <tr>
                            <th>Produkt</th>
                            <th>Ilość</th>
                            <th>Cena jednostkowa</th>
                            <th>Suma</th>
                            <th>Akcje</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($cartItems, 0, 2) as $item): ?>
                            <tr>
                                <td class="home-cart-product">
                                    <img src="<?= e(assetUrl((string)$item['image'])) ?>" alt="<?= e($item['title']) ?>">
                                    <div>
                                        <strong><?= e($item['title']) ?></strong>
                                        <span><?= e($item['platform_name']) ?> • <?= e($item['category_name']) ?></span>
                                    </div>
                                </td>
                                <td class="home-cart-qty">
                                    <span class="home-qty-btn">−</span>
                                    <span class="home-qty-value"><?= (int)$item['quantity'] ?></span>
                                    <span class="home-qty-btn">+</span>
                                </td>
                                <td><?= formatPrice((float)$item['price']) ?></td>
                                <td><?= formatPrice((float)$item['line_total']) ?></td>
                                <td><a class="home-cart-remove" href="<?= e(url('basket')) ?>">Usuń</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="home-cart-total">Razem: <?= formatPrice(getCartTotal()) ?></div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
