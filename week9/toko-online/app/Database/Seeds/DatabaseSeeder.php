<?php

namespace App\Database\Seeds;

use App\Models\OrderModel;
use App\Models\ProductModel;
use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

/**
 * Data contoh. Jalankan: php spark db:seed DatabaseSeeder
 *
 * Akun login:
 *   admin      admin@toko.test   / admin123
 *   pelanggan  budi@example.com  / customer123
 *   pelanggan  siti@example.com  / customer123
 */
class DatabaseSeeder extends Seeder
{
    private string $now;

    public function run(): void
    {
        helper('url'); // untuk url_title()
        $this->now = Time::now()->toDateTimeString();

        $this->insert('users', [
            'name' => 'Admin Toko', 'email' => 'admin@toko.test', 'role' => 'admin',
            'password' => password_hash('admin123', PASSWORD_DEFAULT),
        ]);
        $budi = $this->insert('users', [
            'name' => 'Budi Pelanggan', 'email' => 'budi@example.com', 'role' => 'customer',
            'password' => password_hash('customer123', PASSWORD_DEFAULT),
            'phone' => '081234567890', 'address' => "Jl. Teknik Kimia No. 1\nSukolilo, Surabaya 60111",
        ]);
        $siti = $this->insert('users', [
            'name' => 'Siti Pelanggan', 'email' => 'siti@example.com', 'role' => 'customer',
            'password' => password_hash('customer123', PASSWORD_DEFAULT),
            'phone' => '082233445566', 'address' => "Jl. Raya Darmo No. 10\nSurabaya 60241",
        ]);

        // Kategori: [nama, warna gambar]
        $categories = [
            'Elektronik'        => '#4e73df',
            'Fashion'           => '#e74a3b',
            'Buku'              => '#1cc88a',
            'Makanan & Minuman' => '#f6c23e',
        ];
        $catIds = [];
        foreach (array_keys($categories) as $name) {
            $catIds[$name] = $this->insert('categories', ['name' => $name, 'slug' => url_title($name, '-', true)]);
        }

        $products = [
            ['Elektronik', 'Mouse Wireless', 125000, 25, 'Mouse nirkabel 2.4GHz, baterai tahan hingga 12 bulan.'],
            ['Elektronik', 'Keyboard Mekanikal', 450000, 10, 'Keyboard mekanikal 87 tombol dengan switch biru dan lampu RGB.'],
            ['Elektronik', 'Earphone Bluetooth', 199000, 3, 'Earphone TWS dengan case pengisi daya, cocok untuk olahraga.'],
            ['Elektronik', 'Flashdisk 64GB', 89000, 40, 'Flashdisk USB 3.0 kapasitas 64GB.'],
            ['Fashion', 'Kaos Polos Hitam', 59000, 50, 'Kaos katun combed 30s, tersedia ukuran S-XL.'],
            ['Fashion', 'Hoodie Abu-abu', 189000, 15, 'Hoodie fleece tebal dan hangat dengan saku depan.'],
            ['Fashion', 'Topi Baseball', 49000, 0, 'Topi baseball polos dengan tali pengatur.'],
            ['Buku', 'Belajar CodeIgniter 4', 98000, 20, 'Panduan membangun aplikasi web dengan CodeIgniter 4 dari nol.'],
            ['Buku', 'Algoritma dan Struktur Data', 115000, 12, 'Buku dasar algoritma dengan contoh kode di PHP dan Python.'],
            ['Buku', 'Desain Basis Data', 105000, 8, 'Pemodelan ER, normalisasi, dan SQL untuk pemula.'],
            ['Makanan & Minuman', 'Kopi Arabika 250g', 75000, 30, 'Biji kopi arabika Gayo sangrai medium.'],
            ['Makanan & Minuman', 'Teh Hijau Celup', 25000, 60, 'Teh hijau celup isi 25 kantong.'],
        ];

        $productModel = new ProductModel();
        $productIds   = [];
        foreach ($products as [$category, $name, $price, $stock, $description]) {
            $slug               = url_title($name, '-', true);
            $productIds[$name]  = $this->insert('products', [
                'category_id' => $catIds[$category], 'name' => $name, 'slug' => $slug, 'description' => $description,
                'price' => $price, 'stock' => $stock, 'image' => $this->makeImage($slug, $name, $categories[$category]),
            ]);
        }

        // Contoh pesanan dengan berbagai status (stok ikut berkurang lewat OrderModel::place).
        $orders = new OrderModel();
        $buat   = function (int $userId, array $items, string $status) use ($orders, $productModel): void {
            $user  = $this->db->table('users')->where('id', $userId)->get()->getRowArray();
            $lines = [];
            foreach ($items as $name => $qty) {
                $lines[] = ['product' => $productModel->find($this->idOf($name)), 'qty' => $qty];
            }
            $order = $orders->place($userId, [
                'recipient_name' => $user['name'], 'phone' => $user['phone'], 'shipping_address' => $user['address'],
            ], $lines);
            if ($status !== 'pending') {
                $orders->changeStatus($order, $status);
            }
        };
        $this->productIds = $productIds;

        $buat($budi, ['Belajar CodeIgniter 4' => 1, 'Kopi Arabika 250g' => 2], 'completed');
        $buat($budi, ['Mouse Wireless' => 1], 'shipped');
        $buat($budi, ['Kaos Polos Hitam' => 2, 'Teh Hijau Celup' => 1], 'pending');
        $buat($siti, ['Hoodie Abu-abu' => 1], 'paid');
    }

    private array $productIds = [];

    private function idOf(string $name): int
    {
        return $this->productIds[$name];
    }

    /** Buat gambar SVG sederhana untuk produk contoh, kembalikan nama filenya. */
    private function makeImage(string $slug, string $name, string $color): string
    {
        $words    = preg_split('/\s+/', $name);
        $initials = strtoupper(substr($words[0], 0, 1) . substr($words[1] ?? '', 0, 1));
        $label    = htmlspecialchars($name, ENT_XML1);

        $svg = <<<SVG
            <svg xmlns="http://www.w3.org/2000/svg" width="600" height="450" viewBox="0 0 600 450">
              <rect width="600" height="450" fill="{$color}"/>
              <circle cx="300" cy="190" r="110" fill="#ffffff" fill-opacity="0.18"/>
              <text x="300" y="225" text-anchor="middle" font-family="Arial, sans-serif" font-size="100" font-weight="bold" fill="#ffffff">{$initials}</text>
              <text x="300" y="385" text-anchor="middle" font-family="Arial, sans-serif" font-size="34" fill="#ffffff">{$label}</text>
            </svg>
            SVG;

        if (! is_dir(ProductModel::UPLOAD_DIR)) {
            mkdir(ProductModel::UPLOAD_DIR, 0775, true);
        }
        $file = 'seed-' . $slug . '.svg';
        file_put_contents(ProductModel::UPLOAD_DIR . $file, $svg);

        return $file;
    }

    private function insert(string $table, array $data): int
    {
        $this->db->table($table)->insert($data + ['created_at' => $this->now, 'updated_at' => $this->now]);

        return (int) $this->db->insertID();
    }
}
