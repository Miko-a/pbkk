<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-lg-5">
        <div class="card shadow mb-4">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Akun</h6></div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr><th>Nama</th><td><?= esc($user['name']) ?></td></tr>
                    <tr><th>Username</th><td><code><?= esc($user['username']) ?></code></td></tr>
                    <tr><th>Email</th><td><?= esc($user['email'] ?? '-') ?></td></tr>
                    <tr><th>Role</th><td class="text-capitalize"><?= esc($user['role']) ?></td></tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Ganti Password</h6></div>
            <div class="card-body">
                <form action="<?= site_url('profil/password') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label for="password_lama">Password lama</label>
                        <input type="password" id="password_lama" name="password_lama" class="form-control<?= invalid_class('password_lama') ?>" required>
                        <?= field_error('password_lama') ?>
                    </div>
                    <div class="form-group">
                        <label for="password_baru">Password baru</label>
                        <input type="password" id="password_baru" name="password_baru" class="form-control<?= invalid_class('password_baru') ?>" required minlength="6">
                        <?= field_error('password_baru') ?>
                    </div>
                    <div class="form-group">
                        <label for="konfirmasi">Ulangi password baru</label>
                        <input type="password" id="konfirmasi" name="konfirmasi" class="form-control<?= invalid_class('konfirmasi') ?>" required>
                        <?= field_error('konfirmasi') ?>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-key"></i> Simpan Password</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
