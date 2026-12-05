<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $action = $product === null ? 'admin/produk' : 'admin/produk/' . $product['id']; ?>
<form action="<?= site_url($action) ?>" method="post" enctype="multipart/form-data" novalidate>
    <?= csrf_field() ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label" for="name">Nama produk</label>
                        <input class="form-control<?= invalid_class('name') ?>" id="name" name="name" value="<?= form_value('name', $product) ?>" maxlength="150" required>
                        <?= field_error('name') ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="category_id">Kategori</label>
                        <select class="form-select<?= invalid_class('category_id') ?>" id="category_id" name="category_id" required>
                            <option value="">Pilih kategori</option>
                            <?php foreach ($categories as $c): ?>
                                <option value="<?= (int) $c['id'] ?>"<?= is_selected('category_id', $c['id'], $product) ?>><?= esc($c['name']) ?></option>
                            <?php endforeach ?>
                        </select>
                        <?= field_error('category_id') ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="description">Deskripsi</label>
                        <textarea class="form-control<?= invalid_class('description') ?>" id="description" name="description" rows="6"><?= esc(old('description', $product['description'] ?? '')) ?></textarea>
                        <?= field_error('description') ?>
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-5">
                            <label class="form-label" for="price">Harga (Rp)</label>
                            <input type="number" class="form-control<?= invalid_class('price') ?>" id="price" name="price" value="<?= form_value('price', $product !== null ? ['price' => (string) (float) $product['price']] : null) ?>" min="1" step="1" required>
                            <?= field_error('price') ?>
                        </div>
                        <div class="col-sm-3">
                            <label class="form-label" for="stock">Stok</label>
                            <input type="number" class="form-control<?= invalid_class('stock') ?>" id="stock" name="stock" value="<?= form_value('stock', $product, '0') ?>" min="0" step="1" required>
                            <?= field_error('stock') ?>
                        </div>
                        <div class="col-sm-4">
                            <label class="form-label" for="status">Status</label>
                            <select class="form-select<?= invalid_class('status') ?>" id="status" name="status">
                                <option value="active"<?= is_selected('status', 'active', $product, 'active') ?>>Aktif (tampil di toko)</option>
                                <option value="inactive"<?= is_selected('status', 'inactive', $product, 'active') ?>>Nonaktif</option>
                            </select>
                            <?= field_error('status') ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">Foto Produk</div>
                <div class="card-body">
                    <img src="<?= product_image($product['image'] ?? null) ?>" id="preview" class="product-detail-img mb-3" alt="Pratinjau gambar">
                    <input type="file" class="form-control<?= invalid_class('image') ?>" id="image" name="image" accept="image/jpeg,image/png,image/webp"<?= $product === null ? ' required' : '' ?>>
                    <div class="form-text">JPG, PNG, atau WEBP, maks. <?= (int) ($maxUploadKb / 1024) ?> MB. Rasio 4:5 (tegak) paling pas.<?= $product !== null ? ' Kosongkan bila tidak ingin mengganti.' : '' ?></div>
                    <?= field_error('image') ?>
                </div>
            </div>
            <div class="d-grid gap-2 mt-3">
                <button type="submit" class="btn btn-primary">Simpan Produk</button>
                <a href="<?= site_url('admin/produk') ?>" class="btn btn-outline-secondary">Batal</a>
            </div>
        </div>
    </div>
</form>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.getElementById('image').addEventListener('change', function () {
        if (this.files && this.files[0]) {
            document.getElementById('preview').src = URL.createObjectURL(this.files[0]);
        }
    });
</script>
<?= $this->endSection() ?>
