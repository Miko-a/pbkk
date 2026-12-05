<?php /** Tampilan kosong berilustrasi. Butuh $empty: ['title', 'text', 'url', 'action']. */ ?>
<div class="empty-state">
    <img src="<?= 'data:image/svg+xml;base64,' . base64_encode(\App\Libraries\ProductArt::svg('default', '')) ?>" alt="">
    <h2><?= esc($empty['title']) ?></h2>
    <p><?= esc($empty['text']) ?></p>
    <a href="<?= site_url($empty['url']) ?>" class="btn btn-primary btn-lg rounded-pill"><?= esc($empty['action']) ?></a>
</div>
