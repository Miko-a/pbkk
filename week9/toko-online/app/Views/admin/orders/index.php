<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<ul class="nav nav-pills mb-3 flex-wrap">
    <li class="nav-item">
        <a class="nav-link<?= $status === '' ? ' active' : '' ?>" href="<?= site_url('admin/pesanan') ?>">Semua <span class="badge badge-light"><?= array_sum($counts) ?></span></a>
    </li>
    <?php foreach (\App\Models\OrderModel::STATUS as $key => [$label]): ?>
        <li class="nav-item">
            <a class="nav-link<?= $status === $key ? ' active' : '' ?>" href="<?= site_url('admin/pesanan?status=' . $key) ?>">
                <?= esc($label) ?> <span class="badge badge-light"><?= (int) ($counts[$key] ?? 0) ?></span>
            </a>
        </li>
    <?php endforeach ?>
</ul>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <form class="form-inline" method="get" action="<?= site_url('admin/pesanan') ?>">
            <?php if ($status !== ''): ?><input type="hidden" name="status" value="<?= esc($status, 'attr') ?>"><?php endif ?>
            <input type="search" name="q" class="form-control form-control-sm mr-2" placeholder="Cari invoice / nama" aria-label="Cari pesanan" value="<?= esc($q, 'attr') ?>">
            <button class="btn btn-sm btn-outline-primary" type="submit"><i class="fas fa-search"></i> Cari</button>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="thead-light"><tr><th>Invoice</th><th>Pelanggan</th><th>Penerima</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr></thead>
            <tbody>
                <?php if ($orders === []): ?><tr><td colspan="7" class="text-center text-muted">Tidak ada pesanan.</td></tr><?php endif ?>
                <?php foreach ($orders as $o): ?>
                    <tr>
                        <td><?= esc($o['invoice']) ?></td>
                        <td><?= esc($o['customer_name']) ?><br><small class="text-muted"><?= esc($o['customer_email']) ?></small></td>
                        <td><?= esc($o['recipient_name']) ?></td>
                        <td class="small"><?= tanggal($o['created_at']) ?></td>
                        <td class="text-nowrap"><?= rupiah($o['total']) ?></td>
                        <td><?= status_badge($o['status']) ?></td>
                        <td><a href="<?= site_url('admin/pesanan/' . $o['id']) ?>" class="btn btn-sm btn-primary">Detail</a></td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white"><?= $pager->links('default', 'bootstrap') ?></div>
</div>
<?= $this->endSection() ?>
