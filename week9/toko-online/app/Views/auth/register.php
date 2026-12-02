<?= $this->extend('layouts/store') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 text-center mb-4">Daftar Akun Pelanggan</h1>
                <form action="<?= site_url('register') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label for="name">Nama lengkap <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" class="form-control<?= invalid_class('name') ?>" required maxlength="100" value="<?= form_value('name') ?>">
                        <?= field_error('name') ?>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-7">
                            <label for="email">Email <span class="text-danger">*</span></label>
                            <input type="email" id="email" name="email" class="form-control<?= invalid_class('email') ?>" required maxlength="100" value="<?= form_value('email') ?>">
                            <?= field_error('email') ?>
                        </div>
                        <div class="form-group col-md-5">
                            <label for="phone">No. HP</label>
                            <input type="tel" id="phone" name="phone" class="form-control<?= invalid_class('phone') ?>" maxlength="20" inputmode="numeric" value="<?= form_value('phone') ?>">
                            <?= field_error('phone') ?>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="password">Password <span class="text-danger">*</span></label>
                            <input type="password" id="password" name="password" class="form-control<?= invalid_class('password') ?>" required minlength="6">
                            <?= field_error('password') ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="password_confirm">Ulangi password <span class="text-danger">*</span></label>
                            <input type="password" id="password_confirm" name="password_confirm" class="form-control<?= invalid_class('password_confirm') ?>" required>
                            <?= field_error('password_confirm') ?>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Daftar</button>
                </form>
                <p class="text-center small mt-3 mb-0">Sudah punya akun? <a href="<?= site_url('login') ?>">Masuk</a></p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
