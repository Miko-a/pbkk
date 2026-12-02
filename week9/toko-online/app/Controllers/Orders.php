<?php

namespace App\Controllers;

use App\Models\OrderItemModel;
use App\Models\OrderModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Riwayat pesanan milik pelanggan yang sedang login.
 */
class Orders extends BaseController
{
    private OrderModel $orders;

    public function __construct()
    {
        $this->orders = new OrderModel();
    }

    public function index(): string
    {
        $orders = $this->orders
            ->select('orders.*, (SELECT SUM(qty) FROM order_items WHERE order_items.order_id = orders.id) AS item_count', false)
            ->where('user_id', session('user_id'))
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('shop/orders', ['title' => 'Pesanan Saya', 'orders' => $orders]);
    }

    public function show(string $invoice): string
    {
        $order = $this->findMine($invoice);

        return view('shop/order_show', [
            'title' => 'Pesanan ' . $order['invoice'],
            'order' => $order,
            'items' => (new OrderItemModel())->forOrder((int) $order['id']),
        ]);
    }

    public function cancel(string $invoice): RedirectResponse
    {
        $order = $this->findMine($invoice);

        if ($order['status'] !== 'pending') {
            return redirect()->back()->with('error', 'Hanya pesanan yang belum dibayar yang bisa dibatalkan.');
        }

        $this->orders->changeStatus($order, 'cancelled');

        return redirect()->to('/pesanan/' . $invoice)->with('success', 'Pesanan dibatalkan.');
    }

    public function received(string $invoice): RedirectResponse
    {
        $order = $this->findMine($invoice);

        if ($order['status'] !== 'shipped') {
            return redirect()->back()->with('error', 'Pesanan belum dikirim.');
        }

        $this->orders->changeStatus($order, 'completed');

        return redirect()->to('/pesanan/' . $invoice)->with('success', 'Terima kasih! Pesanan ditandai selesai.');
    }

    private function findMine(string $invoice): array
    {
        $order = $this->orders->where('invoice', $invoice)->where('user_id', session('user_id'))->first();

        return $order ?? throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
    }
}
