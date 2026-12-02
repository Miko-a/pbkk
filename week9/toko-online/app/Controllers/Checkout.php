<?php

namespace App\Controllers;

use App\Libraries\Cart;
use App\Models\OrderModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;
use RuntimeException;

class Checkout extends BaseController
{
    private Cart $cart;

    public function __construct()
    {
        $this->cart = new Cart();
    }

    public function index(): RedirectResponse|string
    {
        $contents = $this->cart->contents();

        if ($contents['items'] === []) {
            return redirect()->to('/keranjang')->with('error', 'Keranjang masih kosong.');
        }

        return view('shop/checkout', [
            'title' => 'Checkout',
            'user'  => (new UserModel())->find(session('user_id')),
        ] + $contents);
    }

    public function place(): RedirectResponse
    {
        $rules = [
            'recipient_name'   => ['label' => 'Nama penerima', 'rules' => 'required|max_length[100]'],
            'phone'            => ['label' => 'No. HP', 'rules' => 'required|numeric|min_length[8]|max_length[20]'],
            'shipping_address' => ['label' => 'Alamat pengiriman', 'rules' => 'required|min_length[10]|max_length[500]'],
            'notes'            => ['label' => 'Catatan', 'rules' => 'permit_empty|max_length[500]'],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        $contents = $this->cart->contents();

        if ($contents['items'] === []) {
            return redirect()->to('/keranjang')->with('error', 'Keranjang masih kosong.');
        }
        // Isi keranjang berubah (stok/harga terbaru) -> minta pembeli memeriksa ulang.
        if ($contents['warnings'] !== []) {
            return redirect()->to('/checkout')->withInput()->with('error', implode(' ', $contents['warnings']) . ' Silakan periksa lagi sebelum memesan.');
        }

        $shipping = [
            'recipient_name'   => trim((string) $this->request->getPost('recipient_name')),
            'phone'            => trim((string) $this->request->getPost('phone')),
            'shipping_address' => trim((string) $this->request->getPost('shipping_address')),
            'notes'            => trim((string) $this->request->getPost('notes')) ?: null,
        ];

        try {
            $order = (new OrderModel())->place((int) session('user_id'), $shipping, $contents['items']);
        } catch (RuntimeException $e) {
            return redirect()->to('/keranjang')->with('error', $e->getMessage() . ' Pesanan belum dibuat.');
        }

        $this->cart->clear();

        // Simpan no. HP & alamat ke profil bila belum ada, agar terisi otomatis lain kali.
        $users = new UserModel();
        $user  = $users->find(session('user_id'));
        $users->update($user['id'], [
            'phone'   => $user['phone'] ?: $shipping['phone'],
            'address' => $user['address'] ?: $shipping['shipping_address'],
        ]);

        return redirect()->to('/pesanan/' . $order['invoice'])
            ->with('success', 'Pesanan berhasil dibuat. Silakan lakukan pembayaran.');
    }
}
