<?= $this->extend('layouts/frontend') ?>
<?php
$status   = $order['status'];
$payment  = $order['payment'];
$shipment = $order['shipment'];
$progress = ['pending' => 1, 'waiting' => 2, 'processing' => 3, 'shipped' => 4, 'completed' => 5][$status] ?? 0;
$steps    = [
    ['Dipesan', 'bag-check'],
    ['Dibayar', 'credit-card'],
    ['Diproses', 'box-seam'],
    ['Dikirim', 'truck'],
    ['Selesai', 'house-check'],
];
$head     = [
    'eyebrow' => 'Pesanan',
    'heading' => $order['invoice'],
    'text'    => 'Dibuat ' . tanggal($order['created_at']),
    'crumbs'  => [['Pesanan Saya', 'pesanan'], [$order['invoice'], null]],
];
?>

<?= $this->section('hero') ?>
<?= $this->setData(['head' => $head])->include('partials/page_head') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="text-center mb-4"><span class="fs-5"><?= status_badge($status) ?></span></div>

<?php if ($status !== 'cancelled'): ?>
    <div class="card mb-4">
        <div class="card-body">
            <ol class="order-steps list-unstyled mb-0">
                <?php foreach ($steps as $i => [$label, $icon]): ?>
                    <li class="step<?= $i < $progress ? ' done' : '' ?>"<?= $i === $progress - 1 ? ' aria-current="step"' : '' ?>>
                        <div class="dot"><i class="bi bi-<?= $icon ?>"></i></div><?= $label ?>
                        <span class="visually-hidden"><?= $i < $progress ? '(selesai)' : '(belum)' ?></span>
                    </li>
                <?php endforeach ?>
            </ol>
        </div>
    </div>
<?php else: ?>
    <div class="alert alert-danger"><i class="bi bi-x-circle"></i> Pesanan ini dibatalkan. Stok produk telah dikembalikan.</div>
<?php endif ?>

<div class="row g-4 g-lg-5">
    <div class="col-lg-7">
        <div class="card mb-4">
            <div class="card-header">Rincian Barang</div>
            <?= $this->include('partials/order_items') ?>
        </div>

        <div class="card">
            <div class="card-header"><i class="bi bi-truck"></i> Pengiriman</div>
            <div class="card-body">
                <div class="row small g-3">
                    <div class="col-sm-6">
                        <div class="text-muted">Penerima</div>
                        <div class="fw-semibold"><?= esc($order['recipient_name']) ?> (<?= esc($order['phone']) ?>)</div>
                        <div><?= esc($order['shipping_address']) ?></div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted">Kurir</div>
                        <div class="fw-semibold"><?= esc(courier_name($shipment['courier'] ?? null)) ?></div>
                        <div class="text-muted mt-2">No. resi</div>
                        <div class="fw-semibold"><?= esc($shipment['tracking_number'] ?? 'Belum tersedia') ?></div>
                        <div class="mt-2"><?= shipment_badge($shipment['status'] ?? null) ?></div>
                    </div>
                    <?php if ($order['notes']): ?>
                        <div class="col-12"><div class="text-muted">Catatan</div><?= nl2br(esc(trim($order['notes']))) ?></div>
                    <?php endif ?>
                </div>

                <?php if ($status === 'shipped'): ?>
                    <hr>
                    <form action="<?= site_url('pesanan/' . $order['invoice'] . '/diterima') ?>" method="post" onsubmit="return confirm('Pastikan barang sudah kamu terima dengan baik. Lanjutkan?')">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-success"><i class="bi bi-check2-circle"></i> Pesanan Sudah Diterima</button>
                    </form>
                <?php endif ?>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-header"><i class="bi bi-credit-card"></i> Pembayaran</div>
            <div class="card-body">
                <?php if ($payment !== null): ?>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small text-muted">Status pembayaran</span><?= payment_badge($payment['status']) ?>
                    </div>
                    <?php if ($payment['status'] === 'rejected'): ?>
                        <div class="alert alert-danger small">
                            <strong>Pembayaran ditolak.</strong> <?= esc($payment['note'] ?? '') ?><br>Silakan unggah bukti pembayaran yang benar.
                        </div>
                    <?php endif ?>
                    <div class="small mb-3">
                        Dari: <?= esc($payment['bank_name']) ?> a.n. <?= esc($payment['account_name']) ?><br>
                        Diunggah: <?= tanggal($payment['updated_at']) ?>
                        <?php if ($payment['verified_at']): ?><br>Diverifikasi: <?= tanggal($payment['verified_at']) ?><?php endif ?>
                    </div>
                    <a href="<?= site_url('bukti-bayar/' . $payment['id']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary mb-3"><i class="bi bi-image"></i> Lihat bukti</a>
                <?php endif ?>

                <?php if ($status === 'pending'): ?>
                    <p class="small mb-2">Transfer <strong class="text-primary fs-6"><?= rupiah($order['total']) ?></strong> ke salah satu rekening berikut, lalu unggah buktinya:</p>
                    <ul class="list-group mb-3">
                        <?php foreach ($bankAccounts as $b): ?>
                            <li class="list-group-item small"><strong><?= esc($b['bank']) ?></strong> <?= esc($b['number']) ?><br><span class="text-muted">a.n. <?= esc($b['holder']) ?></span></li>
                        <?php endforeach ?>
                    </ul>

                    <form action="<?= site_url('pesanan/' . $order['invoice'] . '/bayar') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <div class="row g-2 mb-2">
                            <div class="col-sm-5">
                                <label class="form-label small" for="bank_name">Bank pengirim</label>
                                <input type="text" class="form-control form-control-sm<?= invalid_class('bank_name') ?>" id="bank_name" name="bank_name" value="<?= form_value('bank_name') ?>" placeholder="mis. BCA" required maxlength="50">
                            </div>
                            <div class="col-sm-7">
                                <label class="form-label small" for="account_name">Nama pemilik rekening</label>
                                <input type="text" class="form-control form-control-sm<?= invalid_class('account_name') ?>" id="account_name" name="account_name" autocomplete="name" value="<?= form_value('account_name', null, (string) session('name')) ?>" required maxlength="100">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small" for="proof">Bukti transfer</label>
                            <input type="file" class="form-control form-control-sm<?= invalid_class('proof') ?>" id="proof" name="proof" accept="image/jpeg,image/png,image/webp" required>
                            <div class="form-text">Format JPG, PNG, atau WEBP. Maksimal <?= (int) ($maxUploadKb / 1024) ?> MB.</div>
                            <?= field_error('proof') ?>
                        </div>
                        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-upload"></i> Kirim Bukti Pembayaran</button>
                    </form>
                    <hr>
                    <?= post_button('pesanan/' . $order['invoice'] . '/batal', 'Batalkan Pesanan', 'Batalkan pesanan ' . $order['invoice'] . '?', 'btn-outline-danger', 'x-circle') ?>
                <?php elseif ($status === 'waiting'): ?>
                    <div class="alert alert-info small mb-0"><i class="bi bi-hourglass-split"></i> Bukti pembayaran sedang diperiksa admin.</div>
                <?php elseif ($status === 'cancelled'): ?>
                    <p class="small text-muted mb-0">Pesanan dibatalkan.</p>
                <?php else: ?>
                    <div class="alert alert-success small mb-0"><i class="bi bi-check-circle"></i> Pembayaran telah diterima.</div>
                <?php endif ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
