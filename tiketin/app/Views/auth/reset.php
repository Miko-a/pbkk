<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="auth-split">
    <?= $this->include('partials/auth_aside', ['heading' => 'Buat password baru yang kuat.']) ?>
    <div class="auth-main">
        <div class="auth-form">
            <div class="mb-4">
                <h1 class="h3 mb-1">Atur ulang password</h1>
                <p class="text-muted mb-0">Buat password baru untuk akunmu.</p>
            </div>
            <form action="<?= site_url('auth/reset') ?>" method="post" novalidate>
                <?= csrf_field() ?>
                <input type="hidden" name="token" value="<?= esc($token) ?>">
                <div class="mb-3"><label class="form-label" for="password">Password baru</label><input class="form-control form-control-lg" id="password" type="password" name="password" autocomplete="new-password" required autofocus><div class="form-text">Minimal 8 karakter, mengandung huruf dan angka.</div></div>
                <div class="mb-3"><label class="form-label" for="password_confirm">Konfirmasi password</label><input class="form-control form-control-lg" id="password_confirm" type="password" name="password_confirm" autocomplete="new-password" required></div>
                <button class="btn btn-primary btn-lg w-100" type="submit" data-once>Simpan Password</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
