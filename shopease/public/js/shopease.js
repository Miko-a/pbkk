/* ShopEase - perilaku antarmuka yang dipakai toko dan panel admin */
(function () {
    'use strict';

    // Mode gelap / terang
    (function () {
        const KEY = 'shopease-theme';
        const root = document.documentElement;
        const saved = function () { try { return localStorage.getItem(KEY); } catch (e) { return null; } };
        const apply = function (theme) {
            const dark = theme === 'dark';
            root.setAttribute('data-bs-theme', theme);
            document.querySelectorAll('.theme-toggle').forEach(function (btn) {
                btn.setAttribute('aria-pressed', String(dark));
                btn.title = dark ? 'Matikan mode gelap' : 'Mode gelap';
                btn.querySelector('i').className = 'bi bi-' + (dark ? 'sun' : 'moon-stars');
                btn.querySelector('i').setAttribute('aria-hidden', 'true');
            });
            const meta = document.querySelector('meta[name="theme-color"]');
            if (meta) meta.content = dark ? '#1B1511' : '#664930';
            window.dispatchEvent(new CustomEvent('shopease:theme', { detail: theme }));
        };
        apply(root.getAttribute('data-bs-theme') === 'dark' ? 'dark' : 'light');
        document.addEventListener('click', function (e) {
            if (!e.target.closest('.theme-toggle')) return;
            const next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
            try { localStorage.setItem(KEY, next); } catch (err) {}
            apply(next);
        });
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function (e) {
            if (!saved()) apply(e.matches ? 'dark' : 'light');
        });
        // Cetak selalu memakai tema terang
        let beforePrint = null;
        window.addEventListener('beforeprint', function () { beforePrint = root.getAttribute('data-bs-theme'); apply('light'); });
        window.addEventListener('afterprint', function () { if (beforePrint) apply(beforePrint); });
    })();

    // Tombol +/- untuk input jumlah (.qty-stepper)
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('[data-step]');
        if (!btn) return;
        const input = btn.closest('.qty-stepper').querySelector('input');
        const min = Number(input.min || 1), max = Number(input.max || 999);
        input.value = Math.min(max, Math.max(min, (Number(input.value) || min) + Number(btn.dataset.step)));
        input.dispatchEvent(new Event('change', { bubbles: true }));
    });

    // Ikon hanya hiasan: sembunyikan dari pembaca layar
    document.querySelectorAll('i.bi:not([aria-label])').forEach(function (icon) {
        icon.setAttribute('aria-hidden', 'true');
    });

    // Perataan optik: sisi tombol yang berikon diberi padding 2px lebih kecil
    document.querySelectorAll('.btn').forEach(function (btn) {
        const nodes = Array.from(btn.childNodes).filter(function (n) {
            return n.nodeType === 1 || (n.nodeType === 3 && n.textContent.trim() !== '');
        });
        if (nodes.length < 2) return;
        const isIcon = function (n) { return n.nodeType === 1 && n.matches('i.bi'); };
        if (isIcon(nodes[0])) btn.classList.add('icon-start');
        if (isIcon(nodes[nodes.length - 1])) btn.classList.add('icon-end');
    });

    // Hubungkan pesan error ke input-nya, lalu fokus ke input pertama yang salah
    const invalid = document.querySelectorAll('.is-invalid, input[type="radio"].is-invalid');
    const fields = new Set(invalid);
    document.querySelectorAll('.invalid-feedback.d-block').forEach(function (msg, i) {
        const box = msg.parentElement;
        const field = box.querySelector('.is-invalid') || box.querySelector('input:not([type="hidden"]), select, textarea');
        if (!field) return;
        msg.id = msg.id || 'field-error-' + i;
        field.setAttribute('aria-describedby', msg.id);
        fields.add(field);
    });
    fields.forEach(function (field) { field.setAttribute('aria-invalid', 'true'); });
    const first = document.querySelector('[aria-invalid="true"]');
    if (first) first.focus();

    // Banner promosi: putar otomatis yang bisa dijeda, mati bila pengguna mengurangi animasi
    const promo = document.getElementById('promo');
    const toggle = document.getElementById('promo-toggle');
    if (promo && toggle && window.bootstrap) {
        const carousel = window.bootstrap.Carousel.getOrCreateInstance(promo, { interval: false, ride: false });
        let playing = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const render = function () {
            toggle.setAttribute('aria-label', playing ? 'Jeda putar otomatis banner' : 'Putar otomatis banner');
            toggle.querySelector('i').className = 'bi bi-' + (playing ? 'pause-fill' : 'play-fill');
        };
        toggle.addEventListener('click', function () { playing = !playing; render(); });
        setInterval(function () {
            if (playing && !document.hidden && !promo.matches(':hover') && !promo.querySelector('.carousel-item :focus, [data-bs-slide]:focus-visible')) {
                carousel.next();
            }
        }, 6000);
        render();
    }

    // Keranjang: tombol simpan muncul setelah jumlah diubah (halaman tidak berpindah sendiri)
    document.querySelectorAll('.cart-qty-form').forEach(function (form) {
        const input = form.querySelector('input[name="quantity"]');
        const save = form.querySelector('.cart-save');
        const initial = input.value;
        const update = function () { save.classList.toggle('d-none', input.value === initial); };
        input.addEventListener('input', update);
        input.addEventListener('change', update);
        update();
    });
})();
