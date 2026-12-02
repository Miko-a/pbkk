<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<div class="card shadow">
    <div class="card-body p-5">
        <h1 class="h3 text-gray-900 mb-4"><i class="fas fa-address-book text-primary"></i> Kontak</h1>
        <ul class="list-unstyled mb-4">
            <li class="mb-2">
                <i class="fas fa-user fa-fw text-gray-500"></i> <?= esc($biodata->nama) ?>
            </li>
            <li class="mb-2">
                <i class="fas fa-envelope fa-fw text-gray-500"></i>
                <a href="mailto:<?= esc($biodata->email, 'attr') ?>"><?= esc($biodata->email) ?></a>
            </li>
            <li class="mb-2">
                <i class="fab fa-github fa-fw text-gray-500"></i>
                <a href="<?= esc($biodata->github, 'attr') ?>" target="_blank" rel="noopener"><?= esc($biodata->github) ?></a>
            </li>
            <li>
                <i class="fas fa-university fa-fw text-gray-500"></i> <?= esc($biodata->kampus) ?>
            </li>
        </ul>
        <p class="mb-0 text-muted small">
            Halaman ini dipanggil oleh method <code>contact()</code> di <code>App\Controllers\Page</code>.
        </p>
    </div>
</div>
<?= $this->endSection() ?>
