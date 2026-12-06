<?php
$flash = [
    'success' => session()->getFlashdata('success'),
    'info'    => session()->getFlashdata('info'),
    'warning' => session()->getFlashdata('warning'),
];
$errors = session()->getFlashdata('errors') ?: ($viewErrors ?? null); // $viewErrors: view yang dirender langsung (bukan redirect)
$single = session()->getFlashdata('error');
if ($single) { $errors = array_merge((array) $errors, [$single]); }
$icons = ['success' => 'check-circle-fill', 'info' => 'info-circle-fill', 'warning' => 'exclamation-triangle-fill'];
?>
<div class="container mt-3" id="flash" aria-live="polite">
    <?php foreach ($flash as $type => $msg) : if (! $msg) { continue; } ?>
        <div class="alert alert-<?= $type ?> alert-dismissible d-flex align-items-start gap-2" role="alert">
            <i class="bi bi-<?= $icons[$type] ?> mt-1"></i>
            <div class="flex-grow-1" style="word-break:break-word"><?= $type === 'info' ? esc($msg) : esc($msg) ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endforeach ?>
    <?php if (! empty($errors)) : $errors = array_values((array) $errors); ?>
        <div class="alert alert-danger alert-dismissible" role="alert">
            <div class="d-flex gap-2">
                <i class="bi bi-x-octagon-fill mt-1"></i>
                <div class="flex-grow-1">
                    <?php if (count($errors) === 1) : ?>
                        <?= esc($errors[0]) ?>
                    <?php else : ?>
                        <strong>Periksa kembali isian Anda:</strong>
                        <ul class="mb-0 ps-3 mt-1"><?php foreach ($errors as $err) : ?><li><?= esc($err) ?></li><?php endforeach ?></ul>
                    <?php endif ?>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif ?>
</div>
