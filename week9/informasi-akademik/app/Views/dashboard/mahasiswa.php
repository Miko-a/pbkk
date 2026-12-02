<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $sksSemesterIni = array_sum(array_column($jadwal, 'sks')); ?>
<div class="row">
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">IPK</div>
                <div class="h4 mb-0 font-weight-bold text-gray-800"><?= number_format($ipk['ip'], 2) ?></div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">SKS sudah dinilai</div>
                <div class="h4 mb-0 font-weight-bold text-gray-800"><?= $ipk['sks'] ?></div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-12 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">SKS diambil semester ini</div>
                <div class="h4 mb-0 font-weight-bold text-gray-800"><?= $sksSemesterIni ?> / <?= config('Akademik')->maxSks ?></div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-calendar-week"></i> Jadwal Kuliah <?= esc(periode_aktif()) ?></h6>
                <a href="<?= site_url('mahasiswa/krs') ?>" class="btn btn-sm btn-primary">Isi / ubah KRS</a>
            </div>
            <div class="card-body">
                <?php if ($jadwal === []): ?>
                    <p class="text-muted mb-0">Kamu belum mengambil mata kuliah semester ini. Silakan isi KRS.</p>
                <?php else: ?>
                    <table class="table table-sm mb-0">
                        <thead><tr><th>Hari</th><th>Jam</th><th>Mata Kuliah</th><th>Ruang</th><th>Dosen</th></tr></thead>
                        <tbody>
                            <?php foreach ($jadwal as $j): ?>
                                <tr>
                                    <td><?= esc($j['hari']) ?></td>
                                    <td class="text-nowrap"><?= jam($j['jam_mulai']) ?>-<?= jam($j['jam_selesai']) ?></td>
                                    <td><?= esc($j['mk_nama']) ?> <?= esc($j['nama_kelas']) ?></td>
                                    <td><?= esc($j['ruang']) ?></td>
                                    <td class="small"><?= esc($j['dosen_nama']) ?></td>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                <?php endif ?>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-id-card"></i> Data Diri</h6></div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0 small">
                    <tr><th>NRP</th><td><?= esc($mahasiswa['nrp']) ?></td></tr>
                    <tr><th>Nama</th><td><?= esc($mahasiswa['nama']) ?></td></tr>
                    <tr><th>Prodi</th><td><?= esc($mahasiswa['prodi']) ?></td></tr>
                    <tr><th>Angkatan</th><td><?= esc($mahasiswa['angkatan']) ?></td></tr>
                    <tr><th>Dosen wali</th><td><?= esc($mahasiswa['wali_nama'] ?? '-') ?></td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
