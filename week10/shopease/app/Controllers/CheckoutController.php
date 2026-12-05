<?php

namespace App\Controllers;

use App\Models\AddressModel;
use App\Models\CartModel;
use App\Models\OrderModel;
use CodeIgniter\HTTP\RedirectResponse;
use RuntimeException;

class CheckoutController extends BaseController
{
    public function index(): RedirectResponse|string
    {
        $userId  = (int) session('user_id');
        $summary = (new CartModel())->summary($userId);

        if ($summary['items'] === []) {
            return redirect()->to('/keranjang')->with('error', 'Keranjang masih kosong.');
        }
        if ($summary['has_problem']) {
            return redirect()->to('/keranjang')->with('error', 'Ada barang yang stoknya tidak mencukupi. Perbaiki keranjang terlebih dahulu.');
        }

        return view('frontend/checkout', [
            'title'     => 'Checkout',
            'addresses' => (new AddressModel())->forUser($userId),
            'couriers'  => config('Shop')->couriers,
        ] + $summary);
    }

    public function place(): RedirectResponse
    {
        $userId   = (int) session('user_id');
        $couriers = config('Shop')->couriers;

        $rules = [
            'address_id' => ['label' => 'Alamat pengiriman', 'rules' => 'required|is_natural_no_zero'],
            'courier'    => ['label' => 'Kurir', 'rules' => 'required|in_list[' . implode(',', array_keys($couriers)) . ']'],
            'notes'      => ['label' => 'Catatan', 'rules' => 'permit_empty|max_length[500]'],
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        $address = (new AddressModel())->findOwned((int) $this->request->getPost('address_id'), $userId);
        if ($address === null) {
            return redirect()->back()->withInput()->with('error', 'Alamat pengiriman tidak ditemukan.');
        }

        // Total, harga, dan stok semuanya dihitung ulang di server (OrderModel::place).
        try {
            $order = (new OrderModel())->place(
                $userId,
                $address,
                (string) $this->request->getPost('courier'),
                trim((string) $this->request->getPost('notes')) ?: null,
            );
        } catch (RuntimeException $e) {
            return redirect()->to('/keranjang')->with('error', $e->getMessage() . ' Pesanan belum dibuat dan stok tidak berubah.');
        }

        return redirect()->to('/pesanan/' . $order['invoice'])
            ->with('success', 'Pesanan ' . $order['invoice'] . ' berhasil dibuat. Silakan transfer dan unggah bukti pembayaran.');
    }
}
