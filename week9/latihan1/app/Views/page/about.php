<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<div class="card shadow">
    <div class="card-body p-5">
        <h1 class="h3 text-gray-900 mb-3"><i class="fas fa-info-circle text-primary"></i> Tentang Aplikasi</h1>
        <p>
            Aplikasi ini dibuat oleh <strong><?= esc($biodata->nama) ?></strong> (<?= esc($biodata->nrp) ?>)
            untuk mengerjakan <strong>Latihan 1</strong> mata kuliah <?= esc($biodata->mataKuliah) ?>.
        </p>
        <p>Isinya mengikuti tujuh sub-latihan pengenalan framework CodeIgniter:</p>
        <ol>
            <li>Instalasi CodeIgniter dan welcome message berisi biodata.</li>
            <li>Router dan controller baru: halaman <code>/about</code> dan <code>/contact</code> ini.</li>
            <li>Tampilan memakai Bootstrap dan template SB Admin 2.</li>
            <li>Partial view: navbar, sidebar, dan footer.</li>
            <li>Model dan CRUD data produk.</li>
            <li>Upload gambar produk.</li>
            <li>Login dan pengaturan akses user (role <em>admin</em> dan <em>staff</em>).</li>
        </ol>
        <p class="mb-0 text-muted small">
            Halaman ini dipanggil oleh method <code>about()</code> di <code>App\Controllers\Page</code>.
        </p>
    </div>
</div>
<?= $this->endSection() ?>
