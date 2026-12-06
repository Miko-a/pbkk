<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $posted = $posted ?? []; ?>
<div class="container py-4" style="max-width:1000px">
    <div class="steps" aria-label="Langkah pemesanan">
        <div class="step done"><b><i class="bi bi-check"></i></b> Pilih tiket</div><div class="sep"></div>
        <div class="step on"><b>2</b> Data peserta</div><div class="sep"></div>
        <div class="step"><b>3</b> Pembayaran</div><div class="sep"></div>
        <div class="step"><b>4</b> E-ticket</div>
    </div>

    <form action="<?= site_url('customer/bookings') ?>" method="post" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="event_id" value="<?= (int) $event['id'] ?>">
        <?php foreach ($quote['lines'] as $l) : ?><input type="hidden" name="qty[<?= (int) $l['tc']['id'] ?>]" value="<?= (int) $l['qty'] ?>"><?php endforeach ?>

        <div class="row g-4">
            <div class="col-lg-7">
                <h1 class="h4 mb-3">Data Peserta</h1>
                <p class="text-muted small">Satu tiket berlaku untuk satu peserta dan satu kali check-in. Nama akan tercetak di e-ticket.</p>
                <?php $first = true; foreach ($quote['lines'] as $l) : $tcId = (int) $l['tc']['id']; ?>
                    <div class="card mb-3">
                        <div class="card-header d-flex justify-content-between"><span><?= esc($l['tc']['ticket_name']) ?></span><span class="text-muted fw-normal">× <?= (int) $l['qty'] ?></span></div>
                        <div class="card-body">
                            <?php for ($i = 0; $i < $l['qty']; $i++) :
                                $hasPosted = isset($posted[$tcId][$i]);
                                $defName  = $hasPosted ? (string) ($posted[$tcId][$i]['name'] ?? '') : ($first ? $user['name'] : '');
                                $defEmail = $hasPosted ? (string) ($posted[$tcId][$i]['email'] ?? '') : ($first ? $user['email'] : '');
                                $first = false; ?>
                                <div class="row g-2 <?= $i ? 'mt-1 pt-3 border-top' : '' ?>">
                                    <div class="col-12"><small class="text-muted fw-semibold">Peserta <?= $i + 1 ?></small></div>
                                    <div class="col-md-6"><label class="form-label" for="n<?= $tcId . '_' . $i ?>">Nama lengkap</label>
                                        <input class="form-control" id="n<?= $tcId . '_' . $i ?>" name="attendees[<?= $tcId ?>][<?= $i ?>][name]" value="<?= esc($defName) ?>" maxlength="100" required></div>
                                    <div class="col-md-6"><label class="form-label" for="e<?= $tcId . '_' . $i ?>">Email <span class="text-muted fw-normal">(opsional)</span></label>
                                        <input class="form-control" id="e<?= $tcId . '_' . $i ?>" type="email" name="attendees[<?= $tcId ?>][<?= $i ?>][email]" value="<?= esc($defEmail) ?>"></div>
                                </div>
                            <?php endfor ?>
                        </div>
                    </div>
                <?php endforeach ?>
            </div>

            <div class="col-lg-5">
                <div class="sticky-panel">
                    <div class="card">
                        <div class="card-header">Ringkasan Pesanan</div>
                        <div class="card-body">
                            <div class="d-flex gap-3 mb-3">
                                <img class="poster-thumb" style="width:76px;height:54px" src="<?= poster_url($event['poster'], $event['event_name']) ?>" alt="">
                                <div><div class="fw-semibold"><?= esc($event['event_name']) ?></div><div class="small text-muted"><?= tgl($event['event_date']) ?> · <?= jam($event['start_time']) ?></div><div class="small text-muted"><?= esc($event['venue']) ?></div></div>
                            </div>
                            <table class="table table-sm mb-3"><tbody>
                                <?php foreach ($quote['lines'] as $l) : ?>
                                    <tr><td class="ps-0"><?= esc($l['tc']['ticket_name']) ?> <span class="text-muted">× <?= (int) $l['qty'] ?></span></td><td class="text-end pe-0"><?= rupiah($l['subtotal']) ?></td></tr>
                                <?php endforeach ?>
                                <tr><td class="ps-0 text-muted">Subtotal</td><td class="text-end pe-0"><?= rupiah($quote['subtotal']) ?></td></tr>
                                <tr><td class="ps-0 text-muted">Biaya admin</td><td class="text-end pe-0"><?= rupiah($quote['admin_fee']) ?></td></tr>
                                <?php if ($quote['discount'] > 0) : ?><tr><td class="ps-0 text-muted">Diskon</td><td class="text-end pe-0 text-success">−<?= rupiah($quote['discount']) ?></td></tr><?php endif ?>
                            </tbody></table>
                            <div class="d-flex justify-content-between align-items-center border-top pt-3 mb-3"><span class="fw-semibold">Total</span><span class="amount" style="font-size:1.5rem"><?= rupiah($quote['total']) ?></span></div>
                            <div class="alert alert-info small py-2"><i class="bi bi-clock me-1"></i> Stok ditahan untukmu selama <strong><?= (int) $minutes ?> menit</strong> setelah booking dibuat.</div>
                            <button class="btn btn-accent btn-lg w-100" type="submit" data-once>Buat Pesanan <i class="bi bi-arrow-right ms-1"></i></button>
                            <a class="btn btn-link w-100 mt-1" href="<?= site_url('events/' . $event['slug']) ?>">Ubah pilihan tiket</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
