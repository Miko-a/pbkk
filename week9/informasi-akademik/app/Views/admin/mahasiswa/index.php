<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center">
        <form class="form-inline my-1" method="get" action="<?= site_url('admin/mahasiswa') ?>">
            <input type="search" name="q" class="form-control form-control-sm mr-2" placeholder="Cari NRP / nama"
                   aria-label="Cari mahasiswa" value="<?= esc($q, 'attr') ?>">
            <button class="btn btn-sm btn-outline-primary" type="submit"><i class="fas fa-search"></i> Cari</button>
            <?php if ($q !== ''): ?>
                <a href="<?= site_url('admin/mahasiswa') ?>" class="btn btn-sm btn-link">Reset</a>
            <?php endif ?>
        </form>
        <a href="<?= site_url('admin/mahasiswa/new') ?>" class="btn btn-sm btn-primary my-1"><i class="fas fa-plus"></i> Tambah Mahasiswa</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-light">
                    <tr><th>NRP</th><th>Nama</th><th>Prodi</th><th>Angkatan</th><th>Dosen Wali</th><th style="width: 160px">Aksi</th></tr>
                </thead>
                <tbody>
                    <?php if ($mahasiswa === []): ?>
                        <tr><td colspan="6" class="text-center text-muted">Data tidak ditemukan.</td></tr>
                    <?php endif ?>
                    <?php foreach ($mahasiswa as $m): ?>
                        <tr>
                            <td><?= esc($m['nrp']) ?></td>
                            <td><?= esc($m['nama']) ?><br><small class="text-muted"><?= esc($m['email'] ?? '') ?></small></td>
                            <td><?= esc($m['prodi']) ?></td>
                            <td><?= esc($m['angkatan']) ?></td>
                            <td class="small"><?= esc($m['wali_nama'] ?? '-') ?></td>
                            <td class="text-nowrap">
                                <a href="<?= site_url("admin/mahasiswa/{$m['id']}/edit") ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>
                                <?= delete_button("admin/mahasiswa/{$m['id']}/delete", "Hapus mahasiswa {$m['nama']}? Akun login dan seluruh KRS/nilainya ikut terhapus.") ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
