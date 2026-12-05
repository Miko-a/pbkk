<?php

namespace App\Models;

use CodeIgniter\Model;
use RuntimeException;
use Throwable;

class ShipmentModel extends Model
{
    protected $table         = 'shipments';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['order_id', 'courier', 'tracking_number', 'status', 'shipped_at', 'delivered_at', 'updated_by'];

    public const STATUS = [
        'pending'   => ['Menunggu Pembayaran', 'secondary'],
        'packing'   => ['Dikemas', 'primary'],
        'shipped'   => ['Dalam Pengiriman', 'dark'],
        'delivered' => ['Diterima', 'success'],
    ];

    /** Status pengiriman => status pesanan yang mengikutinya. */
    private const ORDER_STATUS = [
        'packing'   => 'processing',
        'shipped'   => 'shipped',
        'delivered' => 'completed',
    ];

    public function withOrder(): self
    {
        return $this->select('shipments.*, orders.invoice, orders.status AS order_status, orders.recipient_name, orders.shipping_address, orders.created_at AS order_date')
            ->select('users.name AS customer_name')
            ->join('orders', 'orders.id = shipments.order_id')
            ->join('users', 'users.id = orders.user_id');
    }

    /**
     * Admin/operator memperbarui kurir, nomor resi, dan status pengiriman.
     * Hanya untuk pesanan yang sudah dibayar dan belum selesai/dibatalkan.
     *
     * @throws RuntimeException bila aturan tidak terpenuhi
     */
    public function updateShipping(array $shipment, string $courier, ?string $tracking, string $status, int $userId): void
    {
        $order = (new OrderModel())->find($shipment['order_id']);

        if (! in_array($order['status'], ['processing', 'shipped'], true)) {
            throw new RuntimeException('Pengiriman hanya bisa diubah untuk pesanan berstatus Diproses atau Dikirim.');
        }
        if (! isset(self::ORDER_STATUS[$status])) {
            throw new RuntimeException('Status pengiriman tidak valid.');
        }
        if ($status !== 'packing' && ($tracking === null || $tracking === '')) {
            throw new RuntimeException('Nomor resi wajib diisi sebelum pesanan dikirim.');
        }
        if ($order['status'] === 'shipped' && $status === 'packing') {
            throw new RuntimeException('Pesanan yang sudah dikirim tidak bisa dikembalikan ke status Dikemas.');
        }

        $now = date('Y-m-d H:i:s');
        $db  = $this->db;
        $db->transBegin();

        try {
            $this->update($shipment['id'], [
                'courier'         => $courier,
                'tracking_number' => $tracking ?: null,
                'status'          => $status,
                'shipped_at'      => $status === 'packing' ? null : ($shipment['shipped_at'] ?? $now),
                'delivered_at'    => $status === 'delivered' ? $now : null,
                'updated_by'      => $userId,
            ]);
            $db->table('orders')->where('id', $order['id'])
                ->update(['status' => self::ORDER_STATUS[$status], 'updated_at' => $now]);

            $db->transCommit();
        } catch (Throwable $e) {
            $db->transRollback();

            throw $e;
        }
    }

    /** Customer mengonfirmasi pesanan sudah diterima. */
    public function confirmReceived(int $orderId): bool
    {
        $db  = $this->db;
        $now = date('Y-m-d H:i:s');
        $db->transBegin();

        $db->table('orders')->where('id', $orderId)->where('status', 'shipped')
            ->update(['status' => 'completed', 'updated_at' => $now]);
        if ($db->affectedRows() !== 1) {
            $db->transRollback();

            return false;
        }
        $db->table('shipments')->where('order_id', $orderId)
            ->update(['status' => 'delivered', 'delivered_at' => $now, 'updated_at' => $now]);
        $db->transCommit();

        return true;
    }
}
