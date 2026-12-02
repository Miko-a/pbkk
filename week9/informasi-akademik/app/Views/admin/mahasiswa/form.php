<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $action = $mhs === null ? 'admin/mahasiswa' : "admin/mahasiswa/{$mhs['id']}"; ?>
<div class="card shadow mb-4" style="max-width: 760px">
    <div class="card-body">
        <form action="<?= site_url($action) ?>" method="post">
            <?= csrf_field() ?>
            <div class="form-row">
                <div class="form-group col-md-5">
                    <label for="nrp">NRP <span class="text-danger">*</span></label>
                    <input type="text" id="nrp" name="nrp" class="form-control<?= invalid_class('nrp') ?>" required inputmode="numeric"
                           maxlength="15" value="<?= form_value('nrp', $mhs) ?>">
                    <?= field_error('nrp') ?>
                </div>
                <div class="form-group col-md-7">
                    <label for="nama">Nama lengkap <span class="text-danger">*</span></label>
                    <input type="text" id="nama" name="nama" class="form-control<?= invalid_class('nama') ?>" required maxlength="100"
                           value="<?= form_value('nama', $mhs) ?>">
                    <?= field_error('nama') ?>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-7">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control<?= invalid_class('email') ?>" maxlength="100"
                           value="<?= form_value('email', $mhs) ?>">
                    <?= field_error('email') ?>
                </div>
                <div class="form-group col-md-5">
                    <label for="angkatan">Angkatan <span class="text-danger">*</span></label>
                    <input type="number" id="angkatan" name="angkatan" class="form-control<?= invalid_class('angkatan') ?>" required
                           min="2000" max="2100" value="<?= form_value('angkatan', $mhs, date('Y')) ?>">
                    <?= field_error('angkatan') ?>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="prodi">Program studi <span class="text-danger">*</span></label>
                    <input type="text" id="prodi" name="prodi" class="form-control<?= invalid_class('prodi') ?>" required maxlength="100"
                           value="<?= form_value('prodi', $mhs, 'Teknik Informatika') ?>">
                    <?= field_error('prodi') ?>
                </div>
                <div class="form-group col-md-6">
                    <label for="dosen_wali_id">Dosen wali</label>
                    <select id="dosen_wali_id" name="dosen_wali_id" class="form-control<?= invalid_class('dosen_wali_id') ?>">
                        <option value="">- Belum ditentukan -</option>
                        <?php foreach ($dosenOptions as $id => $label): ?>
                            <option value="<?= $id ?>"<?= is_selected('dosen_wali_id', $id, $mhs) ?>><?= esc($label) ?></option>
                        <?php endforeach ?>
                    </select>
                    <?= field_error('dosen_wali_id') ?>
                </div>
            </div>

            <?php if ($mhs === null): ?>
                <p class="small text-muted"><i class="fas fa-info-circle"></i> Akun login dibuat otomatis: username dan password awal = NRP.</p>
            <?php else: ?>
                <div class="custom-control custom-checkbox mb-3">
                    <input type="checkbox" class="custom-control-input" id="reset_password" name="reset_password" value="1">
                    <label class="custom-control-label" for="reset_password">Reset password akun menjadi NRP</label>
                </div>
            <?php endif ?>

            <a href="<?= site_url('admin/mahasiswa') ?>" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
