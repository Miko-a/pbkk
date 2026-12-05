<?= $this->extend('layouts/frontend') ?>
<?php
$head = [
    'heading' => 'Keranjang Belanja',
    'text'    => $items === [] ? '' : count($items) . ' produk · ' . $count . ' barang',
    'step'    => 1,
];
?>

<?= $this->section('hero') ?>
<?= $this->setData(['head' => $head])->include('partials/page_head') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php if ($items === []): ?>
    <?= $this->setData(['empty' => ['title' => 'Keranjangmu masih kosong', 'text' => 'Yuk, temukan produk yang kamu suka dan masukkan ke keranjang.', 'url' => 'produk', 'action' => 'Mulai Belanja']])->include('partials/empty') ?>
<?php else: ?>
    <div class="row g-4 g-lg-5">
        <div class="col-lg-8">
            <div class="line-list">
                <?php foreach ($items as $item): ?>
                    <div class="cart-item<?= $item['problem'] ? ' has-problem' : '' ?>">
                        <a href="<?= site_url('produk/' . $item['slug']) ?>" tabindex="-1" aria-hidden="true"><img src="<?= product_image($item['image']) ?>" class="cart-img" alt=""></a>
                        <div class="flex-grow-1 min-w-0">
                            <a href="<?= site_url('produk/' . $item['slug']) ?>" class="cart-name"><?= esc($item['name']) ?></a>
                            <div class="small text-muted"><?= rupiah($item['price']) ?> &middot; stok <?= (int) $item['stock'] ?></div>
                            <?php if ($item['problem']): ?>
                                <div class="small text-danger mt-1"><i class="bi bi-exclamation-triangle"></i> <?= esc($item['problem']) ?></div>
                            <?php endif ?>
                            <div class="d-flex flex-wrap align-items-center gap-3 mt-3">
                                <form action="<?= site_url('keranjang/' . $item['id'] . '/ubah') ?>" method="post" class="cart-qty-form d-flex align-items-center">
                                    <?= csrf_field() ?>
                                    <div class="qty-stepper sm">
                                        <button type="button" data-step="-1" aria-label="Kurangi"><i class="bi bi-dash"></i></button>
                                        <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" max="<?= max(1, (int) $item['stock']) ?>" aria-label="Jumlah <?= esc($item['name'], 'attr') ?>">
                                        <button type="button" data-step="1" aria-label="Tambah"><i class="bi bi-plus"></i></button>
                                    </div>
                                    <button class="btn btn-sm btn-soft ms-2 cart-save" type="submit">Simpan</button>
                                </form>
                                <?= post_button('keranjang/' . $item['id'] . '/hapus', 'Hapus', 'Hapus ' . $item['name'] . ' dari keranjang?', 'btn-link text-danger text-decoration-none px-0') ?>
                            </div>
                        </div>
                        <div class="cart-subtotal"><?= rupiah($item['subtotal']) ?></div>
                    </div>
                <?php endforeach ?>
            </div>
            <a href="<?= site_url('produk') ?>" class="link-arrow d-inline-block mt-4"><i class="bi bi-arrow-left"></i> Lanjut belanja</a>
        </div>

        <div class="col-lg-4">
            <aside class="summary-panel summary-card">
                <h2>Ringkasan belanja</h2>
                <div class="summary-row"><span>Total barang</span><span><?= $count ?> pcs</span></div>
                <div class="summary-row"><span>Ongkos kirim</span><span>Dihitung saat checkout</span></div>
                <hr>
                <div class="summary-total mb-4"><span>Subtotal</span><span class="amount"><?= rupiah($subtotal) ?></span></div>
                <?php if ($has_problem): ?>
                    <div class="alert alert-warning small">Perbaiki barang yang ditandai sebelum checkout.</div>
                    <button class="btn btn-primary btn-lg w-100 rounded-pill" disabled>Checkout</button>
                <?php else: ?>
                    <a href="<?= site_url('checkout') ?>" class="btn btn-primary btn-lg w-100 rounded-pill">Checkout <i class="bi bi-arrow-right ms-1"></i></a>
                <?php endif ?>
                <div class="secure-note mt-3"><i class="bi bi-lock"></i> Harga &amp; stok dicek ulang saat checkout</div>
            </aside>
        </div>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
