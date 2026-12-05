<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>
<?php
$stock    = (int) $product['stock'];
$couriers = config('Shop')->couriers;
$cheapest = min(array_column($couriers, 'cost'));
?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb small mb-3">
        <li class="breadcrumb-item"><a href="<?= site_url('/') ?>">Beranda</a></li>
        <li class="breadcrumb-item"><a href="<?= site_url('produk') ?>">Katalog</a></li>
        <li class="breadcrumb-item"><a href="<?= site_url('produk?kategori=' . rawurlencode($product['category_slug'])) ?>"><?= esc($product['category_name']) ?></a></li>
        <li class="breadcrumb-item active text-truncate" aria-current="page"><?= esc($product['name']) ?></li>
    </ol>
</nav>

<div class="row g-4 g-lg-5 pd-layout reveal">
    <!-- Gambar -->
    <div class="col-md-6">
        <div class="gallery-main gallery-sticky">
            <img src="<?= product_image($product['image']) ?>" alt="<?= esc($product['name'], 'attr') ?>">
        </div>
    </div>

    <!-- Info & beli -->
    <div class="col-md-6">
        <a href="<?= site_url('produk?kategori=' . rawurlencode($product['category_slug'])) ?>" class="eyebrow d-inline-block mb-2"><?= esc($product['category_name']) ?></a>
        <h1 class="pd-title mb-3"><?= esc($product['name']) ?></h1>

        <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
            <div class="pd-price"><?= rupiah($product['price']) ?></div>
            <?php if ($stock === 0): ?>
                <span class="stock-pill stock-out"><span class="dot"></span> Stok habis</span>
            <?php elseif ($stock <= 5): ?>
                <span class="stock-pill stock-low"><span class="dot"></span> Tinggal <?= $stock ?> lagi</span>
            <?php else: ?>
                <span class="stock-pill stock-ok"><span class="dot"></span> Stok tersedia: <?= $stock ?></span>
            <?php endif ?>
        </div>

        <div class="buy-box">
            <div>
                <?php if ($stock > 0): ?>
                    <?php if (has_role('admin', 'operator')): ?>
                        <div class="alert alert-light border small mb-0"><i class="bi bi-info-circle"></i> Masuk sebagai customer untuk membeli produk ini.</div>
                    <?php else: ?>
                        <form action="<?= site_url('keranjang/tambah') ?>" method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                            <label for="quantity" class="form-label">Jumlah</label>
                            <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                                <div class="qty-stepper">
                                    <button type="button" data-step="-1" aria-label="Kurangi"><i class="bi bi-dash"></i></button>
                                    <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?= $stock ?>" required>
                                    <button type="button" data-step="1" aria-label="Tambah"><i class="bi bi-plus"></i></button>
                                </div>
                                <span class="small text-muted">Maks. <?= $stock ?> pcs</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-baseline mb-3">
                                <span class="text-muted small">Subtotal</span>
                                <span class="fw-bold fs-5" id="pd-subtotal"><?= rupiah($product['price']) ?></span>
                            </div>
                            <div class="row g-2">
                                <div class="col-sm-6">
                                    <button type="submit" class="btn btn-outline-primary btn-lg w-100"><i class="bi bi-bag-plus me-1"></i> Keranjang</button>
                                </div>
                                <div class="col-sm-6">
                                    <button type="submit" name="buy_now" value="1" class="btn btn-primary btn-lg w-100">Beli Sekarang</button>
                                </div>
                            </div>
                        </form>
                        <?php if (! session('logged_in')): ?>
                            <p class="small text-muted mt-3 mb-0"><i class="bi bi-info-circle"></i> Kamu akan diminta masuk terlebih dahulu.</p>
                        <?php endif ?>
                    <?php endif ?>
                <?php else: ?>
                    <p class="text-muted mb-3">Produk ini sedang habis. Lihat produk serupa di bawah.</p>
                    <button class="btn btn-secondary btn-lg w-100" disabled>Stok Habis</button>
                <?php endif ?>
            </div>
        </div>

        <div class="info-list mb-4">
            <div class="row-item"><i class="bi bi-truck"></i><div><div class="t">Pengiriman mulai <?= rupiah($cheapest) ?></div><div class="d"><?= esc(implode(', ', array_column($couriers, 'name'))) ?></div></div></div>
            <div class="row-item"><i class="bi bi-shield-check"></i><div><div class="t">Pembayaran via transfer bank</div><div class="d">Unggah bukti transfer, lalu admin memverifikasi pesananmu.</div></div></div>
            <div class="row-item"><i class="bi bi-geo-alt"></i><div><div class="t">Pesanan bisa dilacak</div><div class="d">Pantau status dan nomor resi di halaman Pesanan Saya.</div></div></div>
        </div>

        <h2 class="pd-subtitle">Deskripsi produk</h2>
        <div class="prose"><?= nl2br(esc($product['description'] ?? '-')) ?></div>
    </div>
</div>

<?php if ($related !== []): ?>
    <section class="home-section pb-0">
        <div class="section-intro">
            <div class="eyebrow">Masih di <?= esc($product['category_name']) ?></div>
            <h2>Produk serupa</h2>
        </div>
        <div class="row row-cols-2 row-cols-md-4 gx-3 gx-lg-4 gy-5">
            <?php foreach ($related as $p): ?>
                <div class="col"><?= product_card($p) ?></div>
            <?php endforeach ?>
        </div>
        <div class="text-center mt-5">
            <a href="<?= site_url('produk?kategori=' . rawurlencode($product['category_slug'])) ?>" class="btn btn-outline-primary rounded-pill">Lihat semua <?= esc($product['category_name']) ?> <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
    </section>
<?php endif ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    (function () {
        const qty = document.getElementById('quantity');
        const out = document.getElementById('pd-subtotal');
        if (!qty || !out) return;
        const price = <?= json_encode((float) $product['price']) ?>;
        const update = () => { out.textContent = 'Rp ' + Math.round(price * (Number(qty.value) || 1)).toLocaleString('id-ID'); };
        qty.addEventListener('input', update);
        qty.addEventListener('change', update);
    })();
</script>
<?= $this->endSection() ?>
