<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>
<?php
$edit   = $ticket !== null;
$action = $edit ? site_url('admin/tickets/' . $ticket['id']) : site_url('admin/tickets');
$v      = static fn (string $k, $default = '') => old($k) !== null && old($k) !== '' ? old($k) : ($ticket[$k] ?? $default);
$dt     = static fn (?string $x) => $x ? date('Y-m-d\TH:i', strtotime(str_replace('T', ' ', $x))) : '';
?>
<div class="page-head"><div><h1><?= $edit ? 'Ubah Kategori Tiket' : 'Tambah Kategori Tiket' ?></h1><div class="text-muted small">Acara: <b><?= esc($event['event_name']) ?></b> · <?= tgl($event['event_date']) ?></div></div>
    <a class="btn btn-outline-secondary" href="<?= site_url('admin/events/' . $event['id']) ?>"><i class="bi bi-arrow-left me-1"></i> Kembali</a></div>

<form action="<?= $action ?>" method="post" novalidate style="max-width:820px">
    <?= csrf_field() ?>
    <input type="hidden" name="event_id" value="<?= (int) $event['id'] ?>">
    <div class="card mb-4"><div class="card-header">Informasi Tiket</div><div class="card-body"><div class="row g-3">
        <div class="col-md-6"><label class="form-label" for="ticket_name">Nama tiket <span class="text-danger">*</span></label><input class="form-control" id="ticket_name" name="ticket_name" value="<?= esc($v('ticket_name')) ?>" placeholder="Early Bird / Regular / VIP" maxlength="100" required></div>
        <div class="col-md-6"><label class="form-label" for="price">Harga (Rp) <span class="text-danger">*</span></label><input class="form-control" id="price" type="number" name="price" value="<?= esc($v('price', 0)) ?>" min="0" step="1000" required><div class="form-text">Isi 0 untuk tiket gratis.</div></div>
        <div class="col-md-4"><label class="form-label" for="quota">Kuota <span class="text-danger">*</span></label><input class="form-control" id="quota" type="number" name="quota" value="<?= esc($v('quota', 100)) ?>" min="1" required>
            <?php if ($edit) : ?><div class="form-text">Terpakai: <?= (int) $ticket['reserved_qty'] + (int) $ticket['sold_qty'] ?> (reservasi <?= (int) $ticket['reserved_qty'] ?> + terjual <?= (int) $ticket['sold_qty'] ?>).</div><?php endif ?></div>
        <div class="col-md-4"><label class="form-label" for="max_per_order">Maks. per pemesanan <span class="text-danger">*</span></label><input class="form-control" id="max_per_order" type="number" name="max_per_order" value="<?= esc($v('max_per_order', 5)) ?>" min="1" max="50" required></div>
        <div class="col-md-4"><label class="form-label" for="status">Status</label><select class="form-select" id="status" name="status"><?php foreach (['active' => 'Aktif', 'inactive' => 'Nonaktif'] as $k => $l) : ?><option value="<?= $k ?>" <?= $v('status', 'active') === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach ?></select></div>
    </div></div></div>

    <div class="card mb-4"><div class="card-header">Periode Penjualan</div><div class="card-body"><div class="row g-3">
        <div class="col-md-6"><label class="form-label" for="sale_start">Mulai dijual</label><input class="form-control" id="sale_start" type="datetime-local" name="sale_start" value="<?= esc($dt($v('sale_start', ''))) ?>"><div class="form-text">Kosongkan jika langsung dijual.</div></div>
        <div class="col-md-6"><label class="form-label" for="sale_end">Berakhir</label><input class="form-control" id="sale_end" type="datetime-local" name="sale_end" value="<?= esc($dt($v('sale_end', ''))) ?>"><div class="form-text">Kosongkan jika dijual sampai kuota habis.</div></div>
    </div></div></div>

    <button class="btn btn-primary btn-lg" type="submit" data-once><i class="bi bi-check2 me-1"></i> <?= $edit ? 'Simpan Perubahan' : 'Simpan Kategori' ?></button>
</form>
<?= $this->endSection() ?>
