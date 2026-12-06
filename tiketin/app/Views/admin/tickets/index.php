<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>
<?php use App\Services\TicketService; ?>
<div class="page-head"><h1>Kategori Tiket</h1>
    <?php if ($event_id) : ?><a class="btn btn-accent" href="<?= site_url('admin/tickets/new?event_id=' . (int) $event_id) ?>"><i class="bi bi-plus-lg me-1"></i> Tambah Kategori</a><?php endif ?></div>

<form class="card card-body mb-3" method="get"><div class="row g-2 align-items-end">
    <div class="col-md-8"><label class="form-label" for="event_id">Acara</label>
        <select class="form-select" id="event_id" name="event_id" onchange="this.form.submit()"><option value="">Semua acara</option>
            <?php foreach ($events as $e) : ?><option value="<?= (int) $e['id'] ?>" <?= (int) $event_id === (int) $e['id'] ? 'selected' : '' ?>><?= esc($e['event_name']) ?></option><?php endforeach ?></select></div>
    <div class="col-md-4"><noscript><button class="btn btn-primary" type="submit">Filter</button></noscript><?php if (! $event_id) : ?><div class="form-text">Pilih acara untuk menambah kategori tiket baru.</div><?php endif ?></div>
</div></form>

<div class="card">
<?php if (! $tickets) : ?><div class="empty"><i class="bi bi-ticket-perforated"></i>Belum ada kategori tiket.</div><?php else : ?>
<div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead><tr><th>Tiket</th><th>Acara</th><th class="text-end">Harga</th><th class="text-center">Kuota</th><th class="text-center">Reserv.</th><th class="text-center">Terjual</th><th class="text-center">Sisa</th><th>Penjualan</th><th></th></tr></thead><tbody>
    <?php foreach ($tickets as $t) : ?><tr>
        <td class="fw-semibold"><?= esc($t['ticket_name']) ?></td>
        <td class="small"><?= esc($t['event_name']) ?><div class="text-muted"><?= tgl($t['event_date'], true) ?></div></td>
        <td class="text-end"><?= rupiah($t['price']) ?></td><td class="text-center"><?= (int) $t['quota'] ?></td><td class="text-center"><?= (int) $t['reserved_qty'] ?></td><td class="text-center"><?= (int) $t['sold_qty'] ?></td><td class="text-center fw-semibold"><?= (int) $t['available'] ?></td>
        <td><?= status_badge($t['status']) ?><div class="small text-muted"><?= esc(TicketService::saleStateLabel($t['sale_state'])) ?></div></td>
        <td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="<?= site_url('admin/tickets/' . $t['id'] . '/edit') ?>"><i class="bi bi-pencil"></i></a>
            <form class="d-inline" action="<?= site_url('admin/tickets/' . $t['id'] . '/delete') ?>" method="post" data-confirm="Hapus kategori tiket ini? Jika sudah pernah terjual, hanya dinonaktifkan."><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-trash"></i></button></form></td>
    </tr><?php endforeach ?></tbody></table></div>
<?php endif ?>
</div>
<div class="mt-3"><?= $pager->links('tickets', 'bootstrap') ?></div>
<?= $this->endSection() ?>
