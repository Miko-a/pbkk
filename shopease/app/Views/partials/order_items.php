<?php /** Tabel item pesanan + total. Butuh $order (hasil OrderModel::detail). */ ?>
<div class="table-responsive">
    <table class="table mb-0">
        <thead class="table-light">
            <tr><th>Produk</th><th class="text-end d-none d-sm-table-cell">Harga</th><th class="text-center d-none d-sm-table-cell">Jumlah</th><th class="text-end">Subtotal</th></tr>
        </thead>
        <tbody>
            <?php foreach ($order['items'] as $item): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <img src="<?= product_image($item['image']) ?>" class="thumb" alt="">
                            <span>
                                <span class="fw-semibold d-block"><?= esc($item['product_name']) ?></span>
                                <span class="small text-muted d-sm-none text-nowrap"><?= (int) $item['quantity'] ?> &times; <?= rupiah($item['price']) ?></span>
                            </span>
                        </div>
                    </td>
                    <td class="text-end text-nowrap d-none d-sm-table-cell"><?= rupiah($item['price']) ?></td>
                    <td class="text-center d-none d-sm-table-cell"><?= (int) $item['quantity'] ?></td>
                    <td class="text-end text-nowrap"><?= rupiah($item['subtotal']) ?></td>
                </tr>
            <?php endforeach ?>
        </tbody>
        <tfoot>
            <tr><td class="text-end d-sm-none">Subtotal</td><td colspan="3" class="text-end d-none d-sm-table-cell">Subtotal</td><td class="text-end text-nowrap"><?= rupiah($order['subtotal']) ?></td></tr>
            <tr><td class="text-end d-sm-none">Ongkos kirim</td><td colspan="3" class="text-end d-none d-sm-table-cell">Ongkos kirim (<?= esc(courier_name($order['shipment']['courier'] ?? null)) ?>)</td><td class="text-end text-nowrap"><?= rupiah($order['shipping_cost']) ?></td></tr>
            <tr class="fw-bold fs-6"><td class="text-end d-sm-none">Total</td><td colspan="3" class="text-end d-none d-sm-table-cell">Total</td><td class="text-end text-nowrap text-primary"><?= rupiah($order['total']) ?></td></tr>
        </tfoot>
    </table>
</div>
<p class="small text-muted px-3 py-2 mb-0"><i class="bi bi-info-circle"></i> Harga yang tercatat adalah harga saat pesanan dibuat.</p>
