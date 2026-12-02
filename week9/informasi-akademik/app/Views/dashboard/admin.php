<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$kartu = [
    ['Mahasiswa', $jumlahMhs, 'fa-user-graduate', 'primary', 'admin/mahasiswa'],
    ['Dosen', $jumlahDosen, 'fa-chalkboard-teacher', 'success', 'admin/dosen'],
    ['Mata Kuliah', $jumlahMk, 'fa-book', 'info', 'admin/matakuliah'],
    ['Kelas periode ini', $jumlahKelas, 'fa-calendar-alt', 'warning', 'admin/kelas'],
];
?>
<div class="row">
    <?php foreach ($kartu as [$label, $angka, $icon, $warna, $url]): ?>
        <div class="col-xl-3 col-md-6 mb-4">
            <a href="<?= site_url($url) ?>" class="text-decoration-none">
                <div class="card border-left-<?= $warna ?> shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-<?= $warna ?> text-uppercase mb-1"><?= esc($label) ?></div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $angka ?></div>
                            </div>
                            <div class="col-auto"><i class="fas <?= $icon ?> fa-2x text-gray-300"></i></div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    <?php endforeach ?>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Kelas <?= esc(periode_aktif()) ?> &middot; <?= $jumlahKrsAktif ?> pengambilan KRS</h6>
        <a href="<?= site_url('admin/kelas/new') ?>" class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> Buka Kelas</a>
    </div>
    <div class="card-body">
        <?php if ($kelas === []): ?>
            <p class="text-muted mb-0">Belum ada kelas yang dibuka untuk periode ini.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead><tr><th>Mata Kuliah</th><th>Kelas</th><th>Dosen</th><th>Jadwal</th><th>Peserta</th></tr></thead>
                    <tbody>
                        <?php foreach ($kelas as $k): ?>
                            <?php $persen = (int) round($k['terisi'] / max(1, $k['kuota']) * 100); ?>
                            <tr>
                                <td><a href="<?= site_url('admin/kelas/' . $k['id']) ?>"><?= esc($k['kode'] . ' ' . $k['mk_nama']) ?></a></td>
                                <td><?= esc($k['nama_kelas']) ?></td>
                                <td><?= esc($k['dosen_nama']) ?></td>
                                <td class="text-nowrap"><?= esc($k['hari']) ?>, <?= jam($k['jam_mulai']) ?>-<?= jam($k['jam_selesai']) ?></td>
                                <td style="min-width: 140px">
                                    <div class="small"><?= $k['terisi'] ?>/<?= $k['kuota'] ?></div>
                                    <div class="progress progress-sm">
                                        <div class="progress-bar bg-<?= $persen >= 100 ? 'danger' : 'info' ?>" style="width: <?= min(100, $persen) ?>%"></div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        <?php endif ?>
    </div>
</div>
<?= $this->endSection() ?>
