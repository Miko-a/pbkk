<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Konfigurasi khusus aplikasi TIKETIN. Semua nilai bisa ditimpa lewat .env,
 * contoh: tiketin.adminFee = 7500
 */
class Tiketin extends BaseConfig
{
    public string $appName = 'TIKETIN';

    /** Batas waktu pembayaran setelah booking dibuat (PRD bagian 17: 15 menit). */
    public int $bookingExpiryMinutes = 15;

    /** Biaya admin flat per booking (PRD 11.1). */
    public float $adminFee = 5000;

    /** Kunci HMAC untuk menandatangani/verifikasi callback payment gateway. */
    public string $gatewaySecret = 'ganti-di-env';

    /** Sandbox: tombol simulasi pembayaran aktif. WAJIB false di produksi. */
    public bool $sandbox = true;

    /** Toleransi selisih waktu callback (detik) untuk mencegah replay. */
    public int $webhookTolerance = 300;

    /** Kirim e-ticket via email (butuh konfigurasi email.* di .env). */
    public bool $emailEnabled = false;

    /** Jumlah baris per halaman pada daftar. */
    public int $perPage = 10;
}
