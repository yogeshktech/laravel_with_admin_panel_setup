/* Store UI ka chhota JS (jQuery ki zaroorat nahi) */
document.addEventListener('DOMContentLoaded', function () {

  // Mega menu: jis main category pe mouse jaaye uski sub-categories dikhao
  document.querySelectorAll('.store-mega__main').forEach(function (item) {
    item.addEventListener('mouseenter', function () {
      document.querySelectorAll('.store-mega__main.is-active').forEach(el => el.classList.remove('is-active'));
      item.classList.add('is-active');
    });
  });

  // Shop: grid / list view (pasand browser me yaad rahegi)
  const grid = document.getElementById('products-grid');
  const setView = function (view) {
    if (!grid) return;
    grid.classList.toggle('products-list', view === 'list');
    grid.classList.toggle('row-cols-2', view !== 'list');
    grid.classList.toggle('row-cols-md-3', view !== 'list');
    grid.classList.toggle('row-cols-xl-4', view !== 'list');
    grid.classList.toggle('row-cols-1', view === 'list');
    document.querySelectorAll('.view-toggle button').forEach(b => b.classList.toggle('is-active', b.dataset.view === view));
    localStorage.setItem('shopView', view);
  };
  document.querySelectorAll('.view-toggle button').forEach(function (btn) {
    btn.addEventListener('click', () => setView(btn.dataset.view));
  });
  if (grid) setView(localStorage.getItem('shopView') || 'grid');

  // Shop sidebar: brand list me search
  document.querySelectorAll('.shop-side__search').forEach(function (input) {
    input.addEventListener('input', function () {
      const term = input.value.toLowerCase();
      input.parentElement.querySelectorAll('.form-check').forEach(function (row) {
        row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
      });
    });
  });

  // Checkbox / select badalte hi filter form submit
  document.querySelectorAll('.js-auto-submit').forEach(function (el) {
    el.addEventListener('change', () => el.form.submit());
  });

  // Mobile pe filter sidebar khol/band
  document.querySelectorAll('.js-toggle-filters').forEach(function (btn) {
    btn.addEventListener('click', () => document.querySelector('.shop-side').classList.toggle('is-open'));
  });

  // Product page: thumbnail click => badi image badlo
  const mainImg = document.getElementById('pd-main-img');
  document.querySelectorAll('.pd-gallery__thumbs img').forEach(function (thumb) {
    thumb.addEventListener('click', function () {
      mainImg.src = thumb.src;
      document.querySelectorAll('.pd-gallery__thumbs img').forEach(t => t.classList.remove('is-active'));
      thumb.classList.add('is-active');
    });
  });

  // Product page: quantity +/- (min order qty se kam nahi)
  document.querySelectorAll('.pd-qty').forEach(function (box) {
    const input = box.querySelector('input');
    const min = parseInt(input.min || '1', 10);
    box.querySelector('[data-qty="-"]').addEventListener('click', () => input.value = Math.max(min, (parseInt(input.value, 10) || min) - 1));
    box.querySelector('[data-qty="+"]').addEventListener('click', function () {
      const max = parseInt(input.max || '0', 10);
      const next = (parseInt(input.value, 10) || min) + 1;
      input.value = max > 0 ? Math.min(max, next) : next;
    });
  });
});

/* ================= Cart / Checkout ================= */
document.addEventListener('DOMContentLoaded', function () {
  const csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content;

  // Chhota message (toast) upar-right me
  function toast(message, type) {
    const wrap = document.getElementById('store-toast-wrap');
    if (!wrap) return;
    const el = document.createElement('div');
    el.className = 'store-toast store-toast--' + (type || 'success');
    el.setAttribute('role', 'alert');
    el.innerHTML = '<i class="fa ' + (type === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle') + '"></i><span></span>' +
      '<button type="button" class="store-toast__close" aria-label="Close">&times;</button>';
    el.querySelector('span').textContent = message;
    wrap.appendChild(el);
    requestAnimationFrame(() => el.classList.add('is-show'));
    setTimeout(() => el.remove(), 4000);
  }
  document.addEventListener('click', function (e) {
    if (e.target.classList.contains('store-toast__close')) e.target.closest('.store-toast').remove();
  });
  document.querySelectorAll('.store-toast.is-show').forEach(el => setTimeout(() => el.remove(), 5000));

  function setCount(count) {
    document.querySelectorAll('.js-cart-count').forEach(function (el) {
      el.textContent = count;
      el.classList.toggle('d-none', !count);
    });
  }

  // Add to Cart bina page reload (Buy Now normal submit hota hai)
  document.querySelectorAll('.js-cart-form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      if (e.submitter && e.submitter.classList.contains('js-buy-now')) return;
      e.preventDefault();
      const btn = e.submitter || form.querySelector('[type="submit"]');
      btn.disabled = true;

      fetch(form.action, {
        method: 'POST',
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
        body: new FormData(form)
      })
        .then(r => r.json().then(data => ({ ok: r.ok, data })))
        .then(function (res) {
          if (res.data.count !== undefined) setCount(res.data.count);
          toast(res.data.message || (res.ok ? 'Added to cart' : 'Kuch galat hua'), res.ok ? 'success' : 'error');
        })
        .catch(() => form.submit()) // JS fail ho to normal form submit
        .finally(() => { btn.disabled = false; });
    });
  });

  // Wishlist heart: bina reload add/remove. Login nahi hai to login page.
  document.querySelectorAll('.js-wishlist-form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      const btn = form.querySelector('button');
      btn.disabled = true;
      fetch(form.action, {
        method: 'POST',
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
        body: new FormData(form)
      })
        .then(r => r.json().then(data => ({ status: r.status, data })))
        .then(function (res) {
          if (res.status === 401) { window.location = res.data.login; return; }
          const pid = form.product_id.value;
          // Same product ke saare hearts (card + detail) update karo
          document.querySelectorAll('.js-wishlist-form').forEach(function (f) {
            if (f.product_id.value !== pid) return;
            const b = f.querySelector('button');
            b.classList.toggle('is-active', res.data.added);
            const icon = b.querySelector('i');
            if (icon) icon.className = 'fa ' + (res.data.added ? 'fa-heart' : 'fa-heart-o');
            const label = b.querySelector('span');
            if (label) label.textContent = res.data.added ? 'In your Wishlist' : 'Add to Wishlist';
          });
          document.querySelectorAll('.js-wishlist-count').forEach(function (el) {
            el.textContent = res.data.count;
            el.classList.toggle('d-none', !res.data.count);
          });
          toast(res.data.message, 'success');
          // Wishlist page pe hataya to card bhi hatao
          if (!res.data.added && document.body.dataset.page === 'wishlist') {
            const card = form.closest('.col');
            if (card) card.remove();
          }
        })
        .catch(() => form.submit())
        .finally(() => { btn.disabled = false; });
    });
  });

  // Pincode check
  document.querySelectorAll('.js-pincode-form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      const out = form.querySelector('.js-pincode-result');
      const pin = form.pincode.value.trim();
      if (!/^[0-9]{6}$/.test(pin)) { out.className = 'small mt-1 js-pincode-result text-danger'; out.textContent = '6 digit ka pincode daalein.'; return; }
      out.className = 'small mt-1 js-pincode-result text-secondary';
      out.textContent = 'Checking...';
      fetch(form.action + '?' + new URLSearchParams(new FormData(form)), { headers: { 'Accept': 'application/json' } })
        .then(r => r.json())
        .then(function (d) {
          out.className = 'small mt-1 js-pincode-result ' + (d.available === false ? 'text-danger' : 'text-success');
          out.textContent = d.message || '';
        })
        .catch(function () { out.className = 'small mt-1 js-pincode-result text-danger'; out.textContent = 'Abhi check nahi ho paya.'; });
    });
  });

  // Checkout: "shipping same as billing" pe shipping fields chhupao
  const same = document.getElementById('same_as_billing');
  const shipBox = document.getElementById('shipping-fields');
  if (same && shipBox) {
    same.addEventListener('change', () => shipBox.classList.toggle('d-none', same.checked));
  }

  // Checkout: saved address pe click -> billing fields bhar do
  document.querySelectorAll('.js-use-address').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const a = JSON.parse(btn.dataset.address || '{}');
      document.querySelectorAll('[data-address-prefix="billing"] [data-field]').forEach(function (input) {
        input.value = a[input.dataset.field] || '';
      });
      const gst = document.getElementById('gstin');
      if (gst) gst.value = a.gstin || '';
      document.querySelectorAll('.js-use-address').forEach(b => b.classList.toggle('is-active', b === btn));
    });
  });
});
