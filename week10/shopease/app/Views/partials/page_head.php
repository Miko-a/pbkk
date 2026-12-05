<?php
/**
 * Kepala halaman bergaya butik (selebar layar).
 * Butuh $head: ['eyebrow' => string, 'heading' => string, 'text' => string, 'crumbs' => list<array{0: string, 1: ?string}>, 'step' => int]
 * 'step' (1-3) menampilkan alur belanja: Keranjang, Checkout, Pembayaran.
 */
?>
<header class="page-band">
    <div class="container">
        <?php if (! empty($head['crumbs'])): ?>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center small">
                    <?php foreach ($head['crumbs'] as [$label, $url]): ?>
                        <?php if ($url === null): ?>
                            <li class="breadcrumb-item active" aria-current="page"><?= esc($label) ?></li>
                        <?php else: ?>
                            <li class="breadcrumb-item"><a href="<?= site_url($url) ?>"><?= esc($label) ?></a></li>
                        <?php endif ?>
                    <?php endforeach ?>
                </ol>
            </nav>
        <?php endif ?>
        <?php if (! empty($head['eyebrow'])): ?><div class="eyebrow"><?= esc($head['eyebrow']) ?></div><?php endif ?>
        <h1><?= esc($head['heading']) ?></h1>
        <?php if (! empty($head['text'])): ?><p role="status"><?= esc($head['text']) ?></p><?php endif ?>
        <?php if (! empty($head['step'])): ?>
            <ol class="flow">
                <?php foreach (['Keranjang', 'Checkout', 'Pembayaran'] as $i => $label): ?>
                    <li class="<?= $i + 1 <= $head['step'] ? 'done' : '' ?>"<?= $i + 1 === $head['step'] ? ' aria-current="step"' : '' ?>><span><?= $i + 1 ?></span> <?= $label ?></li>
                <?php endforeach ?>
            </ol>
        <?php endif ?>
    </div>
</header>
