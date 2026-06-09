/* Prosty JS: koszyk + toasty + formularze (bez backendu) */

function qs(sel, root = document) { return root.querySelector(sel); }
function qsa(sel, root = document) { return Array.from(root.querySelectorAll(sel)); }
function appUrl(path = '') {
  const base = String(window.APP_BASE_URL || '').replace(/\/+$/, '');
  const clean = String(path || '').replace(/^\/+/, '');
  return clean ? `${base}/${clean}` : (base || '/');
}

let toastTimer = null;
function showToast(title, subtitle = '') {
  const el = qs('#toast');
  if (!el) return;
  el.innerHTML = `<strong>${escapeHtml(title)}</strong>${subtitle ? `<small>${escapeHtml(subtitle)}</small>` : ''}`;
  el.classList.add('toast--show');
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => el.classList.remove('toast--show'), 2600);
}

function escapeHtml(s) {
  return String(s)
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#039;');
}

async function postForm(url, data) {
  const body = new URLSearchParams();
  Object.entries(data).forEach(([k, v]) => body.set(k, String(v)));
  const res = await fetch(url, {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
    body,
  });
  return res.json();
}

function updateHeader(cartCount, totalText) {
  const countEl = qs('#header-cart-count');
  const totalEl = qs('#header-cart-total');
  if (countEl) countEl.textContent = cartCount ?? countEl.textContent;
  if (totalEl) totalEl.textContent = totalText ?? totalEl.textContent;
}

function updateBasketSummary(payload) {
  const subtotalEl = qs('#summary-subtotal');
  const discountEl = qs('#summary-discount');
  const totalEl = qs('#summary-total');
  if (subtotalEl && payload.subtotal) subtotalEl.textContent = payload.subtotal;
  if (discountEl && payload.discount) discountEl.textContent = payload.discount;
  if (totalEl && payload.total) totalEl.textContent = payload.total;
}

async function cartAction(action, productId = 0) {
  return postForm(appUrl('api/cart.php'), { action, product_id: productId });
}

function wireAddToCart() {
  qsa('.btn-add-cart').forEach(btn => {
    btn.addEventListener('click', async () => {
      const productId = Number(btn.dataset.productId || 0);
      if (!productId) return;
      btn.disabled = true;
      try {
        const data = await cartAction('add', productId);
        if (!data.ok) throw new Error(data.message || 'Błąd');
        updateHeader(data.cart_count, data.total);
        showToast('Dodano do koszyka', `Suma: ${data.total}`);
      } catch (e) {
        showToast('Nie udało się dodać', 'Spróbuj ponownie.');
      } finally {
        btn.disabled = false;
      }
    });
  });
}

function removeBasketRow(row) {
  if (!row) return;
  row.style.opacity = '0.55';
  row.style.filter = 'grayscale(40%)';
  setTimeout(() => row.remove(), 120);
}

function wireBasket() {
  const wrap = qs('#basket-items');
  if (!wrap) return;

  wrap.addEventListener('click', async (e) => {
    const row = e.target.closest('.basket-item');
    if (!row) return;
    const productId = Number(row.dataset.productId || 0);
    if (!productId) return;

    const qtyBtn = e.target.closest('.qty-btn');
    const removeBtn = e.target.closest('.remove-btn');

    try {
      if (qtyBtn) {
        const action = qtyBtn.dataset.action;
        const data = await cartAction(action, productId);
        updateHeader(data.cart_count, data.total);
        updateBasketSummary(data);

        // odśwież ilość w UI (prosto, bez liczenia na backend)
        const qtySpan = qs('.qty-controls span', row);
        if (qtySpan) {
          const current = Number(qtySpan.textContent || 0);
          qtySpan.textContent = action === 'increase' ? current + 1 : Math.max(0, current - 1);
          if (Number(qtySpan.textContent) <= 0) removeBasketRow(row);
        }
        return;
      }

      if (removeBtn) {
        const data = await cartAction('remove', productId);
        updateHeader(data.cart_count, data.total);
        updateBasketSummary(data);
        removeBasketRow(row);
        showToast('Usunięto z koszyka', `Suma: ${data.total}`);
      }
    } catch {
      showToast('Błąd koszyka', 'Spróbuj ponownie.');
    }
  });

  const clearBtn = qs('#clear-cart-btn');
  if (clearBtn) {
    clearBtn.addEventListener('click', async () => {
      clearBtn.disabled = true;
      try {
        const data = await cartAction('clear', 0);
        updateHeader(data.cart_count, data.total);
        updateBasketSummary(data);
        wrap.innerHTML = '<p>Koszyk jest pusty.</p>';
        showToast('Koszyk wyczyszczony');
      } catch {
        showToast('Nie udało się wyczyścić', 'Spróbuj ponownie.');
      } finally {
        clearBtn.disabled = false;
      }
    });
  }

  const discountForm = qs('#discount-form');
  if (discountForm) {
    discountForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const code = qs('input[name="code"]', discountForm)?.value?.trim();
      if (!code) {
        showToast('Kod rabatowy', 'Wpisz kod.');
        return;
      }
      try {
        const data = await postForm(appUrl('api/discount.php'), { code });
        if (!data.ok) throw new Error(data.message || 'Błąd');
        updateHeader(data.cart_count, data.total);
        updateBasketSummary(data);
        showToast('Rabat zastosowany', `Suma: ${data.total}`);
      } catch {
        showToast('Rabat', 'Nie udało się zastosować.');
      }
    });
  }

  const orderForm = qs('#order-form');
  if (orderForm) {
    orderForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const msg = qs('#order-message');
      const dataObj = Object.fromEntries(new FormData(orderForm).entries());
      try {
        const data = await postForm(appUrl('api/order.php'), dataObj);
        if (!data.ok) throw new Error(data.message || 'Błąd');
        if (msg) msg.textContent = data.message || 'Zamówienie przyjęte.';
        showToast('Zamówienie', data.message || 'Zamówienie przyjęte.');
      } catch (err) {
        const text = (err && err.message) ? err.message : 'Nie udało się wysłać.';
        if (msg) msg.textContent = text;
        showToast('Zamówienie', text);
      }
    });
  }
}

function wireSimpleForms() {
  const contactForm = qs('#contact-form');
  if (contactForm) {
    contactForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const msg = qs('#contact-message');
      const dataObj = Object.fromEntries(new FormData(contactForm).entries());
      try {
        const data = await postForm(appUrl('api/contact.php'), dataObj);
        if (!data.ok) throw new Error(data.message || 'Błąd');
        if (msg) msg.textContent = data.message || 'Wiadomość wysłana.';
        showToast('Kontakt', data.message || 'Wysłano.');
        contactForm.reset();
      } catch (err) {
        const text = (err && err.message) ? err.message : 'Nie udało się wysłać.';
        if (msg) msg.textContent = text;
        showToast('Kontakt', text);
      }
    });
  }

  const newsForm = qs('#newsletter-form');
  if (newsForm) {
    newsForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const msg = qs('#newsletter-message');
      const dataObj = Object.fromEntries(new FormData(newsForm).entries());
      try {
        const data = await postForm(appUrl('api/newsletter.php'), dataObj);
        if (!data.ok) throw new Error(data.message || 'Błąd');
        if (msg) msg.textContent = data.message || 'Zapisano.';
        showToast('Newsletter', data.message || 'Zapisano.');
        newsForm.reset();
      } catch (err) {
        const text = (err && err.message) ? err.message : 'Nie udało się zapisać.';
        if (msg) msg.textContent = text;
        showToast('Newsletter', text);
      }
    });
  }
}

document.addEventListener('DOMContentLoaded', () => {
  wireAddToCart();
  wireBasket();
  wireSimpleForms();
});

