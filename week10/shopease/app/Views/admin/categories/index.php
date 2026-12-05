<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-end mb-3">
    <a href="<?= site_url('admin/kategori/baru') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Kategori</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>#</th><th>Nama</th><th>Slug</th><th>Deskripsi</th><th class="text-center">Produk</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($categories as $i => $c): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td class="fw-semibold"><?= esc($c['name']) ?></td>
                        <td><code><?= esc($c['slug']) ?></code></td>
                        <td class="small text-muted"><?= esc(character_limiter($c['description'] ?? '-', 70)) ?></td>
                        <td class="text-center"><span class="badge text-bg-light"><?= (int) $c['product_count'] ?></span></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= site_url('admin/kategori/' . $c['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Ubah</a>
                            <?= post_button('admin/kategori/' . $c['id'] . '/hapus', 'Hapus', 'Hapus kategori ' . $c['name'] . '?') ?>
                        </td>
                    </tr>
                <?php endforeach ?>
                <?php if ($categories === []): ?><tr><td colspan="6" class="text-center text-muted py-4">Belum ada kategori.</td></tr><?php endif ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
