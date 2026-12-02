<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="text-center mb-4">
            <h1 class="h2 text-gray-900">Selamat datang di aplikasi CodeIgniter <?= esc($biodata->nama) ?>!</h1>
            <p class="text-muted mb-0">
                Halaman ini adalah <em>welcome message</em> yang sudah diganti dengan biodata pembuatnya.
            </p>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-id-card"></i> Biodata</h6>
            </div>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-3 text-center mb-3 mb-md-0">
                        <img src="<?= base_url('assets/img/undraw_profile.svg') ?>" alt="Foto profil"
                             class="img-fluid rounded-circle" style="max-width: 140px">
                    </div>
                    <div class="col-md-9">
                        <table class="table table-sm table-borderless mb-0">
                            <tr><th style="width: 140px">Nama</th><td><?= esc($biodata->nama) ?></td></tr>
                            <tr><th>NRP</th><td><?= esc($biodata->nrp) ?></td></tr>
                            <tr><th>Jurusan</th><td><?= esc($biodata->jurusan) ?></td></tr>
                            <tr><th>Kampus</th><td><?= esc($biodata->kampus) ?></td></tr>
                            <tr><th>Mata Kuliah</th><td><?= esc($biodata->mataKuliah) ?></td></tr>
                            <tr><th>Hobi</th><td><?= esc($biodata->hobi) ?></td></tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="card-footer text-center font-italic text-gray-700">
                &ldquo;<?= esc($biodata->motto) ?>&rdquo;
            </div>
        </div>

        <div class="text-center">
            <a href="<?= site_url('about') ?>" class="btn btn-outline-primary">About</a>
            <a href="<?= site_url('contact') ?>" class="btn btn-outline-primary">Contact</a>
            <a href="<?= site_url('admin') ?>" class="btn btn-primary">Masuk ke Admin</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
