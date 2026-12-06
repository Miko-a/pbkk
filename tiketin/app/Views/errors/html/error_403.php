<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>403 · Akses ditolak</title>
<style>
  body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:#F1F5F9;font-family:'Poppins',system-ui,sans-serif;color:#0f172a}
  .box{text-align:center;max-width:460px;padding:2.5rem 2rem;background:#fff;border-radius:18px;box-shadow:0 10px 30px rgba(15,23,42,.08);margin:1rem}
  .code{font-size:4.5rem;font-weight:700;color:#123B72;line-height:1} .code span{color:#F59E0B}
  p{color:#64748b} a{display:inline-block;margin-top:.5rem;background:#123B72;color:#fff;text-decoration:none;padding:.65rem 1.4rem;border-radius:.65rem;font-weight:500}
</style></head><body><div class="box">
  <div class="code">4<span>0</span>3</div><h1 style="font-size:1.25rem">Akses ditolak</h1>
  <p><?= isset($message) && ENVIRONMENT !== 'production' ? esc($message) : 'Anda tidak memiliki izin untuk membuka halaman ini.' ?></p>
  <a href="<?= base_url('/') ?>">Kembali ke beranda</a>
</div></body></html>
