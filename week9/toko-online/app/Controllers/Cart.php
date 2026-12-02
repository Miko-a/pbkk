<?php

namespace App\Controllers;

use App\Libraries\Cart as CartService;
use App\Models\ProductModel;
use CodeIgniter\HTTP\RedirectResponse;

class Cart extends BaseController
{
    private CartService $cart;

    public function __construct()
    {
        $this->cart = new CartService();
    }

    public function index(): string
    {
        return view('shop/cart', ['title' => 'Keranjang'] + $this->cart->contents());
    }

    public function add(): RedirectResponse
    {
        $productId = (int) $this->request->getPost('product_id');
        $qty       = max(1, (int) $this->request->getPost('qty'));
        $product   = (new ProductModel())->active()->find($productId);

        if ($product === null) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan.');
        }
        if ((int) $product['stock'] === 0) {
            return redirect()->back()->with('error', "Maaf, stok {$product['name']} sedang habis.");
        }

        $sudahAda = $this->cart->qtyOf($productId);
        if ($sudahAda + $qty > (int) $product['stock']) {
            $this->cart->set($productId, (int) $product['stock']);

            return redirect()->back()->with('error', "Stok {$product['name']} hanya {$product['stock']}. Jumlah di keranjang disesuaikan.");
        }

        $this->cart->add($productId, $qty);

        if ($this->request->getPost('beli_sekarang')) {
            return redirect()->to('/keranjang');
        }

        return redirect()->back()->with('success', "{$product['name']} ({$qty}) masuk ke keranjang.");
    }

    public function update(): RedirectResponse
    {
        foreach ((array) $this->request->getPost('qty') as $productId => $qty) {
            $this->cart->set((int) $productId, max(0, (int) $qty));
        }

        return redirect()->to('/keranjang')->with('success', 'Keranjang diperbarui.');
    }

    public function remove(int $productId): RedirectResponse
    {
        $this->cart->remove($productId);

        return redirect()->to('/keranjang')->with('success', 'Produk dihapus dari keranjang.');
    }
}
