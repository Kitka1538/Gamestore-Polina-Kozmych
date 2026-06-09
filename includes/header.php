<?php
/** @var string $pageTitle */
/** @var string $activePage */
/** @var bool $showHero */

$pageTitle = $pageTitle ?? 'GameStore';
$activePage = $activePage ?? 'home';
$showHero = $showHero ?? false;

$cartCount = getCartCount();
$cartTotal = getCartTotal();
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | GameStore</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(url('style.css')) ?>">
</head>
<body class="page-<?= e($activePage) ?>">
<header class="site-header">
    <div class="container header-inner">
        <div class="header-top">
            <a href="<?= e(url()) ?>" class="logo">
                <svg class="logo__icon" viewBox="0 0 24 24" fill="none">
                    <path d="M6 12h4M8 10v4M15 11h.01M18 13h.01" stroke="#3399FD" stroke-width="2" stroke-linecap="round"/>
                    <rect x="2" y="6" width="20" height="12" rx="4" stroke="#3399FD" stroke-width="2"/>
                </svg>
                <span>GameStore</span>
            </a>

            <nav class="main-nav">
                <a href="<?= e(url()) ?>" class="nav-link <?= $activePage === 'home' ? 'nav-link--active' : '' ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1V9.5z"/></svg>
                    Strona główna
                </a>
                <a href="<?= e(url('products')) ?>" class="nav-link <?= $activePage === 'products' ? 'nav-link--active' : '' ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                    Produkty
                </a>
                <a href="<?= e(url('basket')) ?>" class="nav-link <?= $activePage === 'basket' ? 'nav-link--active' : '' ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6h15l-1.5 9H7.5L6 6z"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
                    Koszyk
                </a>
                <a href="<?= e(url('contact')) ?>" class="nav-link <?= $activePage === 'contact' ? 'nav-link--active' : '' ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z"/><path d="M4 4l8 8 8-8"/></svg>
                    Kontakt
                </a>
            </nav>

            <a href="<?= e(url('basket')) ?>" class="header-cart">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6h15l-1.5 9H7.5L6 6z"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
                Koszyk: <span id="header-cart-count"><?= $cartCount ?></span> | <span id="header-cart-total"><?= formatPrice($cartTotal) ?></span>
            </a>
        </div>

        <form class="header-search" action="<?= e(url('products')) ?>" method="get">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3-3"/></svg>
            <input type="search" name="search" placeholder="Szukaj gry..." value="<?= e($_GET['search'] ?? '') ?>">
        </form>
    </div>
</header>

<?php if ($showHero): ?>
<section class="hero">
    <div class="hero__overlay"></div>
</section>
<?php endif; ?>

<main class="site-main">
