<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<form class="d-flex gap-2 mb-3" method="get" action="<?= site_url('admin/pelanggan') ?>" style="max-width: 420px">
    <input type="search" name="q" class="form-control" placeholder="Cari nama, email, atau no. HP" aria-label="Cari nama, email, atau no. HP" value="<?= esc($q, 'attr') ?>">
    <button class="btn btn-outline-primary" type="submit" aria-label="Cari"><i class="bi bi-search"></i></button>
</form>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>Nama</th><th>Email</th><th>No. HP</th><th>Terdaftar</th><th class="text-center">Pesanan</th><th class="text-end">Total Belanja</th><th>Status</th><th><span class="visually-hidden">Aksi</span></th></tr></thead>
            <tbody>
                <?php foreach ($customers as $c): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($c['name']) ?></td>
                        <td><?= esc($c['email']) ?></td>
                        <td><?= esc($c['phone'] ?? '-') ?></td>
                        <td class="text-nowrap small"><?= tanggal($c['created_at'], false) ?></td>
                        <td class="text-center"><?= (int) $c['order_count'] ?></td>
                        <td class="text-end text-nowrap"><?= rupiah($c['total_spent']) ?></td>
                        <td><?= (int) $c['is_active'] ? '<span class="badge text-bg-success">Aktif</span>' : '<span class="badge text-bg-secondary">Nonaktif</span>' ?></td>
                        <td class="text-end"><a href="<?= site_url('admin/pelanggan/' . $c['id']) ?>" class="btn btn-sm btn-outline-primary">Detail</a></td>
                    </tr>
                <?php endforeach ?>
                <?php if ($customers === []): ?><tr><td colspan="8" class="text-center text-muted py-4">Pelanggan tidak ditemukan.</td></tr><?php endif ?>
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3"><?= $pager->links() ?></div>
<?= $this->endSection() ?>
