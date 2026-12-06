<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-5" style="max-width:1020px">
    <div class="section-head">
        <div><span class="eyebrow">Dompet tiket</span><h1 class="section-title">Tiket Saya</h1></div>
        <span class="text-muted small d-none d-sm-block text-end">Tunjukkan QR Code kepada petugas.<br>Satu tiket berlaku untuk satu kali check-in.</span>
    </div>

    <?php if (! $tickets) : ?>
        <div class="card"><div class="empty"><i class="bi bi-ticket-perforated"></i>Belum ada e-ticket. Tiket muncul di sini setelah pembayaran terverifikasi.<div class="mt-3"><a class="btn btn-accent" href="<?= site_url('events') ?>">Cari acara</a></div></div></div>
    <?php else : ?>
        <div class="d-grid gap-5 pb-3">
        <?php foreach ($tickets as $i => $t) :
            $used      = $t['status'] === 'used';
            $cancelled = $t['status'] === 'cancelled';
            $serial    = str_pad((string) $t['id'], 6, '0', STR_PAD_LEFT);
            $tilt      = [-.5, .4, -.25][$i % 3];
        ?>
            <article class="ticket <?= $used ? 'used' : '' ?>" style="--tilt:<?= $tilt ?>deg" data-tilt aria-label="Tiket <?= esc($t['event_name']) ?> atas nama <?= esc($t['attendee_name']) ?>">
                <div class="ticket-main">
                    <div class="ticket-top"><span>Tiketin · E-Ticket</span><span class="admit">Admit One</span></div>
                    <h2 class="ticket-title"><?= esc($t['event_name']) ?></h2>
                    <span class="ticket-class"><?= esc($t['ticket_name']) ?></span>
                    <dl class="ticket-meta">
                        <div><dt>Tanggal</dt><dd><?= tgl($t['event_date']) ?></dd></div>
                        <div><dt>Waktu</dt><dd><?= jam($t['start_time']) ?><?= $t['end_time'] ? ' – ' . jam($t['end_time']) : '' ?> WIB</dd></div>
                        <div class="wide"><dt>Lokasi</dt><dd><?= esc($t['venue']) ?><?= $t['address'] ? ' · ' . esc($t['address']) : '' ?></dd></div>
                        <div><dt>Peserta</dt><dd><?= esc($t['attendee_name']) ?></dd></div>
                        <div><dt>Kode tiket</dt><dd class="ticket-code"><?= esc($t['ticket_code']) ?></dd></div>
                    </dl>
                    <div class="ticket-actions no-print">
                        <a class="btn btn-sm btn-primary" href="<?= site_url('customer/tickets/' . $t['ticket_code'] . '/pdf') ?>"><i class="bi bi-file-earmark-pdf me-1"></i> Unduh PDF</a>
                        <form action="<?= site_url('customer/tickets/' . $t['ticket_code'] . '/email') ?>" method="post"><?= csrf_field() ?><button class="btn btn-sm btn-outline-primary" type="submit"><i class="bi bi-envelope me-1"></i> Kirim ke email</button></form>
                        <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('customer/bookings/' . $t['booking_code']) ?>"><?= esc($t['booking_code']) ?></a>
                    </div>
                    <details class="ticket-terms no-print">
                        <summary>Sisi belakang · syarat masuk</summary>
                        <ol>
                            <li>Tiket berlaku untuk satu orang dan satu kali masuk.</li>
                            <li>Tunjukkan QR Code (layar ponsel atau cetak) kepada petugas.</li>
                            <li>Jangan membagikan QR Code ini; siapa pun yang memindai lebih dulu akan diterima.</li>
                            <li>Tiket yang sudah dipakai atau dibatalkan tidak dapat digunakan lagi.</li>
                        </ol>
                    </details>
                </div>
                <div class="ticket-stub">
                    <span class="gate">Pintu masuk</span>
                    <img class="qr" src="<?= $t['qr'] ?>" alt="QR Code tiket <?= esc($t['ticket_code']) ?>">
                    <img class="bars" src="<?= barcode_uri($t['ticket_code']) ?>" alt="" aria-hidden="true">
                    <span class="serial">No. <?= $serial ?></span>
                </div>
                <?php if ($used) : ?><span class="ticket-stamp ink" aria-label="Status: sudah dipakai">Dipakai</span>
                <?php elseif ($cancelled) : ?><span class="ticket-stamp ink" aria-label="Status: dibatalkan">Batal</span>
                <?php else : ?><span class="ticket-stamp" aria-label="Status: lunas">Lunas</span><?php endif ?>
            </article>
        <?php endforeach ?>
        </div>
    <?php endif ?>
</div>
<?= $this->endSection() ?>
