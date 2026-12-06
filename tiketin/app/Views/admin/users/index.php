<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>
<div class="page-head"><h1>Data Pengguna</h1><a class="btn btn-accent" href="<?= site_url('admin/users/new') ?>"><i class="bi bi-person-plus me-1"></i> Tambah Pengguna</a></div>

<form class="card card-body mb-3" method="get"><div class="row g-2 align-items-end">
    <div class="col-md-5"><label class="form-label" for="q">Cari</label><input class="form-control" id="q" name="q" value="<?= esc((string) service('request')->getGet('q')) ?>" placeholder="Nama atau email"></div>
    <div class="col-md-3"><label class="form-label" for="role">Role</label><select class="form-select" id="role" name="role"><option value="">Semua</option>
        <?php foreach ($roles as $r) : ?><option value="<?= esc($r['role_name']) ?>" <?= service('request')->getGet('role') === $r['role_name'] ? 'selected' : '' ?>><?= esc(role_label($r['role_name'])) ?></option><?php endforeach ?></select></div>
    <div class="col-md-2"><label class="form-label" for="status">Status</label><select class="form-select" id="status" name="status"><option value="">Semua</option>
        <?php foreach (['active' => 'Aktif', 'inactive' => 'Nonaktif'] as $k => $l) : ?><option value="<?= $k ?>" <?= service('request')->getGet('status') === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach ?></select></div>
    <div class="col-md-2 d-flex gap-2"><button class="btn btn-primary flex-grow-1" type="submit">Filter</button><a class="btn btn-outline-secondary" href="<?= site_url('admin/users') ?>" aria-label="Reset"><i class="bi bi-x-lg"></i></a></div>
</div></form>

<div class="card">
<?php if (! $users) : ?><div class="empty"><i class="bi bi-people"></i>Tidak ada pengguna.</div><?php else : ?>
<div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th>Terdaftar</th><th class="text-end">Aksi</th></tr></thead><tbody>
    <?php foreach ($users as $u) : $me = (int) $u['id'] === (int) session('user_id'); ?><tr>
        <td><div class="d-flex align-items-center gap-2"><span class="avatar"><?= esc(mb_strtoupper(mb_substr($u['name'], 0, 1))) ?></span><div><div class="fw-semibold"><?= esc($u['name']) ?><?= $me ? ' <span class="badge text-bg-light">Anda</span>' : '' ?></div><div class="small text-muted"><?= esc($u['phone'] ?? '') ?></div></div></div></td>
        <td class="small"><?= esc($u['email']) ?></td>
        <td><span class="badge text-bg-primary"><?= esc(role_label($u['role_name'])) ?></span></td>
        <td><?= status_badge($u['status']) ?></td>
        <td class="small text-muted"><?= tgl($u['created_at'], true) ?></td>
        <td class="text-end text-nowrap">
            <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('admin/users/' . $u['id'] . '/edit') ?>" title="Ubah"><i class="bi bi-pencil"></i></a>
            <?php if (! $me) : ?>
            <form class="d-inline" action="<?= site_url('admin/users/' . $u['id'] . '/toggle') ?>" method="post" data-confirm="<?= $u['status'] === 'active' ? 'Nonaktifkan akun ini?' : 'Aktifkan akun ini?' ?>"><?= csrf_field() ?>
                <button class="btn btn-sm btn-outline-<?= $u['status'] === 'active' ? 'warning' : 'success' ?>" type="submit" title="<?= $u['status'] === 'active' ? 'Nonaktifkan' : 'Aktifkan' ?>"><i class="bi bi-<?= $u['status'] === 'active' ? 'person-slash' : 'person-check' ?>"></i></button></form>
            <form class="d-inline" action="<?= site_url('admin/users/' . $u['id'] . '/delete') ?>" method="post" data-confirm="Hapus pengguna ini?"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" type="submit" title="Hapus"><i class="bi bi-trash"></i></button></form>
            <?php endif ?>
        </td></tr><?php endforeach ?></tbody></table></div>
<?php endif ?>
</div>
<div class="mt-3"><?= $pager->links('users', 'bootstrap') ?></div>
<?= $this->endSection() ?>
