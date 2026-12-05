<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $action = $category === null ? 'admin/kategori' : 'admin/kategori/' . $category['id']; ?>
<div class="card" style="max-width: 640px">
    <div class="card-body">
        <form action="<?= site_url($action) ?>" method="post" novalidate>
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label" for="name">Nama kategori</label>
                <input class="form-control<?= invalid_class('name') ?>" id="name" name="name" value="<?= form_value('name', $category) ?>" maxlength="100" required autofocus>
                <?= field_error('name') ?>
                <?php if ($category !== null): ?><div class="form-text">Slug saat ini: <code><?= esc($category['slug']) ?></code> (diperbarui otomatis dari nama).</div><?php endif ?>
            </div>
            <div class="mb-4">
                <label class="form-label" for="description">Deskripsi</label>
                <textarea class="form-control<?= invalid_class('description') ?>" id="description" name="description" rows="3" maxlength="500"><?= esc(old('description', $category['description'] ?? '')) ?></textarea>
                <?= field_error('description') ?>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= site_url('admin/kategori') ?>" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
