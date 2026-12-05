<?= $this->extend('layouts/frontend') ?>
<?php
$selectedAddress = (int) old('address_id', (string) ($addresses[0]['id'] ?? 0));
$selectedCourier = (string) old('courier', (string) array_key_first($couriers));
$head            = ['heading' => 'Checkout', 'text' => 'Periksa alamat, pilih kurir, lalu buat pesanan.', 'step' => 2];
?>

<?= $this->section('hero') ?>
<?= $this->setData(['head' => $head])->include('partials/page_head') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<form action="<?= site_url('checkout') ?>" method="post" id="checkout-form">
    <?= csrf_field() ?>
    <div class="row g-4 g-lg-5">
        <div class="col-lg-7">
            <!-- Alamat -->
            <section class="step-block">
                <div class="step-head">
                    <h2><span class="num">1</span> Alamat pengiriman</h2>
                    <a href="<?= site_url('akun/alamat/baru?next=checkout') ?>" class="btn btn-sm btn-outline-primary rounded-pill"><i class="bi bi-plus"></i> Alamat baru</a>
                </div>
                <div>
                    <?php if ($addresses === []): ?>
                        <div class="text-center py-3">
                            <p class="text-muted mb-2">Kamu belum menyimpan alamat pengiriman.</p>
                            <a href="<?= site_url('akun/alamat/baru?next=checkout') ?>" class="btn btn-primary btn-sm">Tambah Alamat</a>
                        </div>
                    <?php else: ?>
                        <?php foreach ($addresses as $a): ?>
                            <label class="option-card">
                                <input class="form-check-input mt-1" type="radio" name="address_id" value="<?= (int) $a['id'] ?>"<?= (int) $a['id'] === $selectedAddress ? ' checked' : '' ?> required>
                                <span>
                                    <span class="fw-semibold"><?= esc($a['label']) ?></span>
                                    <?php if ((int) $a['is_default']): ?><span class="badge text-bg-primary ms-1">Utama</span><?php endif ?><br>
                                    <span><?= esc($a['recipient_name']) ?> &middot; <?= esc($a['phone']) ?></span><br>
                                    <span class="small text-muted"><?= esc(\App\Models\AddressModel::fullText($a)) ?></span>
                                </span>
                            </label>
                        <?php endforeach ?>
                        <?= field_error('address_id') ?>
                    <?php endif ?>
                </div>
            </section>

            <!-- Kurir -->
            <section class="step-block">
                <div class="step-head"><h2><span class="num">2</span> Pilih kurir</h2></div>
                <div>
                    <?php foreach ($couriers as $key => $c): ?>
                        <label class="option-card justify-content-between align-items-center">
                            <span class="d-flex gap-3 align-items-center">
                                <input class="form-check-input mt-0 courier-option" type="radio" name="courier" value="<?= esc($key, 'attr') ?>" data-cost="<?= (int) $c['cost'] ?>"<?= $key === $selectedCourier ? ' checked' : '' ?> required>
                                <span><span class="fw-semibold"><?= esc($c['name']) ?></span><br><small class="text-muted">Estimasi <?= esc($c['etd']) ?></small></span>
                            </span>
                            <span class="fw-semibold"><?= rupiah($c['cost']) ?></span>
                        </label>
                    <?php endforeach ?>
                    <?= field_error('courier') ?>
                </div>
            </section>

            <section class="step-block">
                <div class="step-head"><h2><span class="num">3</span> Catatan</h2></div>
                <div>
                    <label for="notes" class="form-label">Catatan untuk penjual <span class="text-muted small">(opsional)</span></label>
                    <textarea class="form-control<?= invalid_class('notes') ?>" id="notes" name="notes" rows="2" maxlength="500" placeholder="Mis. warna, ukuran, atau patokan alamat"><?= esc(old('notes')) ?></textarea>
                    <?= field_error('notes') ?>
                </div>
            </section>
        </div>

        <!-- Ringkasan -->
        <div class="col-lg-5">
            <aside class="summary-panel summary-card">
                <h2>Ringkasan pesanan</h2>
                <ul class="summary-items">
                    <?php foreach ($items as $item): ?>
                        <li class="d-flex justify-content-between gap-2">
                            <span class="d-flex gap-3 align-items-center">
                                <img src="<?= product_image($item['image']) ?>" class="thumb" alt="">
                                <span><span class="small fw-semibold d-block"><?= esc($item['name']) ?></span><small class="text-muted"><?= $item['quantity'] ?> &times; <?= rupiah($item['price']) ?></small></span>
                            </span>
                            <span class="small fw-semibold text-nowrap"><?= rupiah($item['subtotal']) ?></span>
                        </li>
                    <?php endforeach ?>
                </ul>
                <div>
                    <div class="summary-row"><span>Subtotal (<?= $count ?> barang)</span><span><?= rupiah($subtotal) ?></span></div>
                    <div class="summary-row"><span>Ongkos kirim</span><span id="shipping-cost">-</span></div>
                    <hr>
                    <div class="summary-total"><span>Total</span><span class="amount text-primary" id="grand-total"><?= rupiah($subtotal) ?></span></div>
                    <button type="submit" class="btn btn-primary btn-lg w-100 mt-3 rounded-pill"<?= $addresses === [] ? ' disabled' : '' ?>><i class="bi bi-lock"></i> Buat Pesanan</button>
                    <p class="small text-muted mt-3 mb-0 text-center">Total akhir dihitung ulang oleh sistem berdasarkan harga dan stok terbaru.</p>
                </div>
            </aside>
        </div>
    </div>
</form>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Hanya tampilan: total sebenarnya dihitung ulang di server.
    (function () {
        const subtotal = <?= json_encode((float) $subtotal) ?>;
        const fmt = (n) => 'Rp ' + Math.round(n).toLocaleString('id-ID');
        function refresh() {
            const picked = document.querySelector('.courier-option:checked');
            const cost = picked ? Number(picked.dataset.cost) : 0;
            document.getElementById('shipping-cost').textContent = picked ? fmt(cost) : '-';
            document.getElementById('grand-total').textContent = fmt(subtotal + cost);
        }
        document.querySelectorAll('.courier-option').forEach((el) => el.addEventListener('change', refresh));
        refresh();
    })();
</script>
<?= $this->endSection() ?>
