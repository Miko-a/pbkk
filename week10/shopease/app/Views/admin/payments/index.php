<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<ul class="nav nav-pills mb-3 gap-1">
    <?php foreach (['waiting' => 'Menunggu Verifikasi', 'verified' => 'Diterima', 'rejected' => 'Ditolak', 'all' => 'Semua'] as $key => $label): ?>
        <li class="nav-item"><a class="nav-link<?= $status === $key ? ' active' : '' ?>"<?= $status === $key ? ' aria-current="page"' : '' ?> href="<?= site_url('admin/pembayaran?status=' . $key) ?>"><?= $label ?></a></li>
    <?php endforeach ?>
</ul>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead class="table-light"><tr><th>Bukti</th><th>Pesanan</th><th>Pengirim</th><th class="text-end">Jumlah</th><th>Status</th><th style="width: 290px">Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($payments as $p): ?>
                    <tr>
                        <td><a href="<?= site_url('bukti-bayar/' . $p['id']) ?>" target="_blank"><img src="<?= site_url('bukti-bayar/' . $p['id']) ?>" class="thumb" alt="Bukti <?= esc($p['invoice'], 'attr') ?>"></a></td>
                        <td>
                            <a href="<?= site_url('admin/pesanan/' . $p['order_id']) ?>" class="fw-semibold text-decoration-none"><?= esc($p['invoice']) ?></a><br>
                            <small class="text-muted"><?= esc($p['customer_name']) ?> &middot; <?= tanggal($p['updated_at']) ?></small>
                        </td>
                        <td class="small"><?= esc($p['bank_name']) ?><br><?= esc($p['account_name']) ?></td>
                        <td class="text-end text-nowrap"><?= rupiah($p['amount']) ?></td>
                        <td>
                            <?= payment_badge($p['status']) ?>
                            <?php if ($p['verifier_name']): ?><br><small class="text-muted">oleh <?= esc($p['verifier_name']) ?></small><?php endif ?>
                            <?php if ($p['note']): ?><br><small class="text-muted"><?= esc($p['note']) ?></small><?php endif ?>
                        </td>
                        <td>
                            <?php if ($p['status'] === 'waiting' && $p['order_status'] === 'waiting'): ?>
                                <?= $this->setData(['payment' => $p])->include('admin/partials/payment_actions') ?>
                            <?php else: ?>
                                <span class="small text-muted">-</span>
                            <?php endif ?>
                        </td>
                    </tr>
                <?php endforeach ?>
                <?php if ($payments === []): ?><tr><td colspan="6" class="text-center text-muted py-4">Tidak ada data pembayaran.</td></tr><?php endif ?>
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3"><?= $pager->links() ?></div>
<?= $this->endSection() ?>
