<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="auth-split">
    <?= $this->include('partials/auth_aside', ['heading' => 'Selamat datang kembali.']) ?>
    <div class="auth-main">
        <div class="auth-form">
            <div class="mb-4">
                <h1 class="h3 mb-1">Masuk ke akunmu</h1>
                <p class="text-muted mb-0">Gunakan email dan password yang terdaftar.</p>
            </div>
            <form action="<?= site_url('auth/login') ?>" method="post" novalidate>
                <?= csrf_field() ?>
                <div class="mb-3"><label class="form-label" for="email">Email</label>
                    <input class="form-control form-control-lg" id="email" type="email" name="email" value="<?= esc(old('email')) ?>" autocomplete="username" required autofocus></div>
                <div class="mb-2"><label class="form-label d-flex justify-content-between" for="password"><span>Password</span><a class="small fw-normal" href="<?= site_url('forgot-password') ?>">Lupa password?</a></label>
                    <input class="form-control form-control-lg" id="password" type="password" name="password" autocomplete="current-password" required></div>
                <button class="btn btn-primary btn-lg w-100 mt-3" type="submit" data-once>Masuk</button>
            </form>
            <p class="text-center small text-muted mt-4 mb-0">Belum punya akun? <a href="<?= site_url('register') ?>" class="fw-semibold">Daftar sekarang</a></p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
