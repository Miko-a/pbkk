<?= $this->extend('layouts/frontend') ?>
<?= $this->section('hero') ?>
<div class="auth-split reveal">
    <?= $this->setData(['art' => ['title' => 'Selamat datang kembali', 'images' => ['kemeja-flanel-kotak', 'tas-ransel-laptop-15-inci', 'topi-baseball-polos'], 'points' => [['bag-check', 'Lanjutkan belanja dari keranjangmu'], ['geo-alt', 'Pantau status pesanan dan nomor resi'], ['shield-check', 'Pembayaran diverifikasi oleh admin']]]])->include('partials/auth_art') ?>
    <div class="auth-panel">
            <div class="auth-form">
                <h1 class="mb-2">Masuk</h1>
                <p class="text-muted small mb-4">Masuk untuk berbelanja, atau sebagai admin/operator untuk membuka panel.</p>

                <form action="<?= site_url('login') ?>" method="post" novalidate>
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" class="form-control<?= invalid_class('email') ?>" id="email" name="email" value="<?= form_value('email') ?>" required autofocus autocomplete="email">
                        <?= field_error('email') ?>
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="password">Password</label>
                        <input type="password" class="form-control<?= invalid_class('password') ?>" id="password" name="password" required autocomplete="current-password">
                        <?= field_error('password') ?>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill">Masuk</button>
                </form>

                <p class="text-center small mt-3 mb-0">Belum punya akun? <a href="<?= site_url('register') ?>">Daftar sekarang</a></p>
        <?php if (ENVIRONMENT === 'development'): ?>
            <div class="alert alert-light border small mt-3 mb-0">
                <div class="fw-semibold mb-1"><i class="bi bi-info-circle"></i> Akun demo (data seeder)</div>
                Admin: admin@shopease.test / admin123<br>
                Operator: operator@shopease.test / operator123<br>
                Customer: budi@shopease.test / customer123
            </div>
        <?php endif ?>
            </div>
    </div>
</div>
<?= $this->endSection() ?>
