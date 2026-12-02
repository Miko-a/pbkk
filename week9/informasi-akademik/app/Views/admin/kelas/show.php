<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?= $this->include('partials/kelas_info') ?>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Peserta (<?= count($peserta) ?>/<?= $kelas['kuota'] ?>)</h6>
        <a href="<?= site_url('admin/kelas?' . http_build_query(['tahun_ajaran' => $kelas['tahun_ajaran'], 'semester' => $kelas['semester']])) ?>"
           class="btn btn-sm btn-secondary">&larr; Kembali</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead class="thead-light"><tr><th>#</th><th>NRP</th><th>Nama</th><th>Nilai Angka</th><th>Nilai Huruf</th></tr></thead>
                <tbody>
                    <?php if ($peserta === []): ?>
                        <tr><td colspan="5" class="text-center text-muted">Belum ada mahasiswa yang mengambil kelas ini.</td></tr>
                    <?php endif ?>
                    <?php foreach ($peserta as $i => $p): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= esc($p['nrp']) ?></td>
                            <td><?= esc($p['nama']) ?></td>
                            <td><?= $p['nilai_angka'] === null ? '-' : esc($p['nilai_angka']) ?></td>
                            <td><?= badge_nilai($p['nilai_huruf']) ?></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
