<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
$isAdmin = has_role('admin');
$cards   = [
    ['Produk', $productCount, 'box-seam', 'primary', 'admin/produk'],
    ['Pelanggan', $customerCount, 'people', 'primary', 'admin/pelanggan'],
    ['Pesanan', $orderCount, 'receipt', 'primary', 'admin/pesanan'],
    ['Transaksi Terverifikasi', $paidCount, 'credit-card-2-front', 'primary', 'admin/pembayaran?status=verified'],
];
?>
<div class="row g-3 mb-4">
    <?php foreach ($cards as [$label, $value, $icon, $color, $url]): ?>
        <div class="col-sm-6 col-xl-3">
            <?php $linked = $isAdmin || $url === 'admin/pesanan'; ?>
            <<?= $linked ? 'a href="' . site_url($url) . '"' : 'div' ?> class="card stat-card h-100 text-decoration-none">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-<?= $color ?>-subtle text-<?= $color ?>"><i class="bi bi-<?= $icon ?>"></i></div>
                    <div>
                        <div class="small text-muted"><?= esc($label) ?></div>
                        <div class="h4 fw-bold mb-0 text-body"><?= number_format($value, 0, ',', '.') ?></div>
                    </div>
                </div>
            </<?= $linked ? 'a' : 'div' ?>>
        </div>
    <?php endforeach ?>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-4">
        <div class="card sales-card h-100">
            <div class="card-body d-flex flex-column">
                <div class="small opacity-75">Total Penjualan</div>
                <div class="display-6 fw-bold"><?= rupiah($totalSales) ?></div>
                <div class="small opacity-75 mb-3">dari pesanan yang pembayarannya sudah diverifikasi</div>
                <div class="mt-auto d-flex flex-wrap gap-2">
                    <?php if ($isAdmin && $waitingPayment > 0): ?>
                        <a href="<?= site_url('admin/pembayaran') ?>" class="btn btn-primary btn-sm rounded-pill"><i class="bi bi-hourglass-split"></i> <?= $waitingPayment ?> pembayaran menunggu verifikasi</a>
                    <?php endif ?>
                    <?php if ($byStatus['processing'] > 0): ?>
                        <a href="<?= site_url('admin/pengiriman?status=packing') ?>" class="btn btn-outline-primary btn-sm rounded-pill"><i class="bi bi-box-seam"></i> <?= $byStatus['processing'] ?> pesanan perlu dikirim</a>
                    <?php endif ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between"><span><i class="bi bi-graph-up"></i> Penjualan 30 Hari Terakhir</span></div>
            <div class="card-body"><canvas id="salesChart" height="110" role="img" aria-label="Grafik penjualan dan jumlah pesanan 30 hari terakhir. Datanya tersedia pada tabel setelah grafik."></canvas>
                <div class="visually-hidden">
                    <table>
                        <caption>Penjualan 30 hari terakhir</caption>
                        <tr><th>Tanggal</th><th>Penjualan</th><th>Jumlah pesanan</th></tr>
                        <?php foreach ($sales['labels'] as $i => $day): ?>
                            <tr><td><?= esc((string) $day) ?></td><td><?= rupiah($sales['totals'][$i]) ?></td><td><?= (int) $sales['counts'][$i] ?></td></tr>
                        <?php endforeach ?>
                    </table>
                </div></div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-pie-chart"></i> Pesanan per Status</div>
            <div class="card-body"><canvas id="statusChart" height="220" role="img" aria-label="Grafik pesanan per status. Datanya tersedia pada daftar setelah grafik."></canvas>
                <ul class="visually-hidden">
                    <?php foreach ($byStatus as $key => $total): ?>
                        <li><?= esc(\App\Models\OrderModel::STATUS[$key][0] ?? $key) ?>: <?= (int) $total ?> pesanan</li>
                    <?php endforeach ?>
                </ul></div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between"><span>Pesanan Terbaru</span><a href="<?= site_url('admin/pesanan?status=') ?>" class="small">Semua</a></div>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <tbody>
                        <?php foreach ($recentOrders as $o): ?>
                            <tr>
                                <td><a href="<?= site_url('admin/pesanan/' . $o['id']) ?>" class="fw-semibold text-decoration-none"><?= esc($o['invoice']) ?></a><br><small class="text-muted"><?= esc($o['customer_name']) ?></small></td>
                                <td class="text-end"><?= rupiah($o['total']) ?><br><?= status_badge($o['status']) ?></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between"><span><i class="bi bi-exclamation-triangle text-warning"></i> Stok Menipis</span><a href="<?= site_url('admin/stok') ?>" class="small">Kelola</a></div>
            <ul class="list-group list-group-flush">
                <?php foreach ($lowStock as $p): ?>
                    <li class="list-group-item d-flex justify-content-between small">
                        <span><?= esc($p['name']) ?></span>
                        <span class="badge text-bg-<?= (int) $p['stock'] === 0 ? 'danger' : 'warning' ?>"><?= (int) $p['stock'] ?></span>
                    </li>
                <?php endforeach ?>
                <?php if ($lowStock === []): ?><li class="list-group-item small text-muted">Semua stok aman.</li><?php endif ?>
            </ul>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>
<script>
    (function () {
        const sales = <?= json_encode($sales) ?>;
        const rupiah = (v) => 'Rp ' + Number(v).toLocaleString('id-ID');

        const css = (name) => getComputedStyle(document.documentElement).getPropertyValue(name).trim();
        const statusLabels = <?= json_encode(array_map(static fn ($s) => $s[0], \App\Models\OrderModel::STATUS)) ?>;
        const statusData = <?= json_encode($byStatus) ?>;
        let charts = [];

        function draw() {
            charts.forEach((c) => c.destroy());
            charts = [];
            Chart.defaults.font.family = "'Figtree', system-ui, sans-serif";
            Chart.defaults.color = css('--se-muted');
            Chart.defaults.borderColor = css('--se-line');
            const dark = document.documentElement.getAttribute('data-bs-theme') === 'dark';

            charts.push(new Chart(document.getElementById('salesChart'), {
                data: {
                    labels: sales.labels,
                    datasets: [
                        { type: 'line', label: 'Penjualan', data: sales.totals, borderColor: css('--se-primary'), backgroundColor: css('--se-primary') + '24', fill: true, cubicInterpolationMode: 'monotone', yAxisID: 'y', pointRadius: 2 },
                        { type: 'bar', label: 'Jumlah pesanan', data: sales.counts, backgroundColor: css('--ne-mocha') + '80', borderRadius: 4, yAxisID: 'y1' },
                    ],
                },
                options: {
                    interaction: { mode: 'index', intersect: false },
                    plugins: { tooltip: { callbacks: { label: (c) => c.dataset.yAxisID === 'y' ? ' Penjualan: ' + rupiah(c.parsed.y) : ' Pesanan: ' + c.parsed.y } } },
                    scales: {
                        y: { beginAtZero: true, ticks: { callback: (v) => v >= 1e6 ? (v / 1e6) + ' jt' : (v >= 1e3 ? (v / 1e3) + ' rb' : v) } },
                        y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false }, ticks: { precision: 0 } },
                    },
                },
            }));

            charts.push(new Chart(document.getElementById('statusChart'), {
                type: 'doughnut',
                data: {
                    labels: Object.keys(statusData).map((k) => statusLabels[k]),
                    datasets: [{ data: Object.values(statusData), borderColor: css('--se-surface'), backgroundColor: ['#D99A5B', '#997E67', dark ? '#8A6445' : '#664930', dark ? '#E2D6CA' : '#2E2016', '#5F7F55', '#9B1F2E'] }],
                },
                options: { plugins: { legend: { position: 'bottom', labels: { boxWidth: 12 } } }, cutout: '62%' },
            }));
        }

        draw();
        window.addEventListener('shopease:theme', draw);
    })();
</script>
<?= $this->endSection() ?>
