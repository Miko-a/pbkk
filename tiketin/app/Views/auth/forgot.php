<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="auth-split">
    <?= $this->include('partials/auth_aside', ['heading' => 'Lupa password? Tenang, kami bantu.']) ?>
    <div class="auth-main">
        <div class="auth-form">
            <div class="mb-4">
                <h1 class="h3 mb-1">Lupa password</h1>
                <p class="text-muted mb-0">Masukkan email akunmu. Kami akan mengirim tautan untuk mengatur ulang password.</p>
            </div>
            <form action="<?= site_url('auth/forgot') ?>" method="post" novalidate>
                <?= csrf_field() ?>
                <div class="mb-3"><label class="form-label" for="email">Email</label><input class="form-control form-control-lg" id="email" type="email" name="email" value="<?= esc(old('email')) ?>" required autofocus></div>
                <button class="btn btn-primary btn-lg w-100" type="submit" data-once>Kirim Tautan Reset</button>
            </form>
            <p class="text-center small mt-4 mb-0"><a href="<?= site_url('login') ?>"><i class="bi bi-arrow-left"></i> Kembali ke login</a></p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
