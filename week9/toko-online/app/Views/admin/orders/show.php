<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php
// Label tombol untuk tiap status tujuan.
$aksi = [
    'paid'      => ['Konfirmasi pembayaran', 'info', 'fa-check'],
    'shipped'   => ['Tandai sudah dikirim', 'primary', 'fa-truck'],
    'completed' => ['Tandai selesai', 'success', 'fa-flag-checkered'],
    'cancelled' => ['Batalkan pesanan', 'outline-danger', 'fa-times'],
];
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
    <div>
        <span class="h5 text-gray-800 mr-2"><?= esc($order['invoice']) ?></span> <?= status_badge($order['status']) ?>
        <div class="small text-muted">Dipesan <?= tanggal($order['created_at']) ?> &middot; diperbarui <?= tanggal($order['updated_at']) ?></div>
    </div>
    <a href="<?= site_url('admin/pesanan') ?>" class="btn btn-sm btn-secondary">&larr; Daftar pesanan</a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Item Pesanan</h6></div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="thead-light"><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th class="text-right">Subtotal</th></tr></thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td>
                                    <img src="<?= product_image($item['image']) ?>" class="thumb mr-2" alt="">
                                    <?= esc($item['product_name']) ?>
                                    <?php if ($item['product_id'] === null): ?><small class="text-muted">(produk sudah dihapus)</small><?php endif ?>
                                </td>
                                <td class="text-nowrap"><?= rupiah($item['price']) ?></td>
                                <td><?= (int) $item['qty'] ?></td>
                                <td class="text-right text-nowrap"><?= rupiah($item['subtotal']) ?></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                    <tfoot><tr><th colspan="3" class="text-right">Total</th><th class="text-right text-nowrap"><?= rupiah($order['total']) ?></th></tr></tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Ubah Status</h6></div>
            <div class="card-body">
                <?php if ($transitions === []): ?>
                    <p class="text-muted mb-0">Pesanan ini sudah <?= strtolower(esc(\App\Models\OrderModel::STATUS[$order['status']][0])) ?>; status tidak bisa diubah lagi.</p>
                <?php else: ?>
                    <?php foreach ($transitions as $next): ?>
                        <?php [$label, $warna, $icon] = $aksi[$next]; ?>
                        <form action="<?= site_url("admin/pesanan/{$order['id']}/status") ?>" method="post" class="mb-2"
                              <?= $next === 'cancelled' ? 'onsubmit="return confirm(\'Batalkan pesanan ini? Stok akan dikembalikan.\')"' : '' ?>>
                            <?= csrf_field() ?>
                            <input type="hidden" name="status" value="<?= $next ?>">
                            <button type="submit" class="btn btn-<?= $warna ?> btn-block"><i class="fas <?= $icon ?>"></i> <?= $label ?></button>
                        </form>
                    <?php endforeach ?>
                <?php endif ?>
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Pengiriman</h6></div>
            <div class="card-body small">
                <p class="mb-1"><strong><?= esc($order['recipient_name']) ?></strong> &middot; <?= esc($order['phone']) ?></p>
                <p class="mb-2" style="white-space: pre-line"><?= esc($order['shipping_address']) ?></p>
                <?php if ($order['notes']): ?><p class="mb-2">Catatan: <em><?= esc($order['notes']) ?></em></p><?php endif ?>
                <hr>
                <p class="mb-0">Akun: <?= esc($order['customer_name']) ?> (<?= esc($order['customer_email']) ?>)</p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
