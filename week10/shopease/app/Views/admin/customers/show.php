<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<a href="<?= site_url('admin/pelanggan') ?>" class="small"><i class="bi bi-arrow-left"></i> Daftar pelanggan</a>
<div class="row g-4 mt-1">
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">Informasi Akun</div>
            <div class="card-body small">
                <div class="mb-2"><span class="text-muted d-block">Nama</span><span class="fw-semibold"><?= esc($customer['name']) ?></span></div>
                <div class="mb-2"><span class="text-muted d-block">Email</span><?= esc($customer['email']) ?></div>
                <div class="mb-2"><span class="text-muted d-block">No. HP</span><?= esc($customer['phone'] ?? '-') ?></div>
                <div class="mb-2"><span class="text-muted d-block">Terdaftar</span><?= tanggal($customer['created_at']) ?></div>
                <div class="mb-3"><span class="text-muted d-block">Status akun</span><?= (int) $customer['is_active'] ? '<span class="badge text-bg-success">Aktif</span>' : '<span class="badge text-bg-secondary">Nonaktif</span>' ?></div>
                <?= (int) $customer['is_active']
                    ? post_button('admin/pelanggan/' . $customer['id'] . '/status', 'Nonaktifkan akun', 'Nonaktifkan akun ini? Customer tidak akan bisa login.', 'btn-outline-danger', 'person-x')
                    : post_button('admin/pelanggan/' . $customer['id'] . '/status', 'Aktifkan akun', 'Aktifkan kembali akun ini?', 'btn-outline-success', 'person-check') ?>
            </div>
        </div>
        <div class="card">
            <div class="card-header">Alamat (<?= count($addresses) ?>)</div>
            <ul class="list-group list-group-flush small">
                <?php foreach ($addresses as $a): ?>
                    <li class="list-group-item">
                        <span class="fw-semibold"><?= esc($a['label']) ?></span><?= (int) $a['is_default'] ? ' <span class="badge text-bg-primary">Utama</span>' : '' ?><br>
                        <?= esc($a['recipient_name']) ?> (<?= esc($a['phone']) ?>)<br>
                        <span class="text-muted"><?= esc(\App\Models\AddressModel::fullText($a)) ?></span>
                    </li>
                <?php endforeach ?>
                <?php if ($addresses === []): ?><li class="list-group-item text-muted">Belum ada alamat.</li><?php endif ?>
            </ul>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Riwayat Pesanan (<?= count($orders) ?>)</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light"><tr><th>No. Pesanan</th><th>Tanggal</th><th class="text-end">Total</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php foreach ($orders as $o): ?>
                            <tr>
                                <td><a href="<?= site_url('admin/pesanan/' . $o['id']) ?>" class="fw-semibold text-decoration-none"><?= esc($o['invoice']) ?></a></td>
                                <td class="small"><?= tanggal($o['created_at']) ?></td>
                                <td class="text-end"><?= rupiah($o['total']) ?></td>
                                <td><?= status_badge($o['status']) ?></td>
                            </tr>
                        <?php endforeach ?>
                        <?php if ($orders === []): ?><tr><td colspan="4" class="text-center text-muted py-4">Belum ada pesanan.</td></tr><?php endif ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
