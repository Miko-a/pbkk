<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['role_name' => 'admin',     'description' => 'Mengelola seluruh sistem, pengguna, acara, pembayaran, dan laporan.'],
            ['role_name' => 'organizer', 'description' => 'Mengelola acara, kategori tiket, kuota, peserta, dan laporan acaranya.'],
            ['role_name' => 'officer',   'description' => 'Memindai QR Code, memvalidasi tiket, dan memeriksa kehadiran.'],
            ['role_name' => 'customer',  'description' => 'Mencari acara, memesan tiket, membayar, dan mengunduh e-ticket.'],
        ];

        $table = $this->db->table('roles');

        // Idempotent: aman dijalankan berulang kali.
        foreach ($roles as $role) {
            if ($table->where('role_name', $role['role_name'])->countAllResults() === 0) {
                $this->db->table('roles')->insert($role);
            }
        }
    }
}
