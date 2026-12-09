<!doctype html>
<html lang="id"><head><meta charset="utf-8"><title>Bukti Transaksi</title>
<style>
  @page { margin: 36px; }
  body { font-family: 'DejaVu Sans', sans-serif; color: #14284B; font-size: 12px; }
  h1 { color: #123B72; font-size: 22px; margin: 0; } h1 span { color: #E9A21A; }
  .muted { color: #475569; } .right { text-align: right; } .center { text-align: center; }
  table { width: 100%; border-collapse: collapse; margin-top: 14px; }
  th { background: #F1F5F9; text-align: left; font-size: 10px; text-transform: uppercase; padding: 7px 8px; color: #475569; }
  td { padding: 7px 8px; border-bottom: 1px solid #e2e8f0; }
  .total td { font-size: 15px; font-weight: bold; color: #123B72; border-bottom: 0; }
  .badge { background: #16a34a; color: #fff; padding: 3px 12px; border-radius: 10px; font-weight: bold; font-size: 11px; }
</style></head><body>
<table style="margin-top:0"><tr><td style="border:0;padding:0"><h1>TIKET<span>IN</span></h1><div class="muted">Bukti Transaksi</div></td>
<td class="right" style="border:0;padding:0"><span class="badge">LUNAS</span><div class="muted" style="margin-top:4px"><?= waktu($payment['paid_at']) ?></div></td></tr></table>

<table>
  <tr><td class="muted" style="width:35%">Referensi pembayaran</td><td><b><?= esc($payment['payment_reference']) ?></b></td></tr>
  <tr><td class="muted">Kode booking</td><td><b><?= esc($payment['booking_code']) ?></b></td></tr>
  <tr><td class="muted">Pembeli</td><td><?= esc($booking['buyer_name']) ?> (<?= esc($booking['buyer_email']) ?>)</td></tr>
  <tr><td class="muted">Acara</td><td><?= esc($booking['event_name']) ?> — <?= tgl($booking['event_date']) ?></td></tr>
  <tr><td class="muted">Metode pembayaran</td><td><?= esc(\App\Services\PaymentService::methodLabel($payment['payment_method'])) ?></td></tr>
</table>

<table>
  <thead><tr><th>Tiket</th><th class="center">Qty</th><th class="right">Harga</th><th class="right">Subtotal</th></tr></thead>
  <tbody>
  <?php foreach ($booking['items'] as $it) : ?>
    <tr><td><?= esc($it['ticket_name']) ?></td><td class="center"><?= (int) $it['quantity'] ?></td><td class="right"><?= rupiah($it['unit_price']) ?></td><td class="right"><?= rupiah($it['subtotal']) ?></td></tr>
  <?php endforeach ?>
  <tr><td colspan="3" class="right muted">Biaya admin</td><td class="right"><?= rupiah($booking['admin_fee']) ?></td></tr>
  <?php if ((float) $booking['discount'] > 0) : ?><tr><td colspan="3" class="right muted">Diskon</td><td class="right">−<?= rupiah($booking['discount']) ?></td></tr><?php endif ?>
  <tr class="total"><td colspan="3" class="right">Total dibayar</td><td class="right"><?= rupiah($payment['amount']) ?></td></tr>
  </tbody>
</table>
<p class="muted" style="margin-top:28px;font-size:10px">Dokumen ini dibuat otomatis oleh sistem TIKETIN dan sah tanpa tanda tangan.</p>
</body></html>
