<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $pending = $booking['status'] === 'pending'; $paid = $booking['status'] === 'paid'; ?>
<div class="container py-4" style="max-width:1000px">
    <nav aria-label="breadcrumb"><ol class="breadcrumb small"><li class="breadcrumb-item"><a href="<?= site_url('customer/bookings') ?>">Pesanan</a></li><li class="breadcrumb-item active"><?= esc($booking['booking_code']) ?></li></ol></nav>

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
        <div><h1 class="h3 mb-1">Booking <?= esc($booking['booking_code']) ?></h1><div class="text-muted small">Dibuat <?= waktu($booking['booking_date']) ?></div></div>
        <div class="fs-5"><?= status_badge($booking['status']) ?></div>
    </div>

    <?php if ($pending) : ?>
        <div class="alert alert-warning d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div><i class="bi bi-clock-history me-1"></i> Bayar dalam <span class="countdown fs-5" data-countdown="<?= date('c', strtotime($booking['expired_at'])) ?>"></span> atau pesanan akan dibatalkan otomatis dan stok dilepas.</div>
        </div>
    <?php endif ?>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card mb-4">
                <div class="card-header">Detail Acara</div>
                <div class="card-body d-flex gap-3">
                    <img class="poster-thumb" style="width:96px;height:68px" src="<?= poster_url($booking['poster'], $booking['event_name']) ?>" alt="">
                    <div><a class="fw-semibold text-decoration-none" href="<?= site_url('events/' . $booking['slug']) ?>"><?= esc($booking['event_name']) ?></a>
                        <div class="small text-muted"><i class="bi bi-calendar-event me-1"></i><?= tgl($booking['event_date']) ?> · <?= jam($booking['start_time']) ?> WIB</div>
                        <div class="small text-muted"><i class="bi bi-geo-alt me-1"></i><?= esc($booking['venue']) ?></div></div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">Rincian Tiket</div>
                <div class="table-responsive"><table class="table mb-0 align-middle">
                    <thead><tr><th>Tiket</th><th class="text-center">Qty</th><th class="text-end">Harga</th><th class="text-end">Subtotal</th></tr></thead>
                    <tbody>
                    <?php foreach ($booking['items'] as $it) : $att = json_decode((string) $it['attendees'], true) ?: []; ?>
                        <tr><td><?= esc($it['ticket_name']) ?><?php if ($att) : ?><div class="small text-muted"><?= esc(implode(', ', array_filter(array_column($att, 'name')))) ?></div><?php endif ?></td>
                            <td class="text-center"><?= (int) $it['quantity'] ?></td><td class="text-end"><?= rupiah($it['unit_price']) ?></td><td class="text-end"><?= rupiah($it['subtotal']) ?></td></tr>
                    <?php endforeach ?>
                    </tbody>
                    <tfoot>
                        <tr><td colspan="3" class="text-end text-muted">Subtotal</td><td class="text-end"><?= rupiah($booking['subtotal']) ?></td></tr>
                        <tr><td colspan="3" class="text-end text-muted">Biaya admin</td><td class="text-end"><?= rupiah($booking['admin_fee']) ?></td></tr>
                        <?php if ((float) $booking['discount'] > 0) : ?><tr><td colspan="3" class="text-end text-muted">Diskon</td><td class="text-end text-success">−<?= rupiah($booking['discount']) ?></td></tr><?php endif ?>
                        <tr><td colspan="3" class="text-end fw-semibold">Total</td><td class="text-end amount" style="font-size:1.2rem"><?= rupiah($booking['total_amount']) ?></td></tr>
                    </tfoot></table></div>
            </div>

            <?php if ($booking['payments']) : ?>
            <div class="card">
                <div class="card-header">Riwayat Pembayaran</div>
                <div class="table-responsive"><table class="table mb-0 align-middle small">
                    <thead><tr><th>Referensi</th><th>Metode</th><th>Status</th><th>Waktu</th><th></th></tr></thead><tbody>
                    <?php foreach ($booking['payments'] as $p) : ?>
                        <tr><td class="fw-semibold"><?= esc($p['payment_reference']) ?></td><td><?= esc(\App\Services\PaymentService::methodLabel($p['payment_method'])) ?></td><td><?= status_badge($p['payment_status']) ?></td>
                            <td><?= waktu($p['paid_at'] ?: $p['created_at']) ?></td>
                            <td class="text-end"><?php if ($p['payment_status'] === 'pending' && $pending) : ?><a class="btn btn-sm btn-outline-primary" href="<?= site_url('customer/payments/' . $p['payment_reference']) ?>">Lanjutkan</a>
                                <?php elseif ($p['payment_status'] === 'paid') : ?><a class="btn btn-sm btn-outline-primary" href="<?= site_url('customer/payments/' . $p['payment_reference'] . '/receipt') ?>">Bukti</a><?php endif ?></td></tr>
                    <?php endforeach ?></tbody></table></div>
            </div>
            <?php endif ?>
        </div>

        <div class="col-lg-5">
            <?php if ($pending) : ?>
                <div class="card mb-3">
                    <div class="card-header">Pilih Metode Pembayaran</div>
                    <div class="card-body">
                        <form action="<?= site_url('customer/payments') ?>" method="post">
                            <?= csrf_field() ?><input type="hidden" name="booking_code" value="<?= esc($booking['booking_code']) ?>">
                            <div class="d-grid gap-2 mb-3">
                                <?php $i = 0; foreach ($methods as $k => $label) : ?>
                                    <label class="method-card"><input class="form-check-input mt-0" type="radio" name="payment_method" value="<?= esc($k) ?>" <?= $i++ === 0 ? 'checked' : '' ?> required>
                                        <i class="bi bi-<?= str_starts_with($k, 'va_') ? 'bank' : ($k === 'qris' ? 'qr-code' : ($k === 'ewallet' ? 'wallet2' : 'arrow-left-right')) ?> fs-5 text-primary"></i><span><?= esc($label) ?></span></label>
                                <?php endforeach ?>
                            </div>
                            <button class="btn btn-accent btn-lg w-100" type="submit" data-once>Bayar <?= rupiah($booking['total_amount']) ?></button>
                        </form>
                    </div>
                </div>
                <form action="<?= site_url('customer/bookings/' . $booking['booking_code'] . '/cancel') ?>" method="post" data-confirm="Batalkan pesanan ini? Stok tiket akan dikembalikan.">
                    <?= csrf_field() ?><button class="btn btn-outline-danger w-100" type="submit"><i class="bi bi-x-circle me-1"></i> Batalkan Pesanan</button>
                </form>
            <?php elseif ($paid) : ?>
                <div class="card border-success mb-3"><div class="card-body">
                    <div class="d-flex gap-2 align-items-center mb-2 text-success fw-semibold"><i class="bi bi-check-circle-fill fs-4"></i> Pembayaran berhasil</div>
                    <p class="small text-muted">E-ticket telah diterbitkan. Tunjukkan QR Code kepada petugas saat masuk.</p>
                    <a class="btn btn-primary w-100" href="<?= site_url('customer/tickets') ?>"><i class="bi bi-qr-code me-1"></i> Lihat E-Ticket (<?= count($booking['tickets']) ?>)</a>
                </div></div>
                <div class="card"><div class="card-header">Tiket</div><ul class="list-group list-group-flush">
                    <?php foreach ($booking['tickets'] as $t) : ?><li class="list-group-item d-flex justify-content-between align-items-center gap-2">
                        <div><div class="ticket-code"><?= esc($t['ticket_code']) ?></div><div class="small text-muted"><?= esc($t['attendee_name']) ?> · <?= esc($t['ticket_name']) ?></div></div>
                        <div class="text-end"><?= status_badge($t['status']) ?><div><a class="small" href="<?= site_url('customer/tickets/' . $t['ticket_code'] . '/pdf') ?>">PDF</a></div></div></li><?php endforeach ?>
                </ul></div>
            <?php else : ?>
                <div class="card"><div class="card-body text-center py-4">
                    <div class="fs-1 text-secondary"><i class="bi bi-slash-circle"></i></div>
                    <p class="mb-3">Pesanan ini berstatus <?= status_badge($booking['status']) ?> dan tidak dapat dibayar.</p>
                    <a class="btn btn-primary" href="<?= site_url('events/' . $booking['slug']) ?>">Pesan ulang</a>
                </div></div>
            <?php endif ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
