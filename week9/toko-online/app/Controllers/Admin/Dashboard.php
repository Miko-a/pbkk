<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $orders = new OrderModel();

        return view('admin/dashboard', [
            'title'        => 'Dashboard',
            'pendapatan'   => (int) ($orders->builder()->selectSum('total')->whereIn('status', ['paid', 'shipped', 'completed'])->get()->getRow()->total ?? 0),
            'perluProses'  => $orders->whereIn('status', ['pending', 'paid'])->countAllResults(),
            'jumlahProduk' => (new ProductModel())->where('is_active', 1)->countAllResults(),
            'pelanggan'    => (new UserModel())->where('role', 'customer')->countAllResults(),
            'pesananBaru'  => (new OrderModel())->withCustomer()->orderBy('orders.id', 'DESC')->findAll(6),
            'stokMenipis'  => (new ProductModel())->where('is_active', 1)->where('stock <=', 5)->orderBy('stock')->findAll(8),
        ]);
    }
}
