<?php foreach (['success' => 'success', 'error' => 'danger'] as $key => $class): ?>
    <?php if (session()->getFlashdata($key)): ?>
        <div class="alert alert-<?= $class ?> alert-dismissible fade show" role="alert">
            <?= esc(session()->getFlashdata($key)) ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif ?>
<?php endforeach ?>
