<?= $this->extend(layout_for_role()) ?>
<?= $this->section('content') ?>
<div class="container py-4" style="max-width:720px">
    <div class="card"><div class="card-body p-4 p-md-5">
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div><div class="h4 mb-0"><i class="bi bi-ticket-perforated-fill text-warning"></i> TIKETIN</div><div class="small text-muted">Bukti Transaksi</div></div>
            <div class="text-end"><?= status_badge('paid') ?><div class="small text-muted mt-1"><?= waktu($payment['paid_at']) ?></div></div>
        </div>
        <table class="table table-sm">
            <tr><td class="text-muted">Referensi pembayaran</td><td class="text-end fw-semibold"><?= esc($payment['payment_reference']) ?></td></tr>
            <tr><td class="text-muted">Kode booking</td><td class="text-end fw-semibold"><?= esc($payment['booking_code']) ?></td></tr>
            <tr><td class="text-muted">Pembeli</td><td class="text-end"><?= esc($booking['buyer_name']) ?></td></tr>
            <tr><td class="text-muted">Acara</td><td class="text-end"><?= esc($booking['event_name']) ?></td></tr>
            <tr><td class="text-muted">Metode</td><td class="text-end"><?= esc(\App\Services\PaymentService::methodLabel($payment['payment_method'])) ?></td></tr>
        </table>
        <table class="table table-sm"><thead><tr><th>Tiket</th><th class="text-center">Qty</th><th class="text-end">Subtotal</th></tr></thead><tbody>
            <?php foreach ($booking['items'] as $it) : ?><tr><td><?= esc($it['ticket_name']) ?></td><td class="text-center"><?= (int) $it['quantity'] ?></td><td class="text-end"><?= rupiah($it['subtotal']) ?></td></tr><?php endforeach ?>
            <tr><td colspan="2" class="text-end text-muted">Biaya admin</td><td class="text-end"><?= rupiah($booking['admin_fee']) ?></td></tr>
            <?php if ((float) $booking['discount'] > 0) : ?><tr><td colspan="2" class="text-end text-muted">Diskon</td><td class="text-end">−<?= rupiah($booking['discount']) ?></td></tr><?php endif ?>
            <tr><td colspan="2" class="text-end fw-semibold">Total dibayar</td><td class="text-end amount" style="font-size:1.3rem"><?= rupiah($payment['amount']) ?></td></tr>
        </tbody></table>
        <div class="d-flex gap-2 no-print mt-4">
            <a class="btn btn-primary" href="?format=pdf"><i class="bi bi-file-earmark-pdf me-1"></i> Unduh PDF</a>
            <button class="btn btn-outline-primary" onclick="window.print()" type="button"><i class="bi bi-printer me-1"></i> Cetak</button>
        </div>
    </div></div>
</div>
<?= $this->endSection() ?>
