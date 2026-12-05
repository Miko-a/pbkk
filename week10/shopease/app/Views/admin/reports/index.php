<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $statusOptions = ['paid' => 'Sudah dibayar (Diproses/Dikirim/Selesai)', '' => 'Semua status'] + array_map(static fn ($s) => $s[0], \App\Models\OrderModel::STATUS); ?>
<form class="card mb-4 no-print" method="get" action="<?= site_url('admin/laporan') ?>">
    <div class="card-body row g-2 align-items-end">
        <div class="col-sm-3">
            <label class="form-label small" for="dari">Dari tanggal</label>
            <input type="date" class="form-control" id="dari" name="dari" value="<?= esc($from, 'attr') ?>">
        </div>
        <div class="col-sm-3">
            <label class="form-label small" for="sampai">Sampai tanggal</label>
            <input type="date" class="form-control" id="sampai" name="sampai" value="<?= esc($to, 'attr') ?>">
        </div>
        <div class="col-sm-4">
            <label class="form-label small" for="status">Status transaksi</label>
            <select class="form-select" id="status" name="status">
                <?php foreach ($statusOptions as $key => $label): ?>
                    <option value="<?= esc((string) $key, 'attr') ?>"<?= (string) $key === $status ? ' selected' : '' ?>><?= esc($label) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="col-sm-2 d-flex gap-2">
            <button class="btn btn-primary flex-grow-1" type="submit">Tampilkan</button>
            <button class="btn btn-outline-secondary" type="button" onclick="window.print()" title="Cetak" aria-label="Cetak laporan"><i class="bi bi-printer"></i></button>
        </div>
    </div>
</form>

<div class="mb-3">
    <h2 class="h5 fw-bold mb-0">Laporan Penjualan ShopEase</h2>
    <div class="text-muted small">Periode <?= tanggal($from, false) ?> s.d. <?= tanggal($to, false) ?> &middot; Status: <?= esc($statusOptions[$status] ?? 'Semua status') ?></div>
</div>

<div class="row g-3 mb-4">
    <?php foreach ([
        ['Jumlah pesanan', number_format($summary['orders'], 0, ',', '.'), 'receipt'],
        ['Barang terjual', number_format($summary['items'], 0, ',', '.'), 'box-seam'],
        ['Total nilai pesanan', rupiah($summary['total']), 'cash-stack'],
        ['Pendapatan terbayar', rupiah($summary['paid']), 'wallet2'],
    ] as [$label, $value, $icon]): ?>
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100"><div class="card-body">
                <div class="small text-muted"><i class="bi bi-<?= $icon ?>"></i> <?= $label ?></div>
                <div class="h5 fw-bold mb-0"><?= $value ?></div>
            </div></div>
        </div>
    <?php endforeach ?>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header">Daftar Transaksi</div>
            <div class="table-responsive">
                <table class="table table-sm table-striped mb-0">
                    <thead class="table-light"><tr><th>#</th><th>Tanggal</th><th>No. Pesanan</th><th>Customer</th><th class="text-center">Qty</th><th class="text-end">Subtotal</th><th class="text-end">Ongkir</th><th class="text-end">Total</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php foreach ($orders as $i => $o): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td class="text-nowrap"><?= tanggal($o['created_at']) ?></td>
                                <td><a href="<?= site_url('admin/pesanan/' . $o['id']) ?>" class="text-decoration-none"><?= esc($o['invoice']) ?></a></td>
                                <td><?= esc($o['customer_name']) ?></td>
                                <td class="text-center"><?= (int) $o['item_count'] ?></td>
                                <td class="text-end text-nowrap"><?= rupiah($o['subtotal']) ?></td>
                                <td class="text-end text-nowrap"><?= rupiah($o['shipping_cost']) ?></td>
                                <td class="text-end text-nowrap fw-semibold"><?= rupiah($o['total']) ?></td>
                                <td><?= status_badge($o['status']) ?></td>
                            </tr>
                        <?php endforeach ?>
                        <?php if ($orders === []): ?><tr><td colspan="9" class="text-center text-muted py-4">Tidak ada transaksi pada periode ini.</td></tr><?php endif ?>
                    </tbody>
                    <?php if ($orders !== []): ?>
                        <tfoot class="fw-bold">
                            <tr><td colspan="4" class="text-end">Jumlah</td><td class="text-center"><?= $summary['items'] ?></td><td class="text-end text-nowrap"><?= rupiah($summary['subtotal']) ?></td><td class="text-end text-nowrap"><?= rupiah($summary['shipping']) ?></td><td class="text-end text-nowrap"><?= rupiah($summary['total']) ?></td><td></td></tr>
                        </tfoot>
                    <?php endif ?>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card">
            <div class="card-header">Produk Terlaris (pesanan terbayar)</div>
            <ul class="list-group list-group-flush">
                <?php foreach ($topProducts as $i => $p): ?>
                    <li class="list-group-item d-flex justify-content-between small">
                        <span><?= $i + 1 ?>. <?= esc($p['product_name']) ?><br><span class="text-muted"><?= (int) $p['qty'] ?> terjual</span></span>
                        <span class="fw-semibold text-nowrap"><?= rupiah($p['revenue']) ?></span>
                    </li>
                <?php endforeach ?>
                <?php if ($topProducts === []): ?><li class="list-group-item small text-muted">Belum ada penjualan.</li><?php endif ?>
            </ul>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
