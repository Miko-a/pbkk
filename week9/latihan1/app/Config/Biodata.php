<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * PBKK 2-1: data biodata yang ditampilkan di halaman welcome.
 * Ganti nilai di bawah ini dengan biodatamu sendiri.
 */
class Biodata extends BaseConfig
{
    public string $nama     = 'The Greatest Mage Ever';
    public string $nrp      = 'Frieren';
    public string $jurusan  = 'Teknik Informatika';
    public string $kampus   = 'Institut Teknologi Sepuluh Nopember';
    public string $mataKuliah = 'Pemrograman Berbasis Kerangka Kerja (PBKK)';
    public string $email    = 'email@example.com';
    public string $github   = 'https://github.com/Miko-a';
    public string $hobi     = 'Search for old books';
    public string $motto    = 'Lerning new magic spell.';
}
