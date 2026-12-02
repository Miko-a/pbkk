<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Dosen</h6>
        <a href="<?= site_url('admin/dosen/new') ?>" class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> Tambah Dosen</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-light">
                    <tr><th>NIP</th><th>Nama</th><th>Kontak</th><th>Kelas</th><th>Mhs Wali</th><th style="width: 160px">Aksi</th></tr>
                </thead>
                <tbody>
                    <?php if ($dosen === []): ?>
                        <tr><td colspan="6" class="text-center text-muted">Belum ada data dosen.</td></tr>
                    <?php endif ?>
                    <?php foreach ($dosen as $d): ?>
                        <tr>
                            <td class="text-nowrap"><?= esc($d['nip']) ?></td>
                            <td><?= esc($d['nama']) ?></td>
                            <td class="small"><?= esc($d['email'] ?? '-') ?><br><?= esc($d['no_hp'] ?? '') ?></td>
                            <td><?= $d['jumlah_kelas'] ?></td>
                            <td><?= $d['jumlah_wali'] ?></td>
                            <td class="text-nowrap">
                                <a href="<?= site_url("admin/dosen/{$d['id']}/edit") ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>
                                <?= delete_button("admin/dosen/{$d['id']}/delete", "Hapus dosen {$d['nama']}? Akun loginnya ikut terhapus.") ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
