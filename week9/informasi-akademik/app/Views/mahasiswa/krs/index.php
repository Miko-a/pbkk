<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php if (! $akademik->krsDibuka): ?>
    <div class="alert alert-warning"><i class="fas fa-lock"></i> Masa pengisian KRS sudah ditutup. KRS hanya bisa dilihat.</div>
<?php endif ?>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-clipboard-check"></i> KRS Saya &middot; <?= esc(periode_aktif()) ?></h6>
        <span class="badge badge-<?= $totalSks > 0 ? 'primary' : 'secondary' ?> p-2"><?= $totalSks ?> / <?= $akademik->maxSks ?> SKS</span>
    </div>
    <div class="card-body">
        <?php if ($diambil === []): ?>
            <p class="text-muted mb-0">Belum ada mata kuliah yang diambil. Pilih kelas dari daftar di bawah.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead class="thead-light"><tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Kelas</th><th>Jadwal</th><th>Dosen</th><th></th></tr></thead>
                    <tbody>
                        <?php foreach ($diambil as $d): ?>
                            <tr>
                                <td><?= esc($d['kode']) ?></td>
                                <td><?= esc($d['mk_nama']) ?></td>
                                <td><?= $d['sks'] ?></td>
                                <td><?= esc($d['nama_kelas']) ?></td>
                                <td class="text-nowrap"><?= esc($d['hari']) ?>, <?= jam($d['jam_mulai']) ?>-<?= jam($d['jam_selesai']) ?> &middot; <?= esc($d['ruang']) ?></td>
                                <td class="small"><?= esc($d['dosen_nama']) ?></td>
                                <td class="text-nowrap">
                                    <?php if ($akademik->krsDibuka && $d['nilai_huruf'] === null): ?>
                                        <?= delete_button("mahasiswa/krs/{$d['id']}/batal", "Batalkan {$d['mk_nama']}?", 'Batal') ?>
                                    <?php elseif ($d['nilai_huruf'] !== null): ?>
                                        <?= badge_nilai($d['nilai_huruf']) ?>
                                    <?php endif ?>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        <?php endif ?>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-list"></i> Kelas yang Dibuka</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Smt</th><th>Mata Kuliah</th><th>SKS</th><th>Kelas</th><th>Jadwal</th><th>Dosen</th><th>Kuota</th><th></th></tr></thead>
                <tbody>
                    <?php if ($tersedia === []): ?>
                        <tr><td colspan="8" class="text-center text-muted">Tidak ada kelas lain yang dibuka.</td></tr>
                    <?php endif ?>
                    <?php foreach ($tersedia as $k): ?>
                        <tr class="<?= $k['alasan'] !== null ? 'text-muted' : '' ?>">
                            <td><?= esc($k['mk_semester']) ?></td>
                            <td><?= esc($k['kode']) ?> &middot; <?= esc($k['mk_nama']) ?></td>
                            <td><?= $k['sks'] ?></td>
                            <td><?= esc($k['nama_kelas']) ?></td>
                            <td class="text-nowrap"><?= esc($k['hari']) ?>, <?= jam($k['jam_mulai']) ?>-<?= jam($k['jam_selesai']) ?></td>
                            <td class="small"><?= esc($k['dosen_nama']) ?></td>
                            <td class="text-nowrap"><?= $k['terisi'] ?>/<?= $k['kuota'] ?></td>
                            <td class="text-nowrap">
                                <?php if ($k['alasan'] === null && $akademik->krsDibuka): ?>
                                    <form action="<?= site_url('mahasiswa/krs') ?>" method="post" class="d-inline">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="kelas_id" value="<?= $k['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-success"><i class="fas fa-plus"></i> Ambil</button>
                                    </form>
                                <?php elseif ($k['alasan'] !== null): ?>
                                    <span class="small text-danger"><i class="fas fa-ban"></i> <?= esc(ucfirst($k['alasan'])) ?></span>
                                <?php endif ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
