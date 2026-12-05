<?php
/**
 * Form kurir, nomor resi, dan status pengiriman. Butuh $shipment, $couriers, $orderStatus.
 */
$editable = in_array($orderStatus, ['processing', 'shipped'], true);
$sid      = 'ship-' . (int) $shipment['id'];
?>
<?php if (! $editable): ?>
    <p class="small text-muted mb-0">
        <?= $orderStatus === 'completed' ? 'Pesanan sudah selesai.' : ($orderStatus === 'cancelled' ? 'Pesanan dibatalkan.' : 'Pengiriman dapat diatur setelah pembayaran diverifikasi.') ?>
    </p>
<?php else: ?>
    <form action="<?= site_url('admin/pengiriman/' . $shipment['id']) ?>" method="post" class="row g-2 align-items-end">
        <?= csrf_field() ?>
        <div class="col-sm-4">
            <label class="form-label small mb-1" for="<?= $sid ?>-courier">Kurir</label>
            <select id="<?= $sid ?>-courier" name="courier" class="form-select form-select-sm">
                <?php foreach ($couriers as $key => $c): ?>
                    <option value="<?= esc($key, 'attr') ?>"<?= $key === $shipment['courier'] ? ' selected' : '' ?>><?= esc($c['name']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="col-sm-4">
            <label class="form-label small mb-1" for="<?= $sid ?>-resi">No. resi</label>
            <input id="<?= $sid ?>-resi" type="text" name="tracking_number" class="form-control form-control-sm" value="<?= esc($shipment['tracking_number'] ?? '', 'attr') ?>" maxlength="50" placeholder="Wajib saat dikirim">
        </div>
        <div class="col-sm-4">
            <label class="form-label small mb-1" for="<?= $sid ?>-status">Status</label>
            <select id="<?= $sid ?>-status" name="status" class="form-select form-select-sm">
                <?php foreach (['packing' => 'Dikemas', 'shipped' => 'Dalam Pengiriman', 'delivered' => 'Diterima'] as $key => $label): ?>
                    <?php if ($orderStatus === 'shipped' && $key === 'packing') continue; ?>
                    <option value="<?= $key ?>"<?= $key === $shipment['status'] ? ' selected' : '' ?>><?= $label ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="col-12"><button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-save"></i> Simpan Pengiriman</button></div>
    </form>
<?php endif ?>
