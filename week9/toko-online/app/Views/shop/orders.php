<?= $this->extend('layouts/store') ?>

<?= $this->section('content') ?>
<h1 class="h4 mb-3"><i class="fas fa-receipt"></i> Pesanan Saya</h1>

<?php if ($orders === []): ?>
    <div class="card shadow-sm"><div class="card-body text-center py-5 text-muted">
        Kamu belum pernah memesan. <a href="<?= site_url('/') ?>">Mulai belanja</a>
    </div></div>
<?php else: ?>
    <div class="card shadow-sm">
        <div class="list-group list-group-flush">
            <?php foreach ($orders as $o): ?>
                <a href="<?= site_url('pesanan/' . $o['invoice']) ?>" class="list-group-item list-group-item-action">
                    <div class="d-flex flex-wrap justify-content-between align-items-center">
                        <div>
                            <strong><?= esc($o['invoice']) ?></strong> <?= status_badge($o['status']) ?>
                            <div class="small text-muted"><?= tanggal($o['created_at']) ?> &middot; <?= (int) $o['item_count'] ?> barang</div>
                        </div>
                        <span class="font-weight-bold"><?= rupiah($o['total']) ?></span>
                    </div>
                </a>
            <?php endforeach ?>
        </div>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
