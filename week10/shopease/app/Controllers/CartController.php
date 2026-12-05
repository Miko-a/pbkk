<?php

namespace App\Controllers;

use App\Models\CartModel;
use CodeIgniter\HTTP\RedirectResponse;

class CartController extends BaseController
{
    private CartModel $cart;
    private int $userId;

    public function __construct()
    {
        $this->cart   = new CartModel();
        $this->userId = (int) session('user_id');
    }

    public function index(): string
    {
        return view('frontend/cart', ['title' => 'Keranjang Belanja'] + $this->cart->summary($this->userId));
    }

    public function add(): RedirectResponse
    {
        $rules = [
            'product_id' => ['label' => 'Produk', 'rules' => 'required|is_natural_no_zero'],
            'quantity'   => ['label' => 'Jumlah', 'rules' => 'required|is_natural_no_zero|less_than_equal_to[999]'],
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $error = $this->cart->addItem(
            $this->userId,
            (int) $this->request->getPost('product_id'),
            (int) $this->request->getPost('quantity'),
        );
        if ($error !== null) {
            return redirect()->back()->with('error', $error);
        }

        if ($this->request->getPost('buy_now')) {
            return redirect()->to('/checkout');
        }

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(int $itemId): RedirectResponse
    {
        $qty = $this->request->getPost('quantity');
        if (! is_numeric($qty) || (int) $qty != $qty) {
            return redirect()->to('/keranjang')->with('error', 'Jumlah harus berupa angka bulat.');
        }

        $error = $this->cart->updateQuantity($this->userId, $itemId, (int) $qty);

        return $error === null
            ? redirect()->to('/keranjang')->with('success', 'Jumlah barang diperbarui.')
            : redirect()->to('/keranjang')->with('error', $error);
    }

    public function remove(int $itemId): RedirectResponse
    {
        return $this->cart->removeItem($this->userId, $itemId)
            ? redirect()->to('/keranjang')->with('success', 'Barang dihapus dari keranjang.')
            : redirect()->to('/keranjang')->with('error', 'Barang tidak ditemukan di keranjangmu.');
    }
}
