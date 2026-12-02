<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="card shadow mb-4" style="max-width: 820px">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Kategori</h6>
        <a href="<?= site_url('admin/kategori/new') ?>" class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> Tambah Kategori</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="thead-light"><tr><th>Nama</th><th>Slug (URL)</th><th>Jumlah Produk</th><th style="width: 170px">Aksi</th></tr></thead>
            <tbody>
                <?php if ($categories === []): ?><tr><td colspan="4" class="text-center text-muted">Belum ada kategori.</td></tr><?php endif ?>
                <?php foreach ($categories as $c): ?>
                    <tr>
                        <td><?= esc($c['name']) ?></td>
                        <td><code><?= esc($c['slug']) ?></code></td>
                        <td><a href="<?= site_url('admin/produk?kategori=' . $c['id']) ?>"><?= $c['product_count'] ?></a></td>
                        <td class="text-nowrap">
                            <a href="<?= site_url("admin/kategori/{$c['id']}/edit") ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>
                            <?= delete_button("admin/kategori/{$c['id']}/delete", "Hapus kategori {$c['name']}?") ?>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
