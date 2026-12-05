<?php

namespace App\Models;

use CodeIgniter\Model;
use RuntimeException;
use Throwable;

class OrderModel extends Model
{
    protected $table         = 'orders';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'invoice', 'user_id', 'recipient_name', 'phone', 'shipping_address',
        'subtotal', 'shipping_cost', 'total', 'status', 'notes',
    ];

    /** Status pesanan => [label, warna Bootstrap]. */
    public const STATUS = [
        'pending'    => ['Menunggu Pembayaran', 'warning'],
        'waiting'    => ['Menunggu Verifikasi', 'info'],
        'processing' => ['Diproses', 'primary'],
        'shipped'    => ['Dikirim', 'dark'],
        'completed'  => ['Selesai', 'success'],
        'cancelled'  => ['Dibatalkan', 'danger'],
    ];

    /** Status yang dihitung sebagai penjualan (pembayaran sudah diverifikasi). */
    public const PAID_STATUSES = ['processing', 'shipped', 'completed'];

    /** Status yang masih boleh dibatalkan admin (barang belum dikirim). */
    public const CANCELLABLE = ['pending', 'waiting', 'processing'];

    // ------------------------------------------------------------------
    // Checkout
    // ------------------------------------------------------------------

    /**
     * Membuat pesanan dari isi keranjang customer dalam satu database transaction:
     *  1. kunci baris produk (SELECT ... FOR UPDATE) agar tidak berebut stok,
     *  2. validasi status, kuantitas, dan stok,
     *  3. hitung ulang total dari harga di database (bukan dari browser),
     *  4. simpan orders + order_items (snapshot nama & harga) + shipments,
     *  5. kurangi stok, lalu kosongkan keranjang.
     * Jika satu langkah gagal, semua dibatalkan (rollback) sehingga stok tidak berubah.
     *
     * @param array $address baris dari tabel addresses milik user
     *
     * @throws RuntimeException bila keranjang kosong / stok tidak cukup
     */
    public function place(int $userId, array $address, string $courierKey, ?string $notes): array
    {
        $couriers = config('Shop')->couriers;
        if (! isset($couriers[$courierKey])) {
            throw new RuntimeException('Kurir tidak valid.');
        }

        $db = $this->db;
        $db->transBegin();

        try {
            $cartItems = $db->table('cart_items')
                ->select('cart_items.product_id, cart_items.quantity')
                ->join('carts', 'carts.id = cart_items.cart_id')
                ->where('carts.user_id', $userId)
                ->get()->getResultArray();

            if ($cartItems === []) {
                throw new RuntimeException('Keranjang masih kosong.');
            }

            $ids      = array_map('intval', array_column($cartItems, 'product_id'));
            $products = [];
            foreach ($db->query('SELECT id, name, price, stock, status FROM products WHERE id IN ? FOR UPDATE', [$ids])->getResultArray() as $p) {
                $products[(int) $p['id']] = $p;
            }

            $lines    = [];
            $subtotal = 0.0;

            foreach ($cartItems as $item) {
                $qty     = (int) $item['quantity'];
                $product = $products[(int) $item['product_id']] ?? null;

                if ($product === null || $product['status'] !== 'active') {
                    throw new RuntimeException('Ada produk di keranjang yang sudah tidak dijual.');
                }
                if ($qty < 1) {
                    throw new RuntimeException('Jumlah ' . $product['name'] . ' harus lebih dari nol.');
                }
                if ($qty > (int) $product['stock']) {
                    throw new RuntimeException('Stok ' . $product['name'] . ' tidak mencukupi (tersisa ' . $product['stock'] . ').');
                }

                $lineTotal = (float) $product['price'] * $qty;
                $subtotal += $lineTotal;
                $lines[] = [
                    'product_id'   => (int) $product['id'],
                    'product_name' => $product['name'],
                    'price'        => $product['price'],
                    'quantity'     => $qty,
                    'subtotal'     => $lineTotal,
                ];
            }

            $shippingCost = (float) $couriers[$courierKey]['cost'];
            $orderId      = (int) $this->insert([
                'invoice'          => $this->newInvoice(),
                'user_id'          => $userId,
                'recipient_name'   => $address['recipient_name'],
                'phone'            => $address['phone'],
                'shipping_address' => AddressModel::fullText($address),
                'subtotal'         => $subtotal,
                'shipping_cost'    => $shippingCost,
                'total'            => $subtotal + $shippingCost,
                'status'           => 'pending',
                'notes'            => $notes,
            ]);

            foreach ($lines as $line) {
                $db->table('order_items')->insert(['order_id' => $orderId] + $line);

                // Penjaga tambahan: stok hanya berkurang bila masih cukup (tidak pernah negatif).
                $db->query('UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?', [$line['quantity'], $line['product_id'], $line['quantity']]);
                if ($db->affectedRows() !== 1) {
                    throw new RuntimeException('Stok ' . $line['product_name'] . ' tidak mencukupi.');
                }
            }

            $now = date('Y-m-d H:i:s');
            $db->table('shipments')->insert([
                'order_id'   => $orderId,
                'courier'    => $courierKey,
                'status'     => 'pending',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            (new CartModel())->clear($userId);

            $db->transCommit();
        } catch (Throwable $e) {
            $db->transRollback();

            throw $e;
        }

        return $this->find($orderId);
    }

    /**
     * Batalkan pesanan dan kembalikan stok, dalam satu transaction.
     * Status dicek di dalam query UPDATE sehingga stok tidak dikembalikan dua kali.
     *
     * @param list<string> $allowedStatuses
     */
    public function cancel(int $orderId, array $allowedStatuses, ?string $reason = null): bool
    {
        $db = $this->db;
        $db->transBegin();

        try {
            $builder = $db->table('orders')
                ->where('id', $orderId)
                ->whereIn('status', $allowedStatuses)
                ->set('status', 'cancelled')
                ->set('updated_at', date('Y-m-d H:i:s'));
            if ($reason !== null) {
                $builder->set('notes', "CONCAT(COALESCE(notes, ''), " . $db->escape("\n[Dibatalkan] " . $reason) . ')', false);
            }
            $builder->update();

            if ($db->affectedRows() !== 1) {
                $db->transRollback();

                return false;
            }

            $items = $db->table('order_items')->where('order_id', $orderId)->where('product_id IS NOT NULL')->get()->getResultArray();
            foreach ($items as $item) {
                $db->query('UPDATE products SET stock = stock + ? WHERE id = ?', [(int) $item['quantity'], (int) $item['product_id']]);
            }

            $db->transCommit();

            return true;
        } catch (Throwable $e) {
            $db->transRollback();

            throw $e;
        }
    }

    private function newInvoice(): string
    {
        do {
            $invoice = 'INV-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        } while ($this->where('invoice', $invoice)->countAllResults() > 0);

        return $invoice;
    }

    // ------------------------------------------------------------------
    // Pencarian data
    // ------------------------------------------------------------------

    /** Riwayat pesanan customer + jumlah item. */
    public function forUser(int $userId): array
    {
        return $this->select('orders.*, (SELECT SUM(quantity) FROM order_items WHERE order_items.order_id = orders.id) AS item_count', false)
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();
    }

    public function findByInvoice(string $invoice, ?int $userId = null): ?array
    {
        $this->where('invoice', $invoice);
        if ($userId !== null) {
            $this->where('user_id', $userId);
        }

        return $this->first();
    }

    /** Pesanan + data customer, untuk halaman admin. Lanjutkan dengan paginate()/findAll(). */
    public function withCustomer(): self
    {
        return $this->select('orders.*, users.name AS customer_name, users.email AS customer_email')
            ->join('users', 'users.id = orders.user_id');
    }

    /**
     * Pesanan + data pembayaran & pengiriman (dipakai di detail admin dan customer).
     */
    public function detail(int $orderId): ?array
    {
        $order = $this->withCustomer()->find($orderId);
        if ($order === null) {
            return null;
        }

        $order['items']    = (new OrderItemModel())->forOrder($orderId);
        $order['payment']  = (new PaymentModel())->where('order_id', $orderId)->first();
        $order['shipment'] = (new ShipmentModel())->where('order_id', $orderId)->first();

        return $order;
    }

    // ------------------------------------------------------------------
    // Statistik dashboard & laporan
    // ------------------------------------------------------------------

    public function countByStatus(): array
    {
        $result = array_fill_keys(array_keys(self::STATUS), 0);
        foreach ($this->select('status, COUNT(*) AS total')->groupBy('status')->findAll() as $row) {
            $result[$row['status']] = (int) $row['total'];
        }

        return $result;
    }

    public function totalSales(): float
    {
        $row = $this->selectSum('total')->whereIn('status', self::PAID_STATUSES)->first();

        return (float) ($row['total'] ?? 0);
    }

    /**
     * Penjualan harian (pesanan terbayar) selama $days hari terakhir, termasuk hari tanpa penjualan.
     *
     * @return array{labels: list<string>, totals: list<float>, counts: list<int>}
     */
    public function salesPerDay(int $days = 30): array
    {
        $start = date('Y-m-d', strtotime('-' . ($days - 1) . ' days'));
        $rows  = $this->select('DATE(created_at) AS day, SUM(total) AS total, COUNT(*) AS orders')
            ->whereIn('status', self::PAID_STATUSES)
            ->where('created_at >=', $start . ' 00:00:00')
            ->groupBy('day')
            ->findAll();

        $byDay = array_column($rows, null, 'day');
        $data  = ['labels' => [], 'totals' => [], 'counts' => []];

        for ($i = 0; $i < $days; $i++) {
            $day                = date('Y-m-d', strtotime($start . " +{$i} days"));
            $data['labels'][]   = date('d/m', strtotime($day));
            $data['totals'][]   = (float) ($byDay[$day]['total'] ?? 0);
            $data['counts'][]   = (int) ($byDay[$day]['orders'] ?? 0);
        }

        return $data;
    }

    /**
     * Data laporan penjualan berdasarkan periode dan status.
     * $status: '' = semua, 'paid' = semua yang sudah dibayar, atau salah satu kunci STATUS.
     */
    public function report(string $from, string $to, string $status): array
    {
        $this->withCustomer()
            ->select('(SELECT SUM(quantity) FROM order_items WHERE order_items.order_id = orders.id) AS item_count', false)
            ->where('orders.created_at >=', $from . ' 00:00:00')
            ->where('orders.created_at <=', $to . ' 23:59:59')
            ->orderBy('orders.created_at', 'ASC');

        if ($status === 'paid') {
            $this->whereIn('orders.status', self::PAID_STATUSES);
        } elseif (isset(self::STATUS[$status])) {
            $this->where('orders.status', $status);
        }

        return $this->findAll();
    }

    /** Produk terlaris pada periode tertentu (hanya pesanan terbayar). */
    public function topProducts(string $from, string $to, int $limit = 5): array
    {
        return $this->db->table('order_items')
            ->select('order_items.product_name, SUM(order_items.quantity) AS qty, SUM(order_items.subtotal) AS revenue')
            ->join('orders', 'orders.id = order_items.order_id')
            ->whereIn('orders.status', self::PAID_STATUSES)
            ->where('orders.created_at >=', $from . ' 00:00:00')
            ->where('orders.created_at <=', $to . ' 23:59:59')
            ->groupBy('order_items.product_name')
            ->orderBy('qty', 'DESC')
            ->limit($limit)
            ->get()->getResultArray();
    }
}
