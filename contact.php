<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/init.php';

$pageTitle = 'Kontakt';
$activePage = 'contact';
$showHero = true;
require __DIR__ . '/includes/header.php';
?>
<section class="container section contact-main">
    <div class="layout-contact">
        <section class="panel contact-form-panel">
            <header class="contact-panel-head">
                <span class="contact-panel-head__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z"/><path d="M4 4l8 8 8-8"/></svg>
                </span>
                <div>
                    <h2>Napisz do nas</h2>
                    <p>Masz pytanie, potrzebujesz pomocy lub chcesz zgłosić sugestię? Wypełnij formularz, a odpowiemy tak szybko, jak to możliwe.</p>
                </div>
            </header>
            <form id="contact-form" class="contact-form">
                <label>Imię
                    <input type="text" name="name" placeholder="Wpisz swoje imię" required>
                </label>
                <label>E-mail
                    <input type="email" name="email" placeholder="Wpisz adres e-mail" required>
                </label>
                <label>Temat
                    <select name="subject" required>
                        <option value="">Wybierz temat wiadomości</option>
                        <option value="Pomoc techniczna">Pomoc techniczna</option>
                        <option value="Reklamacja">Reklamacja</option>
                        <option value="Współpraca">Współpraca</option>
                        <option value="Inne">Inne</option>
                    </select>
                </label>
                <label>Wiadomość
                    <textarea name="message" placeholder="Napisz swoją wiadomość..." required></textarea>
                </label>
                <button class="contact-submit-btn" type="submit">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 2L11 13"/><path d="M22 2l-7 20-4-9-9-4 20-7z"/></svg>
                    Wyślij wiadomość
                </button>
            </form>
            <div id="contact-message" class="form-message"></div>
        </section>

        <aside class="panel contact-info-panel">
            <header class="contact-panel-head contact-panel-head--compact">
                <span class="contact-panel-head__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6"/></svg>
                </span>
                <h2>Dane kontaktowe</h2>
            </header>

            <div class="contact-info-list">
                <div class="contact-info-item">
                    <span class="contact-info-item__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s7-4.5 7-10a7 7 0 1 0-14 0c0 5.5 7 10 7 10z"/><circle cx="12" cy="11" r="2.5"/></svg>
                    </span>
                    <div>
                        <strong>Adres</strong>
                        <p>GameStore Sp. z o.o.<br>ul. Gracza 12<br>00-001 Warszawa, Polska</p>
                    </div>
                </div>
                <div class="contact-info-item">
                    <span class="contact-info-item__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.3 1.8.6 2.6a2 2 0 0 1-.5 2.1L8 9a16 16 0 0 0 6 6l.6-.6a2 2 0 0 1 2.1-.5c.8.3 1.7.5 2.6.6A2 2 0 0 1 22 16.9z"/></svg>
                    </span>
                    <div>
                        <strong>Telefon</strong>
                        <p>+48 123 456 789<br><span class="contact-info-item__note">Pon. – Pt.: 9:00 – 18:00</span></p>
                    </div>
                </div>
                <div class="contact-info-item">
                    <span class="contact-info-item__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z"/><path d="M4 4l8 8 8-8"/></svg>
                    </span>
                    <div>
                        <strong>E-mail</strong>
                        <p>kontakt@gamestore.pl<br><span class="contact-info-item__note">Odpowiadamy w ciągu 24h</span></p>
                    </div>
                </div>
                <div class="contact-info-item">
                    <span class="contact-info-item__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                    </span>
                    <div>
                        <strong>Godziny pracy</strong>
                        <p>Poniedziałek – Piątek: 9:00 – 18:00<br><span class="contact-info-item__note">Sobota – Niedziela: Zamknięte</span></p>
                    </div>
                </div>
            </div>

            <h3 class="contact-social-title">Znajdź nas w sieci</h3>
            <div class="contact-social-icons">
                <a href="#" aria-label="Discord"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M18.9 5.5A16.4 16.4 0 0 0 14.8 4a12 12 0 0 0-.5 1.1 15.2 15.2 0 0 0-4.6 0A11.6 11.6 0 0 0 9.2 4 16.3 16.3 0 0 0 5.1 5.5 17.2 17.2 0 0 0 2 18.1a16.5 16.5 0 0 0 5 2.5 12.4 12.4 0 0 0 1.1-1.8 10.7 10.7 0 0 1-1.7-.8l.4-.3a11.8 11.8 0 0 0 10.1 0l.4.3a10.6 10.6 0 0 1-1.7.8 12.3 12.3 0 0 0 1.1 1.8 16.4 16.4 0 0 0 5-2.5 17 17 0 0 0-3.1-12.6z"/></svg></a>
                <a href="#" aria-label="Facebook"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M13 10V7.5c0-.8.7-1.5 1.5-1.5H16V3h-2.5C11 3 9 5 9 7.5V10H7v3h2v8h4v-8h2.5l.5-3H13z"/></svg></a>
                <a href="#" aria-label="Instagram"><svg viewBox="0 0 24 24" fill="currentColor"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1"/></svg></a>
                <a href="#" aria-label="YouTube"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C17.8 5 12 5 12 5s-5.8 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2 26 26 0 0 0 2 12a26 26 0 0 0 .4 4.8 2.5 2.5 0 0 0 1.8 1.8C6.2 19 12 19 12 19s5.8 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8A26 26 0 0 0 22 12a26 26 0 0 0-.4-4.8zM10 15V9l5 3-5 3z"/></svg></a>
                <a href="#" aria-label="X"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M18.9 3h2.9l-6.4 7.3L23 21h-6l-4.7-6.2L6.8 21H3.9l6.8-7.8L1 3h6.2l4.3 5.7L18.9 3zm-1 16.2h1.6L6.3 4.7H4.6l13.3 14.5z"/></svg></a>
            </div>
        </aside>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
