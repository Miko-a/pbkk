<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>
<div class="page-head"><h1>Data Pembayaran</h1></div>
<form class="card card-body mb-3" method="get"><div class="row g-2 align-items-end">
    <div class="col-md-6"><label class="form-label" for="q">Cari</label><input class="form-control" id="q" name="q" value="<?= esc((string) service('request')->getGet('q')) ?>" placeholder="Referensi, kode booking, nama"></div>
    <div class="col-md-3"><label class="form-label" for="status">Status</label><select class="form-select" id="status" name="status"><option value="">Semua</option>
        <?php foreach (['pending' => 'Menunggu', 'paid' => 'Lunas', 'failed' => 'Gagal', 'expired' => 'Kedaluwarsa', 'refunded' => 'Refund'] as $k => $l) : ?><option value="<?= $k ?>" <?= service('request')->getGet('status') === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach ?></select></div>
    <div class="col-md-3 d-flex gap-2"><button class="btn btn-primary flex-grow-1" type="submit">Filter</button><a class="btn btn-outline-secondary" href="<?= site_url('admin/payments') ?>" aria-label="Reset"><i class="bi bi-x-lg"></i></a></div>
</div></form>
<div class="card">
<?php if (! $payments) : ?><div class="empty"><i class="bi bi-credit-card"></i>Tidak ada pembayaran.</div><?php else : ?>
<div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead><tr><th>Referensi</th><th>Booking</th><th>Pembeli</th><th>Metode</th><th class="text-end">Jumlah</th><th>Status</th><th>Waktu</th><th></th></tr></thead><tbody>
    <?php foreach ($payments as $p) : ?><tr>
        <td class="fw-semibold small"><?= esc($p['payment_reference']) ?></td>
        <td><a class="text-decoration-none" href="<?= site_url('admin/bookings/' . $p['booking_code']) ?>"><?= esc($p['booking_code']) ?></a><div class="small text-muted text-truncate" style="max-width:160px"><?= esc($p['event_name']) ?></div></td>
        <td class="small"><?= esc($p['buyer_name']) ?></td><td class="small"><?= esc(\App\Services\PaymentService::methodLabel($p['payment_method'])) ?></td>
        <td class="text-end"><?= rupiah($p['amount']) ?></td><td><?= status_badge($p['payment_status']) ?></td>
        <td class="small text-nowrap"><?= waktu($p['paid_at'] ?: $p['created_at']) ?></td>
        <td class="text-end text-nowrap"><?php if ($p['payment_status'] === 'pending') : ?>
            <form class="d-inline" action="<?= site_url('admin/payments/' . $p['id'] . '/verify') ?>" method="post" data-confirm="Tandai pembayaran ini LUNAS dan terbitkan e-ticket?"><?= csrf_field() ?><button class="btn btn-sm btn-success" type="submit">Verifikasi</button></form>
            <form class="d-inline" action="<?= site_url('admin/payments/' . $p['id'] . '/reject') ?>" method="post" data-confirm="Tolak pembayaran ini?"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" type="submit">Tolak</button></form>
            <?php elseif ($p['payment_status'] === 'paid') : ?><a class="btn btn-sm btn-outline-primary" href="<?= site_url('customer/payments/' . $p['payment_reference'] . '/receipt') ?>">Bukti</a><?php endif ?></td></tr><?php endforeach ?></tbody></table></div>
<?php endif ?>
</div>
<div class="mt-3"><?= $pager->links($pagerGroup, 'bootstrap') ?></div>
<?= $this->endSection() ?>
