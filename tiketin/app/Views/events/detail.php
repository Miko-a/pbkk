<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $loggedIn = (bool) session('isLoggedIn'); $anyOpen = false; foreach ($tickets as $t) { if ($t['sale_state'] === 'open') { $anyOpen = true; } } ?>
<div class="container py-4">
    <nav aria-label="breadcrumb"><ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="<?= site_url('/') ?>">Beranda</a></li>
        <li class="breadcrumb-item"><a href="<?= site_url('events') ?>">Acara</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= esc($event['event_name']) ?></li>
    </ol></nav>

    <?php if ($preview) : ?><div class="alert alert-warning"><i class="bi bi-eye me-1"></i> Pratinjau: acara ini berstatus <strong><?= esc($event['status']) ?></strong> dan belum tampil untuk publik.</div><?php endif ?>

    <div class="row g-4">
        <div class="col-lg-8">
            <img class="detail-poster mb-4" src="<?= poster_url($event['poster'], $event['event_name']) ?>" alt="Poster <?= esc($event['event_name']) ?>">
            <span class="chip mb-2"><i class="bi bi-tag"></i> <?= esc($category['category_name'] ?? '') ?></span>
            <h1 class="h2 mb-3"><?= esc($event['event_name']) ?></h1>

            <div class="card mb-4"><div class="card-body"><div class="row g-3">
                <div class="col-md-6 info-row"><i class="bi bi-calendar-event"></i><div><div class="small text-muted">Tanggal</div><div class="fw-semibold"><?= tgl($event['event_date']) ?></div></div></div>
                <div class="col-md-6 info-row"><i class="bi bi-clock"></i><div><div class="small text-muted">Waktu</div><div class="fw-semibold"><?= jam($event['start_time']) ?><?= $event['end_time'] ? ' – ' . jam($event['end_time']) : '' ?> WIB</div></div></div>
                <div class="col-md-6 info-row"><i class="bi bi-geo-alt"></i><div><div class="small text-muted">Lokasi</div><div class="fw-semibold"><?= esc($event['venue']) ?></div><?php if ($event['address']) : ?><div class="small text-muted"><?= esc($event['address']) ?></div><?php endif ?></div></div>
                <div class="col-md-6 info-row"><i class="bi bi-person-badge"></i><div><div class="small text-muted">Penyelenggara</div><div class="fw-semibold"><?= esc($organizer['name'] ?? '-') ?></div></div></div>
            </div></div></div>

            <h2 class="h5">Tentang Acara</h2>
            <div class="card"><div class="card-body"><div class="prose" style="white-space:pre-line"><?= $event['description'] ? esc($event['description']) : '<span class="text-muted">Belum ada deskripsi.</span>' ?></div></div></div>
        </div>

        <div class="col-lg-4">
            <div class="sticky-panel">
                <div class="card">
                    <div class="card-header"><i class="bi bi-ticket-perforated me-1"></i> Pilih Tiket</div>
                    <div class="card-body">
                        <?php if ($past) : ?>
                            <div class="alert alert-secondary mb-0">Acara ini sudah berlalu.</div>
                        <?php elseif (! $tickets) : ?>
                            <div class="text-muted">Tiket belum tersedia untuk acara ini.</div>
                        <?php else : ?>
                            <form id="ticketForm" action="<?= site_url('customer/checkout') ?>" method="post" novalidate>
                                <?= csrf_field() ?>
                                <input type="hidden" name="event_id" value="<?= (int) $event['id'] ?>">
                                <div class="d-grid gap-3">
                                <?php foreach ($tickets as $t) : $open = $t['sale_state'] === 'open'; $max = $open ? min((int) $t['max_per_order'], (int) $t['available']) : 0; ?>
                                    <div class="ticket-option <?= $open ? '' : 'disabled' ?>" data-price="<?= (float) $t['price'] ?>">
                                        <div class="d-flex justify-content-between gap-2">
                                            <div><div class="fw-semibold"><?= esc($t['ticket_name']) ?></div>
                                                <div class="price"><?= (float) $t['price'] === 0.0 ? 'Gratis' : rupiah($t['price']) ?></div></div>
                                            <?php if ($open) : ?>
                                            <div class="qty align-self-start" role="group" aria-label="Jumlah <?= esc($t['ticket_name']) ?>">
                                                <button type="button" data-step="-1" aria-label="Kurangi">&minus;</button>
                                                <input type="number" name="qty[<?= (int) $t['id'] ?>]" value="0" min="0" max="<?= $max ?>" inputmode="numeric" aria-label="Jumlah tiket">
                                                <button type="button" data-step="1" aria-label="Tambah">+</button>
                                            </div>
                                            <?php else : ?><span class="badge text-bg-secondary align-self-start"><?= esc(\App\Services\TicketService::saleStateLabel($t['sale_state'])) ?></span><?php endif ?>
                                        </div>
                                        <div class="small text-muted mt-2">
                                            <?php if ($open) : ?>Sisa <?= (int) $t['available'] ?> · maks. <?= (int) $t['max_per_order'] ?>/pesanan<?php endif ?>
                                            <?php if ($t['sale_state'] === 'upcoming' && $t['sale_start']) : ?>Dibuka <?= waktu($t['sale_start']) ?><?php endif ?>
                                            <?php if ($open && $t['sale_end']) : ?><br>Penjualan s.d. <?= waktu($t['sale_end']) ?><?php endif ?>
                                        </div>
                                    </div>
                                <?php endforeach ?>
                                </div>

                                <hr>
                                <div class="d-flex justify-content-between align-items-center mb-3"><span class="text-muted">Subtotal</span><span class="h5 mb-0 price" id="subtotal">Rp0</span></div>
                                <?php if (! $anyOpen) : ?>
                                    <button class="btn btn-secondary w-100" type="button" disabled>Penjualan tidak tersedia</button>
                                <?php elseif ($loggedIn) : ?>
                                    <button class="btn btn-accent btn-lg w-100" id="checkoutBtn" type="submit" disabled>Pesan Sekarang <i class="bi bi-arrow-right ms-1"></i></button>
                                    <div class="form-text text-center mt-2">Belum ada biaya hingga checkout. Biaya admin dihitung di langkah berikutnya.</div>
                                <?php else : ?>
                                    <a class="btn btn-accent btn-lg w-100" href="<?= site_url('login?next=' . urlencode('/events/' . $event['slug'])) ?>"><i class="bi bi-box-arrow-in-right me-1"></i> Masuk untuk Pesan</a>
                                    <div class="form-text text-center mt-2">Belum punya akun? <a href="<?= site_url('register') ?>">Daftar gratis</a></div>
                                <?php endif ?>
                            </form>
                        <?php endif ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
