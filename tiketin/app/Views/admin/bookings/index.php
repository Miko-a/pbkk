<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>
<div class="page-head"><h1>Data Pemesanan</h1></div>
<form class="card card-body mb-3" method="get"><div class="row g-2 align-items-end">
    <div class="col-md-4"><label class="form-label" for="q">Cari</label><input class="form-control" id="q" name="q" value="<?= esc((string) service('request')->getGet('q')) ?>" placeholder="Kode booking, nama, email"></div>
    <div class="col-md-4"><label class="form-label" for="event_id">Acara</label><select class="form-select" id="event_id" name="event_id"><option value="">Semua acara</option>
        <?php foreach ($events as $e) : ?><option value="<?= (int) $e['id'] ?>" <?= (int) service('request')->getGet('event_id') === (int) $e['id'] ? 'selected' : '' ?>><?= esc($e['event_name']) ?></option><?php endforeach ?></select></div>
    <div class="col-md-2"><label class="form-label" for="status">Status</label><select class="form-select" id="status" name="status"><option value="">Semua</option>
        <?php foreach (['pending' => 'Menunggu', 'paid' => 'Lunas', 'expired' => 'Kedaluwarsa', 'cancelled' => 'Dibatalkan', 'refunded' => 'Refund'] as $k => $l) : ?><option value="<?= $k ?>" <?= service('request')->getGet('status') === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach ?></select></div>
    <div class="col-md-2 d-flex gap-2"><button class="btn btn-primary flex-grow-1" type="submit">Filter</button><a class="btn btn-outline-secondary" href="<?= site_url('admin/bookings') ?>" aria-label="Reset"><i class="bi bi-x-lg"></i></a></div>
</div></form>
<div class="card">
<?php if (! $bookings) : ?><div class="empty"><i class="bi bi-receipt"></i>Tidak ada pemesanan.</div><?php else : ?>
<div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead><tr><th>Kode</th><th>Pembeli</th><th>Acara</th><th>Tanggal</th><th class="text-end">Total</th><th>Status</th><th></th></tr></thead><tbody>
    <?php foreach ($bookings as $b) : ?><tr>
        <td class="fw-semibold"><?= esc($b['booking_code']) ?></td>
        <td><?= esc($b['buyer_name']) ?><div class="small text-muted"><?= esc($b['buyer_email']) ?></div></td>
        <td class="small"><?= esc($b['event_name']) ?></td>
        <td class="small text-nowrap"><?= waktu($b['booking_date']) ?></td>
        <td class="text-end"><?= rupiah($b['total_amount']) ?></td><td><?= status_badge($b['status']) ?></td>
        <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="<?= site_url('admin/bookings/' . $b['booking_code']) ?>">Detail</a></td></tr><?php endforeach ?></tbody></table></div>
<?php endif ?>
</div>
<div class="mt-3"><?= $pager->links('bookings', 'bootstrap') ?></div>
<?= $this->endSection() ?>
