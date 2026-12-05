<?php

namespace App\Database\Seeds;

use App\Libraries\ProductArt;
use App\Models\OrderModel;
use CodeIgniter\Database\Seeder;

/**
 * Data awal ShopEase.
 * Jalankan: php spark db:seed DatabaseSeeder
 * (seeder mengosongkan tabel terlebih dahulu sehingga aman dijalankan ulang).
 */
class DatabaseSeeder extends Seeder
{
    private const TABLES = ['shipments', 'payments', 'order_items', 'orders', 'addresses', 'cart_items', 'carts', 'products', 'categories', 'users'];

    public function run(): void
    {
        helper(['url', 'app']);

        $this->db->query('SET FOREIGN_KEY_CHECKS = 0');
        foreach (self::TABLES as $table) {
            $this->db->table($table)->truncate();
        }
        $this->db->query('SET FOREIGN_KEY_CHECKS = 1');

        $now   = date('Y-m-d H:i:s');
        $users = $this->seedUsers($now);
        $cats  = $this->seedCategories($now);
        $prods = $this->seedProducts($cats);
        $addr  = $this->seedAddresses($users, $now);
        $this->seedOrders($users, $prods, $addr);
    }

    // ------------------------------------------------------------------

    private function seedUsers(string $now): array
    {
        $rows = [
            'admin'    => ['Administrator ShopEase', 'admin@shopease.test', '081200000001', 'admin123', 'admin'],
            'operator' => ['Operator Gudang', 'operator@shopease.test', '081200000002', 'operator123', 'operator'],
            'budi'     => ['Budi Santoso', 'budi@shopease.test', '081311112222', 'customer123', 'customer'],
            'siti'     => ['Siti Rahmawati', 'siti@shopease.test', '081333334444', 'customer123', 'customer'],
            'andi'     => ['Andi Pratama', 'andi@shopease.test', '081355556666', 'customer123', 'customer'],
        ];

        $ids = [];
        foreach ($rows as $key => [$name, $email, $phone, $password, $role]) {
            $created = $role === 'customer' ? date('Y-m-d H:i:s', strtotime('-40 days')) : $now;
            $this->db->table('users')->insert([
                'name'       => $name,
                'email'      => $email,
                'phone'      => $phone,
                'password'   => password_hash($password, PASSWORD_DEFAULT),
                'role'       => $role,
                'is_active'  => 1,
                'created_at' => $created,
                'updated_at' => $created,
            ]);
            $ids[$key] = (int) $this->db->insertID();
        }

        return $ids;
    }

    private function seedCategories(string $now): array
    {
        $rows = [
            'elektronik' => ['Elektronik', 'Gadget, aksesoris komputer, dan perangkat audio.', ['#997E67', '#CCBEB1'], '💻'],
            'fashion'    => ['Fashion', 'Pakaian, tas, dan aksesoris sehari-hari.', ['#664930', '#FFDBBB'], '👕'],
            'rumah'      => ['Rumah Tangga', 'Peralatan dapur dan perlengkapan rumah.', ['#8A7660', '#CCBEB1'], '🏠'],
            'olahraga'   => ['Olahraga', 'Perlengkapan olahraga dan gaya hidup sehat.', ['#B0805A', '#FFDBBB'], '⚽'],
            'buku'       => ['Buku & Alat Tulis', 'Buku bacaan, catatan, dan alat tulis kantor.', ['#7A5C43', '#E8C9AB'], '📚'],
        ];

        $cats = [];
        foreach ($rows as $slug => [$name, $desc, $colors, $icon]) {
            $this->db->table('categories')->insert([
                'name' => $name, 'slug' => $slug, 'description' => $desc, 'created_at' => $now, 'updated_at' => $now,
            ]);
            $cats[$slug] = ['id' => (int) $this->db->insertID(), 'colors' => $colors, 'icon' => $icon];
        }

        return $cats;
    }

    private function seedProducts(array $cats): array
    {
        // [kategori, nama, harga, stok awal, deskripsi, ikon]
        $rows = [
            ['elektronik', 'Earphone Bluetooth TWS', 189000, 40, 'Earphone nirkabel dengan Bluetooth 5.3, baterai tahan hingga 24 jam dengan casing, dan mikrofon untuk panggilan.', '🎧'],
            ['elektronik', 'Mouse Wireless Ergonomis', 129000, 35, 'Mouse nirkabel 2.4 GHz dengan desain ergonomis, DPI dapat diatur hingga 1600, dan klik senyap.', '🖱️'],
            ['elektronik', 'Keyboard Mekanikal 87 Key', 459000, 15, 'Keyboard mekanikal tenkeyless dengan switch tactile, lampu latar RGB, dan kabel USB-C yang bisa dilepas.', '⌨️'],
            ['elektronik', 'Power Bank 10000 mAh', 219000, 25, 'Power bank ringkas dengan dua port USB, pengisian cepat 20W, dan indikator daya LED.', '🔋'],
            ['fashion', 'Kaos Polos Katun Combed', 79000, 60, 'Kaos lengan pendek berbahan katun combed 30s yang adem dan lembut. Tersedia ukuran S sampai XXL.', '👕'],
            ['fashion', 'Kemeja Flanel Kotak', 165000, 30, 'Kemeja flanel lengan panjang bermotif kotak, cocok untuk gaya kasual sehari-hari.', '👔'],
            ['fashion', 'Tas Ransel Laptop 15 Inci', 249000, 20, 'Ransel dengan kompartemen laptop berbusa, bahan tahan air, dan port USB eksternal.', '🎒'],
            ['fashion', 'Topi Baseball Polos', 59000, 4, 'Topi baseball berbahan drill dengan pengatur ukuran di bagian belakang.', '🧢'],
            ['rumah', 'Set Pisau Dapur Stainless', 189000, 18, 'Set 5 pisau dapur stainless steel lengkap dengan blok kayu penyimpanan.', '🔪'],
            ['rumah', 'Wajan Anti Lengket 26 cm', 175000, 22, 'Wajan berlapis anti lengket, gagang tahan panas, dan dapat digunakan di kompor induksi.', '🍳'],
            ['rumah', 'Botol Minum Termos 500 ml', 99000, 45, 'Botol stainless dua lapis yang menjaga minuman tetap panas 12 jam atau dingin 24 jam.', '🥤'],
            ['rumah', 'Lampu Meja LED', 135000, 0, 'Lampu meja LED dengan tiga tingkat kecerahan dan leher fleksibel. Hemat energi.', '💡'],
            ['olahraga', 'Matras Yoga 6 mm', 145000, 28, 'Matras yoga TPE setebal 6 mm, permukaan anti slip, ringan, dan mudah digulung.', '🧘'],
            ['olahraga', 'Dumbel Set 2 x 3 kg', 155000, 16, 'Sepasang dumbel berlapis vinyl 3 kg, nyaman digenggam untuk latihan di rumah.', '🏋️'],
            ['olahraga', 'Bola Sepak Ukuran 5', 135000, 24, 'Bola sepak ukuran standar dengan jahitan mesin, cocok untuk lapangan rumput maupun sintetis.', '⚽'],
            ['olahraga', 'Tali Skipping Digital', 69000, 3, 'Tali skipping dengan penghitung lompatan digital dan pegangan busa yang nyaman.', '🤸'],
            ['buku', 'Buku Catatan A5 Dotted', 45000, 80, 'Buku catatan A5 isi 160 halaman bertitik, kertas 100 gsm, dan sampul kulit sintetis.', '📓'],
            ['buku', 'Set Pulpen Gel 12 Warna', 39000, 50, 'Dua belas pulpen gel warna-warni dengan tinta yang cepat kering dan tidak mudah luntur.', '🖊️'],
            ['buku', 'Novel Fiksi Petualangan', 89000, 20, 'Novel petualangan setebal 320 halaman tentang perjalanan menjelajahi pulau terpencil.', '📖'],
            ['buku', 'Planner Mingguan 2027', 75000, 35, 'Planner mingguan untuk tahun 2027 lengkap dengan halaman target bulanan dan catatan.', '🗓️'],
        ];

        $dir = FCPATH . 'uploads/products/';
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        file_put_contents($dir . 'default.svg', ProductArt::svg('default', 'Tidak ada gambar'));

        $products = [];
        foreach ($rows as $i => [$cat, $name, $price, $stock, $desc]) {
            $slug  = url_title($name, '-', true);
            $image = 'seed-' . $slug . '.svg';
            file_put_contents($dir . $image, ProductArt::svg($slug, $name));

            // Produk dibuat berselang hari agar urutan "terbaru" terlihat.
            $created = date('Y-m-d H:i:s', strtotime('-' . (40 - $i) . ' days'));
            $this->db->table('products')->insert([
                'category_id' => $cats[$cat]['id'],
                'name'        => $name,
                'slug'        => $slug,
                'description' => $desc,
                'price'       => $price,
                'stock'       => $stock,
                'image'       => $image,
                'status'      => 'active',
                'created_at'  => $created,
                'updated_at'  => $created,
            ]);
            $products[$slug] = ['id' => (int) $this->db->insertID(), 'name' => $name, 'price' => $price];
        }

        return $products;
    }

    private function seedAddresses(array $users, string $now): array
    {
        $rows = [
            'budi' => ['Rumah', 'Budi Santoso', '081311112222', 'Jl. Kenanga No. 12, RT 03/RW 05, Kel. Sukamaju', 'Bandung', '40123'],
            'siti' => ['Kantor', 'Siti Rahmawati', '081333334444', 'Gedung Graha Lt. 5, Jl. Sudirman Kav. 21', 'Jakarta Selatan', '12920'],
            'andi' => ['Kos', 'Andi Pratama', '081355556666', 'Jl. Kaliurang Km 5, Gg. Melati No. 7', 'Sleman', '55281'],
        ];

        $ids = [];
        foreach ($rows as $key => [$label, $name, $phone, $address, $city, $postal]) {
            $this->db->table('addresses')->insert([
                'user_id' => $users[$key], 'label' => $label, 'recipient_name' => $name, 'phone' => $phone,
                'address' => $address, 'city' => $city, 'postal_code' => $postal, 'is_default' => 1,
                'created_at' => $now, 'updated_at' => $now,
            ]);
            $ids[$key] = ['address' => $address, 'city' => $city, 'postal_code' => $postal, 'recipient_name' => $name, 'phone' => $phone];
        }

        return $ids;
    }

    /**
     * Contoh pesanan dalam berbagai status, tersebar di 30 hari terakhir.
     * Stok produk dikurangi untuk pesanan yang tidak dibatalkan (sesuai kebijakan: stok berkurang saat checkout).
     */
    private function seedOrders(array $users, array $prods, array $addresses): void
    {
        $couriers = config('Shop')->couriers;
        $adminId  = $users['admin'];
        $opId     = $users['operator'];

        // [hari lalu, customer, status, kurir, [slug => qty]]
        $orders = [
            [28, 'budi', 'completed', 'jne', ['earphone-bluetooth-tws' => 1, 'kaos-polos-katun-combed' => 2]],
            [25, 'siti', 'completed', 'sicepat', ['matras-yoga-6-mm' => 1, 'botol-minum-termos-500-ml' => 2]],
            [22, 'andi', 'completed', 'jnt', ['buku-catatan-a5-dotted' => 3, 'set-pulpen-gel-12-warna' => 2]],
            [19, 'budi', 'cancelled', 'pos', ['keyboard-mekanikal-87-key' => 1]],
            [16, 'siti', 'completed', 'jne', ['tas-ransel-laptop-15-inci' => 1, 'power-bank-10000-mah' => 1]],
            [13, 'andi', 'completed', 'sicepat', ['earphone-bluetooth-tws' => 2]],
            [10, 'budi', 'completed', 'jnt', ['wajan-anti-lengket-26-cm' => 1, 'set-pisau-dapur-stainless' => 1]],
            [7, 'siti', 'shipped', 'jne', ['kaos-polos-katun-combed' => 3, 'topi-baseball-polos' => 1]],
            [5, 'andi', 'shipped', 'sicepat', ['mouse-wireless-ergonomis' => 1, 'keyboard-mekanikal-87-key' => 1]],
            [3, 'budi', 'processing', 'jne', ['dumbel-set-2-x-3-kg' => 1, 'matras-yoga-6-mm' => 1]],
            [2, 'siti', 'processing', 'pos', ['novel-fiksi-petualangan' => 2]],
            [1, 'andi', 'waiting', 'jnt', ['earphone-bluetooth-tws' => 1, 'power-bank-10000-mah' => 1]],
            [0, 'budi', 'pending', 'sicepat', ['bola-sepak-ukuran-5' => 1, 'kaos-polos-katun-combed' => 1]],
        ];

        $proofDir = WRITEPATH . 'uploads/payments/';
        if (! is_dir($proofDir)) {
            mkdir($proofDir, 0775, true);
        }

        foreach ($orders as $n => [$daysAgo, $customer, $status, $courier, $items]) {
            $created  = date('Y-m-d H:i:s', strtotime("-{$daysAgo} days 10:00") + $n * 1800);
            $paidAt   = date('Y-m-d H:i:s', strtotime($created . ' +3 hours'));
            $shipAt   = date('Y-m-d H:i:s', strtotime($created . ' +1 day'));
            $doneAt   = date('Y-m-d H:i:s', strtotime($created . ' +3 days'));
            $address  = $addresses[$customer];
            $subtotal = 0;
            foreach ($items as $slug => $qty) {
                $subtotal += $prods[$slug]['price'] * $qty;
            }
            $shipping = $couriers[$courier]['cost'];
            $invoice  = 'INV-' . date('Ymd', strtotime($created)) . '-' . strtoupper(substr(md5('seed' . $n), 0, 6));

            $this->db->table('orders')->insert([
                'invoice'          => $invoice,
                'user_id'          => $users[$customer],
                'recipient_name'   => $address['recipient_name'],
                'phone'            => $address['phone'],
                'shipping_address' => $address['address'] . ', ' . $address['city'] . ' ' . $address['postal_code'],
                'subtotal'         => $subtotal,
                'shipping_cost'    => $shipping,
                'total'            => $subtotal + $shipping,
                'status'           => $status,
                'notes'            => $status === 'cancelled' ? "\n[Dibatalkan] Dibatalkan oleh customer." : null,
                'created_at'       => $created,
                'updated_at'       => $created,
            ]);
            $orderId = (int) $this->db->insertID();

            foreach ($items as $slug => $qty) {
                $p = $prods[$slug];
                $this->db->table('order_items')->insert([
                    'order_id' => $orderId, 'product_id' => $p['id'], 'product_name' => $p['name'],
                    'price' => $p['price'], 'quantity' => $qty, 'subtotal' => $p['price'] * $qty,
                ]);
                if ($status !== 'cancelled') {
                    $this->db->query('UPDATE products SET stock = GREATEST(stock - ?, 0) WHERE id = ?', [$qty, $p['id']]);
                }
            }

            // Pembayaran: ada untuk semua pesanan yang sudah mengunggah bukti.
            if (in_array($status, ['waiting', ...OrderModel::PAID_STATUSES], true)) {
                $proof = 'seed-proof-' . ($n + 1) . '.svg';
                file_put_contents($proofDir . $proof, $this->receiptSvg($invoice, $subtotal + $shipping));
                $verified = $status !== 'waiting';
                $this->db->table('payments')->insert([
                    'order_id'     => $orderId,
                    'amount'       => $subtotal + $shipping,
                    'bank_name'    => $n % 2 ? 'BCA' : 'Mandiri',
                    'account_name' => $address['recipient_name'],
                    'proof_image'  => $proof,
                    'status'       => $verified ? 'verified' : 'waiting',
                    'verified_by'  => $verified ? $adminId : null,
                    'verified_at'  => $verified ? $paidAt : null,
                    'created_at'   => date('Y-m-d H:i:s', strtotime($created . ' +1 hour')),
                    'updated_at'   => $verified ? $paidAt : $created,
                ]);
            }

            $shipStatus = match ($status) {
                'processing' => 'packing',
                'shipped'    => 'shipped',
                'completed'  => 'delivered',
                default      => 'pending',
            };
            $this->db->table('shipments')->insert([
                'order_id'        => $orderId,
                'courier'         => $courier,
                'tracking_number' => in_array($shipStatus, ['shipped', 'delivered'], true) ? strtoupper($courier) . sprintf('%010d', 4_810_000_000 + $n * 7919) : null,
                'status'          => $shipStatus,
                'shipped_at'      => in_array($shipStatus, ['shipped', 'delivered'], true) ? $shipAt : null,
                'delivered_at'    => $shipStatus === 'delivered' ? $doneAt : null,
                'updated_by'      => $shipStatus === 'pending' ? null : $opId,
                'created_at'      => $created,
                'updated_at'      => $created,
            ]);
        }
    }

    // ------------------------------------------------------------------
    // Bukti transfer contoh (SVG)
    // ------------------------------------------------------------------

    private function receiptSvg(string $invoice, float $amount): string
    {
        $total = 'Rp ' . number_format($amount, 0, ',', '.');

        return <<<SVG
            <svg xmlns="http://www.w3.org/2000/svg" width="480" height="640" viewBox="0 0 480 640">
              <rect width="480" height="640" fill="#f8fafc"/>
              <rect x="30" y="30" width="420" height="580" rx="16" fill="#fff" stroke="#cbd5e1"/>
              <text x="240" y="110" font-family="Arial" font-size="28" font-weight="700" fill="#16a34a" text-anchor="middle">TRANSFER BERHASIL</text>
              <text x="240" y="170" font-family="Arial" font-size="18" fill="#64748b" text-anchor="middle">Contoh bukti transfer (data seeder)</text>
              <text x="240" y="280" font-family="Arial" font-size="40" font-weight="700" fill="#0f172a" text-anchor="middle">{$total}</text>
              <text x="240" y="360" font-family="Arial" font-size="18" fill="#334155" text-anchor="middle">Berita: {$invoice}</text>
              <text x="240" y="400" font-family="Arial" font-size="18" fill="#334155" text-anchor="middle">Tujuan: PT ShopEase Indonesia</text>
            </svg>
            SVG;
    }
}
