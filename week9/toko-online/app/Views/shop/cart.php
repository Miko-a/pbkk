<?= $this->extend('layouts/store') ?>

<?= $this->section('content') ?>
<h1 class="h4 mb-3"><i class="fas fa-shopping-cart"></i> Keranjang Belanja</h1>

<?php foreach ($warnings as $warning): ?>
    <div class="alert alert-warning"><?= esc($warning) ?></div>
<?php endforeach ?>

<?php if ($items === []): ?>
    <div class="card shadow-sm"><div class="card-body text-center py-5">
        <i class="fas fa-shopping-basket fa-3x text-muted mb-3"></i>
        <p class="text-muted">Keranjangmu masih kosong.</p>
        <a href="<?= site_url('/') ?>" class="btn btn-primary">Mulai Belanja</a>
    </div></div>
<?php else: ?>
    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm">
                <!-- Form ubah jumlah. Tombol hapus per item ada di form terpisah (atribut form=...). -->
                <form id="formUpdate" action="<?= site_url('keranjang/update') ?>" method="post">
                    <?= csrf_field() ?>
                </form>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead class="thead-light"><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th class="text-right">Subtotal</th><th></th></tr></thead>
                        <tbody>
                            <?php foreach ($items as ['product' => $p, 'qty' => $qty, 'subtotal' => $subtotal]): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="<?= product_image($p['image']) ?>" class="cart-thumb mr-3" alt="">
                                            <div>
                                                <a href="<?= site_url('produk/' . $p['slug']) ?>" class="text-dark"><?= esc($p['name']) ?></a>
                                                <div class="small text-muted">Stok: <?= (int) $p['stock'] ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-nowrap"><?= rupiah($p['price']) ?></td>
                                    <td>
                                        <input type="number" form="formUpdate" name="qty[<?= $p['id'] ?>]" value="<?= $qty ?>" min="0" max="<?= (int) $p['stock'] ?>"
                                               class="form-control form-control-sm qty-input" aria-label="Jumlah <?= esc($p['name'], 'attr') ?>">
                                    </td>
                                    <td class="text-right text-nowrap"><?= rupiah($subtotal) ?></td>
                                    <td>
                                        <form action="<?= site_url('keranjang/' . $p['id'] . '/hapus') ?>" method="post">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-link text-danger" aria-label="Hapus <?= esc($p['name'], 'attr') ?>"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white d-flex justify-content-between">
                    <a href="<?= site_url('/') ?>" class="btn btn-link px-0">&larr; Lanjut belanja</a>
                    <button type="submit" form="formUpdate" class="btn btn-outline-secondary btn-sm"><i class="fas fa-sync"></i> Perbarui jumlah</button>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h6">Ringkasan</h2>
                    <div class="d-flex justify-content-between"><span>Total (<?= array_sum(array_column($items, 'qty')) ?> barang)</span><strong><?= rupiah($total) ?></strong></div>
                    <hr>
                    <a href="<?= site_url('checkout') ?>" class="btn btn-primary btn-block">Checkout</a>
                    <?php if (! session('logged_in')): ?>
                        <p class="small text-muted mt-2 mb-0">Kamu akan diminta login atau daftar terlebih dahulu.</p>
                    <?php endif ?>
                </div>
            </div>
        </div>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
