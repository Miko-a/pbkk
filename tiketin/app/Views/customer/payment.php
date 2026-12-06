<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4" style="max-width:900px">
    <div class="steps">
        <div class="step done"><b><i class="bi bi-check"></i></b> Pilih tiket</div><div class="sep"></div>
        <div class="step done"><b><i class="bi bi-check"></i></b> Data peserta</div><div class="sep"></div>
        <div class="step on"><b>3</b> Pembayaran</div><div class="sep"></div>
        <div class="step"><b>4</b> E-ticket</div>
    </div>

    <?php $state = $payment['payment_status']; ?>
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card"><div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div><div class="text-muted small">Total pembayaran</div><div class="amount"><?= rupiah($payment['amount']) ?></div></div>
                    <div class="text-end"><div class="text-muted small">Selesaikan dalam</div><div class="countdown fs-4" id="timer" data-countdown="<?= date('c', strtotime($payment['expired_at'])) ?>"></div></div>
                </div>

                <?php if ($state !== 'pending') : ?>
                    <div class="alert alert-secondary">Pembayaran ini berstatus <?= status_badge($state) ?>. <a href="<?= site_url('customer/bookings/' . $payment['booking_code']) ?>">Kembali ke pesanan</a></div>
                <?php else : ?>
                    <h2 class="h6 mb-3"><?= esc($info['title']) ?></h2>
                    <?php if ($info['type'] === 'va' || $info['type'] === 'transfer') : ?>
                        <div class="text-muted small mb-1"><?= $info['type'] === 'va' ? 'Nomor Virtual Account' : 'Rekening tujuan' ?></div>
                        <div class="va-box d-flex justify-content-between align-items-center gap-2 mb-3">
                            <span id="vaNumber"><?= esc($info['number']) ?></span>
                            <button class="btn btn-sm btn-outline-primary flex-none" style="font-family:var(--bs-body-font-family);letter-spacing:0" type="button" data-copy="<?= esc($info['type'] === 'va' ? $info['number'] : '1234567890') ?>"><i class="bi bi-clipboard"></i> Salin</button>
                        </div>
                    <?php else : ?>
                        <div class="text-center mb-3"><img src="<?= $info['qr_img'] ?>" alt="QR pembayaran" width="220" height="220" style="max-width:100%;background:#fff;padding:10px;border:1px solid var(--tk-line);border-radius:1rem"></div>
                    <?php endif ?>
                    <ol class="small text-muted ps-3 mb-0"><?php foreach ($info['steps'] as $s) : ?><li class="mb-1"><?= esc($s) ?></li><?php endforeach ?></ol>
                    <hr>
                    <div class="d-flex align-items-center gap-2 text-muted small" id="waiting"><span class="spinner-border spinner-border-sm"></span> Menunggu pembayaran… halaman akan diperbarui otomatis.</div>
                <?php endif ?>
            </div></div>

            <?php if ($sandbox && $state === 'pending') : ?>
                <div class="sandbox-box mt-3">
                    <div class="fw-semibold mb-1"><i class="bi bi-tools me-1"></i> Mode Sandbox</div>
                    <p class="small mb-2">Gateway pembayaran disimulasikan. Tombol di bawah mengirim callback bertanda tangan (HMAC) ke sistem, seperti yang dilakukan gateway sungguhan.</p>
                    <form class="d-flex flex-wrap gap-2" action="<?= site_url('customer/payments/' . $payment['payment_reference'] . '/simulate') ?>" method="post">
                        <?= csrf_field() ?>
                        <button class="btn btn-success" type="submit" name="result" value="paid" data-once><i class="bi bi-check2-circle me-1"></i> Simulasikan Bayar Berhasil</button>
                        <button class="btn btn-outline-danger" type="submit" name="result" value="failed"><i class="bi bi-x-circle me-1"></i> Simulasikan Gagal</button>
                    </form>
                </div>
            <?php endif ?>
        </div>

        <div class="col-lg-5">
            <div class="card"><div class="card-header">Ringkasan</div><div class="card-body small">
                <div class="d-flex justify-content-between mb-2"><span class="text-muted">Acara</span><span class="text-end fw-semibold"><?= esc($payment['event_name']) ?></span></div>
                <div class="d-flex justify-content-between mb-2"><span class="text-muted">Kode booking</span><span class="fw-semibold"><?= esc($payment['booking_code']) ?></span></div>
                <div class="d-flex justify-content-between mb-2"><span class="text-muted">Referensi</span><span class="fw-semibold"><?= esc($payment['payment_reference']) ?></span></div>
                <div class="d-flex justify-content-between"><span class="text-muted">Metode</span><span class="fw-semibold"><?= esc(\App\Services\PaymentService::methodLabel($payment['payment_method'])) ?></span></div>
                <hr>
                <a class="btn btn-outline-primary w-100" href="<?= site_url('customer/bookings/' . $payment['booking_code']) ?>"><i class="bi bi-arrow-left me-1"></i> Ganti metode / lihat pesanan</a>
            </div></div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if ($payment['payment_status'] === 'pending') : ?>
<script>
(function () {
  var url = <?= json_encode(site_url('customer/payments/' . $payment['payment_reference'] . '/status')) ?>;
  var poll = function () {
    fetch(url, {headers: {'X-Requested-With': 'XMLHttpRequest'}, credentials: 'same-origin'})
      .then(function (r) { return r.json(); })
      .then(function (d) {
        if (d.paid) { window.location = d.redirect; }
        else if (d.booking_status !== 'pending' || d.payment_status !== 'pending') { window.location.reload(); }
      }).catch(function () {});
  };
  setInterval(poll, 5000);
  document.addEventListener('tk:expired', function () { setTimeout(function () { window.location.reload(); }, 1500); });
})();
</script>
<?php endif ?>
<?= $this->endSection() ?>
