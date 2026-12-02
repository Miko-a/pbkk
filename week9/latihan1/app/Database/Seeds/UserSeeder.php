<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

/**
 * Akun contoh untuk latihan (ganti password-nya kalau dipakai di luar laptop sendiri).
 *   admin / admin123  -> role admin (boleh hapus produk)
 *   staff / staff123  -> role staff (tidak boleh hapus produk)
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $now = Time::now()->toDateTimeString();

        $this->db->table('users')->insertBatch([
            [
                'name'       => 'Administrator',
                'username'   => 'admin',
                'email'      => 'admin@example.com',
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Staff Toko',
                'username'   => 'staff',
                'email'      => 'staff@example.com',
                'password'   => password_hash('staff123', PASSWORD_DEFAULT),
                'role'       => 'staff',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
