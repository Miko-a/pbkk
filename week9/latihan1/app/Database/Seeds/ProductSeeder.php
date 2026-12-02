<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $now = Time::now()->toDateTimeString();

        $products = [
            ['Apel Malang', 25000, 'Apel hijau segar dari Malang, per kilogram.'],
            ['Jeruk Medan', 22000, 'Jeruk manis berair, per kilogram.'],
            ['Mangga Harum Manis', 30000, 'Mangga matang pohon dari Probolinggo, per kilogram.'],
            ['Pisang Cavendish', 18000, 'Pisang cavendish, per sisir.'],
            ['Semangka Merah', 15000, 'Semangka merah tanpa biji, per buah.'],
        ];

        $rows = [];
        foreach ($products as [$name, $price, $description]) {
            $rows[] = [
                'name'        => $name,
                'price'       => $price,
                'image'       => 'default.svg',
                'description' => $description,
                'created_at'  => $now,
                'updated_at'  => $now,
            ];
        }

        $this->db->table('products')->insertBatch($rows);
    }
}
