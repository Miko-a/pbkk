<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Data demo untuk pemeriksaan/UAT: kategori, akun tiap role, dan beberapa acara dengan tiket.
 * Jalankan setelah DatabaseSeeder:  php spark db:seed DemoSeeder
 * Aman dijalankan ulang (akun & kategori tidak digandakan; acara hanya dibuat jika belum ada).
 *
 * Akun demo (password sama untuk semuanya: Demo12345!):
 *   organizer@tiketin.test | officer@tiketin.test | customer@tiketin.test
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $db   = $this->db;
        $now  = date('Y-m-d H:i:s');
        $pass = password_hash('Demo12345!', PASSWORD_DEFAULT);

        // Kategori
        foreach ([
            ['Konser Musik', 'Pertunjukan musik dan festival'],
            ['Seminar & Konferensi', 'Seminar, talkshow, dan konferensi'],
            ['Workshop', 'Pelatihan dan kelas praktik'],
            ['Olahraga', 'Pertandingan, lari, dan turnamen'],
            ['Pameran & Festival', 'Pameran seni, bazar, dan festival'],
        ] as [$name, $desc]) {
            if (! $db->table('event_categories')->where('category_name', $name)->countAllResults()) {
                $db->table('event_categories')->insert(['category_name' => $name, 'description' => $desc]);
            }
        }
        $cat = static fn ($n) => (int) db_connect()->table('event_categories')->where('category_name', $n)->get()->getRowArray()['id'];

        // Akun
        $uid = [];
        foreach ([['organizer', 'Organizer Demo', 'organizer@tiketin.test'], ['officer', 'Petugas Demo', 'officer@tiketin.test'], ['customer', 'Customer Demo', 'customer@tiketin.test']] as [$role, $name, $email]) {
            $row = $db->table('users')->where('email', $email)->get()->getRowArray();
            if (! $row) {
                $rid = $db->table('roles')->where('role_name', $role)->get()->getRowArray()['id'];
                $db->table('users')->insert(['role_id' => $rid, 'name' => $name, 'email' => $email, 'password' => $pass, 'phone' => '081234567890', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now]);
                $row = $db->table('users')->where('email', $email)->get()->getRowArray();
            }
            $uid[$role] = (int) $row['id'];
        }

        if ($db->table('events')->countAllResults() > 0) {
            return;
        }

        $day = static fn (int $n) => date('Y-m-d', strtotime("+$n day"));
        $events = [
            ['Pesta Rakyat Surabaya Fest 2027', 'Konser Musik', 21, '16:00', '23:00', 'Lapangan Karapan Sapi', 'Jl. Raya Darmo, Surabaya', "Festival musik terbesar tahun ini dengan lebih dari 20 penampil lokal dan nasional.\n\nNikmati food court, area kreatif, dan pertunjukan lampu spektakuler.",
                [['Early Bird', 150000, 100, 4], ['Regular', 250000, 400, 6], ['VIP', 750000, 50, 4]]],
            ['Seminar Nasional Teknologi AI', 'Seminar & Konferensi', 10, '09:00', '15:00', 'Auditorium Utama ITS', 'Kampus ITS Sukolilo, Surabaya', "Seminar tentang tren kecerdasan buatan di industri, menghadirkan praktisi dari startup dan perusahaan teknologi.\n\nTermasuk coffee break, e-sertifikat, dan seminar kit.",
                [['Mahasiswa', 50000, 150, 3], ['Umum', 100000, 150, 5]]],
            ['Workshop Fotografi Pemula', 'Workshop', 6, '10:00', '16:00', 'Studio Kreatif Lantai 3', 'Jl. Tunjungan No. 45, Surabaya', 'Belajar dasar-dasar fotografi: komposisi, pencahayaan, dan editing menggunakan kamera atau ponsel Anda.',
                [['Peserta', 175000, 25, 2]]],
            ['Surabaya Run 10K', 'Olahraga', 35, '05:30', '10:00', 'Taman Bungkul', 'Jl. Raya Darmo, Surabaya', 'Lomba lari 10K dan 5K terbuka untuk umum. Termasuk racepack, medali finisher, dan refreshment.',
                [['5K', 125000, 300, 5], ['10K', 175000, 300, 5]]],
            ['Pameran Seni Rupa Nusantara', 'Pameran & Festival', 14, '10:00', '20:00', 'Galeri Merah Putih', 'Jl. Pemuda No. 12, Surabaya', 'Pameran lukisan, patung, dan instalasi dari 60 seniman Nusantara. Tiket masuk berlaku untuk satu hari kunjungan.',
                [['Tiket Masuk', 0, 500, 10], ['Tur Kurator', 50000, 40, 4]]],
        ];

        foreach ($events as [$name, $category, $in, $start, $end, $venue, $addr, $desc, $tickets]) {
            $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($name)), '-');
            $db->table('events')->insert([
                'organizer_id' => $uid['organizer'], 'category_id' => $cat($category), 'event_name' => $name, 'slug' => $slug, 'description' => $desc,
                'event_date' => $day($in), 'start_time' => $start . ':00', 'end_time' => $end . ':00', 'venue' => $venue, 'address' => $addr,
                'status' => 'published', 'created_at' => $now, 'updated_at' => $now,
            ]);
            $eid = (int) $db->insertID();
            foreach ($tickets as [$tname, $price, $quota, $max]) {
                $db->table('ticket_categories')->insert([
                    'event_id' => $eid, 'ticket_name' => $tname, 'price' => $price, 'quota' => $quota, 'reserved_qty' => 0, 'sold_qty' => 0,
                    'max_per_order' => $max, 'sale_start' => null, 'sale_end' => $day($in - 1) . ' 23:59:00', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now,
                ]);
            }
            // Petugas ditugaskan ke semua acara demo
            $db->table('event_officers')->insert(['event_id' => $eid, 'officer_id' => $uid['officer'], 'assigned_at' => $now]);
        }
    }
}
