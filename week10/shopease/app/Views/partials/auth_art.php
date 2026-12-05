<?php
/**
 * Panel ilustrasi halaman masuk/daftar. Butuh $art: ['title' => string, 'points' => list<array{0: string, 1: string}>, 'images' => list<string> (slug ilustrasi)].
 */
$image = static fn (string $slug): string => 'data:image/svg+xml;base64,' . base64_encode(\App\Libraries\ProductArt::svg($slug, ''));
?>
<div class="auth-visual">
    <div class="auth-arches" aria-hidden="true">
        <?php foreach ($art['images'] as $slug): ?>
            <img src="<?= $image($slug) ?>" alt="">
        <?php endforeach ?>
    </div>
    <p class="auth-visual-title"><?= esc($art['title']) ?></p>
    <ul>
        <?php foreach ($art['points'] as [$icon, $text]): ?>
            <li><i class="bi bi-<?= $icon ?>"></i> <?= esc($text) ?></li>
        <?php endforeach ?>
    </ul>
</div>
