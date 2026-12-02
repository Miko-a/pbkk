<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Kurikulum (<?= count($matakuliah) ?> mata kuliah, <?= array_sum(array_column($matakuliah, 'sks')) ?> SKS)</h6>
        <a href="<?= site_url('admin/matakuliah/new') ?>" class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> Tambah Mata Kuliah</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-light">
                    <tr><th>Smt</th><th>Kode</th><th>Nama</th><th>SKS</th><th>Kelas dibuka</th><th style="width: 160px">Aksi</th></tr>
                </thead>
                <tbody>
                    <?php if ($matakuliah === []): ?>
                        <tr><td colspan="6" class="text-center text-muted">Belum ada mata kuliah.</td></tr>
                    <?php endif ?>
                    <?php foreach ($matakuliah as $mk): ?>
                        <tr>
                            <td><?= esc($mk['semester']) ?></td>
                            <td><?= esc($mk['kode']) ?></td>
                            <td><?= esc($mk['nama']) ?><?php if ($mk['deskripsi']): ?><br><small class="text-muted"><?= esc($mk['deskripsi']) ?></small><?php endif ?></td>
                            <td><?= esc($mk['sks']) ?></td>
                            <td><?= $mk['jumlah_kelas'] ?></td>
                            <td class="text-nowrap">
                                <a href="<?= site_url("admin/matakuliah/{$mk['id']}/edit") ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>
                                <?= delete_button("admin/matakuliah/{$mk['id']}/delete", "Hapus mata kuliah {$mk['nama']}?") ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
