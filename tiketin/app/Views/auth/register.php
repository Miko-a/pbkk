<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="auth-split">
    <?= $this->include('partials/auth_aside', ['heading' => 'Satu akun untuk semua acara favoritmu.']) ?>
    <div class="auth-main">
        <div class="auth-form" style="max-width:480px">
            <div class="mb-4">
                <h1 class="h3 mb-1">Buat akun baru</h1>
                <p class="text-muted mb-0">Gratis, dan hanya butuh satu menit.</p>
            </div>
            <form action="<?= site_url('auth/register') ?>" method="post" novalidate>
                <?= csrf_field() ?>
                <div class="mb-3"><label class="form-label" for="name">Nama lengkap</label><input class="form-control" id="name" name="name" value="<?= esc(old('name')) ?>" autocomplete="name" required></div>
                <div class="row g-3 mb-3">
                    <div class="col-md-7"><label class="form-label" for="email">Email</label><input class="form-control" id="email" type="email" name="email" value="<?= esc(old('email')) ?>" autocomplete="email" required></div>
                    <div class="col-md-5"><label class="form-label" for="phone">No. HP <span class="text-muted fw-normal">(opsional)</span></label><input class="form-control" id="phone" name="phone" value="<?= esc(old('phone')) ?>" autocomplete="tel" inputmode="tel"></div>
                </div>
                <div class="mb-3"><label class="form-label" for="password">Password</label><input class="form-control" id="password" type="password" name="password" autocomplete="new-password" required aria-describedby="pwHelp"><div id="pwHelp" class="form-text">Minimal 8 karakter, mengandung huruf dan angka.</div></div>
                <div class="mb-3"><label class="form-label" for="password_confirm">Konfirmasi password</label><input class="form-control" id="password_confirm" type="password" name="password_confirm" autocomplete="new-password" required></div>
                <button class="btn btn-primary btn-lg w-100 mt-2" type="submit" data-once>Daftar</button>
            </form>
            <p class="text-center small text-muted mt-4 mb-0">Sudah punya akun? <a href="<?= site_url('login') ?>" class="fw-semibold">Masuk</a></p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
