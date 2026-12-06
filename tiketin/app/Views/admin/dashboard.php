<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('head') ?>
<script src="<?= base_url('assets/vendor/chartjs/chart.umd.min.js') ?>"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $pct = $d['quota'] > 0 ? round($d['sold'] / $d['quota'] * 100) : 0; $att = $d['issued'] > 0 ? round($d['attended'] / $d['issued'] * 100) : 0; ?>
<div class="page-head">
    <div><h1>Dashboard <?= current_role() === 'organizer' ? 'Organizer' : 'Admin' ?></h1><div class="text-muted small">Ringkasan penjualan dan kehadiran.</div></div>
    <a class="btn btn-accent" href="<?= site_url('admin/events/new') ?>"><i class="bi bi-plus-lg me-1"></i> Acara Baru</a>
</div>

<div class="row g-3 mb-4">
    <?php foreach ([
        ['Acara dikelola', number_format($d['events'], 0, ',', '.'), 'calendar-event', 'i-navy'],
        ['Tiket terjual', number_format($d['sold'], 0, ',', '.') . ' / ' . number_format($d['quota'], 0, ',', '.'), 'ticket-perforated', 'i-blue'],
        ['Transaksi lunas', number_format($d['paid'], 0, ',', '.'), 'receipt', 'i-green'],
        ['Pendapatan', rupiah($d['revenue']), 'cash-stack', 'i-amber'],
    ] as $s) : ?>
        <div class="col-sm-6 col-xl-3"><div class="card stat"><span class="icon <?= $s[3] ?>"><i class="bi bi-<?= $s[2] ?>"></i></span><div class="min-w-0"><div class="label"><?= $s[0] ?></div><div class="value"><?= $s[1] ?></div></div></div></div>
    <?php endforeach ?>
</div>

<div class="row g-4 mb-4">
    <div class="col-xl-8"><div class="card h-100">
        <div class="card-header d-flex justify-content-between align-items-center"><span>Penjualan 14 Hari Terakhir</span><span class="small text-muted fw-normal">Tiket &amp; pendapatan</span></div>
        <div class="card-body"><div style="position:relative;height:290px"><canvas id="salesChart" aria-label="Grafik penjualan" role="img"></canvas></div></div>
    </div></div>
    <div class="col-xl-4"><div class="card h-100">
        <div class="card-header">Status</div>
        <div class="card-body">
            <div class="mb-4"><div class="d-flex justify-content-between small mb-1"><span>Kuota terjual</span><b><?= $pct ?>%</b></div><div class="progress" role="progressbar" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100"><div class="progress-bar" style="width:<?= $pct ?>%"></div></div><div class="small text-muted mt-1"><?= number_format($d['available'], 0, ',', '.') ?> tiket masih tersedia</div></div>
            <div class="mb-4"><div class="d-flex justify-content-between small mb-1"><span>Kehadiran (check-in)</span><b><?= $att ?>%</b></div><div class="progress" role="progressbar" aria-valuenow="<?= $att ?>" aria-valuemin="0" aria-valuemax="100"><div class="progress-bar bg-success" style="width:<?= $att ?>%"></div></div><div class="small text-muted mt-1"><?= number_format($d['attended'], 0, ',', '.') ?> dari <?= number_format($d['issued'], 0, ',', '.') ?> tiket terbit</div></div>
            <div class="d-flex justify-content-between align-items-center p-3 rounded-3" style="background:#fffbeb"><span class="small"><i class="bi bi-hourglass-split text-warning me-1"></i> Menunggu pembayaran</span><b><?= (int) $d['pending'] ?></b></div>
        </div>
    </div></div>
</div>

<div class="row g-4">
    <div class="col-xl-7"><div class="card">
        <div class="card-header d-flex justify-content-between"><span>Transaksi Terbaru</span><a class="small fw-normal" href="<?= site_url('admin/bookings') ?>">Semua</a></div>
        <?php if (! $d['recent']) : ?><div class="empty py-4">Belum ada transaksi.</div><?php else : ?>
        <div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Transaksi</th><th class="text-end">Total</th><th>Status</th></tr></thead><tbody>
            <?php foreach ($d['recent'] as $r) : ?><tr>
                <td><a class="fw-semibold text-decoration-none" href="<?= site_url('admin/bookings/' . $r['booking_code']) ?>"><?= esc($r['booking_code']) ?></a>
                    <div class="small text-muted text-truncate" style="max-width:260px"><?= esc($r['buyer']) ?> · <?= esc($r['event_name']) ?></div></td>
                <td class="text-end text-nowrap"><?= rupiah($r['total_amount']) ?></td><td><?= status_badge($r['status']) ?></td></tr><?php endforeach ?>
        </tbody></table></div><?php endif ?>
    </div></div>
    <div class="col-xl-5"><div class="card">
        <div class="card-header">Acara Terpopuler</div>
        <?php if (! $d['popular']) : ?><div class="empty py-4">Belum ada acara.</div><?php else : ?>
        <ul class="list-group list-group-flush">
            <?php foreach ($d['popular'] as $p) : $pp = $p['quota'] > 0 ? round($p['sold'] / $p['quota'] * 100) : 0; ?>
                <li class="list-group-item"><div class="d-flex justify-content-between gap-2"><a class="fw-semibold text-decoration-none text-truncate" href="<?= site_url('events/' . $p['slug']) ?>"><?= esc($p['event_name']) ?></a><span class="small text-muted text-nowrap"><?= (int) $p['sold'] ?>/<?= (int) $p['quota'] ?></span></div>
                    <div class="progress mt-2"><div class="progress-bar" style="width:<?= $pp ?>%"></div></div></li>
            <?php endforeach ?>
        </ul><?php endif ?>
    </div></div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
  var labels = <?= json_encode(array_map(static fn ($d) => date('d M', strtotime($d)), array_keys($d['chart']))) ?>;
  var tickets = <?= json_encode(array_column($d['chart'], 'tickets')) ?>;
  var revenue = <?= json_encode(array_column($d['chart'], 'revenue')) ?>;
  var el = document.getElementById('salesChart');
  if (!el || typeof Chart === 'undefined') { return; }
  Chart.defaults.font.family = "'Poppins', sans-serif"; Chart.defaults.color = '#655D4D'; Chart.defaults.borderColor = 'rgba(156,140,107,.25)';
  new Chart(el, {
    data: { labels: labels, datasets: [
      { type: 'bar', label: 'Tiket terjual', data: tickets, backgroundColor: '#14284B', borderRadius: 3, yAxisID: 'y', order: 2 },
      { type: 'line', label: 'Pendapatan (Rp)', data: revenue, borderColor: '#C63F22', backgroundColor: '#C63F22', tension: .3, yAxisID: 'y1', order: 1, pointRadius: 3 }
    ]},
    options: { responsive: true, maintainAspectRatio: false, interaction: { mode: 'index', intersect: false },
      plugins: { legend: { position: 'bottom' }, tooltip: { callbacks: { label: function (c) { return c.dataset.label + ': ' + (c.dataset.yAxisID === 'y1' ? tkRupiah(c.parsed.y) : c.parsed.y); } } } },
      scales: { y: { beginAtZero: true, ticks: { precision: 0 }, title: { display: true, text: 'Tiket' } },
                y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false }, ticks: { callback: function (v) { return v >= 1000 ? (v / 1000) + 'rb' : v; } } } } }
  });
})();
</script>
<?= $this->endSection() ?>
