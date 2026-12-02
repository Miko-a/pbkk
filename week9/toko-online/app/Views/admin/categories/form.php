<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php $action = $category === null ? 'admin/kategori' : "admin/kategori/{$category['id']}"; ?>
<div class="card shadow mb-4" style="max-width: 560px">
    <div class="card-body">
        <form action="<?= site_url($action) ?>" method="post">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="name">Nama kategori <span class="text-danger">*</span></label>
                <input type="text" id="name" name="name" class="form-control<?= invalid_class('name') ?>" required maxlength="50" value="<?= form_value('name', $category) ?>">
                <?= field_error('name') ?>
                <small class="form-text text-muted">Slug untuk URL dibuat otomatis dari nama.</small>
            </div>
            <a href="<?= site_url('admin/kategori') ?>" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
