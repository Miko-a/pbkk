<?= $this->extend('layouts/frontend') ?>
<?= $this->section('hero') ?>
<div class="auth-split reveal">
    <?= $this->setData(['art' => ['title' => 'Belanja lebih mudah dengan akun ShopEase', 'images' => ['botol-minum-termos-500-ml', 'lampu-meja-led', 'buku-catatan-a5-dotted'], 'points' => [['lightning-charge', 'Daftar gratis, kurang dari satu menit'], ['bookmark-heart', 'Simpan beberapa alamat pengiriman'], ['receipt', 'Riwayat pesanan tersimpan rapi']]]])->include('partials/auth_art') ?>
    <div class="auth-panel">
            <div class="auth-form">
                <h1 class="mb-2">Buat akun</h1>
                <p class="text-muted small mb-4">Daftar gratis untuk mulai berbelanja.</p>

                <form action="<?= site_url('register') ?>" method="post" novalidate>
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label" for="name">Nama lengkap</label>
                        <input type="text" class="form-control<?= invalid_class('name') ?>" id="name" name="name" value="<?= form_value('name') ?>" required maxlength="100" autocomplete="name">
                        <?= field_error('name') ?>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-sm-7">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" class="form-control<?= invalid_class('email') ?>" id="email" name="email" value="<?= form_value('email') ?>" required autocomplete="email">
                            <?= field_error('email') ?>
                        </div>
                        <div class="col-sm-5">
                            <label class="form-label" for="phone">No. HP</label>
                            <input type="tel" class="form-control<?= invalid_class('phone') ?>" id="phone" name="phone" value="<?= form_value('phone') ?>" required inputmode="numeric" autocomplete="tel">
                            <?= field_error('phone') ?>
                        </div>
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <label class="form-label" for="password">Password</label>
                            <input type="password" class="form-control<?= invalid_class('password') ?>" id="password" name="password" required minlength="8" autocomplete="new-password">
                            <div class="form-text">Minimal 8 karakter.</div>
                            <?= field_error('password') ?>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="password_confirm">Ulangi password</label>
                            <input type="password" class="form-control<?= invalid_class('password_confirm') ?>" id="password_confirm" name="password_confirm" required autocomplete="new-password">
                            <?= field_error('password_confirm') ?>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill">Daftar</button>
                </form>

                <p class="text-center small mt-3 mb-0">Sudah punya akun? <a href="<?= site_url('login') ?>">Masuk</a></p>
            </div>
    </div>
</div>
<?= $this->endSection() ?>
