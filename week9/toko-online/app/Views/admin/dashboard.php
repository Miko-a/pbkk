<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php
$kartu = [
    ['Pendapatan', rupiah($pendapatan), 'fa-money-bill-wave', 'success', 'admin/pesanan?status=completed'],
    ['Pesanan perlu diproses', $perluProses, 'fa-clipboard-list', 'warning', 'admin/pesanan?status=pending'],
    ['Produk aktif', $jumlahProduk, 'fa-box', 'primary', 'admin/produk?status=aktif'],
    ['Pelanggan', $pelanggan, 'fa-users', 'info', 'admin/pesanan'],
];
?>
<div class="row">
    <?php foreach ($kartu as [$label, $angka, $icon, $warna, $url]): ?>
        <div class="col-xl-3 col-md-6 mb-4">
            <a href="<?= site_url($url) ?>" class="text-decoration-none">
                <div class="card border-left-<?= $warna ?> shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-<?= $warna ?> text-uppercase mb-1"><?= esc($label) ?></div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= esc((string) $angka) ?></div>
                            </div>
                            <div class="col-auto"><i class="fas <?= $icon ?> fa-2x text-gray-300"></i></div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    <?php endforeach ?>
</div>
<p class="small text-muted mt-n2">Pendapatan dihitung dari pesanan berstatus Diproses, Dikirim, dan Selesai.</p>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Pesanan Terbaru</h6>
                <a href="<?= site_url('admin/pesanan') ?>" class="btn btn-sm btn-primary">Semua pesanan</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Invoice</th><th>Pelanggan</th><th>Tanggal</th><th>Total</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php if ($pesananBaru === []): ?><tr><td colspan="5" class="text-center text-muted">Belum ada pesanan.</td></tr><?php endif ?>
                        <?php foreach ($pesananBaru as $o): ?>
                            <tr>
                                <td><a href="<?= site_url('admin/pesanan/' . $o['id']) ?>"><?= esc($o['invoice']) ?></a></td>
                                <td><?= esc($o['customer_name']) ?></td>
                                <td class="small"><?= tanggal($o['created_at']) ?></td>
                                <td class="text-nowrap"><?= rupiah($o['total']) ?></td>
                                <td><?= status_badge($o['status']) ?></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-danger"><i class="fas fa-exclamation-triangle"></i> Stok Menipis (&le; 5)</h6></div>
            <ul class="list-group list-group-flush">
                <?php if ($stokMenipis === []): ?><li class="list-group-item text-muted">Semua stok aman.</li><?php endif ?>
                <?php foreach ($stokMenipis as $p): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <a href="<?= site_url('admin/produk/' . $p['id'] . '/edit') ?>"><?= esc($p['name']) ?></a>
                        <span class="badge badge-<?= (int) $p['stock'] === 0 ? 'danger' : 'warning' ?>"><?= (int) $p['stock'] ?></span>
                    </li>
                <?php endforeach ?>
            </ul>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
