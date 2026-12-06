<?= $this->extend(layout_for_role()) ?>
<?= $this->section('content') ?>
<div class="<?= is_staff() ? '' : 'container py-4' ?>" style="max-width:1000px">
    <div class="page-head"><h1>Profil Saya</h1><span class="badge text-bg-primary"><?= esc(role_label(current_role())) ?></span></div>
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card mb-4"><div class="card-header">Data Akun</div><div class="card-body">
                <form action="<?= site_url('profile') ?>" method="post" novalidate><?= csrf_field() ?>
                    <div class="mb-3"><label class="form-label" for="email">Email</label><input class="form-control" id="email" value="<?= esc($user['email']) ?>" disabled><div class="form-text">Email tidak dapat diubah.</div></div>
                    <div class="mb-3"><label class="form-label" for="name">Nama</label><input class="form-control" id="name" name="name" value="<?= esc(old('name') ?: $user['name']) ?>" required></div>
                    <div class="mb-3"><label class="form-label" for="phone">No. HP</label><input class="form-control" id="phone" name="phone" value="<?= esc(old('phone') ?: ($user['phone'] ?? '')) ?>" inputmode="tel"></div>
                    <button class="btn btn-primary" type="submit" data-once>Simpan Perubahan</button>
                </form>
            </div></div>
            <div class="card"><div class="card-header">Ubah Password</div><div class="card-body">
                <form action="<?= site_url('profile/password') ?>" method="post" novalidate><?= csrf_field() ?>
                    <div class="mb-3"><label class="form-label" for="cp">Password saat ini</label><input class="form-control" id="cp" type="password" name="current_password" autocomplete="current-password" required></div>
                    <div class="mb-3"><label class="form-label" for="np">Password baru</label><input class="form-control" id="np" type="password" name="password" autocomplete="new-password" required><div class="form-text">Minimal 8 karakter, mengandung huruf dan angka.</div></div>
                    <div class="mb-3"><label class="form-label" for="npc">Konfirmasi password baru</label><input class="form-control" id="npc" type="password" name="password_confirm" autocomplete="new-password" required></div>
                    <button class="btn btn-outline-primary" type="submit" data-once>Ubah Password</button>
                </form>
            </div></div>
        </div>
        <div class="col-lg-6"><div class="card h-100"><div class="card-header">Riwayat Aktivitas</div>
            <?php if (! $activities) : ?><div class="empty py-4">Belum ada aktivitas.</div><?php else : ?>
            <ul class="list-group list-group-flush">
                <?php foreach ($activities as $a) : ?><li class="list-group-item"><div class="d-flex justify-content-between gap-2"><span class="fw-semibold small"><?= esc($a['activity']) ?></span><span class="text-muted small text-nowrap"><?= waktu($a['created_at']) ?></span></div>
                    <?php if ($a['description']) : ?><div class="small text-muted"><?= esc($a['description']) ?></div><?php endif ?></li><?php endforeach ?>
            </ul><?php endif ?>
        </div></div>
    </div>
</div>
<?= $this->endSection() ?>
