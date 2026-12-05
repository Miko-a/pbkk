<?= $this->extend('layouts/frontend') ?>
<?php $head = ['eyebrow' => 'Akun saya', 'heading' => 'Alamat Saya', 'text' => 'Alamat utama dipilih otomatis saat checkout.']; ?>

<?= $this->section('hero') ?>
<?= $this->setData(['head' => $head])->include('partials/page_head') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php if ($addresses === []): ?>
    <?= $this->setData(['empty' => ['title' => 'Belum ada alamat tersimpan', 'text' => 'Tambahkan alamat pengiriman agar checkout lebih cepat.', 'url' => 'akun/alamat/baru', 'action' => 'Tambah Alamat']])->include('partials/empty') ?>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($addresses as $a): ?>
            <div class="col-md-6 col-lg-4">
                <article class="address-card<?= (int) $a['is_default'] ? ' is-default' : '' ?>">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <h2><?= esc($a['label']) ?></h2>
                        <?php if ((int) $a['is_default']): ?><span class="badge text-bg-primary rounded-pill">Utama</span><?php endif ?>
                    </div>
                    <div class="fw-semibold"><?= esc($a['recipient_name']) ?></div>
                    <div><?= esc($a['phone']) ?></div>
                    <p class="text-muted mt-2 mb-0"><?= esc(\App\Models\AddressModel::fullText($a)) ?></p>
                    <div class="d-flex flex-wrap gap-2 mt-auto pt-3">
                        <a href="<?= site_url('akun/alamat/' . $a['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Ubah</a>
                        <?php if (! (int) $a['is_default']): ?>
                            <?= post_button('akun/alamat/' . $a['id'] . '/utama', 'Jadikan utama', 'Jadikan alamat ini sebagai alamat utama?', 'btn-outline-secondary', 'star') ?>
                        <?php endif ?>
                        <?= post_button('akun/alamat/' . $a['id'] . '/hapus', 'Hapus', 'Hapus alamat ' . $a['label'] . '?') ?>
                    </div>
                </article>
            </div>
        <?php endforeach ?>
        <div class="col-md-6 col-lg-4">
            <a href="<?= site_url('akun/alamat/baru') ?>" class="address-add"><i class="bi bi-plus-lg"></i><span>Tambah alamat</span></a>
        </div>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
