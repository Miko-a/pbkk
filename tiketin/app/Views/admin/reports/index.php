<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>
<?php use App\Services\ReportService; $f = $report['filters']; $qs = $query ? '&' . $query : ''; ?>
<div class="page-head">
    <div><span class="eyebrow">Buku besar</span><h1><?= esc($report['title']) ?></h1></div>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-danger" href="<?= site_url('admin/reports/' . $type) ?>?format=pdf<?= $qs ?>"><i class="bi bi-file-earmark-pdf me-1"></i> Unduh PDF</a>
        <a class="btn btn-outline-success" href="<?= site_url('admin/reports/' . $type) ?>?format=xlsx<?= $qs ?>"><i class="bi bi-file-earmark-excel me-1"></i> Unduh Excel</a>
    </div>
</div>

<ul class="nav tab-book mb-4 flex-nowrap overflow-auto">
    <?php foreach (ReportService::TYPES as $k => $label) : ?>
        <li class="nav-item"><a class="nav-link <?= $k === $type ? 'active' : '' ?>" <?= $k === $type ? 'aria-current="page"' : '' ?> href="<?= site_url('admin/reports') ?>?type=<?= $k . $qs ?>"><?= esc($label) ?></a></li>
    <?php endforeach ?>
</ul>

<form class="card card-body mb-3" method="get"><input type="hidden" name="type" value="<?= esc($type) ?>">
    <div class="row g-2 align-items-end">
        <div class="col-md-4"><label class="form-label" for="event_id">Acara</label><select class="form-select" id="event_id" name="event_id"><option value="">Semua acara</option>
            <?php foreach ($events as $e) : ?><option value="<?= (int) $e['id'] ?>" <?= (int) $f['event_id'] === (int) $e['id'] ? 'selected' : '' ?>><?= esc($e['event_name']) ?></option><?php endforeach ?></select></div>
        <div class="col-md-3"><label class="form-label" for="from">Dari tanggal</label><input class="form-control" id="from" type="date" name="from" value="<?= esc((string) $f['from']) ?>"></div>
        <div class="col-md-3"><label class="form-label" for="to">Sampai tanggal</label><input class="form-control" id="to" type="date" name="to" value="<?= esc((string) $f['to']) ?>"></div>
        <div class="col-md-2 d-flex gap-2"><button class="btn btn-primary flex-grow-1" type="submit">Terapkan</button><a class="btn btn-outline-secondary" href="<?= site_url('admin/reports?type=' . $type) ?>" aria-label="Reset"><i class="bi bi-x-lg"></i></a></div>
    </div>
    <div class="form-text mt-2">Filter periode berlaku pada: penjualan &amp; pembayaran (tanggal transaksi), peserta (tanggal terbit), acara &amp; kehadiran (tanggal acara).</div>
</form>

<?php if (! empty($report['summary'])) : ?>
<div class="row g-3 mb-3">
    <?php foreach ($report['summary'] as [$label, $value, $stype]) : ?>
        <div class="col-sm-6 col-lg-4"><div class="report-total"><div class="lbl"><?= esc($label) ?></div><div class="val"><?= esc(ReportService::format($value, $stype)) ?></div></div></div>
    <?php endforeach ?>
</div>
<?php endif ?>

<div class="card">
<?php if (! $report['rows']) : ?><div class="empty"><i class="bi bi-inbox"></i>Tidak ada data untuk filter ini.</div><?php else : ?>
<div class="table-responsive"><table class="table table-hover align-middle mb-0 small">
    <thead><tr><?php foreach ($report['columns'] as $c) : ?><th class="<?= in_array($c[2], ['int', 'money', 'percent'], true) ? 'text-end' : '' ?>"><?= esc($c[1]) ?></th><?php endforeach ?></tr></thead>
    <tbody><?php foreach ($report['rows'] as $row) : ?><tr>
        <?php foreach ($report['columns'] as [$key, , $ctype]) : $val = $row[$key] ?? null; ?>
            <td class="<?= in_array($ctype, ['int', 'money', 'percent'], true) ? 'text-end' : '' ?>"><?= in_array($key, ['status', 'payment_status'], true) ? status_badge($val) : esc(ReportService::format($val, $ctype)) ?></td>
        <?php endforeach ?></tr><?php endforeach ?></tbody></table></div>
<?php if ($total > $limit) : ?><div class="card-body border-top small text-muted">Menampilkan <?= (int) $limit ?> dari <?= (int) $total ?> baris. Unduh PDF/Excel untuk data lengkap.</div><?php endif ?>
<?php endif ?>
</div>
<?= $this->endSection() ?>
