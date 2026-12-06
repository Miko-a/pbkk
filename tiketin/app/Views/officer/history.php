<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>
<div class="page-head"><div><span class="eyebrow">Catatan pintu masuk</span><h1>Buku Check-in</h1></div><a class="btn btn-accent" href="<?= site_url('officer/scan') ?>"><i class="bi bi-upc-scan me-1"></i> Scan Tiket</a></div>

<div class="card mb-4"><div class="card-header">Rekap Kehadiran per Acara</div>
<?php if (! $recap) : ?><div class="empty py-4">Belum ada data.</div><?php else : ?>
<div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>Acara</th><th>Tanggal</th><th class="text-center">Tiket terbit</th><th class="text-center">Hadir</th><th class="text-center">Belum hadir</th><th style="min-width:160px">Kehadiran</th></tr></thead><tbody>
    <?php foreach ($recap as $r) : ?><tr><td class="fw-semibold"><?= esc($r['event_name']) ?></td><td class="small"><?= tgl($r['event_date'], true) ?></td>
        <td class="text-center"><?= (int) $r['issued'] ?></td><td class="text-center text-success fw-semibold"><?= (int) $r['attended'] ?></td><td class="text-center"><?= (int) $r['absent'] ?></td>
        <td><div class="d-flex align-items-center gap-2"><div class="progress flex-grow-1"><div class="progress-bar bg-success" style="width:<?= (float) $r['rate'] ?>%"></div></div><span class="small fw-semibold"><?= (float) $r['rate'] ?>%</span></div></td></tr><?php endforeach ?></tbody></table></div>
<?php endif ?></div>

<form class="card card-body mb-3" method="get"><div class="row g-2 align-items-end">
    <div class="col-md-4"><label class="form-label" for="q">Cari</label><input class="form-control" id="q" name="q" value="<?= esc((string) service('request')->getGet('q')) ?>" placeholder="Kode tiket / nama"></div>
    <div class="col-md-4"><label class="form-label" for="event_id">Acara</label><select class="form-select" id="event_id" name="event_id"><option value="">Semua acara</option>
        <?php foreach ($events as $e) : ?><option value="<?= (int) $e['id'] ?>" <?= (int) service('request')->getGet('event_id') === (int) $e['id'] ? 'selected' : '' ?>><?= esc($e['event_name']) ?></option><?php endforeach ?></select></div>
    <div class="col-md-2"><label class="form-label" for="status">Hasil</label><select class="form-select" id="status" name="status"><option value="">Semua</option>
        <?php foreach (['success' => 'Berhasil', 'rejected' => 'Ditolak'] as $k => $l) : ?><option value="<?= $k ?>" <?= service('request')->getGet('status') === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach ?></select></div>
    <div class="col-md-2 d-flex gap-2"><button class="btn btn-primary flex-grow-1" type="submit">Filter</button><a class="btn btn-outline-secondary" href="<?= site_url('officer/checkins') ?>" aria-label="Reset"><i class="bi bi-x-lg"></i></a></div>
</div></form>

<div class="card">
<?php if (! $checkins) : ?><div class="empty"><i class="bi bi-check2-square"></i>Belum ada riwayat check-in.</div><?php else : ?>
<div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead><tr><th>Waktu</th><th>Kode tiket</th><th>Peserta</th><th>Acara</th><th>Kategori</th><th>Petugas</th><th>Hasil</th></tr></thead><tbody>
    <?php foreach ($checkins as $c) : ?><tr><td class="small text-nowrap"><?= waktu($c['checkin_time']) ?></td><td class="ticket-code small"><?= esc($c['ticket_code']) ?></td><td><?= esc($c['attendee_name']) ?></td>
        <td class="small"><?= esc($c['event_name']) ?></td><td class="small"><?= esc($c['ticket_name']) ?></td><td class="small"><?= esc($c['officer_name']) ?></td><td><?= status_badge($c['status']) ?></td></tr><?php endforeach ?></tbody></table></div>
<?php endif ?>
</div>
<div class="mt-3"><?= $pager->links($pagerGroup, 'bootstrap') ?></div>
<?= $this->endSection() ?>
