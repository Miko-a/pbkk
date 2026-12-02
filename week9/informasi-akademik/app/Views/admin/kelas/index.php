<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
// Pastikan periode aktif & periode yang sedang dipilih selalu ada di dropdown.
$pilihan = [];
foreach (array_merge([['tahun_ajaran' => config('Akademik')->tahunAjaran, 'semester' => config('Akademik')->semester]], $periode) as $p) {
    $pilihan[$p['semester'] . '|' . $p['tahun_ajaran']] = $p['semester'] . ' ' . $p['tahun_ajaran'];
}
$pilihan[$semester . '|' . $tahunAjaran] = $semester . ' ' . $tahunAjaran;
?>
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center">
        <form class="form-inline my-1" method="get" action="<?= site_url('admin/kelas') ?>" id="filterPeriode">
            <label class="mr-2 small" for="periode">Periode</label>
            <select id="periode" class="form-control form-control-sm"
                    onchange="var p = this.value.split('|'); this.form.semester.value = p[0]; this.form.tahun_ajaran.value = p[1]; this.form.submit();">
                <?php foreach ($pilihan as $value => $label): ?>
                    <option value="<?= esc($value, 'attr') ?>"<?= $value === $semester . '|' . $tahunAjaran ? ' selected' : '' ?>><?= esc($label) ?></option>
                <?php endforeach ?>
            </select>
            <input type="hidden" name="semester" value="<?= esc($semester, 'attr') ?>">
            <input type="hidden" name="tahun_ajaran" value="<?= esc($tahunAjaran, 'attr') ?>">
        </form>
        <a href="<?= site_url('admin/kelas/new') ?>" class="btn btn-sm btn-primary my-1"><i class="fas fa-plus"></i> Buka Kelas</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-light">
                    <tr><th>Mata Kuliah</th><th>Kelas</th><th>Dosen</th><th>Jadwal</th><th>Ruang</th><th>Peserta</th><th style="width: 220px">Aksi</th></tr>
                </thead>
                <tbody>
                    <?php if ($kelas === []): ?>
                        <tr><td colspan="7" class="text-center text-muted">Belum ada kelas pada periode ini.</td></tr>
                    <?php endif ?>
                    <?php foreach ($kelas as $k): ?>
                        <tr>
                            <td><?= esc($k['kode']) ?> &middot; <?= esc($k['mk_nama']) ?> <small class="text-muted">(<?= $k['sks'] ?> SKS)</small></td>
                            <td><?= esc($k['nama_kelas']) ?></td>
                            <td class="small"><?= esc($k['dosen_nama']) ?></td>
                            <td class="text-nowrap"><?= esc($k['hari']) ?>, <?= jam($k['jam_mulai']) ?>-<?= jam($k['jam_selesai']) ?></td>
                            <td><?= esc($k['ruang']) ?></td>
                            <td class="text-nowrap">
                                <?= $k['terisi'] ?>/<?= $k['kuota'] ?>
                                <?php if ($k['terisi'] >= $k['kuota']): ?><span class="badge badge-danger">Penuh</span><?php endif ?>
                            </td>
                            <td class="text-nowrap">
                                <a href="<?= site_url("admin/kelas/{$k['id']}") ?>" class="btn btn-sm btn-info"><i class="fas fa-users"></i></a>
                                <a href="<?= site_url("admin/kelas/{$k['id']}/edit") ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>
                                <?= delete_button("admin/kelas/{$k['id']}/delete", "Hapus kelas {$k['mk_nama']} {$k['nama_kelas']}?") ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
