<?= $this->extend('layouts/store') ?>

<?= $this->section('content') ?>
<?php $sisa = (int) $product['stock'] - $inCart; ?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb bg-transparent px-0">
        <li class="breadcrumb-item"><a href="<?= site_url('/') ?>">Beranda</a></li>
        <li class="breadcrumb-item"><a href="<?= site_url('/?kategori=' . rawurlencode($product['category_slug'])) ?>"><?= esc($product['category_name']) ?></a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= esc($product['name']) ?></li>
    </ol>
</nav>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3 mb-md-0">
                <img src="<?= product_image($product['image']) ?>" alt="<?= esc($product['name'], 'attr') ?>" class="img-fluid rounded w-100">
            </div>
            <div class="col-md-6">
                <span class="badge badge-light"><?= esc($product['category_name']) ?></span>
                <h1 class="h3 mt-2"><?= esc($product['name']) ?></h1>
                <p class="h3 text-primary font-weight-bold"><?= rupiah($product['price']) ?></p>

                <p class="mb-3">
                    <?php if ((int) $product['stock'] === 0): ?>
                        <span class="badge badge-secondary p-2">Stok habis</span>
                    <?php else: ?>
                        <span class="text-success"><i class="fas fa-check-circle"></i> Stok tersedia: <?= (int) $product['stock'] ?></span>
                        <?php if ($inCart > 0): ?><br><small class="text-muted"><?= $inCart ?> sudah ada di keranjangmu.</small><?php endif ?>
                    <?php endif ?>
                </p>

                <?php if ($sisa > 0): ?>
                    <form action="<?= site_url('keranjang') ?>" method="post" class="mb-3">
                        <?= csrf_field() ?>
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <div class="form-row align-items-end">
                            <div class="col-auto">
                                <label for="qty" class="small mb-1">Jumlah</label>
                                <input type="number" id="qty" name="qty" value="1" min="1" max="<?= $sisa ?>" class="form-control qty-input" required>
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-outline-primary"><i class="fas fa-cart-plus"></i> Tambah ke Keranjang</button>
                            </div>
                            <div class="col-auto">
                                <button type="submit" name="beli_sekarang" value="1" class="btn btn-primary">Beli Sekarang</button>
                            </div>
                        </div>
                    </form>
                <?php elseif ((int) $product['stock'] > 0): ?>
                    <p class="text-muted small">Seluruh stok yang tersedia sudah ada di keranjangmu. <a href="<?= site_url('keranjang') ?>">Lihat keranjang</a></p>
                <?php endif ?>

                <h2 class="h6 mt-4">Deskripsi</h2>
                <p class="text-muted" style="white-space: pre-line"><?= esc($product['description'] ?? 'Belum ada deskripsi.') ?></p>
            </div>
        </div>
    </div>
</div>

<?php if ($related !== []): ?>
    <h2 class="h5 mb-3">Produk serupa</h2>
    <div class="row">
        <?php foreach ($related as $p): ?>
            <div class="col-6 col-md-3 mb-4"><?= product_card($p) ?></div>
        <?php endforeach ?>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
