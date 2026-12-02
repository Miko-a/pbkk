<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php
$action = $product === null ? 'admin/produk' : "admin/produk/{$product['id']}";
// Checkbox "aktif": default dicentang untuk produk baru.
$aktif = old('name') !== null ? (bool) old('is_active') : ($product === null || $product['is_active']);
?>
<div class="card shadow mb-4" style="max-width: 860px">
    <div class="card-body">
        <!-- multipart/form-data wajib agar file gambar ikut terkirim -->
        <form action="<?= site_url($action) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="form-row">
                <div class="form-group col-md-8">
                    <label for="name">Nama produk <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" class="form-control<?= invalid_class('name') ?>" required maxlength="150" value="<?= form_value('name', $product) ?>">
                    <?= field_error('name') ?>
                </div>
                <div class="form-group col-md-4">
                    <label for="category_id">Kategori <span class="text-danger">*</span></label>
                    <select id="category_id" name="category_id" class="form-control<?= invalid_class('category_id') ?>" required>
                        <option value="">- Pilih -</option>
                        <?php foreach ($categories as $id => $name): ?>
                            <option value="<?= $id ?>"<?= is_selected('category_id', $id, $product) ?>><?= esc($name) ?></option>
                        <?php endforeach ?>
                    </select>
                    <?= field_error('category_id') ?>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="price">Harga (Rp) <span class="text-danger">*</span></label>
                    <input type="number" id="price" name="price" class="form-control<?= invalid_class('price') ?>" required min="1" step="1" value="<?= form_value('price', $product) ?>">
                    <?= field_error('price') ?>
                </div>
                <div class="form-group col-md-6">
                    <label for="stock">Stok <span class="text-danger">*</span></label>
                    <input type="number" id="stock" name="stock" class="form-control<?= invalid_class('stock') ?>" required min="0" step="1" value="<?= form_value('stock', $product, '0') ?>">
                    <?= field_error('stock') ?>
                </div>
            </div>
            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description" rows="4" class="form-control<?= invalid_class('description') ?>"><?= form_value('description', $product) ?></textarea>
                <?= field_error('description') ?>
            </div>

            <div class="form-group">
                <label for="image">Gambar produk</label>
                <div class="d-flex align-items-start">
                    <img src="<?= product_image($product['image'] ?? null) ?>" class="img-thumbnail mr-3" style="width: 160px" alt="Gambar saat ini">
                    <div class="flex-grow-1">
                        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp,image/gif" class="form-control-file<?= invalid_class('image') ?>">
                        <?= field_error('image') ?>
                        <small class="form-text text-muted">JPG, PNG, WEBP, atau GIF, maksimal 2 MB. Kosongkan bila tidak ingin mengganti.</small>
                        <?php if (! empty($product['image'])): ?>
                            <div class="custom-control custom-checkbox mt-2">
                                <input type="checkbox" class="custom-control-input" id="hapus_gambar" name="hapus_gambar" value="1">
                                <label class="custom-control-label" for="hapus_gambar">Hapus gambar saat ini</label>
                            </div>
                        <?php endif ?>
                    </div>
                </div>
            </div>

            <div class="custom-control custom-switch mb-4">
                <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1"<?= $aktif ? ' checked' : '' ?>>
                <label class="custom-control-label" for="is_active">Tampilkan di toko (aktif)</label>
            </div>

            <a href="<?= site_url('admin/produk') ?>" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
