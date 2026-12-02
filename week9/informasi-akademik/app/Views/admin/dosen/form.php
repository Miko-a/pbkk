<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $action = $dosen === null ? 'admin/dosen' : "admin/dosen/{$dosen['id']}"; ?>
<div class="card shadow mb-4" style="max-width: 760px">
    <div class="card-body">
        <form action="<?= site_url($action) ?>" method="post">
            <?= csrf_field() ?>
            <div class="form-row">
                <div class="form-group col-md-5">
                    <label for="nip">NIP <span class="text-danger">*</span></label>
                    <input type="text" id="nip" name="nip" class="form-control<?= invalid_class('nip') ?>" required inputmode="numeric"
                           maxlength="20" value="<?= form_value('nip', $dosen) ?>">
                    <?= field_error('nip') ?>
                </div>
                <div class="form-group col-md-7">
                    <label for="nama">Nama lengkap & gelar <span class="text-danger">*</span></label>
                    <input type="text" id="nama" name="nama" class="form-control<?= invalid_class('nama') ?>" required maxlength="100"
                           value="<?= form_value('nama', $dosen) ?>">
                    <?= field_error('nama') ?>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-7">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control<?= invalid_class('email') ?>" maxlength="100"
                           value="<?= form_value('email', $dosen) ?>">
                    <?= field_error('email') ?>
                </div>
                <div class="form-group col-md-5">
                    <label for="no_hp">No. HP</label>
                    <input type="tel" id="no_hp" name="no_hp" class="form-control<?= invalid_class('no_hp') ?>" maxlength="20"
                           value="<?= form_value('no_hp', $dosen) ?>">
                    <?= field_error('no_hp') ?>
                </div>
            </div>

            <?php if ($dosen === null): ?>
                <p class="small text-muted"><i class="fas fa-info-circle"></i> Akun login dibuat otomatis: username dan password awal = NIP.</p>
            <?php else: ?>
                <div class="custom-control custom-checkbox mb-3">
                    <input type="checkbox" class="custom-control-input" id="reset_password" name="reset_password" value="1">
                    <label class="custom-control-label" for="reset_password">Reset password akun menjadi NIP</label>
                </div>
            <?php endif ?>

            <a href="<?= site_url('admin/dosen') ?>" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
