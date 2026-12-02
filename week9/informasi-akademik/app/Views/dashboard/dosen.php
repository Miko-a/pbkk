<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-chalkboard"></i> Kelas yang Saya Ampu (<?= esc(periode_aktif()) ?>)</h6>
            </div>
            <div class="card-body">
                <?php if ($kelas === []): ?>
                    <p class="text-muted mb-0">Tidak ada kelas pada periode ini.</p>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($kelas as $k): ?>
                            <a href="<?= site_url('dosen/kelas/' . $k['id']) ?>" class="list-group-item list-group-item-action px-0">
                                <div class="d-flex justify-content-between">
                                    <strong><?= esc($k['mk_nama']) ?> <?= esc($k['nama_kelas']) ?></strong>
                                    <span class="badge badge-info"><?= $k['terisi'] ?> mahasiswa</span>
                                </div>
                                <small class="text-muted">
                                    <?= esc($k['kode']) ?> &middot; <?= $k['sks'] ?> SKS &middot;
                                    <?= esc($k['hari']) ?> <?= jam($k['jam_mulai']) ?>-<?= jam($k['jam_selesai']) ?> &middot; <?= esc($k['ruang']) ?>
                                </small>
                            </a>
                        <?php endforeach ?>
                    </div>
                <?php endif ?>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-users"></i> Mahasiswa Perwalian (<?= count($mahasiswaWali) ?>)</h6>
            </div>
            <div class="card-body">
                <?php if ($mahasiswaWali === []): ?>
                    <p class="text-muted mb-0">Belum ada mahasiswa perwalian.</p>
                <?php else: ?>
                    <table class="table table-sm mb-0">
                        <?php foreach ($mahasiswaWali as $m): ?>
                            <tr><td class="text-nowrap"><?= esc($m['nrp']) ?></td><td><?= esc($m['nama']) ?></td><td><?= esc($m['angkatan']) ?></td></tr>
                        <?php endforeach ?>
                    </table>
                <?php endif ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
