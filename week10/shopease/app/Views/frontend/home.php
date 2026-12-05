<?= $this->extend('layouts/frontend') ?>
<?php
// Gambar banner & kartu kategori diambil dari produk per kategori ($showcase dari HomeController).
$fallback = array_merge($bestSellers, $latest);
$pick     = static function (string $category, int $i) use ($showcase, $fallback): ?array {
    $pool = ($showcase[$category] ?? []) ?: $fallback;

    return $pool === [] ? null : $pool[$i % count($pool)];
};

$slides = [
    ['hero-1', 'elektronik', 'Promo Akhir Tahun', 'Gadget pilihan, harga bersahabat', 'Earphone, keyboard, dan power bank untuk menemani produktivitasmu setiap hari.', 'produk?kategori=elektronik', 'Belanja Elektronik'],
    ['hero-2', 'fashion', 'Koleksi Baru', 'Tampil santai, tetap rapi setiap hari', 'Kaos, kemeja flanel, dan tas ransel dalam nuansa hangat untuk gaya kasualmu.', 'produk?kategori=fashion', 'Lihat Fashion'],
    ['hero-3', 'olahraga', 'Hidup Sehat', 'Mulai bergerak dari rumah', 'Matras yoga, dumbel, dan perlengkapan olahraga untuk rutinitas yang lebih sehat.', 'produk?kategori=olahraga', 'Lihat Olahraga'],
];
?>

<?= $this->section('hero') ?>
<div id="promo" class="carousel slide hero reveal" role="region" aria-roledescription="carousel" aria-label="Promo">
    <div class="carousel-inner">
        <?php foreach ($slides as $i => [$class, $cat, $kicker, $heading, $text, $link, $cta]): ?>
            <div class="carousel-item<?= $i === 0 ? ' active' : '' ?>">
                <div class="hero-slide <?= $class ?>">
                    <div class="container hero-grid">
                        <div class="hero-copy">
                            <span class="hero-kicker"><?= $kicker ?></span>
                            <?= $i === 0 ? '<h1>' : '<h2>' ?><?= $heading ?><?= $i === 0 ? '</h1>' : '</h2>' ?>
                            <p><?= $text ?></p>
                            <div class="d-flex flex-wrap gap-3">
                                <a href="<?= site_url($link) ?>" class="btn btn-lg hero-cta"><?= $cta ?> <i class="bi bi-arrow-right ms-1"></i></a>
                                <a href="<?= site_url('produk') ?>" class="btn btn-lg hero-cta-alt">Semua produk</a>
                            </div>
                        </div>
                        <?php if (($a = $pick($cat, 0)) && ($b = $pick($cat, 1))): ?>
                            <div class="hero-art" aria-hidden="true">
                                <img class="hero-arch" src="<?= product_image($a['image']) ?>" alt="">
                                <img class="hero-mini" src="<?= product_image($b['image']) ?>" alt="">
                                <div class="price-tag"><small><?= esc($a['name']) ?></small><?= rupiah($a['price']) ?></div>
                            </div>
                        <?php endif ?>
                    </div>
                </div>
            </div>
        <?php endforeach ?>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#promo" data-bs-slide="prev"><span class="hero-arrow"><i class="bi bi-chevron-left"></i></span><span class="visually-hidden">Sebelumnya</span></button>
    <button class="carousel-control-next" type="button" data-bs-target="#promo" data-bs-slide="next"><span class="hero-arrow"><i class="bi bi-chevron-right"></i></span><span class="visually-hidden">Berikutnya</span></button>
    <div class="carousel-indicators">
        <?php foreach ($slides as $i => $s): ?>
            <button type="button" data-bs-target="#promo" data-bs-slide-to="<?= $i ?>"<?= $i === 0 ? ' class="active" aria-current="true"' : '' ?> aria-label="Promo <?= $i + 1 ?>"></button>
        <?php endforeach ?>
    </div>
    <button type="button" id="promo-toggle" class="promo-toggle" aria-label="Jeda putar otomatis banner"><i class="bi bi-pause-fill"></i></button>
</div>

<!-- Keunggulan -->
<div class="trust-strip">
    <ul class="container">
        <li><i class="bi bi-truck"></i><div><span class="t">4 pilihan kurir</span><span class="d">JNE, J&amp;T, SiCepat, POS</span></div></li>
        <li><i class="bi bi-shield-check"></i><div><span class="t">Pembayaran aman</span><span class="d">Diverifikasi oleh admin</span></div></li>
        <li><i class="bi bi-geo-alt"></i><div><span class="t">Lacak pesanan</span><span class="d">Status &amp; nomor resi</span></div></li>
        <li><i class="bi bi-arrow-repeat"></i><div><span class="t">Bisa dibatalkan</span><span class="d">Sebelum pembayaran</span></div></li>
    </ul>
</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- Kategori -->
<section class="home-section">
    <div class="section-intro">
        <div class="eyebrow">Jelajahi</div>
        <h2>Belanja per kategori</h2>
        <p>Pilih yang kamu butuhkan, dari meja kerja sampai dapur.</p>
    </div>
    <ul class="cat-grid">
        <?php foreach ($categories as $c): ?>
            <li>
                <a href="<?= site_url('produk?kategori=' . rawurlencode($c['slug'])) ?>" class="cat-card">
                    <span class="cat-media"><img src="<?= product_image($showcase[$c['slug']][0]['image'] ?? null) ?>" alt="" loading="lazy"></span>
                    <span class="cat-name"><?= esc($c['name']) ?></span>
                    <span class="cat-count"><?= (int) $c['product_count'] ?> produk</span>
                </a>
            </li>
        <?php endforeach ?>
    </ul>
</section>

<?php if ($bestSellers !== []): ?>
<!-- Produk terlaris -->
<section class="home-section pt-0">
    <div class="section-intro">
        <div class="eyebrow">Paling diminati</div>
        <h2>Produk terlaris</h2>
    </div>
    <div class="row row-cols-2 row-cols-md-4 gx-3 gx-lg-4 gy-5">
        <?php foreach ($bestSellers as $p): ?>
            <div class="col"><?= product_card($p) ?></div>
        <?php endforeach ?>
    </div>
</section>
<?php endif ?>

<!-- Sorotan -->
<section class="home-section pt-0">
    <div class="row g-4">
        <div class="col-lg-6">
            <a href="<?= site_url('produk?kategori=buku') ?>" class="feature feature-dark">
                <span class="feature-copy">
                    <span class="eyebrow">Back to work</span>
                    <span class="feature-title">Alat tulis &amp; planner 2027</span>
                    <span class="feature-cta">Lihat koleksi <i class="bi bi-arrow-right"></i></span>
                </span>
                <?php if ($p = $pick('buku', 1)): ?><img src="<?= product_image($p['image']) ?>" alt=""><?php endif ?>
            </a>
        </div>
        <div class="col-lg-6">
            <a href="<?= site_url('produk?kategori=rumah') ?>" class="feature feature-soft">
                <span class="feature-copy">
                    <span class="eyebrow">Di rumah</span>
                    <span class="feature-title">Dapur yang lebih nyaman</span>
                    <span class="feature-cta">Lihat peralatan <i class="bi bi-arrow-right"></i></span>
                </span>
                <?php if ($p = $pick('rumah', 1)): ?><img src="<?= product_image($p['image']) ?>" alt=""><?php endif ?>
            </a>
        </div>
    </div>
</section>

<!-- Produk terbaru -->
<section class="home-section pt-0 pb-3">
    <div class="section-intro">
        <div class="eyebrow">Baru masuk</div>
        <h2>Produk terbaru</h2>
    </div>
    <div class="row row-cols-2 row-cols-md-4 gx-3 gx-lg-4 gy-5">
        <?php foreach ($latest as $p): ?>
            <div class="col"><?= product_card($p) ?></div>
        <?php endforeach ?>
    </div>
    <div class="text-center mt-5">
        <a href="<?= site_url('produk') ?>" class="btn btn-outline-primary btn-lg">Lihat semua produk <i class="bi bi-arrow-right ms-1"></i></a>
    </div>
</section>
<?= $this->endSection() ?>
