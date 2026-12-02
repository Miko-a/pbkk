<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\UserModel;

/**
 * PBKK 2-3 & 2-4: halaman dashboard memakai template SB Admin 2.
 */
class Dashboard extends BaseController
{
    public function index(): string
    {
        $products = new ProductModel();

        return view('admin/dashboard', [
            'title'          => 'Dashboard',
            'totalProducts'  => $products->countAllResults(),
            'totalUsers'     => (new UserModel())->countAllResults(),
            'averagePrice'   => (int) ($products->builder()->selectAvg('price')->get()->getRow()->price ?? 0),
            'latestProducts' => $products->orderBy('product_id', 'DESC')->findAll(5),
        ]);
    }
}
