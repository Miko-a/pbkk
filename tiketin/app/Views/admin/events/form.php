<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>
<?php
$edit   = $event !== null;
$action = $edit ? site_url('admin/events/' . $event['id']) : site_url('admin/events');
$v = static fn (string $k, $default = '') => old($k) !== null && old($k) !== '' ? old($k) : ($event[$k] ?? $default);
?>
<div class="page-head"><h1><?= $edit ? 'Ubah Acara' : 'Tambah Acara' ?></h1><a class="btn btn-outline-secondary" href="<?= site_url('admin/events') ?>"><i class="bi bi-arrow-left me-1"></i> Kembali</a></div>

<form action="<?= $action ?>" method="post" enctype="multipart/form-data" novalidate>
    <?= csrf_field() ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card mb-4"><div class="card-header">Informasi Acara</div><div class="card-body"><div class="row g-3">
                <div class="col-12"><label class="form-label" for="event_name">Nama acara <span class="text-danger">*</span></label><input class="form-control" id="event_name" name="event_name" value="<?= esc($v('event_name')) ?>" maxlength="200" required></div>
                <div class="col-md-6"><label class="form-label" for="category_id">Kategori <span class="text-danger">*</span></label>
                    <select class="form-select" id="category_id" name="category_id" required><option value="">Pilih kategori…</option>
                        <?php foreach ($categories as $c) : ?><option value="<?= (int) $c['id'] ?>" <?= (int) $v('category_id') === (int) $c['id'] ? 'selected' : '' ?>><?= esc($c['category_name']) ?></option><?php endforeach ?></select></div>
                <div class="col-md-6"><label class="form-label" for="status">Status publikasi <span class="text-danger">*</span></label>
                    <select class="form-select" id="status" name="status"><?php foreach (['draft' => 'Draft (belum tampil)', 'published' => 'Terbit (tampil di publik)', 'archived' => 'Diarsipkan'] as $k => $l) : ?><option value="<?= $k ?>" <?= $v('status', 'draft') === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach ?></select></div>
                <div class="col-md-4"><label class="form-label" for="event_date">Tanggal <span class="text-danger">*</span></label><input class="form-control" id="event_date" type="date" name="event_date" value="<?= esc($v('event_date')) ?>" required></div>
                <div class="col-md-4"><label class="form-label" for="start_time">Jam mulai <span class="text-danger">*</span></label><input class="form-control" id="start_time" type="time" name="start_time" value="<?= esc(substr((string) $v('start_time'), 0, 5)) ?>" required></div>
                <div class="col-md-4"><label class="form-label" for="end_time">Jam selesai</label><input class="form-control" id="end_time" type="time" name="end_time" value="<?= esc(substr((string) $v('end_time'), 0, 5)) ?>"></div>
                <div class="col-md-5"><label class="form-label" for="venue">Lokasi / venue <span class="text-danger">*</span></label><input class="form-control" id="venue" name="venue" value="<?= esc($v('venue')) ?>" maxlength="200" required></div>
                <div class="col-md-7"><label class="form-label" for="address">Alamat lengkap</label><input class="form-control" id="address" name="address" value="<?= esc($v('address')) ?>" maxlength="255"></div>
                <div class="col-12"><label class="form-label" for="description">Deskripsi</label><textarea class="form-control" id="description" name="description" rows="6" maxlength="5000"><?= esc($v('description')) ?></textarea></div>
            </div></div></div>
        </div>
        <div class="col-lg-4">
            <div class="card mb-4"><div class="card-header">Poster</div><div class="card-body">
                <img id="posterPreview" class="detail-poster mb-3" src="<?= poster_url($event['poster'] ?? null, $event['event_name'] ?? null) ?>" alt="Pratinjau poster">
                <label class="form-label" for="posterInput">Unggah poster</label>
                <input class="form-control" id="posterInput" type="file" name="poster" accept="image/jpeg,image/png,image/webp">
                <div class="form-text">JPG / PNG / WEBP, maksimal 2 MB. Rasio 16:9 disarankan. <?= $edit ? 'Kosongkan jika tidak ingin mengganti.' : '' ?></div>
            </div></div>
            <?php if (! empty($organizers)) : ?>
            <div class="card mb-4"><div class="card-header">Penyelenggara</div><div class="card-body">
                <label class="form-label" for="organizer_id">Organizer</label>
                <select class="form-select" id="organizer_id" name="organizer_id">
                    <?php $sel = (int) ($v('organizer_id') ?: ($event['organizer_id'] ?? session('user_id'))); foreach ($organizers as $o) : ?><option value="<?= (int) $o['id'] ?>" <?= $sel === (int) $o['id'] ? 'selected' : '' ?>><?= esc($o['name']) ?></option><?php endforeach ?></select>
            </div></div>
            <?php endif ?>
            <button class="btn btn-primary btn-lg w-100" type="submit" data-once><i class="bi bi-check2 me-1"></i> <?= $edit ? 'Simpan Perubahan' : 'Simpan & Lanjut ke Tiket' ?></button>
        </div>
    </div>
</form>
<?= $this->endSection() ?>
