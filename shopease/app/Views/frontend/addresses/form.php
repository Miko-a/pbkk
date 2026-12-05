<?= $this->extend('layouts/frontend') ?>
<?php
$action = $address === null ? 'akun/alamat' : 'akun/alamat/' . $address['id'];
$head   = [
    'heading' => $title,
    'text'    => 'Pastikan nama penerima dan alamat sudah benar.',
    'crumbs'  => [[$next === 'checkout' ? 'Checkout' : 'Alamat Saya', $next === 'checkout' ? 'checkout' : 'akun/alamat'], [$title, null]],
];
?>

<?= $this->section('hero') ?>
<?= $this->setData(['head' => $head])->include('partials/page_head') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body p-4 p-md-5">
                <form action="<?= site_url($action) ?>" method="post" novalidate>
                    <?= csrf_field() ?>
                    <?php if ($next !== null): ?><input type="hidden" name="next" value="<?= esc($next, 'attr') ?>"><?php endif ?>
                    <div class="row g-3">
                        <div class="col-sm-4">
                            <label class="form-label" for="label">Label</label>
                            <input class="form-control<?= invalid_class('label') ?>" id="label" name="label" value="<?= form_value('label', $address, 'Rumah') ?>" maxlength="50" required>
                            <?= field_error('label') ?>
                        </div>
                        <div class="col-sm-8">
                            <label class="form-label" for="recipient_name">Nama penerima</label>
                            <input class="form-control<?= invalid_class('recipient_name') ?>" id="recipient_name" name="recipient_name" autocomplete="name" value="<?= form_value('recipient_name', $address, (string) session('name')) ?>" maxlength="100" required>
                            <?= field_error('recipient_name') ?>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="phone">No. HP</label>
                            <input type="tel" class="form-control<?= invalid_class('phone') ?>" id="phone" name="phone" autocomplete="tel" value="<?= form_value('phone', $address) ?>" inputmode="numeric" required>
                            <?= field_error('phone') ?>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="address">Alamat lengkap</label>
                            <textarea class="form-control<?= invalid_class('address') ?>" id="address" name="address" autocomplete="street-address" rows="3" maxlength="500" required placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan"><?= esc(old('address', $address['address'] ?? '')) ?></textarea>
                            <?= field_error('address') ?>
                        </div>
                        <div class="col-sm-8">
                            <label class="form-label" for="city">Kota/Kabupaten</label>
                            <input class="form-control<?= invalid_class('city') ?>" id="city" name="city" autocomplete="address-level2" value="<?= form_value('city', $address) ?>" maxlength="100" required>
                            <?= field_error('city') ?>
                        </div>
                        <div class="col-sm-4">
                            <label class="form-label" for="postal_code">Kode pos</label>
                            <input class="form-control<?= invalid_class('postal_code') ?>" id="postal_code" name="postal_code" autocomplete="postal-code" value="<?= form_value('postal_code', $address) ?>" inputmode="numeric" maxlength="5" required>
                            <?= field_error('postal_code') ?>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_default" name="is_default" value="1"<?= old('is_default', $address['is_default'] ?? '0') ? ' checked' : '' ?>>
                                <label class="form-check-label" for="is_default">Jadikan alamat utama</label>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg rounded-pill mt-4 px-4">Simpan Alamat</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
