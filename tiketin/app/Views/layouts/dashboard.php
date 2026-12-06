<?php
$role = current_role();
$menu = [];
if (in_array($role, ['admin', 'organizer'], true)) {
    $menu[] = ['label' => 'Utama'];
    $menu[] = ['Dashboard', 'admin/dashboard', 'speedometer2'];
    $menu[] = ['label' => 'Kelola'];
    $menu[] = ['Data Acara', 'admin/events', 'calendar-event'];
    $menu[] = ['Kategori Tiket', 'admin/tickets', 'ticket-perforated'];
    $menu[] = ['label' => 'Transaksi'];
    $menu[] = ['Pemesanan', 'admin/bookings', 'receipt'];
    $menu[] = ['Pembayaran', 'admin/payments', 'credit-card'];
    $menu[] = ['E-Ticket', 'admin/etickets', 'qr-code'];
    $menu[] = ['label' => 'Operasional'];
    $menu[] = ['Scan Tiket', 'officer/scan', 'upc-scan'];
    $menu[] = ['Riwayat Check-in', 'officer/checkins', 'check2-square'];
    $menu[] = ['Laporan', 'admin/reports', 'bar-chart-line'];
    if ($role === 'admin') {
        $menu[] = ['label' => 'Sistem'];
        $menu[] = ['Kategori Acara', 'admin/categories', 'tags'];
        $menu[] = ['Pengguna', 'admin/users', 'people'];
    }
} elseif ($role === 'officer') {
    $menu[] = ['label' => 'Petugas'];
    $menu[] = ['Scan Tiket', 'officer/scan', 'upc-scan'];
    $menu[] = ['Riwayat Check-in', 'officer/checkins', 'check2-square'];
}
$menu[] = ['label' => 'Akun'];
$menu[] = ['Profil', 'profile', 'person-circle'];
$nm = (string) session('name');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#14284B">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <title><?= esc($title ?? 'Panel') ?> · TIKETIN</title>
    <link rel="icon" type="image/svg+xml" href="<?= base_url('assets/img/favicon.svg') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/fonts.css') ?>?v=1">
    <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') ?>">
    <link href="<?= base_url('assets/css/app.css') ?>?v=13" rel="stylesheet">
    <?= $this->renderSection('head') ?>
</head>
<body>
<a class="skip-link" href="#content">Lewati ke konten</a>
<div class="dash">
    <aside class="sidebar no-print" id="sidebar" aria-label="Menu utama">
        <a class="brand" href="<?= dashboard_url() ?>"><i class="bi bi-ticket-perforated-fill"></i> TIKETIN</a>
        <nav class="nav flex-column">
            <?php foreach ($menu as $m) : ?>
                <?php if (isset($m['label'])) : ?>
                    <div class="menu-label"><?= esc($m['label']) ?></div>
                <?php else : ?>
                    <a class="nav-link <?= nav_active($m[1]) ?>" href="<?= site_url($m[1]) ?>"><i class="bi bi-<?= $m[2] ?>"></i><?= esc($m[0]) ?></a>
                <?php endif ?>
            <?php endforeach ?>
        </nav>
        <div class="side-foot">
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="avatar"><?= esc(mb_strtoupper(mb_substr($nm, 0, 1))) ?></span>
                <div class="min-w-0"><div class="fw-semibold text-truncate"><?= esc($nm) ?></div><small class="opacity-75"><?= esc(role_label($role)) ?></small></div>
            </div>
            <form action="<?= site_url('logout') ?>" method="post"><?= csrf_field() ?><button class="btn btn-sm btn-outline-light w-100" type="submit"><i class="bi bi-box-arrow-right me-1"></i>Keluar</button></form>
        </div>
    </aside>

    <div class="dash-main">
        <header class="topbar no-print">
            <button class="btn btn-light d-lg-none" id="sidebarToggle" type="button" aria-label="Buka menu"><i class="bi bi-list fs-5"></i></button>
            <div class="fw-semibold text-truncate"><?= esc($title ?? '') ?></div>
            <div class="ms-auto d-flex gap-2">
                <a class="btn btn-sm btn-outline-primary" href="<?= site_url('/') ?>" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right me-1"></i><span class="d-none d-sm-inline">Lihat situs</span></a>
            </div>
        </header>
        <main id="content" class="dash-content">
            <?= $this->include('partials/flash') ?>
            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>
<script src="<?= base_url('assets/vendor/bootstrap/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/js/app.js') ?>?v=6"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
