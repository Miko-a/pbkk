<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$action = $kelas === null ? 'admin/kelas' : "admin/kelas/{$kelas['id']}";

// Nilai awal form. Jam dari database ("08:00:00") dipotong jadi "08:00" untuk input type=time.
$row = $nilaiAwal;
if (isset($row['jam_mulai'])) {
    $row['jam_mulai']   = jam($row['jam_mulai']);
    $row['jam_selesai'] = jam($row['jam_selesai']);
}
?>
<div class="card shadow mb-4" style="max-width: 860px">
    <div class="card-body">
        <form action="<?= site_url($action) ?>" method="post">
            <?= csrf_field() ?>
            <div class="form-row">
                <div class="form-group col-md-8">
                    <label for="mata_kuliah_id">Mata kuliah <span class="text-danger">*</span></label>
                    <select id="mata_kuliah_id" name="mata_kuliah_id" class="form-control<?= invalid_class('mata_kuliah_id') ?>" required>
                        <option value="">- Pilih mata kuliah -</option>
                        <?php foreach ($mkOptions as $id => $label): ?>
                            <option value="<?= $id ?>"<?= is_selected('mata_kuliah_id', $id, $row) ?>><?= esc($label) ?></option>
                        <?php endforeach ?>
                    </select>
                    <?= field_error('mata_kuliah_id') ?>
                </div>
                <div class="form-group col-md-4">
                    <label for="nama_kelas">Nama kelas <span class="text-danger">*</span></label>
                    <input type="text" id="nama_kelas" name="nama_kelas" class="form-control text-uppercase<?= invalid_class('nama_kelas') ?>"
                           required maxlength="5" placeholder="A" value="<?= form_value('nama_kelas', $row) ?>">
                    <?= field_error('nama_kelas') ?>
                </div>
            </div>

            <div class="form-group">
                <label for="dosen_id">Dosen pengampu <span class="text-danger">*</span></label>
                <select id="dosen_id" name="dosen_id" class="form-control<?= invalid_class('dosen_id') ?>" required>
                    <option value="">- Pilih dosen -</option>
                    <?php foreach ($dosenOptions as $id => $label): ?>
                        <option value="<?= $id ?>"<?= is_selected('dosen_id', $id, $row) ?>><?= esc($label) ?></option>
                    <?php endforeach ?>
                </select>
                <?= field_error('dosen_id') ?>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="tahun_ajaran">Tahun ajaran <span class="text-danger">*</span></label>
                    <input type="text" id="tahun_ajaran" name="tahun_ajaran" class="form-control<?= invalid_class('tahun_ajaran') ?>"
                           required placeholder="2026/2027" pattern="\d{4}/\d{4}" value="<?= form_value('tahun_ajaran', $row) ?>">
                    <?= field_error('tahun_ajaran') ?>
                </div>
                <div class="form-group col-md-6">
                    <label for="semester">Semester <span class="text-danger">*</span></label>
                    <select id="semester" name="semester" class="form-control<?= invalid_class('semester') ?>" required>
                        <?php foreach (['Ganjil', 'Genap'] as $s): ?>
                            <option value="<?= $s ?>"<?= is_selected('semester', $s, $row) ?>><?= $s ?></option>
                        <?php endforeach ?>
                    </select>
                    <?= field_error('semester') ?>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-3">
                    <label for="hari">Hari <span class="text-danger">*</span></label>
                    <select id="hari" name="hari" class="form-control<?= invalid_class('hari') ?>" required>
                        <?php foreach ($hariOptions as $h): ?>
                            <option value="<?= $h ?>"<?= is_selected('hari', $h, $row) ?>><?= $h ?></option>
                        <?php endforeach ?>
                    </select>
                    <?= field_error('hari') ?>
                </div>
                <div class="form-group col-md-3">
                    <label for="jam_mulai">Jam mulai <span class="text-danger">*</span></label>
                    <input type="time" id="jam_mulai" name="jam_mulai" class="form-control<?= invalid_class('jam_mulai') ?>" required
                           value="<?= form_value('jam_mulai', $row, '08:00') ?>">
                    <?= field_error('jam_mulai') ?>
                </div>
                <div class="form-group col-md-3">
                    <label for="jam_selesai">Jam selesai <span class="text-danger">*</span></label>
                    <input type="time" id="jam_selesai" name="jam_selesai" class="form-control<?= invalid_class('jam_selesai') ?>" required
                           value="<?= form_value('jam_selesai', $row, '10:30') ?>">
                    <?= field_error('jam_selesai') ?>
                </div>
                <div class="form-group col-md-3">
                    <label for="ruang">Ruang <span class="text-danger">*</span></label>
                    <input type="text" id="ruang" name="ruang" class="form-control text-uppercase<?= invalid_class('ruang') ?>" required
                           maxlength="20" value="<?= form_value('ruang', $row) ?>">
                    <?= field_error('ruang') ?>
                </div>
            </div>

            <div class="form-group" style="max-width: 200px">
                <label for="kuota">Kuota mahasiswa <span class="text-danger">*</span></label>
                <input type="number" id="kuota" name="kuota" class="form-control<?= invalid_class('kuota') ?>" required min="1" max="200"
                       value="<?= form_value('kuota', $row) ?>">
                <?= field_error('kuota') ?>
            </div>

            <p class="small text-muted"><i class="fas fa-info-circle"></i> Sistem menolak jadwal yang bentrok dengan kelas lain milik dosen yang sama atau di ruang yang sama.</p>

            <a href="<?= site_url('admin/kelas') ?>" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
