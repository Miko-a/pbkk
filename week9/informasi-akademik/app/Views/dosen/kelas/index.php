<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php if ($perPeriode === []): ?>
    <div class="card shadow"><div class="card-body text-muted">Kamu belum mengampu kelas apa pun.</div></div>
<?php endif ?>

<?php foreach ($perPeriode as $periode => $daftar): ?>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <?= esc($periode) ?>
                <?php if ($periode === periode_aktif()): ?><span class="badge badge-success ml-1">Aktif</span><?php endif ?>
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Mata Kuliah</th><th>Kelas</th><th>Jadwal</th><th>Ruang</th><th>Peserta</th><th></th></tr></thead>
                    <tbody>
                        <?php foreach ($daftar as $k): ?>
                            <tr>
                                <td><?= esc($k['kode']) ?> &middot; <?= esc($k['mk_nama']) ?></td>
                                <td><?= esc($k['nama_kelas']) ?></td>
                                <td class="text-nowrap"><?= esc($k['hari']) ?>, <?= jam($k['jam_mulai']) ?>-<?= jam($k['jam_selesai']) ?></td>
                                <td><?= esc($k['ruang']) ?></td>
                                <td><?= $k['terisi'] ?></td>
                                <td class="text-right">
                                    <a href="<?= site_url('dosen/kelas/' . $k['id']) ?>" class="btn btn-sm btn-primary">
                                        <i class="fas fa-pen"></i> Input Nilai
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endforeach ?>
<?= $this->endSection() ?>
