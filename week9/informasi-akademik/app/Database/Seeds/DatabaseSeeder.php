<?php

namespace App\Database\Seeds;

use App\Libraries\Nilai;
use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

/**
 * Data contoh. Jalankan: php spark db:seed DatabaseSeeder
 *
 * Akun login (password awal dosen/mahasiswa = NIP/NRP-nya):
 *   admin      / admin123
 *   dosen      198001012005011001 / 198001012005011001
 *   mahasiswa  5025241001 / 5025241001
 */
class DatabaseSeeder extends Seeder
{
    private string $now;

    public function run(): void
    {
        $this->now = Time::now()->toDateTimeString();
        $akademik  = config('Akademik');

        $this->insertUser('Administrator', 'admin', 'admin@kampus.test', 'admin123', 'admin');

        // Dosen
        $dosen = [];
        foreach ([
            ['198001012005011001', 'Dr. Budi Santoso, S.Kom., M.Kom.', 'budi@kampus.test', '081234567801'],
            ['198505152010122002', 'Siti Rahmawati, S.T., M.T.', 'siti@kampus.test', '081234567802'],
            ['199002202015041003', 'Andi Pratama, S.Kom., M.Sc.', 'andi@kampus.test', '081234567803'],
        ] as [$nip, $nama, $email, $hp]) {
            $userId       = $this->insertUser($nama, $nip, $email, $nip, 'dosen');
            $dosen[$nip]  = $this->insert('dosen', [
                'user_id' => $userId, 'nip' => $nip, 'nama' => $nama, 'email' => $email, 'no_hp' => $hp,
            ]);
        }
        [$budi, $siti, $andi] = array_values($dosen);

        // Mahasiswa
        $mhs = [];
        foreach ([
            ['5025241001', 'Ahmad Fauzi', 2024, $budi],
            ['5025241002', 'Bunga Lestari', 2024, $budi],
            ['5025241003', 'Citra Dewi', 2024, $siti],
            ['5025241004', 'Dimas Saputra', 2024, $siti],
            ['5025241005', 'Eka Putri', 2024, $andi],
            ['5025231006', 'Fajar Nugroho', 2023, $andi],
        ] as [$nrp, $nama, $angkatan, $wali]) {
            $email      = strtolower(strtok($nama, ' ')) . '@student.kampus.test';
            $userId     = $this->insertUser($nama, $nrp, $email, $nrp, 'mahasiswa');
            $mhs[$nrp]  = $this->insert('mahasiswa', [
                'user_id' => $userId, 'nrp' => $nrp, 'nama' => $nama, 'email' => $email,
                'angkatan' => $angkatan, 'prodi' => 'Teknik Informatika', 'dosen_wali_id' => $wali,
            ]);
        }

        // Mata kuliah
        $mk = [];
        foreach ([
            ['IF1101', 'Dasar Pemrograman', 4, 1],
            ['IF1202', 'Struktur Data', 4, 2],
            ['IF1203', 'Basis Data', 3, 2],
            ['IF1204', 'Pemrograman Web', 3, 2],
            ['IF2301', 'Sistem Operasi', 3, 3],
            ['IF2302', 'Jaringan Komputer', 3, 3],
            ['IF3501', 'Pemrograman Berbasis Kerangka Kerja', 3, 5],
            ['IF3502', 'Rekayasa Perangkat Lunak', 3, 5],
            ['IF3503', 'Kecerdasan Buatan', 3, 5],
            ['IF3504', 'Keamanan Informasi', 3, 5],
        ] as [$kode, $nama, $sks, $smt]) {
            $mk[$kode] = $this->insert('mata_kuliah', ['kode' => $kode, 'nama' => $nama, 'sks' => $sks, 'semester' => $smt]);
        }

        // Kelas periode lalu (sudah ada nilai) dan periode aktif
        $lalu  = ['2025/2026', 'Genap'];
        $aktif = [$akademik->tahunAjaran, $akademik->semester];
        $kelas = [];
        foreach ([
            ['SD-A', 'IF1202', 'A', $budi, $lalu, 'Senin', '08:00', '10:30', 'IF-101', 40],
            ['BD-A', 'IF1203', 'A', $siti, $lalu, 'Selasa', '08:00', '10:30', 'IF-102', 40],
            ['PW-A', 'IF1204', 'A', $andi, $lalu, 'Rabu', '13:00', '15:30', 'IF-103', 40],
            ['PBKK-A', 'IF3501', 'A', $budi, $aktif, 'Senin', '08:00', '10:30', 'IF-101', 40],
            ['PBKK-B', 'IF3501', 'B', $andi, $aktif, 'Selasa', '13:00', '15:30', 'IF-104', 40],
            ['RPL-A', 'IF3502', 'A', $siti, $aktif, 'Senin', '13:00', '15:30', 'IF-102', 40],
            ['KB-A', 'IF3503', 'A', $andi, $aktif, 'Rabu', '08:00', '10:30', 'IF-103', 40],
            ['KI-A', 'IF3504', 'A', $budi, $aktif, 'Kamis', '08:00', '10:30', 'IF-105', 3],
            ['JK-A', 'IF2302', 'A', $siti, $aktif, 'Senin', '09:00', '11:30', 'LAB-1', 30],
            ['SO-A', 'IF2301', 'A', $budi, $aktif, 'Jumat', '08:00', '10:30', 'IF-101', 40],
        ] as [$key, $kode, $nama, $dosenId, [$ta, $smt], $hari, $mulai, $selesai, $ruang, $kuota]) {
            $kelas[$key] = $this->insert('kelas', [
                'mata_kuliah_id' => $mk[$kode], 'dosen_id' => $dosenId, 'nama_kelas' => $nama,
                'tahun_ajaran' => $ta, 'semester' => $smt, 'hari' => $hari,
                'jam_mulai' => $mulai, 'jam_selesai' => $selesai, 'ruang' => $ruang, 'kuota' => $kuota,
            ]);
        }

        // Nilai periode lalu
        $nilaiLalu = [
            '5025241001' => [88, 79, 91],
            '5025241002' => [72, 85, 67],
            '5025241003' => [95, 90, 87],
            '5025241004' => [58, 63, 70],
            '5025241005' => [81, 77, 84],
            '5025231006' => [45, 69, 74],
        ];
        foreach ($nilaiLalu as $nrp => $nilai) {
            foreach (['SD-A', 'BD-A', 'PW-A'] as $i => $key) {
                $this->insert('krs', [
                    'mahasiswa_id' => $mhs[$nrp], 'kelas_id' => $kelas[$key],
                    'nilai_angka' => $nilai[$i], 'nilai_huruf' => Nilai::huruf($nilai[$i]),
                ]);
            }
        }

        // KRS periode aktif (belum ada nilai). Kelas KI-A dibuat penuh (kuota 3).
        foreach ([
            '5025241001' => ['PBKK-A', 'RPL-A'],
            '5025241002' => ['PBKK-A', 'KI-A'],
            '5025241003' => ['KI-A'],
            '5025241004' => ['KI-A', 'PBKK-B'],
        ] as $nrp => $keys) {
            foreach ($keys as $key) {
                $this->insert('krs', ['mahasiswa_id' => $mhs[$nrp], 'kelas_id' => $kelas[$key]]);
            }
        }
    }

    private function insertUser(string $name, string $username, string $email, string $password, string $role): int
    {
        return $this->insert('users', [
            'name' => $name, 'username' => $username, 'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT), 'role' => $role,
        ]);
    }

    private function insert(string $table, array $data): int
    {
        $this->db->table($table)->insert($data + ['created_at' => $this->now, 'updated_at' => $this->now]);

        return (int) $this->db->insertID();
    }
}
