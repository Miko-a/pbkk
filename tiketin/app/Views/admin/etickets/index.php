<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>
<div class="page-head"><h1>E-Ticket</h1></div>
<form class="card card-body mb-3" method="get"><div class="row g-2 align-items-end">
    <div class="col-md-4"><label class="form-label" for="q">Cari</label><input class="form-control" id="q" name="q" value="<?= esc((string) service('request')->getGet('q')) ?>" placeholder="Kode tiket, peserta, booking"></div>
    <div class="col-md-4"><label class="form-label" for="event_id">Acara</label><select class="form-select" id="event_id" name="event_id"><option value="">Semua acara</option>
        <?php foreach ($events as $e) : ?><option value="<?= (int) $e['id'] ?>" <?= (int) service('request')->getGet('event_id') === (int) $e['id'] ? 'selected' : '' ?>><?= esc($e['event_name']) ?></option><?php endforeach ?></select></div>
    <div class="col-md-2"><label class="form-label" for="status">Status</label><select class="form-select" id="status" name="status"><option value="">Semua</option>
        <?php foreach (['valid' => 'Valid', 'used' => 'Sudah dipakai', 'cancelled' => 'Dibatalkan'] as $k => $l) : ?><option value="<?= $k ?>" <?= service('request')->getGet('status') === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach ?></select></div>
    <div class="col-md-2 d-flex gap-2"><button class="btn btn-primary flex-grow-1" type="submit">Filter</button><a class="btn btn-outline-secondary" href="<?= site_url('admin/etickets') ?>" aria-label="Reset"><i class="bi bi-x-lg"></i></a></div>
</div></form>
<div class="card">
<?php if (! $tickets) : ?><div class="empty"><i class="bi bi-qr-code"></i>Belum ada e-ticket.</div><?php else : ?>
<div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead><tr><th>Kode tiket</th><th>Peserta</th><th>Acara</th><th>Kategori</th><th>Booking</th><th>Status</th><th>Terbit</th><th></th></tr></thead><tbody>
    <?php foreach ($tickets as $t) : ?><tr>
        <td class="ticket-code small"><?= esc($t['ticket_code']) ?></td>
        <td><?= esc($t['attendee_name']) ?><div class="small text-muted"><?= esc($t['attendee_email'] ?? '') ?></div></td>
        <td class="small"><?= esc($t['event_name']) ?></td><td class="small"><?= esc($t['ticket_name']) ?></td>
        <td class="small"><a class="text-decoration-none" href="<?= site_url('admin/bookings/' . $t['booking_code']) ?>"><?= esc($t['booking_code']) ?></a></td>
        <td><?= status_badge($t['status']) ?></td><td class="small text-nowrap"><?= tgl($t['issued_at'], true) ?></td>
        <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="<?= site_url('customer/tickets/' . $t['ticket_code'] . '/pdf') ?>" title="Unduh PDF"><i class="bi bi-file-earmark-pdf"></i></a></td></tr><?php endforeach ?></tbody></table></div>
<?php endif ?>
</div>
<div class="mt-3"><?= $pager->links($pagerGroup, 'bootstrap') ?></div>
<?= $this->endSection() ?>
