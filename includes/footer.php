</main>

<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-col">
            <a href="<?= e(url()) ?>" class="logo footer-logo">
                <svg class="logo__icon" viewBox="0 0 24 24" fill="none">
                    <path d="M6 12h4M8 10v4M15 11h.01M18 13h.01" stroke="#3399FD" stroke-width="2" stroke-linecap="round"/>
                    <rect x="2" y="6" width="20" height="12" rx="4" stroke="#3399FD" stroke-width="2"/>
                </svg>
                <span>GameStore</span>
            </a>
            <p class="footer-desc">Twoje miejsce na najlepsze gry. Dołącz do społeczności graczy!</p>
            <div class="social-icons">
                <a href="#" aria-label="Discord"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M18.9 5.5A16.4 16.4 0 0 0 14.8 4a12 12 0 0 0-.5 1.1 15.2 15.2 0 0 0-4.6 0A11.6 11.6 0 0 0 9.2 4 16.3 16.3 0 0 0 5.1 5.5 17.2 17.2 0 0 0 2 18.1a16.5 16.5 0 0 0 5 2.5 12.4 12.4 0 0 0 1.1-1.8 10.7 10.7 0 0 1-1.7-.8l.4-.3a11.8 11.8 0 0 0 10.1 0l.4.3a10.6 10.6 0 0 1-1.7.8 12.3 12.3 0 0 0 1.1 1.8 16.4 16.4 0 0 0 5-2.5 17 17 0 0 0-3.1-12.6zM8.7 15.2c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm6.6 0c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2z"/></svg></a>
                <a href="#" aria-label="Facebook"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M13 10V7.5c0-.8.7-1.5 1.5-1.5H16V3h-2.5C11 3 9 5 9 7.5V10H7v3h2v8h4v-8h2.5l.5-3H13z"/></svg></a>
                <a href="#" aria-label="Instagram"><svg viewBox="0 0 24 24" fill="currentColor"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1"/></svg></a>
                <a href="#" aria-label="YouTube"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C17.8 5 12 5 12 5s-5.8 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2 26 26 0 0 0 2 12a26 26 0 0 0 .4 4.8 2.5 2.5 0 0 0 1.8 1.8C6.2 19 12 19 12 19s5.8 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8A26 26 0 0 0 22 12a26 26 0 0 0-.4-4.8zM10 15V9l5 3-5 3z"/></svg></a>
            </div>
        </div>

        <div class="footer-col">
            <h4>Sklep</h4>
            <ul>
                <li><a href="<?= e(url('products')) ?>">Wszystkie gry</a></li>
                <li><a href="<?= e(url('products?sort=price_desc')) ?>">Promocje</a></li>
                <li><a href="<?= e(url('products')) ?>">Bestsellery</a></li>
                <li><a href="<?= e(url('products')) ?>">Nowości</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Pomoc</h4>
            <ul>
                <li><a href="<?= e(url('contact')) ?>">FAQ</a></li>
                <li><a href="<?= e(url('contact')) ?>">Dostawa</a></li>
                <li><a href="<?= e(url('contact')) ?>">Zwroty i reklamacje</a></li>
                <li><a href="<?= e(url('contact')) ?>">Pomoc techniczna</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Informacje</h4>
            <ul>
                <li><a href="<?= e(url('contact')) ?>">O nas</a></li>
                <li><a href="<?= e(url('contact')) ?>">Regulamin</a></li>
                <li><a href="<?= e(url('contact')) ?>">Polityka prywatności</a></li>
                <li><a href="<?= e(url('contact')) ?>">Kontakt</a></li>
            </ul>
        </div>

        <div class="footer-col footer-newsletter">
            <h4>Newsletter</h4>
            <p>Zapisz się i otrzymuj informacje o nowościach i promocjach.</p>
            <form id="newsletter-form" class="newsletter-form">
                <input type="email" name="email" placeholder="Twój e-mail" required>
                <button type="submit" class="game-btn game-btn--purple">Zapisz się</button>
            </form>
            <div id="newsletter-message" class="form-message"></div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <p>&copy; 2024 GameStore. Wszelkie prawa zastrzeżone.</p>
        </div>
    </div>
</footer>

<div id="toast" class="toast"></div>

<script>
    window.APP_BASE_URL = "<?= e(baseUrl()) ?>";
</script>
<script src="<?= e(url('script.js')) ?>"></script>
</body>
</html>
