<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>
<div class="page-head">
    <div><h1>Booking <?= esc($booking['booking_code']) ?></h1><div class="text-muted small">Dibuat <?= waktu($booking['booking_date']) ?></div></div>
    <div class="d-flex gap-2 align-items-center"><span class="fs-5"><?= status_badge($booking['status']) ?></span><a class="btn btn-outline-secondary" href="<?= site_url('admin/bookings') ?>"><i class="bi bi-arrow-left me-1"></i> Kembali</a></div>
</div>
<div class="row g-4">
    <div class="col-xl-7">
        <div class="card mb-4"><div class="card-header">Pembeli & Acara</div><div class="card-body"><div class="row g-3 small">
            <div class="col-md-6"><div class="text-muted">Pembeli</div><div class="fw-semibold"><?= esc($booking['buyer_name']) ?></div><div><?= esc($booking['buyer_email']) ?></div><div><?= esc($booking['buyer_phone'] ?? '') ?></div></div>
            <div class="col-md-6"><div class="text-muted">Acara</div><div class="fw-semibold"><?= esc($booking['event_name']) ?></div><div><?= tgl($booking['event_date']) ?> · <?= esc($booking['venue']) ?></div></div>
            <?php if ($booking['status'] === 'pending') : ?><div class="col-12"><div class="text-muted">Batas pembayaran</div><div class="fw-semibold"><?= waktu($booking['expired_at']) ?></div></div><?php endif ?>
        </div></div></div>

        <div class="card mb-4"><div class="card-header">Rincian</div><div class="table-responsive"><table class="table mb-0 align-middle">
            <thead><tr><th>Tiket</th><th class="text-center">Qty</th><th class="text-end">Harga (snapshot)</th><th class="text-end">Subtotal</th></tr></thead><tbody>
            <?php foreach ($booking['items'] as $it) : ?><tr><td><?= esc($it['ticket_name']) ?></td><td class="text-center"><?= (int) $it['quantity'] ?></td><td class="text-end"><?= rupiah($it['unit_price']) ?></td><td class="text-end"><?= rupiah($it['subtotal']) ?></td></tr><?php endforeach ?></tbody>
            <tfoot><tr><td colspan="3" class="text-end text-muted">Biaya admin</td><td class="text-end"><?= rupiah($booking['admin_fee']) ?></td></tr>
                <?php if ((float) $booking['discount'] > 0) : ?><tr><td colspan="3" class="text-end text-muted">Diskon</td><td class="text-end">−<?= rupiah($booking['discount']) ?></td></tr><?php endif ?>
                <tr><td colspan="3" class="text-end fw-semibold">Total</td><td class="text-end fw-bold"><?= rupiah($booking['total_amount']) ?></td></tr></tfoot></table></div></div>

        <?php if ($booking['tickets']) : ?>
        <div class="card"><div class="card-header">E-Ticket (<?= count($booking['tickets']) ?>)</div><div class="table-responsive"><table class="table mb-0 align-middle small">
            <thead><tr><th>Kode</th><th>Peserta</th><th>Kategori</th><th>Status</th></tr></thead><tbody>
            <?php foreach ($booking['tickets'] as $t) : ?><tr><td class="ticket-code"><?= esc($t['ticket_code']) ?></td><td><?= esc($t['attendee_name']) ?></td><td><?= esc($t['ticket_name']) ?></td><td><?= status_badge($t['status']) ?></td></tr><?php endforeach ?></tbody></table></div></div>
        <?php endif ?>
    </div>

    <div class="col-xl-5"><div class="card"><div class="card-header">Pembayaran</div>
        <?php if (! $booking['payments']) : ?><div class="empty py-4">Belum ada percobaan pembayaran.</div><?php else : ?>
        <ul class="list-group list-group-flush">
            <?php foreach ($booking['payments'] as $p) : ?><li class="list-group-item">
                <div class="d-flex justify-content-between gap-2"><span class="fw-semibold"><?= esc($p['payment_reference']) ?></span><?= status_badge($p['payment_status']) ?></div>
                <div class="small text-muted"><?= esc(\App\Services\PaymentService::methodLabel($p['payment_method'])) ?> · <?= rupiah($p['amount']) ?> · <?= waktu($p['paid_at'] ?: $p['created_at']) ?></div>
                <?php if ($p['payment_status'] === 'pending') : ?>
                    <div class="d-flex gap-2 mt-2">
                        <form action="<?= site_url('admin/payments/' . $p['id'] . '/verify') ?>" method="post" data-confirm="Tandai pembayaran ini LUNAS dan terbitkan e-ticket?"><?= csrf_field() ?><button class="btn btn-sm btn-success" type="submit"><i class="bi bi-check2-circle me-1"></i> Verifikasi</button></form>
                        <form action="<?= site_url('admin/payments/' . $p['id'] . '/reject') ?>" method="post" data-confirm="Tolak pembayaran ini?"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" type="submit">Tolak</button></form>
                    </div>
                <?php endif ?>
            </li><?php endforeach ?>
        </ul><?php endif ?>
    </div></div>
</div>
<?= $this->endSection() ?>
