<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php $isAdmin = session('user_role') === 'admin'; ?>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Produk</h6>
        <a href="<?= site_url('admin/products/new') ?>" class="btn btn-sm btn-primary">
            <i class="fas fa-plus"></i> Tambah Produk
        </a>
    </div>
    <div class="card-body">
        <?php if (! $isAdmin): ?>
            <p class="small text-muted">
                <i class="fas fa-lock"></i> Kamu login sebagai <strong>staff</strong>: boleh menambah dan mengedit, tapi tidak boleh menghapus produk.
            </p>
        <?php endif ?>

        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 50px">#</th>
                        <th style="width: 110px">Gambar</th>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Deskripsi</th>
                        <th style="width: 170px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($products === []): ?>
                        <tr><td colspan="6" class="text-center text-muted">Belum ada produk.</td></tr>
                    <?php endif ?>

                    <?php foreach ($products as $i => $product): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td>
                                <img src="<?= base_url('upload/product/' . esc($product['image'], 'url')) ?>"
                                     alt="<?= esc($product['name'], 'attr') ?>" class="img-thumbnail" style="width: 90px">
                            </td>
                            <td><?= esc($product['name']) ?></td>
                            <td class="text-nowrap">Rp <?= number_format((int) $product['price'], 0, ',', '.') ?></td>
                            <td class="small"><?= esc($product['description']) ?></td>
                            <td class="text-nowrap">
                                <a href="<?= site_url('admin/products/' . $product['product_id'] . '/edit') ?>"
                                   class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <?php if ($isAdmin): ?>
                                    <form action="<?= site_url('admin/products/' . $product['product_id'] . '/delete') ?>"
                                          method="post" class="d-inline"
                                          onsubmit="return confirm('Hapus produk <?= esc($product['name'], 'js') ?>?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                <?php endif ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
