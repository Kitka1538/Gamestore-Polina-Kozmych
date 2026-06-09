<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/init.php';

if (isset($_GET['remove_discount'])) {
    $_SESSION['discount_code'] = null;
    header('Location: ' . url('basket'));
    exit;
}

$items = getCartItems();
$discount = getDiscountDetails();
$discountAmount = (float) ($discount['discount_amount'] ?? 0);
$subtotal = getCartSubtotal();
$total = getCartTotal();
$recommendedProducts = array_slice(getProducts(['sort' => 'popular']), 0, 3);

$pageTitle = 'Koszyk';
$activePage = 'basket';
$showHero = true;
require __DIR__ . '/includes/header.php';
?>
<section class="container section basket-main">
    <div class="layout-basket">
        <section class="panel basket-cart-panel">
            <div class="basket-table-head">
                <span>Produkt</span>
                <span>Ilość</span>
                <span>Cena jednostkowa</span>
                <span>Suma</span>
                <span>Akcje</span>
            </div>
            <div id="basket-items">
                <?php if (!$items): ?>
                    <p class="basket-empty">Koszyk jest pusty.</p>
                <?php else: ?>
                    <?php foreach ($items as $item): ?>
                        <article class="basket-item" data-product-id="<?= (int)$item['id'] ?>">
                            <img src="<?= e(assetUrl((string)$item['image'])) ?>" alt="<?= e($item['title']) ?>">
                            <div class="basket-item__info">
                                <h3><?= e($item['title']) ?></h3>
                                <p class="basket-item__platform">
                                    <span class="basket-item__label">Platforma</span>
                                    <span class="basket-item__value">
                                        <?= platformIcon($item['platform_name']) ?>
                                        <?= e($item['platform_name']) ?>
                                    </span>
                                </p>
                                <p class="basket-item__genre">
                                    <span class="basket-item__label">Gatunek</span>
                                    <span class="basket-item__value"><?= e($item['category_name']) ?></span>
                                </p>
                            </div>
                            <div class="qty-controls">
                                <button type="button" class="qty-btn" data-action="decrease" aria-label="Zmniejsz ilość">−</button>
                                <span><?= (int)$item['quantity'] ?></span>
                                <button type="button" class="qty-btn" data-action="increase" aria-label="Zwiększ ilość">+</button>
                            </div>
                            <div class="basket-item__unit"><?= formatPrice((float)$item['price']) ?></div>
                            <div class="basket-item__sum"><?= formatPrice((float)$item['line_total']) ?></div>
                            <button type="button" class="remove-btn">Usuń</button>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <?php if ($items): ?>
            <button type="button" id="clear-cart-btn" class="basket-clear-btn">Wyczyść koszyk</button>
            <?php endif; ?>
        </section>

        <aside class="panel basket-summary-panel">
            <h2>Podsumowanie zamówienia</h2>
            <div class="basket-summary-line">
                <span>Wartość produktów</span>
                <strong id="summary-subtotal"><?= formatPrice($subtotal) ?></strong>
            </div>
            <div class="basket-summary-line">
                <span>Dostawa</span>
                <span class="basket-summary-delivery">
                    <strong>0,00 zł</strong>
                    <em>Darmowa dostawa</em>
                </span>
            </div>
            <div class="basket-summary-line basket-summary-line--discount">
                <span>Rabat</span>
                <span class="basket-summary-discount-wrap">
                    <strong id="summary-discount"><?= $discountAmount > 0 ? '-' . formatPrice($discountAmount) : formatPrice(0) ?></strong>
                    <?php if ($discount): ?>
                        <span class="basket-summary-code"><?= e($discount['code']) ?></span>
                        <a href="<?= e(url('basket') . '?remove_discount=1') ?>" class="basket-summary-remove" aria-label="Usuń kod rabatowy">×</a>
                    <?php endif; ?>
                </span>
            </div>
            <div class="basket-summary-total-block">
                <span>Razem</span>
                <strong id="summary-total" class="basket-summary-total"><?= formatPrice($total) ?></strong>
                <small>Zawiera podatek VAT</small>
            </div>
            <form id="discount-form" class="basket-discount-form">
                <label for="discount-code">Kod rabatowy</label>
                <div class="basket-discount-row">
                    <input id="discount-code" type="text" name="code" placeholder="Wpisz kod" value="<?= e((string)($discount['code'] ?? '')) ?>">
                    <button class="game-btn game-btn--blue" type="submit">Zastosuj</button>
                </div>
            </form>
            <form id="order-form">
                <div class="order-fields">
                    <input name="full_name" placeholder="Imię i nazwisko" required>
                    <input type="email" name="email" placeholder="E-mail" required>
                    <input name="phone" placeholder="Telefon" required>
                    <textarea name="address" placeholder="Adres" required></textarea>
                    <select name="delivery_method" required>
                        <option value="Kurier">Kurier</option>
                        <option value="Paczkomat">Paczkomat</option>
                    </select>
                    <select name="payment_method" required>
                        <option value="BLIK">BLIK</option>
                        <option value="Karta">Karta</option>
                        <option value="Przelew">Przelew</option>
                    </select>
                </div>
                <button class="game-btn game-btn--purple basket-checkout-btn" type="submit">Przejdź do zamówienia</button>
            </form>
            <a href="<?= e(url('products')) ?>" class="game-btn basket-continue-btn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                Kontynuuj zakupy
            </a>
            <div id="order-message" class="form-message"></div>
        </aside>
    </div>
</section>

<section class="container section basket-recommended">
    <div class="panel basket-recommended-panel">
        <h2 class="basket-recommended-title">Polecane gry</h2>
        <div class="products-grid basket-recommended-grid">
            <?php foreach ($recommendedProducts as $product): ?>
                <?= renderProductCard($product, true) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
