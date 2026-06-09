<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/init.php';

$filters = [
    'category_id' => is_string($_GET['category_id'] ?? null) ? $_GET['category_id'] : '',
    'platform_id' => is_string($_GET['platform_id'] ?? null) ? $_GET['platform_id'] : '',
    'price_min' => is_string($_GET['price_min'] ?? null) || is_numeric($_GET['price_min'] ?? null) ? (string) ($_GET['price_min'] ?? '') : '',
    'price_max' => is_string($_GET['price_max'] ?? null) || is_numeric($_GET['price_max'] ?? null) ? (string) ($_GET['price_max'] ?? '') : '',
    'sort' => is_string($_GET['sort'] ?? null) ? $_GET['sort'] : 'popular',
    'search' => is_string($_GET['search'] ?? null) ? $_GET['search'] : '',
];

$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
$page = ($page !== false && $page !== null && $page > 0) ? $page : 1;

$allProducts = getProducts($filters);
$pagination = paginateArray($allProducts, 9, $page);
$products = $pagination['items'];
$totalProducts = $pagination['total'];
$currentPage = $pagination['page'];
$totalPages = $pagination['total_pages'];

$categories = getCategories();
$platforms = getPlatforms();

$pageTitle = 'Produkty';
$activePage = 'products';
$showHero = true;
require __DIR__ . '/includes/header.php';
?>
<section class="container section products-main">
    <div class="layout-products">
        <aside class="panel products-filters">
            <h2 class="products-filters__title">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 5h18M6 12h12M10 19h4"/></svg>
                Filtry
            </h2>
            <form method="get" action="<?= e(url('products')) ?>" class="products-filter-form">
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
                        <?php foreach ($platforms as $p): ?>
                            <option value="<?= (int)$p['id'] ?>" <?= (string)$p['id'] === (string)$filters['platform_id'] ? 'selected' : '' ?>><?= e($p['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <div class="products-price-filter">
                    <span class="products-price-filter__label">Cena</span>
                    <div class="products-price-range" aria-hidden="true">
                        <div class="products-price-range__track"></div>
                        <span class="products-price-range__thumb products-price-range__thumb--min"></span>
                        <span class="products-price-range__thumb products-price-range__thumb--max"></span>
                    </div>
                    <div class="products-price-inputs">
                        <input type="number" step="1" min="0" name="price_min" value="<?= e((string)$filters['price_min']) ?>" placeholder="min" aria-label="Cena minimalna">
                        <input type="number" step="1" min="0" name="price_max" value="<?= e((string)$filters['price_max']) ?>" placeholder="max" aria-label="Cena maksymalna">
                    </div>
                </div>
                <label>Sortowanie
                    <select name="sort">
                        <option value="popular" <?= $filters['sort'] === 'popular' ? 'selected' : '' ?>>Popularność</option>
                        <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>Cena rosnąco</option>
                        <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Cena malejąco</option>
                        <option value="name_asc" <?= $filters['sort'] === 'name_asc' ? 'selected' : '' ?>>Nazwa A-Z</option>
                    </select>
                </label>
                <label class="products-search-field">Wyszukiwanie
                    <span class="products-search-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3-3"/></svg>
                        <input type="text" name="search" value="<?= e((string)$filters['search']) ?>" placeholder="Wpisz nazwę gry">
                    </span>
                </label>
                <button class="game-btn game-btn--blue products-filter-btn" type="submit">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 5h18M6 12h12M10 19h4"/></svg>
                    Filtruj
                </button>
            </form>
        </aside>
        <div class="products-content">
            <div class="products-headline">
                <p class="products-count">Znaleziono <?= $totalProducts ?> produktów</p>
                <form method="get" action="<?= e(url('products')) ?>" class="products-top-sort">
                    <input type="hidden" name="category_id" value="<?= e((string)$filters['category_id']) ?>">
                    <input type="hidden" name="platform_id" value="<?= e((string)$filters['platform_id']) ?>">
                    <input type="hidden" name="price_min" value="<?= e((string)$filters['price_min']) ?>">
                    <input type="hidden" name="price_max" value="<?= e((string)$filters['price_max']) ?>">
                    <input type="hidden" name="search" value="<?= e((string)$filters['search']) ?>">
                    <label>Sortuj według
                        <select name="sort" onchange="this.form.submit()">
                            <option value="popular" <?= $filters['sort'] === 'popular' ? 'selected' : '' ?>>Popularność</option>
                            <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>Cena rosnąco</option>
                            <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Cena malejąco</option>
                            <option value="name_asc" <?= $filters['sort'] === 'name_asc' ? 'selected' : '' ?>>Nazwa A-Z</option>
                        </select>
                    </label>
                </form>
            </div>
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                    <?= renderProductCard($product, true) ?>
                <?php endforeach; ?>
            </div>
            <?php if ($totalProducts > 0): ?>
            <nav class="products-pagination" aria-label="Paginacja produktów">
                <?php if ($currentPage > 1): ?>
                    <a class="products-pagination__nav" href="<?= e(productsListUrl($filters, $currentPage - 1)) ?>">Poprzednia</a>
                <?php else: ?>
                    <span class="products-pagination__nav is-disabled">Poprzednia</span>
                <?php endif; ?>
                <div class="products-pagination__pages">
                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                        <?php if ($p === $currentPage): ?>
                            <span class="products-pagination__page is-active" aria-current="page"><?= $p ?></span>
                        <?php else: ?>
                            <a class="products-pagination__page" href="<?= e(productsListUrl($filters, $p)) ?>"><?= $p ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                </div>
                <?php if ($currentPage < $totalPages): ?>
                    <a class="products-pagination__nav" href="<?= e(productsListUrl($filters, $currentPage + 1)) ?>">Następna</a>
                <?php else: ?>
                    <span class="products-pagination__nav is-disabled">Następna</span>
                <?php endif; ?>
            </nav>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
