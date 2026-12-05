<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<ul class="nav nav-pills mb-3 gap-1">
    <?php foreach (['packing' => 'Perlu Dikirim', 'shipped' => 'Dalam Pengiriman', 'delivered' => 'Diterima', 'pending' => 'Belum Dibayar', 'all' => 'Semua'] as $key => $label): ?>
        <li class="nav-item"><a class="nav-link<?= $status === $key ? ' active' : '' ?>"<?= $status === $key ? ' aria-current="page"' : '' ?> href="<?= site_url('admin/pengiriman?status=' . $key) ?>"><?= $label ?></a></li>
    <?php endforeach ?>
</ul>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead class="table-light"><tr><th>Pesanan</th><th>Tujuan</th><th>Status</th><th style="min-width: 440px">Kurir, resi &amp; status</th></tr></thead>
            <tbody>
                <?php foreach ($shipments as $s): ?>
                    <tr>
                        <td>
                            <a href="<?= site_url('admin/pesanan/' . $s['order_id']) ?>" class="fw-semibold text-decoration-none"><?= esc($s['invoice']) ?></a><br>
                            <small class="text-muted"><?= tanggal($s['order_date']) ?></small><br><?= status_badge($s['order_status']) ?>
                        </td>
                        <td class="small"><span class="fw-semibold"><?= esc($s['recipient_name']) ?></span><br><?= esc(character_limiter($s['shipping_address'], 60)) ?></td>
                        <td><?= shipment_badge($s['status']) ?><br><small class="text-muted"><?= esc(courier_name($s['courier'])) ?><?= $s['tracking_number'] ? ' &middot; ' . esc($s['tracking_number']) : '' ?></small></td>
                        <td><?= $this->setData(['shipment' => $s, 'orderStatus' => $s['order_status']])->include('admin/partials/shipment_form') ?></td>
                    </tr>
                <?php endforeach ?>
                <?php if ($shipments === []): ?><tr><td colspan="4" class="text-center text-muted py-4">Tidak ada data pengiriman.</td></tr><?php endif ?>
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3"><?= $pager->links() ?></div>
<?= $this->endSection() ?>
