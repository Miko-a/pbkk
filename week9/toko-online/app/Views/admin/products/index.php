<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center">
        <form class="form-inline my-1" method="get" action="<?= site_url('admin/produk') ?>">
            <input type="search" name="q" class="form-control form-control-sm mr-2 mb-1" placeholder="Cari nama produk" aria-label="Cari produk" value="<?= esc($q, 'attr') ?>">
            <select name="kategori" class="form-control form-control-sm mr-2 mb-1" aria-label="Filter kategori">
                <option value="">Semua kategori</option>
                <?php foreach ($categories as $id => $name): ?>
                    <option value="<?= $id ?>"<?= (string) $id === $category ? ' selected' : '' ?>><?= esc($name) ?></option>
                <?php endforeach ?>
            </select>
            <select name="status" class="form-control form-control-sm mr-2 mb-1" aria-label="Filter status">
                <?php foreach (['' => 'Semua status', 'aktif' => 'Aktif', 'nonaktif' => 'Nonaktif', 'habis' => 'Stok habis'] as $value => $label): ?>
                    <option value="<?= $value ?>"<?= $status === $value ? ' selected' : '' ?>><?= $label ?></option>
                <?php endforeach ?>
            </select>
            <button class="btn btn-sm btn-outline-primary mb-1" type="submit"><i class="fas fa-filter"></i> Filter</button>
        </form>
        <a href="<?= site_url('admin/produk/new') ?>" class="btn btn-sm btn-primary my-1"><i class="fas fa-plus"></i> Tambah Produk</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="thead-light"><tr><th>Gambar</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th style="width: 170px">Aksi</th></tr></thead>
            <tbody>
                <?php if ($products === []): ?><tr><td colspan="7" class="text-center text-muted">Produk tidak ditemukan.</td></tr><?php endif ?>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td><img src="<?= product_image($p['image']) ?>" class="thumb" alt=""></td>
                        <td>
                            <?= esc($p['name']) ?><br>
                            <a href="<?= site_url('produk/' . $p['slug']) ?>" target="_blank" rel="noopener" class="small">/produk/<?= esc($p['slug']) ?></a>
                        </td>
                        <td><?= esc($p['category_name']) ?></td>
                        <td class="text-nowrap"><?= rupiah($p['price']) ?></td>
                        <td><span class="<?= (int) $p['stock'] === 0 ? 'text-danger font-weight-bold' : ((int) $p['stock'] <= 5 ? 'text-warning font-weight-bold' : '') ?>"><?= (int) $p['stock'] ?></span></td>
                        <td><?= $p['is_active'] ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-secondary">Nonaktif</span>' ?></td>
                        <td class="text-nowrap">
                            <a href="<?= site_url("admin/produk/{$p['id']}/edit") ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>
                            <?= delete_button("admin/produk/{$p['id']}/delete", "Hapus produk {$p['name']}? Riwayat pesanan tetap tersimpan.") ?>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white"><?= $pager->links('default', 'bootstrap') ?></div>
</div>
<?= $this->endSection() ?>
