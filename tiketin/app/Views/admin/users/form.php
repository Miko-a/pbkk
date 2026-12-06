<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>
<?php
$edit   = $user !== null;
$action = $edit ? site_url('admin/users/' . $user['id']) : site_url('admin/users');
$v      = static fn (string $k, $default = '') => old($k) !== null && old($k) !== '' ? old($k) : ($user[$k] ?? $default);
?>
<div class="page-head"><h1><?= $edit ? 'Ubah Pengguna' : 'Tambah Pengguna' ?></h1><a class="btn btn-outline-secondary" href="<?= site_url('admin/users') ?>"><i class="bi bi-arrow-left me-1"></i> Kembali</a></div>
<form action="<?= $action ?>" method="post" novalidate style="max-width:760px"><?= csrf_field() ?>
    <div class="card mb-4"><div class="card-body"><div class="row g-3">
        <div class="col-md-6"><label class="form-label" for="name">Nama <span class="text-danger">*</span></label><input class="form-control" id="name" name="name" value="<?= esc($v('name')) ?>" required></div>
        <div class="col-md-6"><label class="form-label" for="email">Email <span class="text-danger">*</span></label><input class="form-control" id="email" type="email" name="email" value="<?= esc($v('email')) ?>" required></div>
        <div class="col-md-6"><label class="form-label" for="phone">No. HP</label><input class="form-control" id="phone" name="phone" value="<?= esc($v('phone')) ?>" inputmode="tel"></div>
        <div class="col-md-3"><label class="form-label" for="role_id">Role <span class="text-danger">*</span></label>
            <select class="form-select" id="role_id" name="role_id" required><?php foreach ($roles as $r) : ?><option value="<?= (int) $r['id'] ?>" <?= (int) $v('role_id') === (int) $r['id'] ? 'selected' : '' ?>><?= esc(role_label($r['role_name'])) ?></option><?php endforeach ?></select></div>
        <div class="col-md-3"><label class="form-label" for="status">Status</label>
            <select class="form-select" id="status" name="status"><?php foreach (['active' => 'Aktif', 'inactive' => 'Nonaktif'] as $k => $l) : ?><option value="<?= $k ?>" <?= $v('status', 'active') === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach ?></select></div>
        <div class="col-12"><label class="form-label" for="password">Password <?= $edit ? '<span class="text-muted fw-normal">(kosongkan jika tidak diubah)</span>' : '<span class="text-danger">*</span>' ?></label>
            <input class="form-control" id="password" type="password" name="password" autocomplete="new-password" <?= $edit ? '' : 'required' ?>><div class="form-text">Minimal 8 karakter, mengandung huruf dan angka.</div></div>
    </div></div></div>
    <button class="btn btn-primary btn-lg" type="submit" data-once><i class="bi bi-check2 me-1"></i> Simpan</button>
</form>
<?= $this->endSection() ?>
