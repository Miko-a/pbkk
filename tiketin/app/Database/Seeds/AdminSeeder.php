<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Membuat akun admin awal. Jalankan RoleSeeder lebih dulu.
 *
 * Kredensial bisa diatur lewat .env:
 *   seed.adminEmail    = admin@tiketin.test
 *   seed.adminPassword = <password>
 * Ganti password default sebelum aplikasi dipakai di luar lingkungan lokal.
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email    = env('seed.adminEmail', 'admin@tiketin.test');
        $password = env('seed.adminPassword', 'Admin12345!');

        $role = $this->db->table('roles')->where('role_name', 'admin')->get()->getRowArray();
        if ($role === null) {
            throw new \RuntimeException('Role "admin" belum ada. Jalankan RoleSeeder lebih dulu.');
        }

        if ($this->db->table('users')->where('email', $email)->countAllResults() > 0) {
            return;
        }

        $now = date('Y-m-d H:i:s');
        $this->db->table('users')->insert([
            'role_id'    => $role['id'],
            'name'       => 'Administrator',
            'email'      => $email,
            'password'   => password_hash($password, PASSWORD_DEFAULT),
            'status'     => 'active',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}
