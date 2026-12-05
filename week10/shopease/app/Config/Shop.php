<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Pengaturan toko ShopEase.
 *
 * Kebijakan stok: stok dikurangi SAAT CHECKOUT (pesanan dibuat) di dalam database transaction.
 * Stok dikembalikan bila pesanan dibatalkan (oleh customer sebelum membayar, atau oleh admin).
 */
class Shop extends BaseConfig
{
    public string $storeName = 'ShopEase';

    /** Jumlah produk per halaman katalog. */
    public int $perPage = 12;

    /** Batas ukuran file upload (KB). */
    public int $maxUploadKb = 2048;

    /**
     * Kurir dan tarif ongkir flat (Rupiah) per pesanan.
     *
     * @var array<string, array{name: string, cost: int, etd: string}>
     */
    public array $couriers = [
        'jne'     => ['name' => 'JNE Reguler', 'cost' => 18000, 'etd' => '2–3 hari'],
        'jnt'     => ['name' => 'J&T Express', 'cost' => 16000, 'etd' => '2–4 hari'],
        'sicepat' => ['name' => 'SiCepat REG', 'cost' => 15000, 'etd' => '2–3 hari'],
        'pos'     => ['name' => 'POS Indonesia', 'cost' => 12000, 'etd' => '3–5 hari'],
    ];

    /**
     * Rekening tujuan transfer manual.
     *
     * @var list<array{bank: string, number: string, holder: string}>
     */
    public array $bankAccounts = [
        ['bank' => 'BCA', 'number' => '123 456 7890', 'holder' => 'PT ShopEase Indonesia'],
        ['bank' => 'Mandiri', 'number' => '987 000 123 4567', 'holder' => 'PT ShopEase Indonesia'],
    ];
}
