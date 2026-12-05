<?php foreach (['success' => ['success', 'check-circle', 'status'], 'error' => ['danger', 'exclamation-triangle', 'alert']] as $key => [$class, $icon, $role]): ?>
    <?php if (session()->getFlashdata($key)): ?>
        <div class="alert alert-<?= $class ?> alert-dismissible fade show d-flex align-items-start gap-2" role="<?= $role ?>">
            <i class="bi bi-<?= $icon ?> mt-1"></i>
            <div><?= esc(session()->getFlashdata($key)) ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif ?>
<?php endforeach ?>
