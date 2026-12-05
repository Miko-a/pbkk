<?= $this->extend('layouts/frontend') ?>
<?php $head = ['eyebrow' => 'Akun saya', 'heading' => 'Pesanan Saya', 'text' => 'Pantau status pembayaran dan pengiriman pesananmu.']; ?>

<?= $this->section('hero') ?>
<?= $this->setData(['head' => $head])->include('partials/page_head') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php if ($orders === []): ?>
    <?= $this->setData(['empty' => ['title' => 'Belum ada pesanan', 'text' => 'Pesanan yang kamu buat akan muncul di sini.', 'url' => 'produk', 'action' => 'Mulai Belanja']])->include('partials/empty') ?>
<?php else: ?>
    <ul class="order-list">
        <?php foreach ($orders as $o): ?>
            <li class="order-row">
                <div>
                    <h2><a href="<?= site_url('pesanan/' . $o['invoice']) ?>"><?= esc($o['invoice']) ?></a></h2>
                    <div class="small text-muted"><?= tanggal($o['created_at']) ?> &middot; <?= (int) $o['item_count'] ?> barang</div>
                </div>
                <div><?= status_badge($o['status']) ?></div>
                <div class="order-total"><span class="small text-muted d-block">Total</span><?= rupiah($o['total']) ?></div>
                <a href="<?= site_url('pesanan/' . $o['invoice']) ?>" class="btn rounded-pill <?= $o['status'] === 'pending' ? 'btn-primary' : 'btn-outline-primary' ?>" aria-label="<?= $o['status'] === 'pending' ? 'Bayar' : 'Detail' ?> pesanan <?= esc($o['invoice'], 'attr') ?>">
                    <?= $o['status'] === 'pending' ? 'Bayar' : 'Detail' ?>
                </a>
            </li>
        <?php endforeach ?>
    </ul>
<?php endif ?>
<?= $this->endSection() ?>
