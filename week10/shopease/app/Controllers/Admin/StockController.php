<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Pembaruan stok cepat. Dapat diakses admin dan operator
 * (operator hanya boleh mengubah stok, bukan data produk lain).
 */
class StockController extends BaseController
{
    public function index(): string
    {
        $q        = trim((string) $this->request->getGet('q'));
        $products = (new ProductModel())->withCategory()->orderBy('products.stock', 'ASC')->orderBy('products.name');
        if ($q !== '') {
            $products->like('products.name', $q);
        }

        return view('admin/stock/index', [
            'title'    => 'Stok Produk',
            'products' => $products->paginate(15),
            'pager'    => $products->pager,
            'q'        => $q,
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $products = new ProductModel();
        $product  = $products->find($id) ?? throw PageNotFoundException::forPageNotFound();

        $rules = [
            'mode'   => ['label' => 'Jenis perubahan', 'rules' => 'required|in_list[set,add,subtract]'],
            'amount' => ['label' => 'Jumlah', 'rules' => 'required|is_natural|less_than_equal_to[1000000]'],
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $amount = (int) $this->request->getPost('amount');
        $new    = match ($this->request->getPost('mode')) {
            'add'      => (int) $product['stock'] + $amount,
            'subtract' => (int) $product['stock'] - $amount,
            default    => $amount,
        };

        if ($new < 0) {
            return redirect()->back()->with('error', 'Stok ' . $product['name'] . ' tidak boleh negatif (stok saat ini ' . $product['stock'] . ').');
        }

        $products->update($id, ['stock' => $new]);

        return redirect()->back()->with('success', 'Stok ' . $product['name'] . ' sekarang ' . $new . '.');
    }
}
