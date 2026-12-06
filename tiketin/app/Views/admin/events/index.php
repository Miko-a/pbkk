<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>
<div class="page-head">
    <h1>Data Acara</h1>
    <a class="btn btn-accent" href="<?= site_url('admin/events/new') ?>"><i class="bi bi-plus-lg me-1"></i> Tambah Acara</a>
</div>

<form class="card card-body mb-3" method="get"><div class="row g-2 align-items-end">
    <div class="col-md-6"><label class="form-label" for="q">Cari</label><input class="form-control" id="q" name="q" value="<?= esc((string) service('request')->getGet('q')) ?>" placeholder="Nama acara atau lokasi"></div>
    <div class="col-md-3"><label class="form-label" for="status">Status</label><select class="form-select" id="status" name="status"><option value="">Semua</option>
        <?php foreach (['draft' => 'Draft', 'published' => 'Terbit', 'archived' => 'Diarsipkan'] as $k => $v) : ?><option value="<?= $k ?>" <?= service('request')->getGet('status') === $k ? 'selected' : '' ?>><?= $v ?></option><?php endforeach ?></select></div>
    <div class="col-md-3 d-flex gap-2"><button class="btn btn-primary flex-grow-1" type="submit">Filter</button><a class="btn btn-outline-secondary" href="<?= site_url('admin/events') ?>" aria-label="Reset"><i class="bi bi-x-lg"></i></a></div>
</div></form>

<div class="card">
<?php if (! $events) : ?><div class="empty"><i class="bi bi-calendar-x"></i>Belum ada acara.</div><?php else : ?>
<div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead><tr><th>Acara</th><th>Tanggal</th><?php if (is_array($events) && current_role() === 'admin') : ?><th>Organizer</th><?php endif ?><th>Status</th><th style="min-width:130px">Terjual</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($events as $e) : $pp = $e['quota'] > 0 ? round($e['sold'] / $e['quota'] * 100) : 0; ?>
        <tr>
            <td><div class="d-flex gap-3 align-items-center"><img class="poster-thumb" src="<?= poster_url($e['poster'], $e['event_name']) ?>" alt="">
                <div class="min-w-0"><a class="fw-semibold text-decoration-none" href="<?= site_url('admin/events/' . $e['id']) ?>"><?= esc($e['event_name']) ?></a><div class="small text-muted"><?= esc($e['category_name']) ?> · <?= esc($e['venue']) ?></div></div></div></td>
            <td class="small text-nowrap"><?= tgl($e['event_date']) ?><br><span class="text-muted"><?= jam($e['start_time']) ?> WIB</span></td>
            <?php if (current_role() === 'admin') : ?><td class="small"><?= esc($e['organizer_name']) ?></td><?php endif ?>
            <td><?= status_badge($e['status']) ?></td>
            <td><div class="small"><?= (int) $e['sold'] ?> / <?= (int) $e['quota'] ?></div><div class="progress"><div class="progress-bar" style="width:<?= $pp ?>%"></div></div></td>
            <td class="text-end text-nowrap">
                <a class="btn btn-sm btn-outline-primary" href="<?= site_url('admin/events/' . $e['id']) ?>" title="Kelola"><i class="bi bi-gear"></i></a>
                <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('admin/events/' . $e['id'] . '/edit') ?>" title="Ubah"><i class="bi bi-pencil"></i></a>
                <form class="d-inline" action="<?= site_url('admin/events/' . $e['id'] . '/delete') ?>" method="post" data-confirm="Hapus acara &quot;<?= esc($e['event_name'], 'attr') ?>&quot;? Jika sudah ada transaksi, acara akan diarsipkan.">
                    <?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" type="submit" title="Hapus"><i class="bi bi-trash"></i></button></form>
            </td>
        </tr>
    <?php endforeach ?>
    </tbody></table></div>
<?php endif ?>
</div>
<div class="mt-3"><?= $pager->links('events', 'bootstrap') ?></div>
<?= $this->endSection() ?>
