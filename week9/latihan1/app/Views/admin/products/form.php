<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php
$isEdit = $product !== null;
$action = $isEdit ? site_url('admin/products/' . $product['product_id']) : site_url('admin/products');

// Tampilkan class "is-invalid" bila field gagal validasi.
$invalid = static fn (string $field): string => validation_show_error($field) !== '' ? ' is-invalid' : '';
?>

<div class="card shadow mb-4" style="max-width: 760px">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary"><?= esc($title) ?></h6>
    </div>
    <div class="card-body">
        <!-- enctype multipart/form-data wajib agar file gambar ikut terkirim (PBKK 2-6) -->
        <form action="<?= $action ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="name">Nama produk <span class="text-danger">*</span></label>
                <input type="text" id="name" name="name" class="form-control<?= $invalid('name') ?>"
                       value="<?= esc(old('name', $product['name'] ?? '', false), 'attr') ?>" required maxlength="255">
                <div class="invalid-feedback"><?= validation_show_error('name') ?></div>
            </div>

            <div class="form-group">
                <label for="price">Harga (Rp) <span class="text-danger">*</span></label>
                <input type="number" id="price" name="price" min="0" step="1" class="form-control<?= $invalid('price') ?>"
                       value="<?= esc(old('price', $product['price'] ?? '', false), 'attr') ?>" required>
                <div class="invalid-feedback"><?= validation_show_error('price') ?></div>
            </div>

            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description" rows="4"
                          class="form-control<?= $invalid('description') ?>"><?= esc(old('description', $product['description'] ?? '', false)) ?></textarea>
                <div class="invalid-feedback"><?= validation_show_error('description') ?></div>
            </div>

            <div class="form-group">
                <label for="image">Gambar produk</label>
                <?php if ($isEdit): ?>
                    <div class="mb-2">
                        <img src="<?= base_url('upload/product/' . esc($product['image'], 'url')) ?>"
                             alt="Gambar saat ini" class="img-thumbnail" style="max-width: 180px">
                    </div>
                <?php endif ?>
                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp,image/gif"
                       class="form-control-file<?= $invalid('image') ?>">
                <div class="invalid-feedback d-block"><?= validation_show_error('image') ?></div>
                <small class="form-text text-muted">
                    JPG, PNG, WEBP, atau GIF, maksimal 2 MB.
                    <?= $isEdit ? 'Kosongkan bila tidak ingin mengganti gambar.' : 'Kosongkan untuk memakai gambar default.' ?>
                </small>
            </div>

            <a href="<?= site_url('admin/products') ?>" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan
            </button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
