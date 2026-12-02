<div class="card shadow mb-4 border-left-primary">
    <div class="card-body py-3">
        <div class="row">
            <div class="col-md-6">
                <div class="h5 mb-1 text-gray-900"><?= esc($kelas['mk_nama']) ?> &middot; Kelas <?= esc($kelas['nama_kelas']) ?></div>
                <div class="small text-muted"><?= esc($kelas['kode']) ?> &middot; <?= $kelas['sks'] ?> SKS &middot; <?= esc($kelas['semester'] . ' ' . $kelas['tahun_ajaran']) ?></div>
            </div>
            <div class="col-md-6 small text-md-right mt-2 mt-md-0">
                <div><i class="fas fa-chalkboard-teacher fa-fw text-gray-400"></i> <?= esc($kelas['dosen_nama']) ?></div>
                <div><i class="fas fa-clock fa-fw text-gray-400"></i> <?= esc($kelas['hari']) ?>, <?= jam($kelas['jam_mulai']) ?>-<?= jam($kelas['jam_selesai']) ?> &middot; <?= esc($kelas['ruang']) ?></div>
            </div>
        </div>
    </div>
</div>
