<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Toko Online') ?> | ShopEase</title>
    <meta name="theme-color" content="#664930">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <?= $this->include('partials/theme_init') ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('css/shopease.css') ?>" rel="stylesheet">
</head>
<body class="store d-flex flex-column min-vh-100">
<a class="skip-link" href="#konten">Lewati ke konten utama</a>

<div class="topbar py-2 d-none d-md-block">
    <div class="container d-flex justify-content-between">
        <span><i class="bi bi-truck me-1"></i> Kirim via JNE, J&amp;T, SiCepat &amp; POS<span class="sep">|</span><i class="bi bi-shield-check me-1"></i> Pembayaran diverifikasi admin</span>
        <span>
            <?php if (has_role('customer')): ?>
                <a href="<?= site_url('pesanan') ?>"><i class="bi bi-geo me-1"></i>Lacak pesanan</a>
            <?php else: ?>
                <a href="<?= site_url('produk') ?>">Jelajahi katalog</a>
            <?php endif ?>
        </span>
    </div>
</div>

<nav class="navbar navbar-expand-lg store-navbar sticky-top" aria-label="Utama">
    <div class="container">
        <a class="navbar-brand fs-4" href="<?= site_url('/') ?>">ShopEase</a>

        <div class="d-flex align-items-center gap-1 d-lg-none">
            <button type="button" class="theme-toggle" aria-pressed="false" aria-label="Mode gelap" title="Mode gelap"><i class="bi bi-moon-stars"></i></button>
            <?php if (has_role('customer')): ?>
                <a class="nav-link nav-icon-btn position-relative<?= menu_active('keranjang') ?>"<?= menu_current('keranjang') ?> href="<?= site_url('keranjang') ?>" aria-label="Keranjang, <?= cart_count() ?> barang">
                    <i class="bi bi-bag<?= menu_active('keranjang') ? '-fill' : '' ?> fs-5"></i>
                    <?php if (($count = cart_count()) > 0): ?><span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-badge"><?= $count ?></span><?php endif ?>
                </a>
            <?php endif ?>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Menu">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-lg-3 me-lg-3">
                <li class="nav-item"><a class="nav-link<?= menu_active('', true) ?>"<?= menu_current('', true) ?> href="<?= site_url('/') ?>">Beranda</a></li>
                <li class="nav-item"><a class="nav-link<?= menu_active('produk') ?>"<?= menu_current('produk') ?> href="<?= site_url('produk') ?>">Katalog</a></li>
            </ul>

            <form class="nav-search flex-grow-1 my-2 my-lg-0" action="<?= site_url('produk') ?>" method="get" role="search">
                <i class="bi bi-search"></i>
                <input class="form-control" type="search" name="q" placeholder="Cari earphone, kaos, matras yoga…" value="<?= esc((string) service('request')->getGet('q'), 'attr') ?>" aria-label="Cari produk">
                <button class="btn btn-primary" type="submit">Cari</button>
            </form>

            <ul class="navbar-nav ms-lg-3 align-items-lg-center gap-lg-1">
                <li class="nav-item d-none d-lg-block"><button type="button" class="theme-toggle" aria-pressed="false" aria-label="Mode gelap" title="Mode gelap"><i class="bi bi-moon-stars"></i></button></li>
                <?php if (has_role('customer')): ?>
                    <li class="nav-item d-none d-lg-block">
                        <a class="nav-link nav-icon-btn<?= menu_active('keranjang') ?>"<?= menu_current('keranjang') ?> href="<?= site_url('keranjang') ?>" aria-label="Keranjang, <?= cart_count() ?> barang" title="Keranjang">
                            <i class="bi bi-bag<?= menu_active('keranjang') ? '-fill' : '' ?> fs-5"></i>
                            <?php if (($count = cart_count()) > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-badge"><?= $count ?></span>
                            <?php endif ?>
                        </a>
                    </li>
                <?php endif ?>

                <?php if (session('logged_in')): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="avatar"><?= esc(mb_strtoupper(mb_substr((string) session('name'), 0, 1))) ?></span>
                            <span class="text-truncate" style="max-width: 140px"><?= esc(session('name')) ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-header text-wrap">Masuk sebagai <strong><?= esc(session('name')) ?></strong></span></li>
                            <?php if (has_role('customer')): ?>
                                <li><a class="dropdown-item" href="<?= site_url('pesanan') ?>"><i class="bi bi-receipt me-2"></i>Pesanan Saya</a></li>
                                <li><a class="dropdown-item" href="<?= site_url('keranjang') ?>"><i class="bi bi-bag me-2"></i>Keranjang</a></li>
                                <li><a class="dropdown-item" href="<?= site_url('akun/alamat') ?>"><i class="bi bi-geo-alt me-2"></i>Alamat Saya</a></li>
                            <?php else: ?>
                                <li><a class="dropdown-item" href="<?= site_url('admin') ?>"><i class="bi bi-speedometer2 me-2"></i>Panel Admin</a></li>
                            <?php endif ?>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="<?= site_url('logout') ?>" method="post">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('login') ?>">Masuk</a></li>
                    <li class="nav-item"><a class="btn btn-primary ms-lg-1" href="<?= site_url('register') ?>">Daftar</a></li>
                <?php endif ?>
            </ul>
        </div>
    </div>
</nav>

<main id="konten" class="flex-grow-1" tabindex="-1">
    <?php if (session()->getFlashdata('success') || session()->getFlashdata('error')): ?>
        <div class="container pt-3"><?= $this->include('partials/flash') ?></div>
    <?php endif ?>
    <?= $this->renderSection('hero') ?>
    <div class="container py-4">
        <?= $this->renderSection('content') ?>
    </div>
</main>

<footer class="store-footer pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-2 footer-brand fw-bold fs-4 mb-2 font-serif"><span class="brand-mark"><i class="bi bi-bag-heart-fill"></i></span>ShopEase</div>
                <p class="small mb-3 pe-lg-4">Toko online untuk kebutuhan sehari-hari: elektronik, fashion, rumah tangga, olahraga, dan alat tulis. Belanja mudah, pesanan mudah dilacak.</p>
            </div>
            <div class="col-6 col-lg-2">
                <h2 class="footer-title">Belanja</h2>
                <ul class="small">
                    <li><a href="<?= site_url('produk') ?>">Semua Produk</a></li>
                    <li><a href="<?= site_url('produk?sort=harga_asc') ?>">Harga Terendah</a></li>
                    <li><a href="<?= site_url('keranjang') ?>">Keranjang</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h2 class="footer-title">Akun</h2>
                <ul class="small">
                    <li><a href="<?= site_url('pesanan') ?>">Lacak Pesanan</a></li>
                    <li><a href="<?= site_url('akun/alamat') ?>">Alamat Saya</a></li>
                    <?php if (! session('logged_in')): ?><li><a href="<?= site_url('register') ?>">Daftar Akun</a></li><?php endif ?>
                </ul>
            </div>
            <div class="col-lg-4">
                <h2 class="footer-title">Pembayaran</h2>
                <div class="mb-3">
                    <?php foreach (config('Shop')->bankAccounts as $b): ?><span class="chip-dark"><i class="bi bi-bank me-1"></i>Transfer <?= esc($b['bank']) ?></span><?php endforeach ?>
                </div>
                <h2 class="footer-title">Pengiriman</h2>
                <div>
                    <?php foreach (config('Shop')->couriers as $c): ?><span class="chip-dark"><?= esc($c['name']) ?></span><?php endforeach ?>
                </div>
            </div>
        </div>
        <hr class="my-4">
        <div class="d-flex flex-wrap justify-content-between gap-2 small">
            <span>&copy; <?= date('Y') ?> ShopEase &middot; Studi Kasus Web Framework</span>
            <span>Dibangun dengan CodeIgniter <?= esc(\CodeIgniter\CodeIgniter::CI_VERSION) ?> &amp; Bootstrap 5</span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('js/shopease.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
