<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <form class="d-flex gap-2" method="get" action="<?= site_url('admin/stok') ?>">
        <input type="search" name="q" class="form-control" placeholder="Cari produk" aria-label="Cari produk" value="<?= esc($q, 'attr') ?>">
        <button class="btn btn-outline-primary" type="submit" aria-label="Cari"><i class="bi bi-search"></i></button>
    </form>
    <p class="small text-muted mb-0 align-self-center">Diurutkan dari stok paling sedikit. Stok tidak dapat bernilai negatif.</p>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>Produk</th><th>Kategori</th><th class="text-center">Stok</th><th style="width: 360px">Perbarui stok</th></tr></thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td><span class="fw-semibold"><?= esc($p['name']) ?></span><?= $p['status'] !== 'active' ? ' <span class="badge text-bg-secondary">Nonaktif</span>' : '' ?></td>
                        <td><?= esc($p['category_name']) ?></td>
                        <td class="text-center"><span class="badge fs-6 text-bg-<?= (int) $p['stock'] === 0 ? 'danger' : ((int) $p['stock'] <= 5 ? 'warning' : 'light') ?>"><?php if ((int) $p['stock'] <= 5): ?><i class="bi bi-exclamation-triangle me-1"></i><span class="visually-hidden">Stok menipis:</span><?php endif ?><?= (int) $p['stock'] ?></span></td>
                        <td>
                            <form action="<?= site_url('admin/stok/' . $p['id']) ?>" method="post" class="input-group input-group-sm">
                                <?= csrf_field() ?>
                                <select name="mode" class="form-select" style="max-width: 130px" aria-label="Jenis perubahan stok <?= esc($p['name'], 'attr') ?>">
                                    <option value="add">Tambah (+)</option>
                                    <option value="subtract">Kurangi (-)</option>
                                    <option value="set">Atur menjadi</option>
                                </select>
                                <input type="number" name="amount" class="form-control" min="0" value="0" required aria-label="Jumlah untuk <?= esc($p['name'], 'attr') ?>">
                                <button class="btn btn-primary" type="submit">Simpan</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3"><?= $pager->links() ?></div>
<?= $this->endSection() ?>
