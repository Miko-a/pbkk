<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<ul class="nav nav-pills mb-3 flex-wrap gap-1">
    <li class="nav-item"><a class="nav-link<?= $status === '' ? ' active' : '' ?>"<?= $status === '' ? ' aria-current="page"' : '' ?> href="<?= site_url('admin/pesanan?status=') ?>">Semua <span class="badge text-bg-light"><?= array_sum($counts) ?></span></a></li>
    <?php foreach (\App\Models\OrderModel::STATUS as $key => [$label]): ?>
        <li class="nav-item"><a class="nav-link<?= $status === $key ? ' active' : '' ?>"<?= $status === $key ? ' aria-current="page"' : '' ?> href="<?= site_url('admin/pesanan?status=' . $key) ?>"><?= esc($label) ?> <span class="badge text-bg-light"><?= $counts[$key] ?></span></a></li>
    <?php endforeach ?>
</ul>

<form class="d-flex gap-2 mb-3" method="get" action="<?= site_url('admin/pesanan') ?>" style="max-width: 420px">
    <input type="hidden" name="status" value="<?= esc($status, 'attr') ?>">
    <input type="search" name="q" class="form-control" placeholder="Cari no. pesanan / nama" aria-label="Cari no. pesanan / nama" value="<?= esc($q, 'attr') ?>">
    <button class="btn btn-outline-primary" type="submit" aria-label="Cari"><i class="bi bi-search"></i></button>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>No. Pesanan</th><th>Tanggal</th><th>Customer</th><th class="text-end">Total</th><th>Status</th><th><span class="visually-hidden">Aksi</span></th></tr></thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($o['invoice']) ?></td>
                        <td class="small text-nowrap"><?= tanggal($o['created_at']) ?></td>
                        <td><?= esc($o['customer_name']) ?><br><small class="text-muted"><?= esc($o['customer_email']) ?></small></td>
                        <td class="text-end text-nowrap"><?= rupiah($o['total']) ?></td>
                        <td><?= status_badge($o['status']) ?></td>
                        <td class="text-end"><a href="<?= site_url('admin/pesanan/' . $o['id']) ?>" class="btn btn-sm btn-outline-primary">Proses</a></td>
                    </tr>
                <?php endforeach ?>
                <?php if ($orders === []): ?><tr><td colspan="6" class="text-center text-muted py-4">Tidak ada pesanan.</td></tr><?php endif ?>
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3"><?= $pager->links() ?></div>
<?= $this->endSection() ?>
