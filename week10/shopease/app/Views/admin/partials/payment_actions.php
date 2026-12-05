<?php
/**
 * Tombol terima / tolak pembayaran (khusus admin). Butuh $payment.
 */
$uid = 'reject-' . (int) $payment['id'];
?>
<div class="d-flex flex-wrap gap-2">
    <form action="<?= site_url('admin/pembayaran/' . $payment['id'] . '/verifikasi') ?>" method="post" onsubmit="return confirm('Terima pembayaran ini? Pesanan akan masuk tahap Diproses.')">
        <?= csrf_field() ?>
        <input type="hidden" name="decision" value="accept">
        <button type="submit" class="btn btn-sm btn-success"><i class="bi bi-check-lg"></i> Terima</button>
    </form>
    <button class="btn btn-sm btn-outline-danger" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $uid ?>" aria-expanded="false"><i class="bi bi-x-lg"></i> Tolak</button>
</div>
<div class="collapse mt-2" id="<?= $uid ?>">
    <form action="<?= site_url('admin/pembayaran/' . $payment['id'] . '/verifikasi') ?>" method="post" class="input-group input-group-sm">
        <?= csrf_field() ?>
        <input type="hidden" name="decision" value="reject">
        <input type="text" name="note" class="form-control" placeholder="Alasan penolakan (wajib)" aria-label="Alasan penolakan (wajib)" maxlength="255" required>
        <button type="submit" class="btn btn-danger">Kirim</button>
    </form>
</div>
