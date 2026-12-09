<?php /** @var array $t tiket dari TicketService::findByCode */
$serial = str_pad((string) $t['id'], 6, '0', STR_PAD_LEFT);
$status = $t['status'] === 'valid' ? 'LUNAS' : ($t['status'] === 'used' ? 'SUDAH DIPAKAI' : 'DIBATALKAN');
?>
<!doctype html>
<html lang="id"><head><meta charset="utf-8"><title>E-Ticket <?= esc($t['ticket_code']) ?></title>
<style>
  @page { margin: 30px; }
  body { font-family: 'DejaVu Sans', sans-serif; color: #14284B; font-size: 11.5px; background: #fff; }
  .ticket { border: 2.5px solid #14284B; border-radius: 12px; background: #FFFFFF; }
  table { width: 100%; border-collapse: collapse; }
  td { vertical-align: top; padding: 0; }
  .top { font-family: 'DejaVu Sans Mono', monospace; font-size: 9px; letter-spacing: 2px; text-transform: uppercase; border-bottom: 1.5px solid #14284B; padding-bottom: 7px; }
  .admit { color: #A9341A; text-align: right; }
  .title { font-family: 'DejaVu Serif', serif; font-weight: bold; font-size: 23px; line-height: 1.15; margin: 12px 0 8px; color: #14284B; }
  .class { display: inline-block; background: #E9A21A; border: 1.5px solid #14284B; font-family: 'DejaVu Sans Mono', monospace; font-size: 9px; letter-spacing: 1.5px; text-transform: uppercase; font-weight: bold; padding: 2px 8px; }
  .lbl { font-family: 'DejaVu Sans Mono', monospace; font-size: 8px; letter-spacing: 1.6px; text-transform: uppercase; color: #475569; margin-top: 11px; }
  .val { font-size: 13px; font-weight: bold; margin-top: 2px; }
  .code { font-family: 'DejaVu Sans Mono', monospace; font-size: 15px; font-weight: bold; letter-spacing: 1.5px; }
  .stubcell { width: 200px; border-left: 2px dashed #14284B; background: #E2E8F0; text-align: center; padding: 16px 14px; }
  .stubcell img.qr { width: 150px; height: 150px; background: #fff; padding: 5px; border: 1.5px solid #14284B; }
  .stubcell img.bars { width: 150px; height: 34px; margin-top: 10px; }
  .gate { font-family: 'DejaVu Sans Mono', monospace; font-size: 8px; letter-spacing: 2px; text-transform: uppercase; color: #475569; margin-bottom: 7px; }
  .serial { font-family: 'DejaVu Sans Mono', monospace; font-size: 9px; letter-spacing: 1.5px; margin-top: 7px; color: #3D4E6E; }
  .stamp { display: inline-block; border: 3px double #C63F22; color: #A9341A; font-family: 'DejaVu Serif', serif; font-weight: bold; font-size: 14px; letter-spacing: 2px; padding: 3px 12px; margin-top: 14px; }
  .foot { border-top: 1.5px dashed #64748B; padding: 8px 18px; font-size: 9px; color: #475569; }
</style></head>
<body>
<div class="ticket">
  <table><tr>
    <td style="padding:16px 20px 12px">
      <table><tr><td class="top">Tiketin · E-Ticket</td><td class="top admit">Admit One</td></tr></table>
      <div class="title"><?= esc($t['event_name']) ?></div>
      <span class="class"><?= esc($t['ticket_name']) ?></span>
      <table><tr>
        <td style="width:50%"><div class="lbl">Tanggal</div><div class="val"><?= tgl($t['event_date']) ?></div></td>
        <td><div class="lbl">Waktu</div><div class="val"><?= jam($t['start_time']) ?><?= $t['end_time'] ? ' – ' . jam($t['end_time']) : '' ?> WIB</div></td>
      </tr><tr>
        <td colspan="2"><div class="lbl">Lokasi</div><div class="val"><?= esc($t['venue']) ?></div><?php if ($t['address']) : ?><div><?= esc($t['address']) ?></div><?php endif ?></td>
      </tr><tr>
        <td><div class="lbl">Nama peserta</div><div class="val"><?= esc($t['attendee_name']) ?></div></td>
        <td><div class="lbl">Nomor booking</div><div class="val"><?= esc($t['booking_code']) ?></div></td>
      </tr><tr>
        <td colspan="2"><div class="lbl">Kode tiket</div><div class="code"><?= esc($t['ticket_code']) ?></div></td>
      </tr></table>
      <div class="stamp"><?= $status ?></div>
    </td>
    <td class="stubcell">
      <div class="gate">Pintu masuk</div>
      <img class="qr" src="<?= $qr ?>" alt="QR">
      <img class="bars" src="<?= barcode_uri($t['ticket_code']) ?>" alt="">
      <div class="serial">No. <?= $serial ?></div>
    </td>
  </tr></table>
  <div class="foot">Satu tiket berlaku untuk satu orang dan satu kali masuk. Jangan bagikan QR Code ini kepada orang lain. Diterbitkan <?= waktu($t['issued_at']) ?>.</div>
</div>
</body></html>
