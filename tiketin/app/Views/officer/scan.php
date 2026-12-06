<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('head') ?>
<script src="<?= base_url('assets/vendor/html5-qrcode/html5-qrcode.min.js') ?>"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $pct = $stats['issued'] > 0 ? round($stats['attended'] / $stats['issued'] * 100) : 0; ?>
<div class="page-head">
    <div><span class="eyebrow">Petugas pintu masuk</span><h1>Scan Tiket</h1></div>
    <a class="btn btn-outline-primary" href="<?= site_url('officer/checkins') ?>"><i class="bi bi-journal-text me-1"></i> Buku Check-in</a>
</div>

<?php if (! $events) : ?>
    <div class="card"><div class="empty"><i class="bi bi-calendar-x"></i>Anda belum ditugaskan pada acara apa pun. Hubungi admin atau organizer.</div></div>
<?php else : ?>
<form method="get" class="card card-body mb-4">
    <div class="row g-2 align-items-end"><div class="col-lg-8">
        <label class="form-label" for="event_id">Acara yang dijaga</label>
        <select class="form-select" id="event_id" name="event_id" onchange="this.form.submit()">
            <?php foreach ($events as $e) : ?><option value="<?= (int) $e['id'] ?>" <?= (int) $selected === (int) $e['id'] ? 'selected' : '' ?>><?= esc($e['event_name']) ?> — <?= tgl($e['event_date'], true) ?><?= $e['event_date'] === date('Y-m-d') ? ' (hari ini)' : '' ?></option><?php endforeach ?>
        </select></div></div>
</form>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="viewfinder mb-3" id="vf">
            <div id="reader" aria-label="Kamera pemindai QR"></div>
        </div>
        <div class="d-flex flex-wrap gap-2 mb-3">
            <button class="btn btn-accent" id="startBtn" type="button"><i class="bi bi-camera-video me-1"></i> Mulai Kamera</button>
            <button class="btn btn-outline-secondary d-none" id="stopBtn" type="button"><i class="bi bi-stop-circle me-1"></i> Hentikan</button>
        </div>
        <div class="form-text mb-4">Kamera memerlukan izin browser dan koneksi aman (HTTPS atau localhost).</div>

        <form id="manualForm" class="card card-body">
            <label class="form-label" for="code">Atau ketik kode tiket</label>
            <div class="input-group">
                <input class="form-control mono" id="code" placeholder="TKT-XXXXXXXXXX" autocomplete="off" autocapitalize="characters" spellcheck="false" required>
                <button class="btn btn-primary" type="submit">Validasi</button>
            </div>
        </form>
    </div>

    <div class="col-lg-6">
        <div id="result" class="gate-result is-idle" role="status" aria-live="assertive">
            <i class="bi bi-upc-scan fs-1"></i>
            <div class="mt-2">Arahkan QR Code ke kamera<br><span class="small">atau ketik kode tiket, lalu hasilnya tampil di sini.</span></div>
        </div>

        <div class="card gate-count mt-4"><div class="card-body">
            <div class="d-flex justify-content-between align-items-end">
                <div><div class="mono small text-muted">SUDAH MASUK</div>
                    <div class="gate-big"><span id="statAttended"><?= (int) $stats['attended'] ?></span><small> / <span id="statIssued"><?= (int) $stats['issued'] ?></span> tiket</small></div></div>
                <div class="gate-big" id="statPct"><?= $pct ?>%</div>
            </div>
            <div class="progress mt-2" role="progressbar" aria-label="Persentase kehadiran" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100"><div class="progress-bar bg-success" id="statBar" style="width:<?= $pct ?>%"></div></div>
        </div></div>

        <div class="card mt-4">
            <div class="card-header">Catatan Terakhir</div>
            <ul class="ledger-list list-group list-group-flush" id="recent">
                <?php foreach ($recent as $r) : ?>
                    <li class="list-group-item"><span class="t"><?= date('H:i:s', strtotime($r['checkin_time'])) ?></span><span class="n"><b><?= esc($r['attendee_name']) ?></b><small><?= esc($r['ticket_code']) ?> · <?= esc($r['ticket_name']) ?></small></span><?= status_badge($r['status']) ?></li>
                <?php endforeach ?>
                <?php if (! $recent) : ?><li class="list-group-item text-muted small" id="recentEmpty">Belum ada check-in.</li><?php endif ?>
            </ul>
        </div>
    </div>
</div>
<?php endif ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if ($events) : ?>
<script>
(function () {
  var EVENT_ID = <?= (int) $selected ?>, URL = <?= json_encode(site_url('officer/validate')) ?>;
  var csrfName = <?= json_encode(csrf_token()) ?>, csrf = <?= json_encode(csrf_hash()) ?>;
  var result = document.getElementById('result'), vf = document.getElementById('vf'), busy = false, scanner = null;
  var calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var STAMP = {success: 'Diterima', used: 'Sudah dipakai', wrong_event: 'Acara lain', not_found: 'Tidak dikenal', unpaid: 'Belum lunas', cancelled: 'Dibatalkan', invalid: 'Tidak valid', forbidden: 'Ditolak', error: 'Gagal'};
  var esc = function (s) { var d = document.createElement('div'); d.textContent = s == null ? '' : s; return d.innerHTML; };
  var beep = function (ok) { try { var c = new (window.AudioContext || window.webkitAudioContext)(), o = c.createOscillator(), g = c.createGain(); o.frequency.value = ok ? 880 : 200; o.type = ok ? 'sine' : 'square'; g.gain.value = .07; o.connect(g); g.connect(c.destination); o.start(); setTimeout(function () { o.stop(); c.close(); }, ok ? 140 : 360); } catch (e) {} };

  function show(d) {
    var t = d.ticket || {}, ok = !!d.ok;
    result.className = 'gate-result ' + (ok ? 'is-ok' : 'is-bad') + (!ok && !calm ? ' shake' : '');
    result.innerHTML = '<span class="gr-stamp">' + esc(STAMP[d.code] || (ok ? 'Diterima' : 'Ditolak')) + '</span>' +
      '<div class="gr-msg">' + esc(d.message) + '</div>' +
      (t.attendee ? '<div class="gr-name">' + esc(t.attendee) + '</div><div class="gr-meta">' + esc(t.category || '') + ' · ' + esc(t.ticket_code || '') + (t.checkin_time ? ' · ' + esc(t.checkin_time) : '') + '</div>' : '');
    beep(ok);
    if (navigator.vibrate) { navigator.vibrate(ok ? 60 : [90, 60, 90]); }
    if (d.stats) {
      var pct = d.stats.issued > 0 ? Math.round(d.stats.attended / d.stats.issued * 100) : 0;
      document.getElementById('statAttended').textContent = d.stats.attended;
      document.getElementById('statIssued').textContent = d.stats.issued;
      document.getElementById('statPct').textContent = pct + '%';
      document.getElementById('statBar').style.width = pct + '%';
    }
    if (d.recent) {
      document.getElementById('recent').innerHTML = d.recent.length ? d.recent.map(function (r) {
        var ok2 = r.status === 'success';
        return '<li class="list-group-item"><span class="t">' + esc((r.checkin_time || '').substr(11, 8)) + '</span><span class="n"><b>' + esc(r.attendee_name) + '</b><small>' + esc(r.ticket_code) + ' · ' + esc(r.ticket_name) + '</small></span><span class="tk-badge ' + (ok2 ? 'is-success' : 'is-danger') + '">' + (ok2 ? 'Berhasil' : 'Ditolak') + '</span></li>';
      }).join('') : '<li class="list-group-item text-muted small">Belum ada check-in.</li>';
    }
  }

  function send(code) {
    if (busy || !code) { return; }
    busy = true;
    var body = new URLSearchParams({event_id: EVENT_ID, code: code}); body.append(csrfName, csrf);
    fetch(URL, {method: 'POST', body: body, credentials: 'same-origin', headers: {'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json'}})
      .then(function (r) { return r.json(); })
      .then(function (d) { if (d.csrf) { csrf = d.csrf; } show(d); })
      .catch(function () { show({ok: false, code: 'error', message: 'Gagal terhubung ke server. Periksa koneksi internet.'}); })
      .finally(function () { setTimeout(function () { busy = false; }, 1800); });
  }

  document.getElementById('manualForm').addEventListener('submit', function (e) {
    e.preventDefault();
    var i = document.getElementById('code'); send(i.value.trim()); i.value = ''; i.focus();
  });

  var startBtn = document.getElementById('startBtn'), stopBtn = document.getElementById('stopBtn');
  startBtn.addEventListener('click', function () {
    if (typeof Html5Qrcode === 'undefined') { show({ok: false, code: 'error', message: 'Pustaka pemindai gagal dimuat. Gunakan input manual.'}); return; }
    scanner = scanner || new Html5Qrcode('reader');
    scanner.start({facingMode: 'environment'}, {fps: 10, qrbox: {width: 240, height: 240}}, function (text) { send(text); }, function () {})
      .then(function () { startBtn.classList.add('d-none'); stopBtn.classList.remove('d-none'); vf.classList.add('is-live'); })
      .catch(function (err) { show({ok: false, code: 'error', message: 'Kamera tidak dapat dibuka: ' + err}); });
  });
  stopBtn.addEventListener('click', function () {
    if (scanner) { scanner.stop().then(function () { scanner.clear(); startBtn.classList.remove('d-none'); stopBtn.classList.add('d-none'); vf.classList.remove('is-live'); }); }
  });
})();
</script>
<?php endif ?>
<?= $this->endSection() ?>
