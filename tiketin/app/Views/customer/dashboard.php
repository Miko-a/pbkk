<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div><h1 class="h3 mb-0">Halo, <?= esc(session('name')) ?> 👋</h1><p class="text-muted mb-0">Ringkasan tiket dan pesananmu.</p></div>
        <a class="btn btn-accent" href="<?= site_url('events') ?>"><i class="bi bi-search me-1"></i> Cari Acara</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-4"><div class="card stat"><span class="icon i-blue"><i class="bi bi-qr-code"></i></span><div><div class="label">Tiket aktif</div><div class="value"><?= (int) $tickets ?></div></div></div></div>
        <div class="col-sm-4"><div class="card stat"><span class="icon i-navy"><i class="bi bi-receipt"></i></span><div><div class="label">Total pesanan</div><div class="value"><?= (int) $counts['bookings'] ?></div></div></div></div>
        <div class="col-sm-4"><div class="card stat"><span class="icon i-amber"><i class="bi bi-hourglass-split"></i></span><div><div class="label">Menunggu pembayaran</div><div class="value"><?= count($pending) ?></div></div></div></div>
    </div>

    <?php foreach ($pending as $p) : ?>
        <div class="alert alert-warning d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div><i class="bi bi-exclamation-triangle me-1"></i> Selesaikan pembayaran <strong><?= esc($p['event_name']) ?></strong> (<?= rupiah($p['total_amount']) ?>) — sisa waktu <span class="countdown" data-countdown="<?= date('c', strtotime($p['expired_at'])) ?>"></span></div>
            <a class="btn btn-sm btn-primary" href="<?= site_url('customer/bookings/' . $p['booking_code']) ?>">Bayar sekarang</a>
        </div>
    <?php endforeach ?>

    <div class="row g-4">
        <div class="col-lg-7">
            <h2 class="h5">Acara Mendatang</h2>
            <?php if (! $upcoming) : ?>
                <div class="card"><div class="empty"><i class="bi bi-ticket-perforated"></i>Belum ada tiket untuk acara mendatang.<div class="mt-2"><a href="<?= site_url('events') ?>" class="btn btn-sm btn-primary">Jelajahi acara</a></div></div></div>
            <?php else : ?>
                <div class="d-grid gap-3">
                <?php foreach ($upcoming as $t) : ?>
                    <div class="card"><div class="card-body d-flex gap-3 align-items-center">
                        <img class="poster-thumb" style="width:84px;height:60px" src="<?= poster_url($t['poster'], $t['event_name']) ?>" alt="">
                        <div class="flex-grow-1 min-w-0"><div class="fw-semibold text-truncate"><?= esc($t['event_name']) ?></div>
                            <div class="small text-muted"><i class="bi bi-calendar-event me-1"></i><?= tgl($t['event_date']) ?> · <?= jam($t['start_time']) ?> · <?= esc($t['ticket_name']) ?></div></div>
                        <a class="btn btn-sm btn-outline-primary" href="<?= site_url('customer/tickets') ?>">Lihat</a>
                    </div></div>
                <?php endforeach ?>
                </div>
            <?php endif ?>
        </div>
        <div class="col-lg-5">
            <h2 class="h5">Pesanan Terakhir</h2>
            <div class="card">
                <?php if (! $recent) : ?><div class="empty py-4">Belum ada pesanan.</div><?php else : ?>
                <ul class="list-group list-group-flush">
                    <?php foreach ($recent as $b) : ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center gap-2">
                            <div class="min-w-0"><a class="fw-semibold text-decoration-none" href="<?= site_url('customer/bookings/' . $b['booking_code']) ?>"><?= esc($b['booking_code']) ?></a>
                                <div class="small text-muted text-truncate"><?= esc($b['event_name']) ?></div></div>
                            <div class="text-end"><?= status_badge($b['status']) ?><div class="small text-muted"><?= rupiah($b['total_amount']) ?></div></div>
                        </li>
                    <?php endforeach ?>
                </ul>
                <div class="card-body pt-2"><a class="small fw-medium text-decoration-none" href="<?= site_url('customer/bookings') ?>">Lihat semua pesanan →</a></div>
                <?php endif ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
