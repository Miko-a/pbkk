<?php

namespace App\Commands;

use App\Services\BookingService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/**
 * Menandai booking pending yang lewat batas waktu sebagai expired dan melepas stok.
 *
 * Jadwalkan tiap menit, misalnya (cron):  * * * * * php /path/spark tiketin:expire-bookings
 * Windows: Task Scheduler. Selain itu, booking yang kedaluwarsa juga dibersihkan
 * secara "lazy" saat halaman acara/pesanan dibuka.
 */
class ExpireBookings extends BaseCommand
{
    protected $group       = 'TIKETIN';
    protected $name        = 'tiketin:expire-bookings';
    protected $description = 'Kedaluwarsakan booking yang belum dibayar dan kembalikan stok tiket.';

    public function run(array $params)
    {
        $n = (new BookingService())->expireOverdue(1000);
        CLI::write($n . ' booking dikedaluwarsakan.', $n > 0 ? 'green' : 'white');
    }
}
