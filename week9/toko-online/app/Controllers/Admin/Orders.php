<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class Orders extends BaseController
{
    private OrderModel $orders;

    public function __construct()
    {
        $this->orders = new OrderModel();
    }

    public function index(): string
    {
        $status = (string) $this->request->getGet('status');
        $q      = trim((string) $this->request->getGet('q'));

        $query = $this->orders->withCustomer();
        if (array_key_exists($status, OrderModel::STATUS)) {
            $query->where('orders.status', $status);
        }
        if ($q !== '') {
            $query->groupStart()->like('orders.invoice', $q)->orLike('users.name', $q)->orLike('orders.recipient_name', $q)->groupEnd();
        }

        // Jumlah pesanan per status untuk tab filter.
        $counts = array_column(
            (new OrderModel())->select('status, COUNT(*) AS jumlah')->groupBy('status')->findAll(),
            'jumlah',
            'status'
        );

        return view('admin/orders/index', [
            'title'  => 'Pesanan',
            'orders' => $query->orderBy('orders.id', 'DESC')->paginate(10),
            'pager'  => $this->orders->pager,
            'status' => $status,
            'q'      => $q,
            'counts' => $counts,
        ]);
    }

    public function show(int $id): string
    {
        $order = $this->orders->withCustomer()->find($id) ?? throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');

        return view('admin/orders/show', [
            'title'       => 'Pesanan ' . $order['invoice'],
            'order'       => $order,
            'items'       => (new OrderItemModel())->forOrder($id),
            'transitions' => OrderModel::ADMIN_TRANSITIONS[$order['status']] ?? [],
        ]);
    }

    public function updateStatus(int $id): RedirectResponse
    {
        $order  = $this->orders->find($id) ?? throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        $status = (string) $this->request->getPost('status');

        if (! in_array($status, OrderModel::ADMIN_TRANSITIONS[$order['status']] ?? [], true)) {
            return redirect()->to("/admin/pesanan/{$id}")->with('error', 'Perubahan status tersebut tidak diperbolehkan.');
        }

        $this->orders->changeStatus($order, $status);

        $pesan = 'Status pesanan diubah menjadi "' . OrderModel::STATUS[$status][0] . '".';
        if ($status === 'cancelled') {
            $pesan .= ' Stok produk sudah dikembalikan.';
        }

        return redirect()->to("/admin/pesanan/{$id}")->with('success', $pesan);
    }
}
