<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?= $this->include('partials/kelas_info') ?>

<div class="row">
    <div class="col-lg-9">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Nilai Peserta (<?= count($peserta) ?> mahasiswa)</h6>
                <a href="<?= site_url('dosen/kelas') ?>" class="btn btn-sm btn-secondary">&larr; Kembali</a>
            </div>
            <div class="card-body">
                <?php if ($peserta === []): ?>
                    <p class="text-muted mb-0">Belum ada mahasiswa yang mengambil kelas ini.</p>
                <?php else: ?>
                    <form action="<?= site_url("dosen/kelas/{$kelas['id']}/nilai") ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="thead-light"><tr><th>#</th><th>NRP</th><th>Nama</th><th>Nilai (0-100)</th><th>Huruf</th></tr></thead>
                                <tbody>
                                    <?php foreach ($peserta as $i => $p): ?>
                                        <?php $lama = old('nilai', null, false)[$p['id']] ?? $p['nilai_angka']; ?>
                                        <tr>
                                            <td><?= $i + 1 ?></td>
                                            <td><?= esc($p['nrp']) ?></td>
                                            <td><?= esc($p['nama']) ?></td>
                                            <td>
                                                <input type="number" name="nilai[<?= $p['id'] ?>]" class="form-control form-control-sm input-nilai"
                                                       min="0" max="100" step="0.01" aria-label="Nilai <?= esc($p['nama'], 'attr') ?>"
                                                       value="<?= esc((string) $lama, 'attr') ?>">
                                            </td>
                                            <td><?= badge_nilai($p['nilai_huruf']) ?></td>
                                        </tr>
                                    <?php endforeach ?>
                                </tbody>
                            </table>
                        </div>
                        <p class="small text-muted">Kosongkan kolom bila nilai belum ada. Nilai huruf dihitung otomatis setelah disimpan.</p>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Nilai</button>
                    </form>
                <?php endif ?>
            </div>
        </div>
    </div>

    <div class="col-lg-3">
        <div class="card shadow mb-4">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Skala Nilai</h6></div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0 small">
                    <thead><tr><th>Nilai</th><th>Huruf</th><th>Bobot</th></tr></thead>
                    <?php foreach ($skala as $batas => [$huruf, $bobot]): ?>
                        <tr><td>&ge; <?= $batas ?></td><td><?= badge_nilai($huruf) ?></td><td><?= number_format($bobot, 1) ?></td></tr>
                    <?php endforeach ?>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
