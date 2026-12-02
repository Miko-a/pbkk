<?= $this->extend('layouts/store') ?>

<?= $this->section('content') ?>
<h1 class="h4 mb-3"><i class="fas fa-truck"></i> Checkout</h1>

<?php foreach ($warnings as $warning): ?>
    <div class="alert alert-warning"><i class="fas fa-exclamation-triangle"></i> <?= esc($warning) ?></div>
<?php endforeach ?>

<form action="<?= site_url('checkout') ?>" method="post">
    <?= csrf_field() ?>
    <div class="row">
        <div class="col-lg-7 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white font-weight-bold">Alamat Pengiriman</div>
                <div class="card-body">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="recipient_name">Nama penerima <span class="text-danger">*</span></label>
                            <input type="text" id="recipient_name" name="recipient_name" required maxlength="100"
                                   class="form-control<?= invalid_class('recipient_name') ?>" value="<?= form_value('recipient_name', null, $user['name']) ?>">
                            <?= field_error('recipient_name') ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="phone">No. HP <span class="text-danger">*</span></label>
                            <input type="tel" id="phone" name="phone" required maxlength="20" inputmode="numeric"
                                   class="form-control<?= invalid_class('phone') ?>" value="<?= form_value('phone', null, $user['phone'] ?? '') ?>">
                            <?= field_error('phone') ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="shipping_address">Alamat lengkap <span class="text-danger">*</span></label>
                        <textarea id="shipping_address" name="shipping_address" rows="3" required maxlength="500"
                                  class="form-control<?= invalid_class('shipping_address') ?>"><?= form_value('shipping_address', null, $user['address'] ?? '') ?></textarea>
                        <?= field_error('shipping_address') ?>
                    </div>
                    <div class="form-group mb-0">
                        <label for="notes">Catatan untuk penjual</label>
                        <textarea id="notes" name="notes" rows="2" maxlength="500" placeholder="Opsional, mis. warna atau ukuran"
                                  class="form-control<?= invalid_class('notes') ?>"><?= form_value('notes') ?></textarea>
                        <?= field_error('notes') ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header bg-white font-weight-bold">Ringkasan Pesanan</div>
                <ul class="list-group list-group-flush">
                    <?php foreach ($items as ['product' => $p, 'qty' => $qty, 'subtotal' => $subtotal]): ?>
                        <li class="list-group-item d-flex justify-content-between">
                            <span><?= esc($p['name']) ?> <small class="text-muted">&times; <?= $qty ?></small></span>
                            <span class="text-nowrap"><?= rupiah($subtotal) ?></span>
                        </li>
                    <?php endforeach ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Ongkos kirim</span><span class="text-success">Gratis</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between h5 mb-0">
                        <span>Total</span><strong class="text-primary"><?= rupiah($total) ?></strong>
                    </li>
                </ul>
                <div class="card-body">
                    <button type="submit" class="btn btn-primary btn-block btn-lg"><i class="fas fa-check"></i> Buat Pesanan</button>
                    <a href="<?= site_url('keranjang') ?>" class="btn btn-link btn-block">Kembali ke keranjang</a>
                </div>
            </div>
        </div>
    </div>
</form>
<?= $this->endSection() ?>
