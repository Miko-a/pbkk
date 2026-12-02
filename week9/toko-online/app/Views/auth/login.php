<?= $this->extend('layouts/store') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 text-center mb-4">Masuk ke TokoKita</h1>
                <form action="<?= site_url('login') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-control" required autofocus value="<?= form_value('email') ?>">
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Masuk</button>
                </form>
                <p class="text-center small mt-3 mb-0">Belum punya akun? <a href="<?= site_url('register') ?>">Daftar di sini</a></p>
            </div>
            <div class="card-footer small text-muted">
                Akun contoh: pelanggan <code>budi@example.com</code> / <code>customer123</code>,
                admin <code>admin@toko.test</code> / <code>admin123</code>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
