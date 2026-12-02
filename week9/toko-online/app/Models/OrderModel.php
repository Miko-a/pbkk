<?php

namespace App\Models;

use CodeIgniter\Model;
use RuntimeException;

class OrderModel extends Model
{
    /** status => [label, warna badge] */
    public const STATUS = [
        'pending'   => ['Menunggu Pembayaran', 'warning'],
        'paid'      => ['Diproses', 'info'],
        'shipped'   => ['Dikirim', 'primary'],
        'completed' => ['Selesai', 'success'],
        'cancelled' => ['Dibatalkan', 'secondary'],
    ];

    /** Perubahan status yang boleh dilakukan admin. */
    public const ADMIN_TRANSITIONS = [
        'pending' => ['paid', 'cancelled'],
        'paid'    => ['shipped', 'cancelled'],
        'shipped' => ['completed'],
    ];

    protected $table         = 'orders';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'invoice', 'recipient_name', 'phone', 'shipping_address', 'notes', 'total', 'status'];
    protected $useTimestamps = true;

    public function withCustomer(): static
    {
        return $this->select('orders.*, users.name AS customer_name, users.email AS customer_email')
            ->join('users', 'users.id = orders.user_id');
    }

    /**
     * Buat pesanan dari isi keranjang dalam satu transaksi.
     * Stok dikurangi hanya bila masih cukup; bila ada yang kurang, semuanya dibatalkan.
     *
     * @param list<array{product: array, qty: int}> $items
     *
     * @throws RuntimeException bila stok tidak cukup
     */
    public function place(int $userId, array $shipping, array $items): array
    {
        $db = $this->db;
        $db->transBegin();

        try {
            $total = 0;
            $rows  = [];

            foreach ($items as ['product' => $product, 'qty' => $qty]) {
                // UPDATE ... SET stock = stock - qty WHERE id = ? AND stock >= qty AND is_active = 1
                $db->table('products')
                    ->set('stock', 'stock - ' . (int) $qty, false)
                    ->where('id', $product['id'])
                    ->where('stock >=', $qty)
                    ->where('is_active', 1)
                    ->update();

                if ($db->affectedRows() !== 1) {
                    throw new RuntimeException("Stok {$product['name']} tidak mencukupi.");
                }

                $subtotal = (int) $product['price'] * $qty;
                $total   += $subtotal;
                $rows[]   = [
                    'product_id'   => $product['id'],
                    'product_name' => $product['name'],
                    'price'        => $product['price'],
                    'qty'          => $qty,
                    'subtotal'     => $subtotal,
                ];
            }

            $orderId = $this->insert($shipping + ['user_id' => $userId, 'total' => $total, 'status' => 'pending']);
            $invoice = sprintf('INV-%s-%05d', date('Ymd'), $orderId);
            $this->update($orderId, ['invoice' => $invoice]);

            foreach ($rows as &$row) {
                $row['order_id'] = $orderId;
            }
            $db->table('order_items')->insertBatch($rows);

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();

            throw $e;
        }

        return $this->find($orderId);
    }

    /**
     * Ubah status pesanan. Bila dibatalkan, stok produk dikembalikan.
     */
    public function changeStatus(array $order, string $status): void
    {
        $db = $this->db;
        $db->transStart();

        if ($status === 'cancelled' && in_array($order['status'], ['pending', 'paid'], true)) {
            foreach ((new OrderItemModel())->where('order_id', $order['id'])->findAll() as $item) {
                if ($item['product_id'] !== null) {
                    $db->table('products')
                        ->set('stock', 'stock + ' . (int) $item['qty'], false)
                        ->where('id', $item['product_id'])
                        ->update();
                }
            }
        }

        $this->update($order['id'], ['status' => $status]);
        $db->transComplete();
    }
}
