<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="card shadow mb-4 border-left-primary">
    <div class="card-body py-3">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="h5 mb-1 text-gray-900"><?= esc($mahasiswa['nama']) ?></div>
                <div class="small text-muted">
                    NRP <?= esc($mahasiswa['nrp']) ?> &middot; <?= esc($mahasiswa['prodi']) ?> &middot; Angkatan <?= esc($mahasiswa['angkatan']) ?>
                    &middot; Dosen wali: <?= esc($mahasiswa['wali_nama'] ?? '-') ?>
                </div>
            </div>
            <div class="col-md-4 text-md-right mt-2 mt-md-0">
                <div class="text-xs font-weight-bold text-primary text-uppercase">IPK</div>
                <div class="h3 mb-0 font-weight-bold text-gray-800"><?= number_format($ipk['ip'], 2) ?></div>
                <div class="small text-muted"><?= $ipk['sks'] ?> SKS sudah dinilai</div>
            </div>
        </div>
    </div>
</div>

<?php if ($perPeriode === []): ?>
    <div class="card shadow"><div class="card-body text-muted">Belum ada riwayat studi.</div></div>
<?php endif ?>

<?php foreach ($perPeriode as $periode => $rows): ?>
    <?php $ips = \App\Libraries\Nilai::ip($rows); ?>
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary"><?= esc($periode) ?></h6>
            <span class="small">
                <?= array_sum(array_column($rows, 'sks')) ?> SKS diambil &middot;
                IP Semester: <strong><?= $ips['sks'] > 0 ? number_format($ips['ip'], 2) : '-' ?></strong>
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead class="thead-light"><tr><th class="pl-3">Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Nilai</th><th>Huruf</th><th>Bobot</th><th class="pr-3">Mutu</th></tr></thead>
                    <tbody>
                        <?php foreach ($rows as $r): ?>
                            <?php $bobot = $r['nilai_huruf'] === null ? null : \App\Libraries\Nilai::bobot($r['nilai_huruf']); ?>
                            <tr>
                                <td class="pl-3"><?= esc($r['kode']) ?></td>
                                <td><?= esc($r['mk_nama']) ?></td>
                                <td><?= $r['sks'] ?></td>
                                <td><?= $r['nilai_angka'] === null ? '-' : esc($r['nilai_angka']) ?></td>
                                <td><?= badge_nilai($r['nilai_huruf']) ?></td>
                                <td><?= $bobot === null ? '-' : number_format($bobot, 1) ?></td>
                                <td class="pr-3"><?= $bobot === null ? '-' : number_format($bobot * $r['sks'], 1) ?></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endforeach ?>
<?= $this->endSection() ?>
