<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h3 mb-0">Riwayat Pemesanan</h1>
        <form method="get" class="d-flex gap-2"><label class="visually-hidden" for="status">Status</label>
            <select class="form-select" id="status" name="status" onchange="this.form.submit()">
                <option value="">Semua status</option>
                <?php foreach (['pending' => 'Menunggu bayar', 'paid' => 'Lunas', 'expired' => 'Kedaluwarsa', 'cancelled' => 'Dibatalkan', 'refunded' => 'Dana dikembalikan'] as $k => $v) : ?><option value="<?= $k ?>" <?= service('request')->getGet('status') === $k ? 'selected' : '' ?>><?= $v ?></option><?php endforeach ?>
            </select></form>
    </div>
    <div class="card">
        <?php if (! $bookings) : ?>
            <div class="empty"><i class="bi bi-receipt"></i>Belum ada pesanan.<div class="mt-2"><a class="btn btn-sm btn-primary" href="<?= site_url('events') ?>">Cari acara</a></div></div>
        <?php else : ?>
        <div class="table-responsive"><table class="table table-hover align-middle mb-0">
            <thead><tr><th>Kode</th><th>Acara</th><th>Tanggal pesan</th><th class="text-end">Total</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($bookings as $b) : ?>
                <tr>
                    <td class="fw-semibold"><?= esc($b['booking_code']) ?></td>
                    <td><?= esc($b['event_name']) ?><div class="small text-muted"><?= tgl($b['event_date']) ?></div></td>
                    <td class="small"><?= waktu($b['booking_date']) ?></td>
                    <td class="text-end"><?= rupiah($b['total_amount']) ?></td>
                    <td><?= status_badge($b['status']) ?></td>
                    <td class="text-end"><a class="btn btn-sm <?= $b['status'] === 'pending' ? 'btn-accent' : 'btn-outline-primary' ?>" href="<?= site_url('customer/bookings/' . $b['booking_code']) ?>"><?= $b['status'] === 'pending' ? 'Bayar' : 'Detail' ?></a></td>
                </tr>
            <?php endforeach ?>
            </tbody></table></div>
        <?php endif ?>
    </div>
    <div class="mt-3"><?= $pager->links('bookings', 'bootstrap') ?></div>
</div>
<?= $this->endSection() ?>
