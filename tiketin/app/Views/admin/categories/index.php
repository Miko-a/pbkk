<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>
<?php $edit = $editing !== null; ?>
<div class="page-head"><h1>Kategori Acara</h1></div>
<div class="row g-4">
    <div class="col-lg-4"><div class="card"><div class="card-header"><?= $edit ? 'Ubah Kategori' : 'Tambah Kategori' ?></div><div class="card-body">
        <form action="<?= $edit ? site_url('admin/categories/' . $editing['id']) : site_url('admin/categories') ?>" method="post" novalidate><?= csrf_field() ?>
            <div class="mb-3"><label class="form-label" for="category_name">Nama kategori <span class="text-danger">*</span></label><input class="form-control" id="category_name" name="category_name" value="<?= esc(old('category_name') ?: ($editing['category_name'] ?? '')) ?>" maxlength="100" required></div>
            <div class="mb-3"><label class="form-label" for="description">Deskripsi</label><textarea class="form-control" id="description" name="description" rows="3" maxlength="500"><?= esc(old('description') ?: ($editing['description'] ?? '')) ?></textarea></div>
            <div class="d-flex gap-2"><button class="btn btn-primary" type="submit" data-once><?= $edit ? 'Simpan' : 'Tambah' ?></button><?php if ($edit) : ?><a class="btn btn-outline-secondary" href="<?= site_url('admin/categories') ?>">Batal</a><?php endif ?></div>
        </form>
    </div></div></div>
    <div class="col-lg-8"><div class="card">
        <?php if (! $categories) : ?><div class="empty"><i class="bi bi-tags"></i>Belum ada kategori. Tambahkan minimal satu agar acara bisa dibuat.</div><?php else : ?>
        <div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Kategori</th><th>Deskripsi</th><th class="text-center">Acara</th><th class="text-end">Aksi</th></tr></thead><tbody>
            <?php foreach ($categories as $c) : ?><tr><td class="fw-semibold"><?= esc($c['category_name']) ?></td><td class="small text-muted"><?= esc($c['description'] ?? '') ?></td><td class="text-center"><?= (int) $c['total_events'] ?></td>
                <td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="<?= site_url('admin/categories?edit=' . $c['id']) ?>"><i class="bi bi-pencil"></i></a>
                    <form class="d-inline" action="<?= site_url('admin/categories/' . $c['id'] . '/delete') ?>" method="post" data-confirm="Hapus kategori ini?"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-trash"></i></button></form></td></tr><?php endforeach ?>
        </tbody></table></div><?php endif ?>
    </div></div>
</div>
<?= $this->endSection() ?>
