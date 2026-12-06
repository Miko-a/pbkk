/* TIKETIN - perilaku UI ringan (tanpa dependensi selain Bootstrap) */
(function () {
  'use strict';

  var rupiah = function (n) { return 'Rp' + Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.'); };
  window.tkRupiah = rupiah;

  // Konfirmasi sebelum aksi berbahaya: <form data-confirm="Yakin?">
  document.addEventListener('submit', function (e) {
    var msg = e.target.getAttribute && e.target.getAttribute('data-confirm');
    if (msg && !window.confirm(msg)) { e.preventDefault(); }
  });

  // Countdown: <span data-countdown="2026-12-06T13:00:00+07:00">
  document.querySelectorAll('[data-countdown]').forEach(function (el) {
    var end = new Date(el.getAttribute('data-countdown')).getTime();
    var tick = function () {
      var s = Math.floor((end - Date.now()) / 1000);
      if (s <= 0) {
        el.textContent = 'Waktu habis';
        el.classList.add('late');
        document.dispatchEvent(new CustomEvent('tk:expired'));
        return false;
      }
      var m = Math.floor(s / 60), r = s % 60;
      el.textContent = (m < 10 ? '0' : '') + m + ':' + (r < 10 ? '0' : '') + r;
      el.classList.toggle('late', s < 120);
      return true;
    };
    if (tick()) { var t = setInterval(function () { if (!tick()) { clearInterval(t); } }, 1000); }
  });

  // Stepper jumlah tiket + total otomatis (halaman detail acara)
  var form = document.getElementById('ticketForm');
  if (form) {
    var update = function () {
      var total = 0, count = 0;
      form.querySelectorAll('.ticket-option').forEach(function (box) {
        var input = box.querySelector('input[type=number]');
        if (!input) { return; }
        var q = parseInt(input.value, 10) || 0;
        total += q * parseFloat(box.getAttribute('data-price'));
        count += q;
        box.classList.toggle('selected', q > 0);
      });
      var t = document.getElementById('subtotal'), b = document.getElementById('checkoutBtn');
      if (t) { t.textContent = rupiah(total); }
      if (b) { b.disabled = count === 0; }
    };
    form.addEventListener('click', function (e) {
      var btn = e.target.closest('[data-step]');
      if (!btn) { return; }
      var input = btn.parentElement.querySelector('input');
      var max = parseInt(input.max, 10) || 0, v = parseInt(input.value, 10) || 0;
      v = Math.min(max, Math.max(0, v + parseInt(btn.getAttribute('data-step'), 10)));
      input.value = v;
      update();
    });
    form.addEventListener('input', function (e) {
      if (e.target.matches('input[type=number]')) {
        var max = parseInt(e.target.max, 10) || 0;
        e.target.value = Math.min(max, Math.max(0, parseInt(e.target.value, 10) || 0));
        update();
      }
    });
    update();
  }

  // Salin teks: <button data-copy="123">
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-copy]');
    if (!b) { return; }
    var text = b.getAttribute('data-copy');
    var done = function () { var o = b.innerHTML; b.innerHTML = '<i class="bi bi-check2"></i> Tersalin'; setTimeout(function () { b.innerHTML = o; }, 1500); };
    if (navigator.clipboard) { navigator.clipboard.writeText(text).then(done); } else { var t = document.createElement('textarea'); t.value = text; document.body.appendChild(t); t.select(); document.execCommand('copy'); t.remove(); done(); }
  });

  // Pratinjau poster sebelum unggah
  var poster = document.getElementById('posterInput');
  if (poster) {
    poster.addEventListener('change', function () {
      var f = poster.files[0], img = document.getElementById('posterPreview');
      if (f && img) { img.src = URL.createObjectURL(f); }
    });
  }


  // Tiket miring mengikuti kursor (hanya pointer halus & tanpa "kurangi gerak")
  var calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var fine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  if (fine && !calm) {
    document.querySelectorAll('[data-tilt]').forEach(function (el) {
      el.addEventListener('pointermove', function (e) {
        var r = el.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
        el.style.setProperty('--ry', (x * 5).toFixed(2) + 'deg');
        el.style.setProperty('--rx', (-y * 4).toFixed(2) + 'deg');
      });
      el.addEventListener('pointerleave', function () { el.style.removeProperty('--ry'); el.style.removeProperty('--rx'); });
    });
  }

  // Angka menghitung naik saat terlihat: <b data-count="120">
  var counters = document.querySelectorAll('[data-count]');
  if (counters.length && !calm && 'IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) { return; }
        io.unobserve(en.target);
        var el = en.target, end = parseInt(el.getAttribute('data-count'), 10) || 0, t0 = performance.now(), dur = 900;
        var step = function (t) {
          var p = Math.min(1, (t - t0) / dur), v = Math.round(end * (1 - Math.pow(1 - p, 3)));
          el.textContent = v.toLocaleString('id-ID');
          if (p < 1) { requestAnimationFrame(step); }
        };
        requestAnimationFrame(step);
      });
    }, {threshold: .4});
    counters.forEach(function (c) { io.observe(c); });
  }

  // Sidebar mobile
  var toggle = document.getElementById('sidebarToggle'), sb = document.getElementById('sidebar');
  if (toggle && sb) {
    toggle.addEventListener('click', function () { sb.classList.toggle('open'); });
    document.addEventListener('click', function (e) { if (sb.classList.contains('open') && !sb.contains(e.target) && !toggle.contains(e.target)) { sb.classList.remove('open'); } });
  }

  // Nonaktifkan tombol submit setelah diklik (cegah klik ganda pada transaksi)
  document.addEventListener('submit', function (e) {
    if (e.defaultPrevented) { return; }
    e.target.querySelectorAll('button[type=submit][data-once]').forEach(function (b) { setTimeout(function () { b.disabled = true; }, 0); });
  });
})();
