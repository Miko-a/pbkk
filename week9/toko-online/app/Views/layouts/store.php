<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= esc($title ?? 'Toko') ?> | TokoKita</title>
    <link rel="shortcut icon" href="<?= base_url('favicon.ico') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f5f6fa; }
        .navbar-brand { font-weight: 800; letter-spacing: .5px; }
        .product-card img { aspect-ratio: 4 / 3; object-fit: cover; }
        .product-card.habis img { filter: grayscale(1); opacity: .6; }
        .product-card:hover { transform: translateY(-2px); transition: transform .15s; }
        .cart-thumb { width: 72px; height: 54px; object-fit: cover; border-radius: .25rem; }
        .qty-input { max-width: 90px; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <?= $this->include('partials/store_navbar') ?>

    <main class="container py-4 flex-grow-1">
        <?= $this->include('partials/flash') ?>
        <?= $this->renderSection('content') ?>
    </main>

    <footer class="bg-white border-top py-4 mt-4">
        <div class="container d-flex flex-wrap justify-content-between small text-muted">
            <span>&copy; <?= date('Y') ?> TokoKita &middot; Latihan 2 PBKK</span>
            <span>Dibuat dengan CodeIgniter <?= esc(\CodeIgniter\CodeIgniter::CI_VERSION) ?> &amp; Bootstrap 4</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
