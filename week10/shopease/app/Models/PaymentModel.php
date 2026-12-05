<?php

namespace App\Models;

use CodeIgniter\Model;
use RuntimeException;
use Throwable;

class PaymentModel extends Model
{
    protected $table         = 'payments';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'order_id', 'amount', 'bank_name', 'account_name', 'proof_image',
        'status', 'note', 'verified_by', 'verified_at',
    ];

    public const STATUS = [
        'waiting'  => ['Menunggu Verifikasi', 'info'],
        'verified' => ['Diterima', 'success'],
        'rejected' => ['Ditolak', 'danger'],
    ];

    /** Pembayaran + data pesanan & customer, untuk halaman admin. */
    public function withOrder(): self
    {
        return $this->select('payments.*, orders.invoice, orders.total AS order_total, orders.status AS order_status')
            ->select('users.name AS customer_name, verifier.name AS verifier_name')
            ->join('orders', 'orders.id = payments.order_id')
            ->join('users', 'users.id = orders.user_id')
            ->join('users AS verifier', 'verifier.id = payments.verified_by', 'left');
    }

    /**
     * Customer mengunggah (atau mengunggah ulang) bukti pembayaran.
     * Pesanan berubah dari "Menunggu Pembayaran" menjadi "Menunggu Verifikasi".
     * Mengembalikan nama file bukti lama (untuk dihapus) atau null.
     */
    public function submit(array $order, array $data): ?string
    {
        $db = $this->db;
        $db->transBegin();

        try {
            $db->table('orders')->where('id', $order['id'])->where('status', 'pending')
                ->update(['status' => 'waiting', 'updated_at' => date('Y-m-d H:i:s')]);
            if ($db->affectedRows() !== 1) {
                throw new RuntimeException('Pesanan ini tidak sedang menunggu pembayaran.');
            }

            $row = [
                'order_id'     => $order['id'],
                'amount'       => $order['total'],
                'bank_name'    => $data['bank_name'],
                'account_name' => $data['account_name'],
                'proof_image'  => $data['proof_image'],
                'status'       => 'waiting',
                'note'         => null,
                'verified_by'  => null,
                'verified_at'  => null,
            ];

            $existing = $this->where('order_id', $order['id'])->first();
            $existing === null ? $this->insert($row) : $this->update($existing['id'], $row);

            $db->transCommit();

            return $existing['proof_image'] ?? null;
        } catch (Throwable $e) {
            $db->transRollback();

            throw $e;
        }
    }

    /**
     * Admin menerima / menolak pembayaran.
     *  - diterima: pembayaran "verified", pesanan "Diproses", pengiriman "Dikemas".
     *  - ditolak : pembayaran "rejected" + alasan, pesanan kembali "Menunggu Pembayaran"
     *              sehingga customer dapat mengunggah bukti baru.
     */
    public function decide(array $payment, bool $accept, int $adminId, ?string $note): bool
    {
        $db  = $this->db;
        $now = date('Y-m-d H:i:s');
        $db->transBegin();

        try {
            $db->table('orders')->where('id', $payment['order_id'])->where('status', 'waiting')
                ->update(['status' => $accept ? 'processing' : 'pending', 'updated_at' => $now]);
            if ($db->affectedRows() !== 1) {
                $db->transRollback();

                return false;
            }

            $this->update($payment['id'], [
                'status'      => $accept ? 'verified' : 'rejected',
                'note'        => $note,
                'verified_by' => $adminId,
                'verified_at' => $now,
            ]);

            if ($accept) {
                $db->table('shipments')->where('order_id', $payment['order_id'])
                    ->update(['status' => 'packing', 'updated_by' => $adminId, 'updated_at' => $now]);
            }

            $db->transCommit();

            return true;
        } catch (Throwable $e) {
            $db->transRollback();

            throw $e;
        }
    }
}
