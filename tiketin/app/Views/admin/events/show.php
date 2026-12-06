<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>
<?php use App\Services\TicketService; ?>
<div class="page-head">
    <div><h1><?= esc($event['event_name']) ?></h1><div class="text-muted small"><?= status_badge($event['status']) ?> <span class="ms-1"><?= esc($category['category_name'] ?? '') ?> · <?= tgl($event['event_date']) ?> · oleh <?= esc($organizer['name'] ?? '-') ?></span></div></div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-outline-secondary" href="<?= site_url('events/' . $event['slug']) ?>" target="_blank" rel="noopener"><i class="bi bi-eye me-1"></i> Lihat halaman publik</a>
        <a class="btn btn-outline-primary" href="<?= site_url('admin/events/' . $event['id'] . '/edit') ?>"><i class="bi bi-pencil me-1"></i> Ubah</a>
        <a class="btn btn-accent" href="<?= site_url('officer/scan?event_id=' . $event['id']) ?>"><i class="bi bi-upc-scan me-1"></i> Scan Tiket</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <?php $quota = array_sum(array_column($tickets, 'quota')); $sold = array_sum(array_column($tickets, 'sold_qty')); $res = array_sum(array_column($tickets, 'reserved_qty')); ?>
    <div class="col-6 col-xl-3"><div class="card stat"><span class="icon i-navy"><i class="bi bi-boxes"></i></span><div><div class="label">Total kuota</div><div class="value"><?= number_format($quota, 0, ',', '.') ?></div></div></div></div>
    <div class="col-6 col-xl-3"><div class="card stat"><span class="icon i-blue"><i class="bi bi-ticket-perforated"></i></span><div><div class="label">Terjual</div><div class="value"><?= number_format($sold, 0, ',', '.') ?></div></div></div></div>
    <div class="col-6 col-xl-3"><div class="card stat"><span class="icon i-amber"><i class="bi bi-hourglass-split"></i></span><div><div class="label">Direservasi</div><div class="value"><?= number_format($res, 0, ',', '.') ?></div></div></div></div>
    <div class="col-6 col-xl-3"><div class="card stat"><span class="icon i-green"><i class="bi bi-cash-stack"></i></span><div class="min-w-0"><div class="label">Pendapatan (<?= (int) $stats['trx'] ?> transaksi)</div><div class="value"><?= rupiah($stats['revenue']) ?></div></div></div></div>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center"><span>Kategori Tiket</span><a class="btn btn-sm btn-accent" href="<?= site_url('admin/tickets/new?event_id=' . $event['id']) ?>"><i class="bi bi-plus-lg me-1"></i> Tambah</a></div>
            <?php if (! $tickets) : ?><div class="empty py-4"><i class="bi bi-ticket-perforated"></i>Belum ada kategori tiket. Tambahkan agar acara dapat dipesan.</div><?php else : ?>
            <div class="table-responsive"><table class="table align-middle mb-0">
                <thead><tr><th>Tiket</th><th class="text-end">Harga</th><th class="text-center">Terjual / Kuota</th><th class="text-center">Sisa</th><th>Status</th><th></th></tr></thead><tbody>
                <?php foreach ($tickets as $t) : ?><tr>
                    <td class="fw-semibold"><?= esc($t['ticket_name']) ?><div class="small text-muted fw-normal text-nowrap">maks. <?= (int) $t['max_per_order'] ?>/pesanan</div></td>
                    <td class="text-end text-nowrap"><?= rupiah($t['price']) ?></td><td class="text-center text-nowrap"><?= (int) $t['sold_qty'] ?> / <?= (int) $t['quota'] ?><?php if ((int) $t['reserved_qty'] > 0) : ?><div class="small text-muted" title="Sedang direservasi">+<?= (int) $t['reserved_qty'] ?> reservasi</div><?php endif ?></td>
                    <td class="text-center fw-semibold"><?= (int) $t['available'] ?></td>
                    <td><?= status_badge($t['status']) ?><div class="small text-muted"><?= esc(TicketService::saleStateLabel($t['sale_state'])) ?></div><?php if ($t['sale_end']) : ?><div class="small text-muted text-nowrap">s.d. <?= tgl($t['sale_end'], true) ?></div><?php endif ?></td>
                    <td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="<?= site_url('admin/tickets/' . $t['id'] . '/edit') ?>"><i class="bi bi-pencil"></i></a>
                        <form class="d-inline" action="<?= site_url('admin/tickets/' . $t['id'] . '/delete') ?>" method="post" data-confirm="Hapus kategori tiket ini? Jika sudah pernah terjual, hanya dinonaktifkan."><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-trash"></i></button></form></td>
                </tr><?php endforeach ?></tbody></table></div>
            <?php endif ?>
        </div>

        <div class="card"><div class="card-header">Detail</div><div class="card-body">
            <div class="row g-3 small">
                <div class="col-md-4"><div class="text-muted">Tanggal & waktu</div><div class="fw-semibold"><?= tgl($event['event_date']) ?><br><?= jam($event['start_time']) ?><?= $event['end_time'] ? ' – ' . jam($event['end_time']) : '' ?> WIB</div></div>
                <div class="col-md-8"><div class="text-muted">Lokasi</div><div class="fw-semibold"><?= esc($event['venue']) ?></div><div><?= esc($event['address'] ?? '') ?></div></div>
                <div class="col-12"><div class="text-muted">Deskripsi</div><div style="white-space:pre-line"><?= $event['description'] ? esc($event['description']) : '-' ?></div></div>
            </div>
        </div></div>
    </div>

    <div class="col-xl-4">
        <div class="card mb-4"><div class="card-header"><i class="bi bi-person-badge me-1"></i> Petugas Check-in</div>
            <div class="card-body">
                <?php if (! $officers) : ?><div class="small text-muted mb-3">Belum ada petugas yang ditugaskan.</div><?php else : ?>
                <ul class="list-group list-group-flush mb-3">
                    <?php foreach ($officers as $o) : ?><li class="list-group-item px-0 d-flex justify-content-between align-items-center gap-2">
                        <div class="min-w-0"><div class="fw-semibold text-truncate"><?= esc($o['name']) ?></div><div class="small text-muted text-truncate"><?= esc($o['email']) ?></div></div>
                        <form action="<?= site_url('admin/events/' . $event['id'] . '/officers/' . $o['officer_id'] . '/remove') ?>" method="post" data-confirm="Cabut penugasan petugas ini?"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" type="submit" aria-label="Cabut"><i class="bi bi-x-lg"></i></button></form></li><?php endforeach ?>
                </ul><?php endif ?>
                <?php if ($candidates) : ?>
                <form action="<?= site_url('admin/events/' . $event['id'] . '/officers') ?>" method="post" class="d-flex gap-2"><?= csrf_field() ?>
                    <label class="visually-hidden" for="officer_id">Pilih petugas</label>
                    <select class="form-select" id="officer_id" name="officer_id" required><option value="">Tugaskan petugas…</option><?php foreach ($candidates as $c) : ?><option value="<?= (int) $c['id'] ?>"><?= esc($c['name']) ?></option><?php endforeach ?></select>
                    <button class="btn btn-primary" type="submit">Tambah</button></form>
                <?php else : ?><div class="form-text">Tidak ada akun dengan role <b>Ticket Officer</b> yang tersedia. Buat di menu Pengguna.</div><?php endif ?>
            </div>
        </div>
        <div class="card"><div class="card-header">Poster</div><div class="card-body"><img class="detail-poster" src="<?= poster_url($event['poster'], $event['event_name']) ?>" alt="Poster"></div></div>
    </div>
</div>
<?= $this->endSection() ?>
