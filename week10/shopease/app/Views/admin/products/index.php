<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <form class="d-flex flex-wrap gap-2" method="get" action="<?= site_url('admin/produk') ?>">
        <input type="search" name="q" class="form-control" placeholder="Cari nama produk" aria-label="Cari nama produk" value="<?= esc($filter['q'], 'attr') ?>" style="max-width: 220px">
        <select name="kategori" aria-label="Filter kategori" class="form-select" style="max-width: 200px">
            <option value="">Semua kategori</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= (int) $c['id'] ?>"<?= (int) $c['id'] === $filter['kategori'] ? ' selected' : '' ?>><?= esc($c['name']) ?></option>
            <?php endforeach ?>
        </select>
        <select name="status" aria-label="Filter status" class="form-select" style="max-width: 160px">
            <option value="">Semua status</option>
            <option value="active"<?= $filter['status'] === 'active' ? ' selected' : '' ?>>Aktif</option>
            <option value="inactive"<?= $filter['status'] === 'inactive' ? ' selected' : '' ?>>Nonaktif</option>
        </select>
        <button class="btn btn-outline-primary" type="submit"><i class="bi bi-funnel"></i> Filter</button>
    </form>
    <a href="<?= site_url('admin/produk/baru') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Produk</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>Produk</th><th>Kategori</th><th class="text-end">Harga</th><th class="text-center">Stok</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="<?= product_image($p['image']) ?>" class="thumb" alt="">
                                <div><span class="fw-semibold"><?= esc($p['name']) ?></span><br><small class="text-muted"><?= esc($p['slug']) ?></small></div>
                            </div>
                        </td>
                        <td><?= esc($p['category_name']) ?></td>
                        <td class="text-end text-nowrap"><?= rupiah($p['price']) ?></td>
                        <td class="text-center"><span class="badge text-bg-<?= (int) $p['stock'] === 0 ? 'danger' : ((int) $p['stock'] <= 5 ? 'warning' : 'light') ?>"><?php if ((int) $p['stock'] <= 5): ?><i class="bi bi-exclamation-triangle me-1"></i><span class="visually-hidden">Stok menipis:</span><?php endif ?><?= (int) $p['stock'] ?></span></td>
                        <td><?= $p['status'] === 'active' ? '<span class="badge text-bg-success">Aktif</span>' : '<span class="badge text-bg-secondary">Nonaktif</span>' ?></td>
                        <td class="text-end text-nowrap">
                            <?php if ($p['status'] === 'active'): ?>
                                <a href="<?= site_url('produk/' . $p['slug']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary" title="Lihat di toko" aria-label="Lihat <?= esc($p['name'], 'attr') ?> di toko"><i class="bi bi-eye"></i></a>
                            <?php endif ?>
                            <a href="<?= site_url('admin/produk/' . $p['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Ubah</a>
                            <?= post_button('admin/produk/' . $p['id'] . '/hapus', 'Hapus', 'Hapus produk ' . $p['name'] . '? Produk yang pernah dipesan akan dinonaktifkan.') ?>
                        </td>
                    </tr>
                <?php endforeach ?>
                <?php if ($products === []): ?><tr><td colspan="6" class="text-center text-muted py-4">Produk tidak ditemukan.</td></tr><?php endif ?>
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3"><?= $pager->links() ?></div>
<?= $this->endSection() ?>
