<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#14284B">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <title><?= esc($title ?? 'TIKETIN') ?> · TIKETIN</title>
    <link rel="icon" type="image/svg+xml" href="<?= base_url('assets/img/favicon.svg') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/fonts.css') ?>?v=1">
    <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') ?>">
    <link href="<?= base_url('assets/css/app.css') ?>?v=13" rel="stylesheet">
    <?= $this->renderSection('head') ?>
</head>
<body class="d-flex flex-column min-vh-100">
<a class="skip-link" href="#content">Lewati ke konten</a>

<nav class="navbar navbar-expand-lg tk-nav sticky-top no-print">
    <div class="container">
        <a class="navbar-brand" href="<?= site_url('/') ?>"><i class="bi bi-ticket-perforated-fill"></i> TIKETIN</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Buka menu"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3">
                <li class="nav-item"><a class="nav-link <?= nav_active('') ?>" href="<?= site_url('/') ?>">Beranda</a></li>
                <li class="nav-item"><a class="nav-link <?= nav_active('events') ?>" href="<?= site_url('events') ?>">Jelajahi Acara</a></li>
                <?php if (session('isLoggedIn') && ! is_staff()) : ?>
                    <li class="nav-item"><a class="nav-link <?= nav_active('customer/tickets') ?>" href="<?= site_url('customer/tickets') ?>">Tiket Saya</a></li>
                    <li class="nav-item"><a class="nav-link <?= nav_active('customer/bookings') ?>" href="<?= site_url('customer/bookings') ?>">Pesanan</a></li>
                <?php endif ?>
            </ul>
            <?php if (session('isLoggedIn')) : $nm = (string) session('name'); ?>
                <div class="dropdown">
                    <a class="d-flex align-items-center gap-2 text-white text-decoration-none dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="avatar"><?= esc(mb_strtoupper(mb_substr($nm, 0, 1))) ?></span>
                        <span class="d-none d-lg-inline"><?= esc($nm) ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                        <li class="px-3 py-2"><div class="fw-semibold"><?= esc($nm) ?></div><small class="text-muted"><?= esc(role_label(current_role())) ?></small></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?= dashboard_url() ?>"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                        <?php if (! is_staff()) : ?>
                            <li><a class="dropdown-item" href="<?= site_url('customer/tickets') ?>"><i class="bi bi-qr-code me-2"></i>Tiket Saya</a></li>
                            <li><a class="dropdown-item" href="<?= site_url('customer/bookings') ?>"><i class="bi bi-receipt me-2"></i>Riwayat Pesanan</a></li>
                        <?php endif ?>
                        <li><a class="dropdown-item" href="<?= site_url('profile') ?>"><i class="bi bi-person me-2"></i>Profil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><form action="<?= site_url('logout') ?>" method="post"><?= csrf_field() ?><button class="dropdown-item text-danger" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button></form></li>
                    </ul>
                </div>
            <?php else : ?>
                <div class="d-flex gap-2">
                    <a class="btn btn-outline-light" href="<?= site_url('login') ?>">Masuk</a>
                    <a class="btn btn-accent" href="<?= site_url('register') ?>">Daftar</a>
                </div>
            <?php endif ?>
        </div>
    </div>
</nav>

<main id="content" class="flex-grow-1">
    <?= $this->include('partials/flash') ?>
    <?= $this->renderSection('content') ?>
</main>

<footer class="footer no-print">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-5">
                <div class="h5 text-white mb-2"><i class="bi bi-ticket-perforated-fill text-warning"></i> TIKETIN</div>
                <p class="small mb-0">Platform pemesanan tiket acara online yang aman. Pesan, bayar, dan masuk dengan e-ticket QR Code.</p>
            </div>
            <div class="col-6 col-md-3"><div class="text-white fw-semibold mb-2">Jelajahi</div>
                <div class="d-grid gap-1 small"><a href="<?= site_url('events') ?>">Semua acara</a><a href="<?= site_url('register') ?>">Daftar akun</a><a href="<?= site_url('login') ?>">Masuk</a></div></div>
            <div class="col-6 col-md-4"><div class="text-white fw-semibold mb-2">Bantuan</div>
                <div class="small">Pembayaran dikonfirmasi otomatis. Tiket terbit segera setelah pembayaran terverifikasi.</div></div>
        </div>
        <hr class="border-secondary-subtle my-3">
        <div class="small">&copy; <?= date('Y') ?> TIKETIN. Dibuat untuk tugas PBKK.</div>
    </div>
</footer>

<script src="<?= base_url('assets/vendor/bootstrap/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/js/app.js') ?>?v=6"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
