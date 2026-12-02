<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Pengaturan periode akademik yang sedang berjalan.
 */
class Akademik extends BaseConfig
{
    public string $namaKampus  = 'Universitas Contoh';
    public string $tahunAjaran = '2026/2027';
    public string $semester    = 'Ganjil'; // Ganjil atau Genap

    /** Batas SKS yang boleh diambil per semester. */
    public int $maxSks = 24;

    /** Mahasiswa hanya bisa mengubah KRS bila bernilai true. */
    public bool $krsDibuka = true;

    public array $hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
}
