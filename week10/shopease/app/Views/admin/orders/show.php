<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
$payment  = $order['payment'];
$shipment = $order['shipment'];
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <a href="<?= site_url('admin/pesanan') ?>" class="small"><i class="bi bi-arrow-left"></i> Daftar pesanan</a>
        <div class="text-muted small">Dibuat <?= tanggal($order['created_at']) ?> &middot; diperbarui <?= tanggal($order['updated_at']) ?></div>
    </div>
    <div class="fs-5"><?= status_badge($order['status']) ?></div>
</div>

<div class="row g-4">
    <div class="col-xl-7">
        <div class="card mb-4">
            <div class="card-header">Rincian Barang</div>
            <?= $this->include('partials/order_items') ?>
        </div>

        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-person"></i> Customer &amp; Alamat</div>
            <div class="card-body small">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="text-muted">Akun</div>
                        <?php if (has_role('admin')): ?>
                            <a href="<?= site_url('admin/pelanggan/' . $order['user_id']) ?>" class="fw-semibold"><?= esc($order['customer_name']) ?></a>
                        <?php else: ?>
                            <span class="fw-semibold"><?= esc($order['customer_name']) ?></span>
                        <?php endif ?>
                        <div><?= esc($order['customer_email']) ?></div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted">Dikirim ke</div>
                        <div class="fw-semibold"><?= esc($order['recipient_name']) ?> (<?= esc($order['phone']) ?>)</div>
                        <div><?= esc($order['shipping_address']) ?></div>
                    </div>
                    <?php if ($order['notes']): ?>
                        <div class="col-12"><div class="text-muted">Catatan</div><?= nl2br(esc(trim($order['notes']))) ?></div>
                    <?php endif ?>
                </div>
            </div>
        </div>

        <?php if (has_role('admin') && in_array($order['status'], \App\Models\OrderModel::CANCELLABLE, true)): ?>
            <div class="card border border-danger-subtle">
                <div class="card-body">
                    <h2 class="h6 text-danger">Batalkan pesanan</h2>
                    <p class="small text-muted">Stok seluruh barang pada pesanan ini akan dikembalikan.</p>
                    <form action="<?= site_url('admin/pesanan/' . $order['id'] . '/batal') ?>" method="post" class="input-group input-group-sm" onsubmit="return confirm('Batalkan pesanan ini?')">
                        <?= csrf_field() ?>
                        <input type="text" name="reason" class="form-control" placeholder="Alasan pembatalan" aria-label="Alasan pembatalan" maxlength="255">
                        <button type="submit" class="btn btn-danger">Batalkan</button>
                    </form>
                </div>
            </div>
        <?php endif ?>
    </div>

    <div class="col-xl-5">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between"><span><i class="bi bi-credit-card"></i> Pembayaran</span><?= $payment ? payment_badge($payment['status']) : '' ?></div>
            <div class="card-body">
                <?php if ($payment === null): ?>
                    <p class="small text-muted mb-0">Customer belum mengunggah bukti pembayaran.</p>
                <?php else: ?>
                    <div class="small mb-3">
                        Jumlah tagihan: <strong><?= rupiah($payment['amount']) ?></strong><br>
                        Dari: <?= esc($payment['bank_name']) ?> a.n. <?= esc($payment['account_name']) ?><br>
                        Diunggah: <?= tanggal($payment['updated_at']) ?>
                        <?php if ($payment['verified_at']): ?><br>Diputuskan: <?= tanggal($payment['verified_at']) ?><?php endif ?>
                        <?php if ($payment['note']): ?><br>Catatan: <?= esc($payment['note']) ?><?php endif ?>
                    </div>
                    <a href="<?= site_url('bukti-bayar/' . $payment['id']) ?>" target="_blank">
                        <img src="<?= site_url('bukti-bayar/' . $payment['id']) ?>" class="proof-img mb-3" alt="Bukti pembayaran">
                    </a>
                    <?php if ($payment['status'] === 'waiting' && $order['status'] === 'waiting'): ?>
                        <?php if (has_role('admin')): ?>
                            <?= $this->setData(['payment' => $payment])->include('admin/partials/payment_actions') ?>
                        <?php else: ?>
                            <div class="alert alert-info small mb-0">Menunggu verifikasi oleh administrator.</div>
                        <?php endif ?>
                    <?php endif ?>
                <?php endif ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between"><span><i class="bi bi-truck"></i> Pengiriman</span><?= shipment_badge($shipment['status'] ?? null) ?></div>
            <div class="card-body">
                <?php if ($shipment['shipped_at']): ?>
                    <p class="small mb-2">Dikirim: <?= tanggal($shipment['shipped_at']) ?><?= $shipment['delivered_at'] ? ' &middot; Diterima: ' . tanggal($shipment['delivered_at']) : '' ?></p>
                <?php endif ?>
                <?= $this->setData(['shipment' => $shipment, 'orderStatus' => $order['status']])->include('admin/partials/shipment_form') ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
