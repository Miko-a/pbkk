<?= $this->extend('layouts/store') ?>

<?= $this->section('content') ?>
<?php
// Langkah-langkah status untuk progress tracker.
$langkah = ['pending' => 'Dipesan', 'paid' => 'Diproses', 'shipped' => 'Dikirim', 'completed' => 'Selesai'];
$posisi  = array_search($order['status'], array_keys($langkah), true);
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Pesanan <?= esc($order['invoice']) ?> <?= status_badge($order['status']) ?></h1>
    <a href="<?= site_url('pesanan') ?>" class="btn btn-link">&larr; Semua pesanan</a>
</div>

<?php if ($order['status'] !== 'cancelled'): ?>
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row text-center">
                <?php foreach (array_values($langkah) as $i => $label): ?>
                    <div class="col">
                        <div class="rounded-circle mx-auto mb-1 d-flex align-items-center justify-content-center <?= $i <= $posisi ? 'bg-success text-white' : 'bg-light text-muted' ?>"
                             style="width: 38px; height: 38px"><i class="fas fa-<?= $i <= $posisi ? 'check' : 'circle' ?>"></i></div>
                        <small class="<?= $i <= $posisi ? 'font-weight-bold' : 'text-muted' ?>"><?= $label ?></small>
                    </div>
                <?php endforeach ?>
            </div>
        </div>
    </div>
<?php endif ?>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="thead-light"><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th class="text-right">Subtotal</th></tr></thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="<?= product_image($item['image']) ?>" class="cart-thumb mr-3" alt="">
                                        <?php if ($item['slug']): ?>
                                            <a href="<?= site_url('produk/' . $item['slug']) ?>" class="text-dark"><?= esc($item['product_name']) ?></a>
                                        <?php else: ?>
                                            <?= esc($item['product_name']) ?> <small class="text-muted">(produk sudah tidak dijual)</small>
                                        <?php endif ?>
                                    </div>
                                </td>
                                <td class="text-nowrap"><?= rupiah($item['price']) ?></td>
                                <td><?= (int) $item['qty'] ?></td>
                                <td class="text-right text-nowrap"><?= rupiah($item['subtotal']) ?></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                    <tfoot>
                        <tr><th colspan="3" class="text-right">Total</th><th class="text-right text-primary text-nowrap"><?= rupiah($order['total']) ?></th></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm mb-3">
            <div class="card-body small">
                <h2 class="h6">Dikirim ke</h2>
                <p class="mb-1"><strong><?= esc($order['recipient_name']) ?></strong> &middot; <?= esc($order['phone']) ?></p>
                <p class="mb-2" style="white-space: pre-line"><?= esc($order['shipping_address']) ?></p>
                <?php if ($order['notes']): ?><p class="mb-2 text-muted">Catatan: <?= esc($order['notes']) ?></p><?php endif ?>
                <p class="mb-0 text-muted">Dipesan <?= tanggal($order['created_at']) ?></p>
            </div>
        </div>

        <?php if ($order['status'] === 'pending'): ?>
            <div class="card shadow-sm border-warning mb-3">
                <div class="card-body small">
                    <h2 class="h6">Cara pembayaran</h2>
                    <p class="mb-2">Transfer <strong><?= rupiah($order['total']) ?></strong> ke rekening BCA 123-456-7890 a.n. TokoKita, lalu admin akan memproses pesananmu.</p>
                    <form action="<?= site_url('pesanan/' . $order['invoice'] . '/batal') ?>" method="post" onsubmit="return confirm('Batalkan pesanan ini?')">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-outline-danger">Batalkan pesanan</button>
                    </form>
                </div>
            </div>
        <?php elseif ($order['status'] === 'shipped'): ?>
            <form action="<?= site_url('pesanan/' . $order['invoice'] . '/diterima') ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-success btn-block"><i class="fas fa-box-open"></i> Pesanan sudah diterima</button>
            </form>
        <?php endif ?>
    </div>
</div>
<?= $this->endSection() ?>
