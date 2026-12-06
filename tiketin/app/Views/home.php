<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$he    = $events[0] ?? null;
$words = array_merge(array_column($categories, 'category_name'), array_column($events, 'event_name'));
?>
<section class="hero">
    <div class="container position-relative">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="eyebrow-chip mb-4"><i class="bi bi-ticket-perforated"></i> Karcis resmi · QR Code</span>
                <h1 class="mb-3">Temukan dan pesan tiket <span class="mark">acara favoritmu</span>.</h1>
                <p class="lead mb-4">Konser, seminar, workshop, hingga festival. Pesan dalam hitungan menit, lalu masuk cukup dengan menunjukkan QR Code di ponselmu.</p>
                <form class="hero-search d-flex flex-column flex-md-row gap-2" action="<?= site_url('events') ?>" method="get" role="search">
                    <label class="visually-hidden" for="q">Cari acara</label>
                    <input class="form-control form-control-lg flex-grow-1" id="q" type="search" name="q" placeholder="Cari nama acara atau lokasi…">
                    <label class="visually-hidden" for="cat">Kategori</label>
                    <select class="form-select form-select-lg w-auto" id="cat" name="category">
                        <option value="">Semua kategori</option>
                        <?php foreach ($categories as $c) : ?><option value="<?= (int) $c['id'] ?>"><?= esc($c['category_name']) ?></option><?php endforeach ?>
                    </select>
                    <button class="btn btn-accent btn-lg px-4" type="submit"><i class="bi bi-search me-1"></i> Cari</button>
                </form>
                <div class="hero-stats">
                    <div><b class="count" data-count="<?= (int) $stats['events'] ?>"><?= number_format($stats['events'], 0, ',', '.') ?></b><span>acara mendatang</span></div>
                    <div><b class="count" data-count="<?= (int) $stats['tickets'] ?>"><?= number_format($stats['tickets'], 0, ',', '.') ?></b><span>tiket tersedia</span></div>
                    <div><b class="count" data-count="<?= (int) $stats['categories'] ?>"><?= number_format($stats['categories'], 0, ',', '.') ?></b><span>kategori</span></div>
                </div>
            </div>
            <?php if ($he) : ?>
            <div class="col-lg-5 d-none d-lg-block" aria-hidden="true">
                <div class="hero-visual">
                    <article class="ticket" data-tilt>
                        <div class="ticket-main">
                            <div class="ticket-top"><span>Tiketin · E-Ticket</span><span class="admit">Admit One</span></div>
                            <h2 class="ticket-title"><?= esc($he['event_name']) ?></h2>
                            <span class="ticket-class">Contoh tiket</span>
                            <dl class="ticket-meta mb-0">
                                <div><dt>Tanggal</dt><dd><?= tgl($he['event_date'], true) ?></dd></div>
                                <div><dt>Waktu</dt><dd><?= jam($he['start_time']) ?> WIB</dd></div>
                                <div class="wide"><dt>Lokasi</dt><dd><?= esc($he['venue']) ?></dd></div>
                            </dl>
                        </div>
                        <div class="ticket-stub">
                            <span class="gate">Pintu masuk</span>
                            <img class="qr" src="<?= $heroQr ?>" alt="">
                            <img class="bars" src="<?= barcode_uri('TKT-7F3A9C21B4') ?>" alt="">
                            <span class="serial">No. 000001</span>
                        </div>
                    </article>
                    <div class="hero-stamp"><span>Tiket<b>Asli</b>QR unik</span></div>
                </div>
            </div>
            <?php endif ?>
        </div>
    </div>
</section>

<?php if ($words) : $loop = array_merge($words, $words); ?>
<div class="marquee" aria-hidden="true"><div class="marquee-track">
    <?php foreach ($loop as $w) : ?><span><?= esc($w) ?></span><i>✦</i><?php endforeach ?>
</div></div>
<?php endif ?>

<section class="container hero-offset pt-5">
    <div class="d-flex flex-wrap gap-2 mb-5">
        <a class="category-pill active" href="<?= site_url('events') ?>">Semua</a>
        <?php foreach ($categories as $c) : ?>
            <a class="category-pill" href="<?= site_url('events?category=' . (int) $c['id']) ?>"><?= esc($c['category_name']) ?> (<?= (int) $c['total'] ?>)</a>
        <?php endforeach ?>
    </div>

    <div class="section-head">
        <div><span class="eyebrow">Jadwal terdekat</span><h2 class="section-title">Acara Mendatang</h2></div>
        <a href="<?= site_url('events') ?>" class="fw-semibold">Lihat semua <i class="bi bi-arrow-right"></i></a>
    </div>

    <?php if (! $events) : ?>
        <div class="card"><div class="empty"><i class="bi bi-calendar-x"></i>Belum ada acara yang tersedia saat ini. Silakan kembali lagi nanti.</div></div>
    <?php else : ?>
        <div class="row g-4 g-xl-5">
            <?php foreach ($events as $i => $e) : ?><div class="col-sm-6 col-lg-4 tilt-<?= $i % 3 ?>"><?= view('partials/event_card', ['e' => $e]) ?></div><?php endforeach ?>
        </div>
    <?php endif ?>
</section>

<section class="container mt-5 pt-4">
    <div class="section-head"><div><span class="eyebrow">Tiga langkah</span><h2 class="section-title">Dari pesan sampai masuk</h2></div></div>
    <div class="row g-4">
        <?php foreach ([['01', 'Temukan', 'Cari acara menurut kategori, tanggal, atau lokasi, lalu pilih jenis tiket yang cocok.'], ['02', 'Bayar', 'Pilih metode pembayaran. Status diverifikasi otomatis dan stokmu ditahan selama 15 menit.'], ['03', 'Masuk', 'Tunjukkan QR Code e-ticket kepada petugas di pintu masuk. Cukup sekali pindai.']] as [$n, $t, $d]) : ?>
            <div class="col-md-4"><div class="card h-100"><div class="card-body">
                <div class="d-flex align-items-baseline gap-3 mb-2"><span class="how-num"><?= $n ?></span><h3 class="h4 mb-0"><?= $t ?></h3></div>
                <p class="text-muted mb-0"><?= $d ?></p>
            </div></div></div>
        <?php endforeach ?>
    </div>
</section>
<?= $this->endSection() ?>
