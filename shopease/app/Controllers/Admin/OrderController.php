<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Daftar & detail pesanan (admin + operator). Pembatalan hanya oleh admin.
 * Pemrosesan dilakukan lewat verifikasi pembayaran (PaymentController)
 * dan pembaruan pengiriman (ShipmentController) dari halaman detail ini.
 */
class OrderController extends BaseController
{
    public function index(): string
    {
        $status = (string) $this->request->getGet('status');
        $q      = trim((string) $this->request->getGet('q'));

        // Operator default melihat pesanan yang perlu diproses.
        if ($status === '' && $this->request->getGet('status') === null && has_role('operator')) {
            $status = 'processing';
        }

        $orders = (new OrderModel())->withCustomer()->orderBy('orders.created_at', 'DESC');
        if (isset(OrderModel::STATUS[$status])) {
            $orders->where('orders.status', $status);
        }
        if ($q !== '') {
            $orders->groupStart()->like('orders.invoice', $q)->orLike('users.name', $q)->orLike('orders.recipient_name', $q)->groupEnd();
        }

        return view('admin/orders/index', [
            'title'    => 'Pesanan',
            'orders'   => $orders->paginate(15),
            'pager'    => $orders->pager,
            'status'   => $status,
            'q'        => $q,
            'counts'   => (new OrderModel())->countByStatus(),
        ]);
    }

    public function show(int $id): string
    {
        $order = (new OrderModel())->detail($id) ?? throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');

        return view('admin/orders/show', [
            'title'    => 'Pesanan ' . $order['invoice'],
            'order'    => $order,
            'couriers' => config('Shop')->couriers,
        ]);
    }

    public function cancel(int $id): RedirectResponse
    {
        $reason = trim((string) $this->request->getPost('reason')) ?: 'Dibatalkan oleh admin.';
        $ok     = (new OrderModel())->cancel($id, OrderModel::CANCELLABLE, mb_substr($reason, 0, 255));

        return redirect()->to('/admin/pesanan/' . $id)->with(
            $ok ? 'success' : 'error',
            $ok ? 'Pesanan dibatalkan dan stok dikembalikan.' : 'Pesanan yang sudah dikirim/selesai/dibatalkan tidak bisa dibatalkan.',
        );
    }
}
