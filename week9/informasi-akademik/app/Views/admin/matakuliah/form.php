<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $action = $mk === null ? 'admin/matakuliah' : "admin/matakuliah/{$mk['id']}"; ?>
<div class="card shadow mb-4" style="max-width: 760px">
    <div class="card-body">
        <form action="<?= site_url($action) ?>" method="post">
            <?= csrf_field() ?>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="kode">Kode <span class="text-danger">*</span></label>
                    <input type="text" id="kode" name="kode" class="form-control text-uppercase<?= invalid_class('kode') ?>" required
                           maxlength="10" value="<?= form_value('kode', $mk) ?>">
                    <?= field_error('kode') ?>
                </div>
                <div class="form-group col-md-8">
                    <label for="nama">Nama mata kuliah <span class="text-danger">*</span></label>
                    <input type="text" id="nama" name="nama" class="form-control<?= invalid_class('nama') ?>" required maxlength="100"
                           value="<?= form_value('nama', $mk) ?>">
                    <?= field_error('nama') ?>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="sks">SKS <span class="text-danger">*</span></label>
                    <input type="number" id="sks" name="sks" class="form-control<?= invalid_class('sks') ?>" required min="1" max="6"
                           value="<?= form_value('sks', $mk, '3') ?>">
                    <?= field_error('sks') ?>
                </div>
                <div class="form-group col-md-4">
                    <label for="semester">Semester <span class="text-danger">*</span></label>
                    <select id="semester" name="semester" class="form-control<?= invalid_class('semester') ?>" required>
                        <?php for ($s = 1; $s <= 8; $s++): ?>
                            <option value="<?= $s ?>"<?= is_selected('semester', $s, $mk, '1') ?>>Semester <?= $s ?></option>
                        <?php endfor ?>
                    </select>
                    <?= field_error('semester') ?>
                </div>
            </div>
            <div class="form-group">
                <label for="deskripsi">Deskripsi singkat</label>
                <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control<?= invalid_class('deskripsi') ?>"><?= form_value('deskripsi', $mk) ?></textarea>
                <?= field_error('deskripsi') ?>
            </div>

            <a href="<?= site_url('admin/matakuliah') ?>" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
