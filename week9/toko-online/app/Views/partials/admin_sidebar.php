<?php
$menu = [
    ['admin', 'fa-tachometer-alt', 'Dashboard', 'admin'],
    ['admin/pesanan', 'fa-receipt', 'Pesanan', 'admin/pesanan*'],
    ['admin/produk', 'fa-box', 'Produk', 'admin/produk*'],
    ['admin/kategori', 'fa-tags', 'Kategori', 'admin/kategori*'],
];
?>
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= site_url('admin') ?>">
        <div class="sidebar-brand-icon rotate-n-15"><i class="fas fa-store"></i></div>
        <div class="sidebar-brand-text mx-3">TokoKita</div>
    </a>
    <hr class="sidebar-divider my-0">

    <?php foreach ($menu as [$url, $icon, $label, $pattern]): ?>
        <li class="nav-item <?= url_is($pattern) ? 'active' : '' ?>">
            <a class="nav-link" href="<?= site_url($url) ?>"><i class="fas fa-fw <?= $icon ?>"></i><span><?= $label ?></span></a>
        </li>
    <?php endforeach ?>

    <hr class="sidebar-divider">
    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('/') ?>" target="_blank" rel="noopener"><i class="fas fa-fw fa-external-link-alt"></i><span>Lihat Toko</span></a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle" aria-label="Kecilkan sidebar"></button>
    </div>
</ul>
