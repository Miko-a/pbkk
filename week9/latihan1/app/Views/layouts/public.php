<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Latihan 1') ?> | Latihan 1 CodeIgniter</title>
    <link rel="shortcut icon" href="<?= base_url('favicon.ico') ?>">
    <link href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/sb-admin-2.min.css') ?>" rel="stylesheet">
</head>
<body class="bg-gray-100 d-flex flex-column min-vh-100">

    <?= $this->include('_partials/public_navbar') ?>

    <main class="container py-5 flex-grow-1">
        <?= $this->renderSection('content') ?>
    </main>

    <footer class="bg-white py-3 border-top">
        <div class="container text-center small text-muted">
            &copy; <?= date('Y') ?> <?= esc($biodata->nama ?? '') ?> &middot;
            CodeIgniter <?= esc(\CodeIgniter\CodeIgniter::CI_VERSION) ?> &middot;
            Halaman dirender dalam {elapsed_time} detik
        </div>
    </footer>

    <script src="<?= base_url('assets/vendor/jquery/jquery.min.js') ?>"></script>
    <script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
