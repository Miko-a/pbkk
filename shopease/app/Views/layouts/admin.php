<?php
$menu = [
    ['Utama', null],
    ['Dashboard', 'admin', 'speedometer2', ['admin', 'operator'], true],
    ['Transaksi', null],
    ['Pesanan', 'admin/pesanan', 'receipt', ['admin', 'operator']],
    ['Pembayaran', 'admin/pembayaran', 'credit-card', ['admin']],
    ['Pengiriman', 'admin/pengiriman', 'truck', ['admin', 'operator']],
    ['Katalog', null],
    ['Produk', 'admin/produk', 'box-seam', ['admin']],
    ['Kategori', 'admin/kategori', 'tags', ['admin']],
    ['Stok', 'admin/stok', 'boxes', ['admin', 'operator']],
    ['Lainnya', null],
    ['Pelanggan', 'admin/pelanggan', 'people', ['admin']],
    ['Laporan', 'admin/laporan', 'bar-chart-line', ['admin']],
];
// Ikon yang punya versi isi (-fill) untuk menandai menu aktif.
$hasFill = ['credit-card', 'box-seam', 'tags', 'people', 'bar-chart-line'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Panel') ?> | Panel ShopEase</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <?= $this->include('partials/theme_init') ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('css/shopease.css') ?>" rel="stylesheet">
</head>
<body>
<a class="skip-link" href="#konten">Lewati ke konten utama</a>
<div class="d-lg-flex admin-wrapper">
    <aside class="admin-sidebar p-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="<?= site_url('admin') ?>" class="brand text-decoration-none"><i class="bi bi-bag-heart-fill"></i> ShopEase</a>
            <button class="btn btn-sm btn-outline-secondary d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#adminMenu" aria-controls="adminMenu" aria-expanded="false" aria-label="Menu"><i class="bi bi-list"></i></button>
        </div>
        <nav class="collapse d-lg-block" id="adminMenu" aria-label="Panel admin">
            <ul class="nav flex-column gap-1">
                <?php $label = null; ?>
                <?php foreach ($menu as $item): ?>
                    <?php if ($item[1] === null): $label = $item[0]; continue; endif ?>
                    <?php if (! has_role(...$item[3])) continue; ?>
                    <?php if ($label !== null): ?><li class="menu-label"><?= esc($label) ?></li><?php $label = null; endif ?>
                    <li class="nav-item">
                        <?php $active = menu_active($item[1], $item[4] ?? false) !== ''; ?>
                        <a class="nav-link<?= $active ? ' active' : '' ?>"<?= $active ? ' aria-current="page"' : '' ?> href="<?= site_url($item[1]) ?>"><i class="bi bi-<?= $item[2] . ($active && in_array($item[2], $hasFill, true) ? '-fill' : '') ?>"></i> <?= esc($item[0]) ?></a>
                    </li>
                <?php endforeach ?>
                <li class="menu-label">Toko</li>
                <li class="nav-item"><a class="nav-link" href="<?= site_url('/') ?>" target="_blank"><i class="bi bi-shop"></i> Lihat Toko</a></li>
            </ul>
        </nav>
    </aside>

    <div class="flex-grow-1 min-w-0">
        <header class="admin-topbar bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
            <h1 class="h5 mb-0 fw-bold"><?= esc($title ?? '') ?></h1>
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="theme-toggle" aria-pressed="false" aria-label="Mode gelap" title="Mode gelap"><i class="bi bi-moon-stars"></i></button>
                <span class="small text-muted d-none d-sm-inline"><?= esc(session('name')) ?> <?= role_badge(session('role')) ?></span>
                <form action="<?= site_url('logout') ?>" method="post" class="m-0">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-box-arrow-right"></i> Keluar</button>
                </form>
            </div>
        </header>

        <main id="konten" class="p-4" tabindex="-1">
            <?= $this->include('partials/flash') ?>
            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('js/shopease.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
